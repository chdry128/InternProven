<?php

namespace Database\Seeders;

use App\Models\Internship;
use Illuminate\Database\Seeder;

class InternshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = [
            [
                'id' => 'int_fe_01',
                'slug' => 'frontend-development-internship',
                'title' => 'Frontend Development Internship',
                'discipline' => 'Technology & Development',
                'level' => 'Beginner',
                'total_tasks' => 8,
                'estimated_duration' => '~6 weeks',
                'weekly_effort' => '6-8 hrs/week',
                'featured' => true,
                'recommended' => false,
                'next_task_title' => 'Task 6 — Build a responsive landing page',
                'next_task_id' => 'task_fe_06',
                'description' => 'HTML, CSS, JavaScript and responsive layouts through 8 practical builds. Learn semantic structuring, accessible forms, and modern web deployment.',
                'learning_outcomes' => [
                    'Structure clean web pages with modern HTML semantics',
                    'Design mobile-first responsive interfaces using CSS Grid and Flexbox',
                    'Manage version control and open source contributions using Git and GitHub',
                    'Optimize web performance and ensure WCAG accessibility compliance',
                ],
                'prerequisites' => ['Basic computer literacy', 'Familiarity with web browsers and code editors'],
                'instructor_name' => 'Rohan Shrestha',
                'instructor_title' => 'Principal UI Architect',
                'instructor_organization' => 'Pathway Tech Nepal',
            ],
            [
                'id' => 'int_cyber_02',
                'slug' => 'cybersecurity-fundamentals',
                'title' => 'Cybersecurity Fundamentals Internship',
                'discipline' => 'Cybersecurity',
                'level' => 'Beginner',
                'total_tasks' => 6,
                'estimated_duration' => '~5 weeks',
                'weekly_effort' => '5-7 hrs/week',
                'featured' => false,
                'recommended' => true,
                'next_task_title' => 'Task 1 — Network Reconnaissance & Port Scanning',
                'next_task_id' => 'task_cyber_01',
                'description' => 'Authorized labs covering networking basics, defensive security and reporting. Learn reconnaissance, vulnerability assessment, and threat triage.',
                'learning_outcomes' => [
                    'Understand threat modeling, NIST cybersecurity frameworks, and security policies',
                    'Perform safe port scanning and network service enumeration',
                    'Draft formal vulnerability triage and executive summary reports',
                ],
                'prerequisites' => ['Basic understanding of networking (IP addresses, TCP/UDP)'],
                'instructor_name' => 'Pooja Karki',
                'instructor_title' => 'Lead Security Analyst',
                'instructor_organization' => 'CyberShield Nepal',
            ],
            [
                'id' => 'int_biz_03',
                'slug' => 'business-market-research',
                'title' => 'Business & Market Research Internship',
                'discipline' => 'Business & Strategy',
                'level' => 'Beginner',
                'total_tasks' => 5,
                'estimated_duration' => '~4 weeks',
                'weekly_effort' => '5 hrs/week',
                'featured' => false,
                'recommended' => false,
                'next_task_title' => null,
                'next_task_id' => null,
                'description' => 'Survey design, competitor mapping and a full research report. Master customer discovery interviews, TAM/SAM/SOM market sizing, and industry benchmarking.',
                'learning_outcomes' => [
                    'Construct quantitative and qualitative survey instruments',
                    'Conduct competitive intelligence and positioning matrix analyses',
                    'Compile executive-ready market feasibility and strategic recommendation reports',
                ],
                'prerequisites' => ['Interest in business analysis and critical thinking'],
                'instructor_name' => 'Aayush Rijal',
                'instructor_title' => 'Venture Partner',
                'instructor_organization' => 'Himalayan Seed Fund',
            ],
            [
                'id' => 'int_acc_04',
                'slug' => 'accounting-financial-analysis',
                'title' => 'Accounting and Financial Analysis',
                'discipline' => 'Commerce & Finance',
                'level' => 'Intermediate',
                'total_tasks' => 7,
                'estimated_duration' => '~6 weeks',
                'weekly_effort' => '6-8 hrs/week',
                'featured' => false,
                'recommended' => true,
                'next_task_title' => 'Task 2 — Three-Statement Financial Forecast Model',
                'next_task_id' => 'task_acc_02',
                'description' => 'Bookkeeping, budgeting and spreadsheet modelling with real cases. Build 3-statement integrated financial projections and ratio analysis dashboards.',
                'learning_outcomes' => [
                    'Prepare income statements, balance sheets, and cash flow statements',
                    'Calculate key liquidity, profitability, and solvency ratios',
                    'Develop dynamic financial forecast models in Excel/Google Sheets',
                ],
                'prerequisites' => ['Fundamental knowledge of business accounting principles'],
                'instructor_name' => 'Bikash Adhikari, CA',
                'instructor_title' => 'Senior Financial Consultant',
                'instructor_organization' => 'Kathmandu Financial Partners',
            ],
            [
                'id' => 'int_mkt_05',
                'slug' => 'digital-marketing-internship',
                'title' => 'Digital Marketing Internship',
                'discipline' => 'Marketing & Content',
                'level' => 'Beginner',
                'total_tasks' => 5,
                'estimated_duration' => '~4 weeks',
                'weekly_effort' => '5 hrs/week',
                'featured' => false,
                'recommended' => true,
                'next_task_title' => 'Task 2 — Technical SEO Audit & Keyword Strategy',
                'next_task_id' => 'task_mkt_02',
                'description' => 'SEO audit, content calendar and a 30-day campaign plan. Design multi-channel digital campaigns, audit search presence, and analyze customer conversion funnels.',
                'learning_outcomes' => [
                    'Execute keyword research and competitor benchmarking',
                    'Audit web content for search engine ranking factors',
                    'Design multi-channel content roadmaps with performance KPIs',
                ],
                'prerequisites' => ['Basic writing and communication skills'],
                'instructor_name' => 'Sunita Maharjan',
                'instructor_title' => 'Growth Marketing Lead',
                'instructor_organization' => 'Digital Everest',
            ],
            [
                'id' => 'int_data_06',
                'slug' => 'data-analysis-internship',
                'title' => 'Data Analysis Internship',
                'discipline' => 'AI & Data Science',
                'level' => 'Intermediate',
                'total_tasks' => 6,
                'estimated_duration' => '~5 weeks',
                'weekly_effort' => '8 hrs/week',
                'featured' => false,
                'recommended' => false,
                'next_task_title' => 'Task 1 — Data Cleaning and Exploratory Data Analysis (EDA)',
                'next_task_id' => 'task_data_01',
                'description' => 'Clean datasets, build dashboards and present insights clearly. Master data munging with Python/Pandas, exploratory analysis, and presentation visuals.',
                'learning_outcomes' => [
                    'Manipulate complex tabular datasets with NumPy and Pandas',
                    'Generate publication-quality data visualizations',
                    'Extract actionable business metrics and present analytical conclusions',
                ],
                'prerequisites' => ['Python basics (variables, loops, functions)'],
                'instructor_name' => 'Dr. Manish Thapa',
                'instructor_title' => 'AI Research Scientist',
                'instructor_organization' => 'Nepal AI Institute',
            ],
        ];

        foreach ($programs as $program) {
            Internship::updateOrCreate(['id' => $program['id']], $program);
        }
    }
}

