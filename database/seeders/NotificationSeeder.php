<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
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

        $notifications = [
            [
                'id' => 'notif_1',
                'user_id' => $user->id,
                'type' => 'submission_approved',
                'title' => 'Submission approved — Task 4',
                'message' => 'Rohan Shrestha approved your interactive navigation submission with 97/100 score.',
                'is_read' => false,
                'link_path' => 'submission_detail_and_feedback',
                'action_text' => 'View Feedback',
            ],
            [
                'id' => 'notif_2',
                'user_id' => $user->id,
                'type' => 'revision_requested',
                'title' => 'Revision requested — SEO audit',
                'message' => 'Sunita Maharjan requested adjustments on keyword intent classification for Task 2.',
                'is_read' => false,
                'link_path' => 'submission_detail_and_feedback',
                'action_text' => 'Revise Submission',
            ],
            [
                'id' => 'notif_3',
                'user_id' => $user->id,
                'type' => 'certificate_issued',
                'title' => 'Certificate issued — Excel Basics',
                'message' => 'Congratulations! Your certificate of completion for Business Strategy & Modeling is ready.',
                'is_read' => false,
                'link_path' => 'certificates',
                'action_text' => 'View Certificate',
            ],
            [
                'id' => 'notif_4',
                'user_id' => $user->id,
                'type' => 'deadline_reminder',
                'title' => 'Upcoming Deadline — Task 6',
                'message' => 'Landing page build assignment is due in 4 days (Nov 2, 2026).',
                'is_read' => true,
                'link_path' => 'task_workspace',
                'action_text' => 'Go to Workspace',
            ],
        ];

        foreach ($notifications as $notif) {
            Notification::updateOrCreate(['id' => $notif['id']], $notif);
        }
    }
}

