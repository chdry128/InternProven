<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Primary demo student (Bikram Shah)
        User::updateOrCreate(
            ['email' => 'abhay@example.com'],
            [
                'name' => 'Bikram Shah',
                'password' => Hash::make('secretpassword'),
                'role' => 'student',
                'institution' => 'Tribhuvan University (TU)',
                'degree' => 'Bachelor of Business Administration (BBA)',
                'location' => 'Kathmandu, Nepal',
                'bio' => 'Second-year BBA student with a strong passion for tech, web development, and financial modeling. Actively completing virtual internships to build job-ready practical skills.',
                'skills' => ['HTML5 & CSS3', 'JavaScript', 'Tailwind CSS', 'Financial Accounting', 'Market Research', 'Git & GitHub'],
                'contact_number' => '+977 9841234567',
                'github_username' => 'bikramshah-tu',
                'linkedin_url' => 'https://linkedin.com/in/bikramshah-nepal',
            ]
        );

        // Alias institutional student email
        User::updateOrCreate(
            ['email' => 'abhay.sharma@student.tu.edu.np'],
            [
                'name' => 'Bikram Shah',
                'password' => Hash::make('secretpassword'),
                'role' => 'student',
                'institution' => 'Tribhuvan University (TU)',
                'degree' => 'Bachelor of Business Administration (BBA)',
                'location' => 'Kathmandu, Nepal',
                'bio' => 'Second-year BBA student with a strong passion for tech, web development, and financial modeling. Actively completing virtual internships to build job-ready practical skills.',
                'skills' => ['HTML5 & CSS3', 'JavaScript', 'Tailwind CSS', 'Financial Accounting', 'Market Research', 'Git & GitHub'],
                'contact_number' => '+977 9841234567',
                'github_username' => 'bikramshah-tu',
                'linkedin_url' => 'https://linkedin.com/in/bikramshah-nepal',
            ]
        );

        // 2. Administrator account
        User::updateOrCreate(
            ['email' => 'admin@pathway.edu.np'],
            [
                'name' => 'Admin Pathway',
                'password' => Hash::make('secretpassword'),
                'role' => 'admin',
                'institution' => 'Pathway Internship Administration',
                'degree' => 'Platform Supervisor',
                'location' => 'Kathmandu, Nepal',
                'bio' => 'Pathway platform manager and internship coordinator for Nepal academic partner universities.',
                'skills' => ['Curriculum Management', 'Assessment Review', 'Academic Partnerships'],
            ]
        );
    }
}

