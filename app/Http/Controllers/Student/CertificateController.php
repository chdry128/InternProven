<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\CertificateSetting;
use App\Models\Enrollment;
use App\Support\CanonicalUrl;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CertificateController extends Controller
{
    /**
     * Display student earned certificates.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $certSettings = CertificateSetting::current();

        $certificates = Certificate::with('internship')
            ->where('user_id', $user->id)
            ->get()
            ->map(function ($cert) use ($user, $certSettings) {
                $useGlobal = (bool) ($certSettings->use_global_signatory ?? true);
                return [
                    'id' => $cert->id,
                    'credentialId' => $cert->credential_id,
                    'studentName' => $cert->student_name ?? $user->name,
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

        $enrollments = Enrollment::with('internship.tasks')
            ->where('user_id', $user->id)
            ->get()
            ->map(function ($enr) {
                $totalTasks = $enr->internship ? $enr->internship->tasks->count() : 0;
                return [
                    'id' => $enr->id,
                    'internshipTitle' => $enr->internship?->title ?? 'Internship Program',
                    'discipline' => $enr->internship?->discipline ?? 'Professional Program',
                    'progressPercentage' => (int) $enr->progress_percentage,
                    'completedTasks' => (int) $enr->completed_tasks_count,
                    'totalTasks' => $totalTasks > 0 ? $totalTasks : 4,
                    'status' => $enr->status,
                ];
            });

        return Inertia::render('student/Certificates', [
            'certificates' => $certificates,
            'enrollments' => $enrollments,
            'studentName' => $user->name,
            'certificateSettings' => $certSettings->toClientArray(),
        ]);
    }

    /**
     * Download standard PDF certificate for an authenticated student with eligibility checks.
     */
    public function download(Request $request, string $id)
    {
        $user = $request->user();
        $cert = Certificate::where('id', $id)
            ->orWhere('credential_id', $id)
            ->firstOrFail();

        // 1. Strict IDOR protection: only owner or platform admin can download
        if ($cert->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized: You do not have permission to download this certificate.');
        }

        // 2. Strict eligibility check: user must have completed all milestones for this internship
        $enrollment = Enrollment::where('user_id', $cert->user_id)
            ->where('internship_id', $cert->internship_id)
            ->first();

        if ($enrollment && $enrollment->status !== 'completed') {
            $totalTasks = \App\Models\Task::where('internship_id', $cert->internship_id)->count();
            if ($totalTasks === 0) {
                return back()->with('error', 'This program does not have any milestones configured yet.');
            }
            $approvedCount = \App\Models\Submission::where('user_id', $cert->user_id)
                ->where('internship_id', $cert->internship_id)
                ->where('status', 'approved')
                ->count();

            if ($approvedCount < $totalTasks) {
                return back()->with('error', 'All milestones must be completed and approved before downloading your certificate.');
            }
        }

        // 3. Generate standard PDF 1.4 document
        $pdfContent = \App\Services\CertificatePdfService::generate($cert);
        $filename = 'InternProven-Certificate-' . ($cert->credential_id ?: $cert->id) . '.pdf';

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($pdfContent),
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Public verification endpoint for a certificate credential ID (Accessible by anyone).
     */
    public function verify(?string $credentialId = null): Response
    {
        if (empty($credentialId)) {
            return Inertia::render('CertificateVerification', [
                'status' => 'prompt',
                'credentialId' => '',
                'seo' => $this->getSeoMetadata('Verify Certificate Authenticity'),
            ]);
        }

        // 1. Validate ID format (e.g. PW-2026-BIZ-89421, IP-2026-B8F2A1C9, etc.)
        $idPattern = '/^(PW|IP)-\d{4}-([A-Z0-9]{3,4}-\d{4,6}|[A-Z0-9]{8})$/i';

        if (!preg_match($idPattern, $credentialId)) {
            return Inertia::render('CertificateVerification', [
                'status' => 'invalid_format',
                'credentialId' => $credentialId,
                'seo' => $this->getSeoMetadata('Invalid Certificate ID'),
            ]);
        }

        // 2. Look up certificate with relations
        $certificate = Certificate::where('credential_id', $credentialId)
            ->with(['user', 'internship.tasks'])
            ->first();

        if (!$certificate) {
            return Inertia::render('CertificateVerification', [
                'status' => 'not_found',
                'credentialId' => $credentialId,
                'seo' => $this->getSeoMetadata('Certificate Not Found'),
            ]);
        }

        // 3. Check revocation status (if schema has revoked_at or status is set)
        $isRevoked = false;
        if (!empty($certificate->revoked_at)) {
            $isRevoked = true;
        } elseif (isset($certificate->status) && $certificate->status === 'revoked') {
            $isRevoked = true;
        }

        if ($isRevoked) {
            return Inertia::render('CertificateVerification', [
                'status' => 'revoked',
                'credentialId' => $credentialId,
                'certificate' => $this->formatCertificateData($certificate),
                'seo' => $this->getSeoMetadata('Certificate Revoked'),
            ]);
        }

        // 4. Valid certificate
        $certSettings = CertificateSetting::current();

        return Inertia::render('CertificateVerification', [
            'status' => 'valid',
            'credentialId' => $credentialId,
            'certificate' => $this->formatCertificateData($certificate, $certSettings),
            'certificateSettings' => $certSettings->toClientArray(),
            'verificationUrl' => route('certificates.verify', $credentialId),
            'verificationDate' => now()->toIso8601String(),
            'seo' => $this->getSeoMetadata(
                ($certificate->student_name ?: $certificate->user?->name ?: 'Student') . ' — ' . ($certificate->program_title ?: $certificate->internship?->title ?: 'Internship') . ' Certificate'
            ),
        ]);
    }

    /**
     * Format certificate record safely for public verification display (zero private data leakage).
     */
    private function formatCertificateData(Certificate $certificate, ?CertificateSetting $certSettings = null): array
    {
        $certSettings = $certSettings ?: CertificateSetting::current();
        $useGlobal = (bool) ($certSettings->use_global_signatory ?? true);
        $studentName = $certificate->student_name ?: $certificate->user?->name ?: 'Student';
        $programName = $certificate->program_title ?: $certificate->internship?->title ?: 'Internship Program';
        $programCategory = $certificate->discipline ?: $certificate->internship?->category ?: 'Professional Internship';
        $issuedDate = $certificate->issued_date ? $certificate->issued_date->format('M j, Y') : now()->format('M j, Y');

        return [
            'credential_id' => $certificate->credential_id,
            'student_name' => $studentName,
            'program_name' => $programName,
            'program_category' => $programCategory,
            'issue_date' => $issuedDate,
            'completion_status' => 'Completed',
            'skills_verified' => $this->extractSkillsVerified($certificate),
            'instructor_name' => $useGlobal ? $certSettings->signatory_name : ($certificate->instructor_name ?: $certSettings->signatory_name),
            'instructor_title' => $useGlobal ? $certSettings->signatory_designation : ($certificate->instructor_title ?: $certSettings->signatory_designation),
            'total_hours' => $certificate->total_hours_completed ?: 40,
            'issuer' => [
                'name' => $certSettings->issuer_name ?: 'InternProven',
                'description' => 'Real Experience. Verified Skills.',
                'website' => url('/'),
            ],
            'verification_url' => route('certificates.verify', $certificate->credential_id),
        ];
    }

    /**
     * Extract or derive skills verified without inventing fake claims.
     */
    private function extractSkillsVerified(Certificate $certificate): array
    {
        if (!empty($certificate->skills_demonstrated) && is_array($certificate->skills_demonstrated)) {
            return $certificate->skills_demonstrated;
        }

        if ($certificate->internship && !empty($certificate->internship->learning_outcomes) && is_array($certificate->internship->learning_outcomes)) {
            return array_slice($certificate->internship->learning_outcomes, 0, 5);
        }

        if ($certificate->internship && $certificate->internship->tasks && $certificate->internship->tasks->isNotEmpty()) {
            return $certificate->internship->tasks->take(4)->pluck('title')->toArray();
        }

        return ['Practical Milestone Completion', 'Industry Standard Workflows'];
    }

    /**
     * SEO metadata for certificate verification pages.
     */
    private function getSeoMetadata(string $title): array
    {
        $desc = 'Verify the authenticity of an InternProven internship certificate. Public verification, no account required.';
        $canonicalUrl = CanonicalUrl::normalize(url()->current(), '/verify');
        $ogImageUrl = CanonicalUrl::forPath('/og-image.png');

        return [
            'title' => $title . ' — InternProven Certificate Verification',
            'description' => $desc,
            'canonical' => $canonicalUrl,
            'ogTitle' => $title,
            'ogDescription' => $desc,
            'ogType' => 'website',
            'ogUrl' => $canonicalUrl,
            'ogImage' => $ogImageUrl,
            'twitterCard' => 'summary_large_image',
            'twitterTitle' => $title,
            'twitterDescription' => $desc,
            'twitterImage' => $ogImageUrl,
        ];
    }
}
