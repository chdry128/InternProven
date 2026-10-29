<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'abhay@example.com')->first();
        if (!$user) {
            return;
        }

        $certificates = [
            [
                'id' => 'cert_biz_01',
                'credential_id' => 'PW-2026-BIZ-89421',
                'user_id' => $user->id,
                'internship_id' => 'int_biz_03',
                'program_title' => 'Business Strategy & Entrepreneurship',
                'discipline' => 'Business & Strategy',
                'student_name' => 'Abhay Sharma',
                'issued_date' => '2026-10-24',
                'total_hours_completed' => 24,
                'skills_demonstrated' => [
                    'Business Model Canvas Development',
                    'Market Sizing & TAM/SAM/SOM Calculation',
                    'Startup Unit Economics',
                    'Investor Pitch Deck Preparation',
                ],
                'instructor_name' => 'Aayush Rijal',
                'instructor_title' => 'Venture Partner, Himalayan Seed Fund',
                'verification_url' => 'https://pathway.edu.np/verify/PW-2026-BIZ-89421',
            ],
        ];

        foreach ($certificates as $cert) {
            Certificate::updateOrCreate(['id' => $cert['id']], $cert);
        }
    }
}

