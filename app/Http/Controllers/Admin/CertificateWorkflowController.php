<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\CertificateSetting;
use App\Models\Enrollment;
use App\Services\CertificatePdfService;
use App\Services\CertificateService;
use App\Services\SignatureImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class CertificateWorkflowController extends Controller
{
    /**
     * Display the certificates ledger and global design settings in admin console.
     */
    public function index(Request $request): Response
    {
        $search = $request->query('search');
        $certSettings = CertificateSetting::current();
        $useGlobal = (bool) ($certSettings->use_global_signatory ?? true);

        $query = Certificate::with(['user', 'internship'])
            ->orderBy('issued_date', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('credential_id', 'like', "%{$search}%")
                    ->orWhere('student_name', 'like', "%{$search}%")
                    ->orWhere('program_title', 'like', "%{$search}%")
                    ->orWhere('discipline', 'like', "%{$search}%");
            });
        }

        $certificates = $query->get()->map(function ($cert) use ($certSettings, $useGlobal) {
            return [
                'id' => $cert->id,
                'credentialId' => $cert->credential_id,
                'studentName' => $cert->student_name,
                'studentEmail' => $cert->user->email ?? null,
                'programTitle' => $cert->program_title,
                'discipline' => $cert->discipline,
                'issuedDate' => $cert->issued_date?->format('M j, Y') ?? 'Recently',
                'totalHours' => $cert->total_hours_completed,
                'skills' => $cert->skills_demonstrated ?? [],
                'instructorName' => $useGlobal ? $certSettings->signatory_name : ($cert->instructor_name ?: $certSettings->signatory_name),
                'instructorTitle' => $useGlobal ? $certSettings->signatory_designation : ($cert->instructor_title ?: $certSettings->signatory_designation),
                'verificationUrl' => $cert->verification_url,
            ];
        });

        // Eligible enrollments for manual issuance
        $eligibleEnrollments = Enrollment::with(['user', 'internship'])
            ->whereDoesntHave('user.certificates', function ($q) {
                $q->whereColumn('certificates.internship_id', 'enrollments.internship_id');
            })
            ->get()
            ->map(function ($e) {
                return [
                    'userId' => $e->user_id,
                    'internshipId' => $e->internship_id,
                    'studentName' => $e->user->name,
                    'programTitle' => $e->internship->title,
                    'progressPercent' => (float) $e->progress_percent,
                    'status' => $e->status,
                ];
            });

        return Inertia::render('admin/CertificatesLedger', [
            'certificates' => $certificates,
            'eligibleEnrollments' => $eligibleEnrollments,
            'certificateSettings' => $certSettings->toClientArray(),
            'stats' => [
                'totalIssued' => Certificate::count(),
                'studentsCertified' => Certificate::distinct('user_id')->count('user_id'),
                'disciplinesCovered' => Certificate::distinct('discipline')->count('discipline'),
            ],
            'filters' => [
                'search' => $search ?: '',
            ],
        ]);
    }

    /**
     * Update global certificate template settings and optional transparent signature upload.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'issuer_name' => 'required|string|max:120',
            'tagline_text' => 'required|string|max:120',
            'motto_text' => 'required|string|max:160',
            'footer_motto' => 'required|string|max:120',
            'signatory_name' => 'required|string|max:120',
            'signatory_designation' => 'required|string|max:160',
            'verify_display_url' => 'required|string|max:160',
            'use_global_signatory' => 'nullable|boolean',
            'signature_scale' => 'nullable|integer|min:70|max:160',
            'signature_ink' => 'nullable|string|in:navy,original',
            'signature_image' => 'nullable|file|mimes:png,jpg,jpeg,webp|max:3072',
        ]);

        $settings = CertificateSetting::current();

        $updateData = [
            'issuer_name' => trim($validated['issuer_name']),
            'tagline_text' => trim($validated['tagline_text']),
            'motto_text' => trim($validated['motto_text']),
            'footer_motto' => trim($validated['footer_motto']),
            'signatory_name' => trim($validated['signatory_name']),
            'signatory_designation' => trim($validated['signatory_designation']),
            'verify_display_url' => trim($validated['verify_display_url']),
            'signature_scale' => (int) ($validated['signature_scale'] ?? $settings->signature_scale ?? 110),
            'signature_ink' => $validated['signature_ink'] ?? $settings->signature_ink ?? 'navy',
            'use_global_signatory' => $request->has('use_global_signatory')
                ? $request->boolean('use_global_signatory')
                : true,
            'updated_by' => $request->user()?->id,
        ];

        if ($request->hasFile('signature_image')) {
            $file = $request->file('signature_image');

            $blockedExtensions = ['php', 'phtml', 'exe', 'sh', 'bat', 'js', 'html', 'htm', 'py', 'cmd', 'vbs', 'dll', 'svg'];
            $extension = strtolower($file->getClientOriginalExtension());
            if (in_array($extension, $blockedExtensions, true)) {
                abort(422, 'Invalid signature image format. Upload PNG, JPG, or WEBP.');
            }

            $actualMime = null;
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $actualMime = finfo_file($finfo, $file->path()) ?: null;
                finfo_close($finfo);

                if (!in_array($actualMime, ['image/png', 'image/jpeg', 'image/webp'], true)) {
                    abort(422, 'Uploaded signature must be a valid PNG, JPG, or WEBP image.');
                }
            }

            $oldPath = $settings->signature_image_path;
            $newPath = $this->storeProcessedSignature($file->getRealPath(), $actualMime, $extension, $file);
            $updateData['signature_image_path'] = $newPath;

            if ($oldPath && $oldPath !== $newPath && Storage::disk('local')->exists($oldPath)) {
                Storage::disk('local')->delete($oldPath);
            }
        }

        $settings->update($updateData);

        AuditLog::log('certificate_settings.updated', 'certificate_setting', $settings->id, [
            'admin_id' => $request->user()?->id,
            'signatory_name' => $settings->signatory_name,
            'signatory_designation' => $settings->signatory_designation,
            'has_signature' => !empty($settings->signature_image_path),
            'use_global_signatory' => $settings->use_global_signatory,
        ], $request->user()?->id);

        return redirect()->back()->with('success', 'Global certificate design & signature settings saved.');
    }

    /**
     * Remove the currently configured global signature image.
     */
    public function deleteSignature(Request $request): RedirectResponse
    {
        $settings = CertificateSetting::current();

        if ($settings->signature_image_path && Storage::disk('local')->exists($settings->signature_image_path)) {
            Storage::disk('local')->delete($settings->signature_image_path);
        }

        $settings->update([
            'signature_image_path' => null,
            'updated_by' => $request->user()?->id,
        ]);

        return redirect()->back()->with('success', 'Global signature image removed.');
    }

    /**
     * Serve the active global signature image via extensionless route so Nginx/symlink issues cannot block it.
     */
    public function signatureImage(?string $version = null): SymfonyResponse
    {
        $settings = CertificateSetting::current();
        $path = $settings->signature_image_path;

        if (!$path) {
            abort(404);
        }

        $inkMode = $settings->signature_ink ?: 'navy';
        $rendered = SignatureImageService::renderForDisplay($path, $inkMode);
        if (!$rendered || empty($rendered['bytes'])) {
            abort(404);
        }

        return response($rendered['bytes'], 200, [
            'Content-Type' => $rendered['mime'] ?? 'image/png',
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Stream an inline sample PDF using current global design & signature settings for live admin testing.
     */
    public function samplePdf(Request $request): SymfonyResponse
    {
        $settings = clone CertificateSetting::current();
        if ($request->filled('signature_scale')) {
            $settings->signature_scale = max(70, min(160, (int) $request->query('signature_scale')));
        }
        if ($request->filled('signature_ink') && in_array($request->query('signature_ink'), ['navy', 'original'], true)) {
            $settings->signature_ink = (string) $request->query('signature_ink');
        }

        $studentName = trim((string) $request->query('student_name', 'Aarav Sharma')) ?: 'Aarav Sharma';
        $programTitle = trim((string) $request->query('program_title', 'Web Development')) ?: 'Web Development';
        $hours = max(1, (int) $request->query('duration_hours', 120));
        $credentialId = trim((string) $request->query('credential_id', 'IP-2026-7843')) ?: 'IP-2026-7843';

        $sampleCert = new Certificate([
            'id' => 'cert_sample_preview',
            'credential_id' => $credentialId,
            'student_name' => $studentName,
            'program_title' => $programTitle,
            'discipline' => $programTitle,
            'total_hours_completed' => $hours,
            'issued_date' => now(),
            'instructor_name' => $settings->signatory_name,
            'instructor_title' => $settings->signatory_designation,
            'verification_url' => url("/verify/{$credentialId}"),
        ]);

        $pdfContent = CertificatePdfService::generate($sampleCert, $settings);

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="InternProven-Certificate-Sample.pdf"',
            'Content-Length' => strlen($pdfContent),
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Allow administrators to download any issued student certificate PDF directly.
     */
    public function download(string $id): SymfonyResponse
    {
        $cert = Certificate::where('id', $id)
            ->orWhere('credential_id', $id)
            ->firstOrFail();

        $pdfContent = CertificatePdfService::generate($cert);
        $filename = 'InternProven-Certificate-' . ($cert->credential_id ?: $cert->id) . '.pdf';

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($pdfContent),
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Manually issue a certificate for a student enrollment.
     */
    public function issue(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'internship_id' => 'required|exists:internships,id',
        ]);

        $enrollment = Enrollment::firstOrCreate(
            [
                'user_id' => $validated['user_id'],
                'internship_id' => $validated['internship_id'],
            ],
            [
                'status' => 'completed',
                'progress_percent' => 100.0,
                'completed_tasks' => 1,
                'enrolled_at' => now(),
                'completed_at' => now(),
            ]
        );

        $enrollment->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        $certificate = CertificateService::issueForEnrollment($enrollment);

        AuditLog::log('certificate.issued', 'certificate', $certificate->id, [
            'credential_id' => $certificate->credential_id,
            'user_id' => $certificate->user_id,
            'student_name' => $certificate->student_name,
            'internship_id' => $certificate->internship_id,
        ]);

        return redirect()->back()->with('success', "Certificate {$certificate->credential_id} successfully issued to {$certificate->student_name}.");
    }

    /**
     * Revoke an issued certificate.
     */
    public function destroy(string $id): RedirectResponse
    {
        $certificate = Certificate::findOrFail($id);
        $credentialId = $certificate->credential_id;

        AuditLog::log('certificate.revoked', 'certificate', $certificate->id, [
            'credential_id' => $credentialId,
            'user_id' => $certificate->user_id,
            'student_name' => $certificate->student_name,
        ]);

        $certificate->delete();

        return redirect()->back()->with('success', "Certificate {$credentialId} has been revoked.");
    }

    /**
     * Store uploaded signature cleanly, trimming excess empty padding and stripping white backgrounds via GD.
     */
    private function storeProcessedSignature(string|false $realPath, ?string $actualMime, string $fallbackExt, $uploadedFile): string
    {
        if ($realPath) {
            $cleanPngBytes = SignatureImageService::processUploadedToCleanPng($realPath);
            if ($cleanPngBytes) {
                $path = 'certificate-assets/signature-' . time() . '.png';
                Storage::disk('local')->put($path, $cleanPngBytes);
                return $path;
            }
        }

        $ext = match ($actualMime) {
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
            default => in_array($fallbackExt, ['png', 'jpg', 'jpeg', 'webp'], true) ? $fallbackExt : 'png',
        };

        $filename = 'signature-' . time() . '.' . $ext;
        return $uploadedFile->storeAs('certificate-assets', $filename, 'local');
    }
}
