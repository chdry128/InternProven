<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enrollment;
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

        $certificates = Certificate::with('internship')
            ->where('user_id', $user->id)
            ->get()
            ->map(function ($cert) use ($user) {
                return [
                    'id' => $cert->id,
                    'credentialId' => $cert->credential_id,
                    'studentName' => $cert->student_name ?? $user->name,
                    'programTitle' => $cert->program_title,
                    'discipline' => $cert->discipline,
                    'issuedDate' => $cert->issued_date?->format('M d, Y') ?? 'Recently',
                    'totalHours' => $cert->total_hours_completed,
                    'skills' => $cert->skills_demonstrated ?? [],
                    'instructorName' => $cert->instructor_name,
                    'instructorTitle' => $cert->instructor_title,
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
        ]);
    }

    /**
     * Public verification endpoint for a certificate credential ID (Accessible by anyone).
     */
    public function verify(string $credentialId): Response
    {
        $cert = Certificate::where('credential_id', $credentialId)->first();

        return Inertia::render('student/Certificates', [
            'verificationMode' => true,
            'verifiedCertificate' => $cert ? [
                'isValid' => true,
                'credentialId' => $cert->credential_id,
                'studentName' => $cert->student_name,
                'programTitle' => $cert->program_title,
                'discipline' => $cert->discipline,
                'issuedDate' => $cert->issued_date?->format('M d, Y'),
                'totalHours' => $cert->total_hours_completed,
                'skills' => $cert->skills_demonstrated ?? [],
                'instructorName' => $cert->instructor_name,
                'instructorTitle' => $cert->instructor_title,
            ] : [
                'isValid' => false,
                'credentialId' => $credentialId,
                'message' => 'Credential ID not found in the official Pathway Registry.',
            ],
        ]);
    }
}
