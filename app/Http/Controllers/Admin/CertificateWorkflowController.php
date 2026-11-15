<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\User;
use App\Services\CertificateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CertificateWorkflowController extends Controller
{
    /**
     * Display the certificates ledger in admin console.
     */
    public function index(Request $request): Response
    {
        $search = $request->query('search');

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

        $certificates = $query->get()->map(function ($cert) {
            return [
                'id' => $cert->id,
                'credentialId' => $cert->credential_id,
                'studentName' => $cert->student_name,
                'studentEmail' => $cert->user->email ?? null,
                'programTitle' => $cert->program_title,
                'discipline' => $cert->discipline,
                'issuedDate' => $cert->issued_date?->format('M d, Y') ?? 'Recently',
                'totalHours' => $cert->total_hours_completed,
                'skills' => $cert->skills_demonstrated ?? [],
                'instructorName' => $cert->instructor_name,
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
}

