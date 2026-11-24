<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Str;

class CertificateService
{
    /**
     * Generate and issue a certificate for an enrollment.
     */
    public static function issueForEnrollment(Enrollment $enrollment): Certificate
    {
        $user = $enrollment->user;
        $internship = $enrollment->internship;

        // Check if certificate already exists
        $existing = Certificate::where('user_id', $user->id)
            ->where('internship_id', $internship->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        // Generate unique credential ID (e.g. IP-2026-B8F2A1C9)
        $credentialId = 'IP-2026-' . strtoupper(Str::random(8));

        // Generate unique certificate ID
        $certId = 'cert_' . strtolower(Str::random(10));

        // Collect skills from learning outcomes
        $skills = $internship->learning_outcomes ?? [
            'Industry Best Practices',
            'Practical Implementation',
            'Professional Documentation',
        ];

        // Estimated hours
        $hours = 40;
        if (preg_match('/(\d+)/', $internship->estimated_duration, $matches)) {
            $weeks = (int) $matches[1];
            $hours = $weeks * 10;
        }

        $certificate = Certificate::create([
            'id' => $certId,
            'credential_id' => $credentialId,
            'user_id' => $user->id,
            'internship_id' => $internship->id,
            'curriculum_version_id' => $enrollment->curriculum_version_id,
            'program_title' => $internship->title,
            'discipline' => $internship->discipline,
            'student_name' => $user->name,
            'issued_date' => now()->toDateString(),
            'total_hours_completed' => $hours,
            'skills_demonstrated' => array_slice($skills, 0, 4),
            'instructor_name' => $internship->instructor_name ?: 'Academic Board',
            'instructor_title' => $internship->instructor_title ?: 'Program Director',
            'verification_url' => url("/verify/{$credentialId}"),
        ]);

        // Create student celebration notification
        Notification::create([
            'id' => 'notif_' . strtolower(Str::random(10)),
            'user_id' => $user->id,
            'type' => 'certificate_issued',
            'title' => "Certificate Awarded: {$internship->title}",
            'message' => "Congratulations {$user->name}! You have successfully completed all milestones for {$internship->title}. Your verifiable credential {$credentialId} is now active.",
            'is_read' => false,
            'link_path' => '/certificates',
            'action_text' => 'View Certificate',
        ]);

        return $certificate;
    }
}

