<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks = [
            // --- Frontend Development Internship (int_fe_01) ---
            [
                'id' => 'task_fe_01',
                'internship_id' => 'int_fe_01',
                'task_number' => 1,
                'title' => 'Task 1 — Semantic HTML Structure & Profile Card',
                'short_description' => 'Build an accessible student profile component utilizing HTML5 semantic tags.',
                'instructions' => 'Create a semantically clean, accessible user profile card using HTML5 elements such as figure, figcaption, header, and section.',
                'background_context' => 'Semantic HTML provides the structural foundation for accessible and performant web interfaces.',
                'estimated_hours' => '~3 hrs',
                'due_in_days' => 0,
                'due_date' => '2026-10-15',
                'submission_type' => 'code',
                'submission_config' => [
                    'type' => 'code',
                    'language' => 'html_css',
                    'starterCode' => "<section class=\"profile-card\">\n  <header>\n    <h2>Student Profile</h2>\n  </header>\n</section>",
                ],
                'deliverables' => [
                    ['id' => 'fe_d1', 'title' => 'HTML5 Source Code', 'description' => 'Semantic card structure', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'fe_r1', 'title' => 'Semantic Hierarchy', 'maxScore' => 50, 'description' => 'Valid HTML elements without div-soup.'],
                    ['id' => 'fe_r2', 'title' => 'Accessibility Labels', 'maxScore' => 50, 'description' => 'Aria attributes and alt text.'],
                ],
            ],
            [
                'id' => 'task_fe_04',
                'internship_id' => 'int_fe_01',
                'task_number' => 4,
                'title' => 'Task 4 — Interactive Navigation & Dropdown States',
                'short_description' => 'Build an interactive responsive navigation menu with keyboard accessibility.',
                'instructions' => 'Develop a desktop header navigation with dropdown states and mobile drawer toggle. Ensure keyboard navigation and escape key handler are fully supported.',
                'background_context' => 'Navigation represents the primary user orientation model in web applications.',
                'estimated_hours' => '~4 hrs',
                'due_in_days' => 0,
                'due_date' => '2026-10-22',
                'submission_type' => 'github_url',
                'submission_config' => [
                    'type' => 'github_url',
                    'repositoryNamePrompt' => 'https://github.com/abhaysharma-tu/pathway-interactive-nav',
                    'branchName' => 'main',
                ],
                'deliverables' => [
                    ['id' => 'fe_d4', 'title' => 'GitHub Repository Link', 'description' => 'Public repository with live preview', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'fe_r4_1', 'title' => 'Keyboard Accessibility', 'maxScore' => 50, 'description' => 'Focus management and ARIA states.'],
                    ['id' => 'fe_r4_2', 'title' => 'Micro-interactions', 'maxScore' => 50, 'description' => 'Smooth dropdown and mobile transitions.'],
                ],
            ],
            [
                'id' => 'task_fe_06',
                'internship_id' => 'int_fe_01',
                'task_number' => 6,
                'title' => 'Task 6 — Build a responsive landing page',
                'short_description' => 'Convert the provided Figma wireframe into a responsive page using HTML & CSS. Include mobile breakpoint at 768px and submit your GitHub repository URL.',
                'instructions' => 'In this assignment, you will convert a professional SaaS landing page design into clean, semantic HTML5 and CSS. Ensure that the navigation collapses cleanly on mobile viewports (<768px), forms include accessible labels and focus styles, and images are lazy loaded.',
                'background_context' => 'Modern web developers must faithfully recreate design specs while optimizing for cross-device responsiveness, accessibility, and clean markup hierarchy.',
                'estimated_hours' => '~6 hrs',
                'due_in_days' => 4,
                'due_date' => '2026-11-02',
                'submission_type' => 'github_url',
                'submission_config' => [
                    'type' => 'github_url',
                    'repositoryNamePrompt' => 'https://github.com/your-username/pathway-landing-page',
                    'branchName' => 'main',
                    'requiredFilesNotice' => 'Ensure index.html, style.css or tailwind config, and README.md are at the repository root.',
                ],
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'GitHub Repository URL', 'description' => 'Public GitHub repo link with commit history', 'required' => true],
                    ['id' => 'd2', 'title' => 'Live Preview Link', 'description' => 'Deployed on GitHub Pages, Vercel, or Netlify', 'required' => true],
                    ['id' => 'd3', 'title' => 'README Documentation', 'description' => 'Brief explanation of architectural choices and breakpoint setup', 'required' => true],
                    ['id' => 'd4', 'title' => 'Lighthouse Audit Score', 'description' => 'Performance & Accessibility score above 90', 'required' => false],
                ],
                'rubric' => [
                    ['id' => 'r1', 'title' => 'Semantic HTML Hierarchy', 'maxScore' => 25, 'description' => 'Correct usage of header, main, nav, section, article, and accessible labels.'],
                    ['id' => 'r2', 'title' => 'Responsive Breakpoint Execution', 'maxScore' => 30, 'description' => 'Flawless behavior on mobile (<768px), tablet, and desktop (1440px).'],
                    ['id' => 'r3', 'title' => 'Code Cleanliness & Conventions', 'maxScore' => 25, 'description' => 'Organized CSS rules, clean variable usage, absence of unnecessary inline styles.'],
                    ['id' => 'r4', 'title' => 'Git Commit Quality', 'maxScore' => 20, 'description' => 'Meaningful commit messages tracking incremental development.'],
                ],
            ],

            // --- Cybersecurity Fundamentals (int_cyber_02) ---
            [
                'id' => 'task_cyber_01',
                'internship_id' => 'int_cyber_02',
                'task_number' => 1,
                'title' => 'Task 1 — Network Reconnaissance & Port Scanning',
                'short_description' => 'Execute authorized port scanning against the sandbox target IP, identify open service versions, and compile a vulnerability triage report.',
                'instructions' => 'Using the provided safe lab environment (target IP: 10.10.14.22), perform service identification and banner grabbing. Document all open ports, detected daemon versions, potential known vulnerabilities (CVEs), and remediation steps.',
                'background_context' => 'Authorized reconnaissance is the initial phase of security assessment. Precision, methodical logging, and strict adherence to rules of engagement are required.',
                'estimated_hours' => '~4 hrs',
                'due_in_days' => 7,
                'due_date' => '2026-11-05',
                'submission_type' => 'cybersecurity_report',
                'submission_config' => [
                    'type' => 'cybersecurity_report',
                    'scopeNotice' => 'Strictly authorized lab network 10.10.14.0/24 only. Never scan unauthorized public endpoints.',
                    'evidenceChecklist' => [
                        'Nmap or service discovery command output log',
                        'Service version identification table',
                        'CVE cross-reference for outdated daemons',
                        'Executive remediation recommendations',
                    ],
                ],
                'deliverables' => [
                    ['id' => 'cd1', 'title' => 'Executive Summary Report (PDF)', 'description' => 'Formal vulnerability triage report formatted as PDF', 'required' => true],
                    ['id' => 'cd2', 'title' => 'Command Log Evidence', 'description' => 'Terminal log or text file showing exact scan commands and flags', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'cr1', 'title' => 'Accuracy of Service Enumeration', 'maxScore' => 35, 'description' => 'Correctly identifying open ports and protocol versions.'],
                    ['id' => 'cr2', 'title' => 'Risk Assessment & CVE Identification', 'maxScore' => 35, 'description' => 'Accurate severity ratings and CVE references.'],
                    ['id' => 'cr3', 'title' => 'Remediation Clarity', 'maxScore' => 30, 'description' => 'Actionable patching and firewall rule instructions.'],
                ],
            ],

            // --- Accounting & Financial Analysis (int_acc_04) ---
            [
                'id' => 'task_acc_01',
                'internship_id' => 'int_acc_04',
                'task_number' => 1,
                'title' => 'Task 1 — General Ledger & Trial Balance Preparation',
                'short_description' => 'Record journal entries and compile balanced trial balance workbook.',
                'instructions' => 'Process the provided 48 transaction logs for Kathmandu Retailers Ltd. Record appropriate debits and credits, maintain ledger accounts, and build an adjusted trial balance.',
                'background_context' => 'Accurate ledger bookkeeping guarantees compliance and integrity across financial reporting periods.',
                'estimated_hours' => '~4 hrs',
                'due_in_days' => 0,
                'due_date' => '2026-10-25',
                'submission_type' => 'spreadsheet',
                'submission_config' => [
                    'type' => 'spreadsheet',
                    'requiredSheets' => ['General Journal', 'General Ledger', 'Trial Balance'],
                ],
                'deliverables' => [
                    ['id' => 'ad1_01', 'title' => 'Trial Balance Workbook (.xlsx)', 'description' => 'Balanced general ledger and trial balance', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'ar1_01', 'title' => 'Ledger Debit/Credit Balance', 'maxScore' => 50, 'description' => 'Debit and credit parity without imbalance errors.'],
                    ['id' => 'ar1_02', 'title' => 'Accounting Standards Adherence', 'maxScore' => 50, 'description' => 'Correct account naming and classification conventions.'],
                ],
            ],
            [
                'id' => 'task_acc_02',
                'internship_id' => 'int_acc_04',
                'task_number' => 2,
                'title' => 'Task 2 — Three-Statement Financial Forecast Model',
                'short_description' => 'Build an integrated 3-year financial model in Excel/Google Sheets connecting Income Statement, Balance Sheet, and Cash Flow Statement.',
                'instructions' => 'Download the provided quarterly historical financial statements for Kathmandu Retailers Ltd. Project revenue growth over the next 3 years under Base, Conservative, and Aggressive scenarios. Dynamically link the statements so that cash on the balance sheet ties out to ending cash on the statement of cash flows.',
                'background_context' => 'Integrated financial statement modeling is the cornerstone of corporate financial planning, valuation, and advisory services.',
                'estimated_hours' => '~5 hrs',
                'due_in_days' => 12,
                'due_date' => '2026-11-10',
                'submission_type' => 'spreadsheet',
                'submission_config' => [
                    'type' => 'spreadsheet',
                    'templateDownloadUrl' => '/downloads/financial-model-template.xlsx',
                    'requiredSheets' => ['Assumptions', 'Income Statement', 'Balance Sheet', 'Cash Flow', 'Ratios & Charts'],
                ],
                'deliverables' => [
                    ['id' => 'ad1', 'title' => 'Completed Financial Model (.xlsx)', 'description' => 'Fully formulated Excel workbook with dynamic linkages', 'required' => true],
                    ['id' => 'ad2', 'title' => 'Scenario Analysis Summary Memo', 'description' => '1-page commentary on liquidity constraints under the conservative scenario', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'ar1', 'title' => 'Three-Statement Dynamic Linkage', 'maxScore' => 40, 'description' => 'Balance sheet balances with zero plug error across all 3 projected years.'],
                    ['id' => 'ar2', 'title' => 'Formulas & Auditing Hygiene', 'maxScore' => 30, 'description' => 'No hardcoded numbers inside formulas; clean color coding conventions.'],
                    ['id' => 'ar3', 'title' => 'Scenario Stress-Testing', 'maxScore' => 30, 'description' => 'Realistic sensitivity and scenario switch implementation.'],
                ],
            ],

            // --- Digital Marketing Internship (int_mkt_05) ---
            [
                'id' => 'task_mkt_02',
                'internship_id' => 'int_mkt_05',
                'task_number' => 2,
                'title' => 'Task 2 — Technical SEO Audit & Keyword Strategy',
                'short_description' => 'Conduct a full on-page and technical SEO audit of the case study e-commerce store and draft an actionable keyword ranking strategy.',
                'instructions' => 'Review the provided client domain. Analyze crawlability, metadata, core web vitals, and internal linking structure. Identify 15 high-intent target keywords for the Nepal market and provide recommended title tag, meta description, and H1/H2 structures.',
                'background_context' => 'Technical SEO provides the organic foundation for web traffic growth by ensuring search engines can discover, index, and rank content effectively.',
                'estimated_hours' => '~4 hrs',
                'due_in_days' => 1,
                'due_date' => '2026-10-29',
                'submission_type' => 'written_answer',
                'submission_config' => [
                    'type' => 'written_answer',
                    'minWords' => 800,
                    'maxWords' => 1500,
                    'guidingQuestions' => [
                        'What are the primary technical crawl roadblocks discovered on the site?',
                        'How does your chosen keyword cluster align with user search intent in Nepal?',
                        'What specific meta optimizations do you recommend for the top 5 product category pages?',
                    ],
                ],
                'deliverables' => [
                    ['id' => 'md1', 'title' => 'SEO Audit Report', 'description' => 'Comprehensive written audit answering all guiding questions', 'required' => true],
                    ['id' => 'md2', 'title' => 'Keyword Mapping Table', 'description' => 'Table mapping 15 keywords to specific URL targets with search volume', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'mr1', 'title' => 'Technical Problem Identification', 'maxScore' => 30, 'description' => 'Thorough diagnosis of indexing and performance issues.'],
                    ['id' => 'mr2', 'title' => 'Keyword Intent Alignment', 'maxScore' => 40, 'description' => 'Relevance and competitiveness of suggested keyword clusters.'],
                    ['id' => 'mr3', 'title' => 'Implementation Feasibility', 'maxScore' => 30, 'description' => 'Clarity and actionability of proposed technical changes.'],
                ],
            ],

            // --- Data Analysis Internship (int_data_06) ---
            [
                'id' => 'task_data_01',
                'internship_id' => 'int_data_06',
                'task_number' => 1,
                'title' => 'Task 1 — Data Cleaning and Exploratory Data Analysis (EDA)',
                'short_description' => 'Write Python code with Pandas to clean an untidy consumer transactions dataset and generate summary distribution plots.',
                'instructions' => 'Load the raw transaction CSV file. Handle missing values, parse date formats, remove outlier anomalies, and compute monthly active user statistics. Write your code in the provided workspace or submit your clean Jupyter Notebook script.',
                'background_context' => 'Data preparation and exploratory analysis typically consume 70% of an applied data scientist time. Clean pipelines are critical for reliable insights.',
                'estimated_hours' => '~5 hrs',
                'due_in_days' => 14,
                'due_date' => '2026-11-12',
                'submission_type' => 'code',
                'submission_config' => [
                    'type' => 'code',
                    'language' => 'python',
                    'starterCode' => "# Pathway AI & Data Science Internship\n# Task 1: Data Cleaning & Exploratory Analysis\n\nimport pandas as pd\nimport numpy as np\n\ndef clean_transactions(raw_df: pd.DataFrame) -> pd.DataFrame:\n    cleaned_df = raw_df.copy()\n    return cleaned_df\n",
                    'testCasesDescription' => 'Script should execute without exceptions and output cleaned shape matching validation spec (14,200 rows x 8 columns).',
                ],
                'deliverables' => [
                    ['id' => 'dd1', 'title' => 'Python Cleaning Script', 'description' => 'Clean Python script or Jupyter Notebook (.ipynb)', 'required' => true],
                    ['id' => 'dd2', 'title' => 'EDA Summary Findings Memo', 'description' => 'Brief written takeaway summarizing seasonal purchasing patterns', 'required' => true],
                ],
                'rubric' => [
                    ['id' => 'dr1', 'title' => 'Handling Missing & Outlier Data', 'maxScore' => 35, 'description' => 'Appropriate imputation and filtering logic.'],
                    ['id' => 'dr2', 'title' => 'Vectorized Pandas Performance', 'maxScore' => 35, 'description' => 'Use of idiomatic Pandas operations avoiding slow iterative loops.'],
                    ['id' => 'dr3', 'title' => 'Insightful EDA Visualizations', 'maxScore' => 30, 'description' => 'Clear charts with informative labels and titles.'],
                ],
            ],
        ];

        foreach ($tasks as $task) {
            Task::updateOrCreate(['id' => $task['id']], $task);
        }
    }
}

