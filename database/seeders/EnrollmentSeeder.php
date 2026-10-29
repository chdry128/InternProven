<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::whereIn('email', ['abhay@example.com', 'abhay.sharma@student.tu.edu.np'])->get();

        foreach ($users as $user) {
            // Enrolled in Frontend Development (62.5% complete)
            Enrollment::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'internship_id' => 'int_fe_01',
                ],
                [
                    'status' => 'enrolled',
                    'progress_percent' => 62.5,
                    'completed_tasks' => 5,
                    'enrolled_at' => now()->subWeeks(3),
                ]
            );

            // In-progress in Data Analysis (33.3% complete)
            Enrollment::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'internship_id' => 'int_data_06',
                ],
                [
                    'status' => 'in_progress',
                    'progress_percent' => 33.3,
                    'completed_tasks' => 2,
                    'enrolled_at' => now()->subWeeks(1),
                ]
            );
        }
    }
}

