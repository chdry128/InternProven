<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CertificateController extends Controller
{
    /**
     * Display certificates earned by student.
     */
    public function index(Request $request): Response
    {
        $user = $request->user() ?: User::where('role', 'student')->first();

        $certificates = Certificate::with('internship')
            ->where('user_id', $user?->id)
            ->get()
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'credentialId' => $c->credential_id,
                    'programId' => $c->internship_id,
                    'programTitle' => $c->program_title,
                    'discipline' => $c->discipline,
                    'studentName' => $c->student_name,
                    'issuedDate' => $c->issued_date?->format('F d, Y') ?? 'October 24, 2026',
                    'totalHoursCompleted' => $c->total_hours_completed,
                    'skillsDemonstrated' => $c->skills_demonstrated ?? [],
                    'instructorName' => $c->instructor_name,
                    'instructorTitle' => $c->instructor_title,
                    'verificationUrl' => $c->verification_url,
                ];
            });

        return Inertia::render('student/Certificates', [
            'certificate' => $certificates->first(),
            'certificates' => $certificates,
        ]);
    }

    /**
     * Public verification check for credential ID.
     */
    public function verify(Request $request, string $credentialId): Response
    {
        $certificate = Certificate::where('credential_id', $credentialId)->firstOrFail();

        return Inertia::render('student/Certificates', [
            'certificate' => [
                'id' => $certificate->id,
                'credentialId' => $certificate->credential_id,
                'programId' => $certificate->internship_id,
                'programTitle' => $certificate->program_title,
                'discipline' => $certificate->discipline,
                'studentName' => $certificate->student_name,
                'issuedDate' => $certificate->issued_date?->format('F d, Y'),
                'totalHoursCompleted' => $certificate->total_hours_completed,
                'skillsDemonstrated' => $certificate->skills_demonstrated ?? [],
                'instructorName' => $certificate->instructor_name,
                'instructorTitle' => $certificate->instructor_title,
                'verificationUrl' => $certificate->verification_url,
            ],
            'isVerified' => true,
        ]);
    }
}

