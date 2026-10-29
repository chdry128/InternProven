<?php

namespace Database\Seeders;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;

class SubmissionSeeder extends Seeder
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

        $submissions = [
            [
                'id' => 'sub_001',
                'user_id' => $user->id,
                'task_id' => 'task_fe_04',
                'internship_id' => 'int_fe_01',
                'status' => 'approved',
                'submission_type' => 'github_url',
                'submission_payload' => [
                    'githubUrl' => 'https://github.com/abhaysharma-tu/pathway-interactive-nav',
                    'notes' => 'Implemented with semantic nav, aria-expanded attributes, and keyboard Escape listener for mobile drawer dismissal.',
                ],
                'submitted_at' => now()->subHours(6),
                'reviewed_at' => now()->subHours(2),
                'reviewer_name' => 'Rohan Shrestha',
                'reviewer_role' => 'Principal UI Architect',
                'general_notes' => 'Excellent work on the keyboard accessibility features! The drawer transitions smoothly and focus trapping works properly on mobile viewports.',
                'revision_required' => false,
                'revision_instructions' => null,
                'rubric_scores' => [
                    ['criterionId' => 'r1', 'criterionTitle' => 'Keyboard Navigation & ARIA', 'score' => 25, 'maxScore' => 25, 'comments' => 'Exemplary focus control.'],
                    ['criterionId' => 'r2', 'criterionTitle' => 'Visual Polish & Micro-interactions', 'score' => 24, 'maxScore' => 25, 'comments' => 'Clean transitions.'],
                    ['criterionId' => 'r3', 'criterionTitle' => 'Clean Modular JavaScript', 'score' => 23, 'maxScore' => 25, 'comments' => 'Well separated event listeners.'],
                    ['criterionId' => 'r4', 'criterionTitle' => 'Git Commit History', 'score' => 25, 'maxScore' => 25, 'comments' => 'Descriptive conventional commits.'],
                ],
            ],
            [
                'id' => 'sub_002',
                'user_id' => $user->id,
                'task_id' => 'task_mkt_02',
                'internship_id' => 'int_mkt_05',
                'status' => 'revision_requested',
                'submission_type' => 'written_answer',
                'submission_payload' => [
                    'writtenContent' => 'The technical SEO audit for Himalayan Handicrafts revealed three main issues: 1. Broken canonical tags on category pages. 2. Heavy uncompressed banner images causing LCP over 4.2 seconds. 3. Missing Open Graph social meta tags...',
                    'notes' => 'Initial draft covering 10 primary keywords and technical crawling bottlenecks.',
                ],
                'submitted_at' => now()->subDays(1),
                'reviewed_at' => now()->subHours(18),
                'reviewer_name' => 'Sunita Maharjan',
                'reviewer_role' => 'Growth Marketing Lead',
                'general_notes' => 'Good start identifying the LCP and canonical issues. However, the keyword cluster lacks search intent classification (informational vs transactional) and search volume estimates for Nepal. Please expand section 2 with intent tags and resubmit.',
                'revision_required' => true,
                'revision_instructions' => "1. Add search volume estimates and difficulty scores for all 15 keywords.\n2. Label each keyword with intent: Informational, Commercial, or Transactional.\n3. Include 2 long-tail Nepali search query variants.",
                'rubric_scores' => [
                    ['criterionId' => 'mr1', 'criterionTitle' => 'Technical Problem Identification', 'score' => 26, 'maxScore' => 30, 'comments' => 'LCP diagnostic is accurate.'],
                    ['criterionId' => 'mr2', 'criterionTitle' => 'Keyword Intent Alignment', 'score' => 20, 'maxScore' => 40, 'comments' => 'Needs search intent classification and volume data.'],
                    ['criterionId' => 'mr3', 'criterionTitle' => 'Implementation Feasibility', 'score' => 22, 'maxScore' => 30, 'comments' => 'Add more specific recommendations for product schema.'],
                ],
            ],
            [
                'id' => 'sub_003',
                'user_id' => $user->id,
                'task_id' => 'task_acc_01',
                'internship_id' => 'int_acc_04',
                'status' => 'under_review',
                'submission_type' => 'spreadsheet',
                'submission_payload' => [
                    'fileName' => 'Kathmandu_Retailers_Trial_Balance_Abhay.xlsx',
                    'fileSize' => '1.4 MB',
                    'notes' => 'All 48 transactions recorded in the journal. Trial balance debits equal credits ($452,000).',
                ],
                'submitted_at' => now()->subDays(2),
                'reviewed_at' => null,
                'reviewer_name' => null,
                'reviewer_role' => null,
                'general_notes' => null,
                'revision_required' => false,
                'revision_instructions' => null,
                'rubric_scores' => null,
            ],
        ];

        foreach ($submissions as $sub) {
            Submission::updateOrCreate(['id' => $sub['id']], $sub);
        }
    }
}

