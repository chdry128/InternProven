<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountingCurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds to install the complete 10-assignment Accounting & Financial Analysis Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Locate and update the Accounting Internship record
            $internship = Internship::where('id', 'int_acc_04')
                ->orWhere('slug', 'accounting-financial-analysis')
                ->firstOrFail();

            $internship->update([
                'title' => 'Accounting & Financial Analysis Internship',
                'slug' => 'accounting-financial-analysis',
                'discipline' => 'Finance & Accounts',
                'level' => 'Intermediate',
                'estimated_duration' => '6 weeks',
                'weekly_effort' => '6–8 hours per week',
                'total_tasks' => 10,
                'featured' => true,
                'recommended' => true,
                'instructor_name' => 'Binod Shrestha',
                'instructor_title' => 'Senior Finance Manager & Controller',
                'instructor_organization' => 'Everest Traders & Supplies & Pathway Finance Practice',
                'description' => 'A practical 6-week virtual finance and accounts consulting simulation where you join Everest Traders & Supplies Pvt. Ltd. as a Junior Accounts & Finance Intern. Working directly with financial leadership, you will inspect and categorize commercial source documents, structure a standardized 4-digit Chart of Accounts, record double-entry general journal entries, post to T-account ledgers, balance an unadjusted trial balance, perform a multi-month bank reconciliation against Himalayan Bank statements, compute period-end adjusting entries, formulate formal Multi-Step Income Statements and Balance Sheets, evaluate diagnostic financial ratios, construct cash flow statements and forward forecasts, conduct budget variance investigations, and deliver an executive-grade Financial Reporting Dossier.',
                'learning_outcomes' => [
                    'Examine and classify commercial business source documents (sales invoices, vendor bills, petty cash vouchers, bank slips)',
                    'Structure and implement a standardized 4-digit Chart of Accounts spanning Assets, Liabilities, Equity, Revenue, and Expenses',
                    'Execute double-entry general journal entries with proper debit/credit equality, date formatting, and clear business narrations',
                    'Post journal entries to general ledger T-accounts, track running balances, and construct balanced unadjusted trial balances',
                    'Conduct rigorous bank reconciliations against commercial bank statements, identifying timing differences and unrecorded items',
                    'Prepare period-end adjusting entries for depreciation, prepayments, accruals, and bad debt allowances',
                    'Synthesize multi-step Statements of Profit or Loss and classified Statements of Financial Position',
                    'Compute and diagnose core financial ratios across Liquidity, Profitability, Working Capital Efficiency, and Financial Leverage',
                    'Construct direct/indirect Statements of Cash Flows and author forward-looking 3-month rolling cash budgets',
                    'Analyze budget versus actual operational variances, diagnose commercial root causes, and propose executive interventions',
                ],
                'prerequisites' => [
                    'Basic numeracy and familiarity with spreadsheet software (Microsoft Excel or Google Sheets)',
                    'Fundamental interest in accounting principles, commercial business operations, and financial analysis',
                    'A computer capable of running spreadsheet software, document word processors, and a modern web browser',
                ],
            ]);

            // 2. Define the exact 10 curriculum milestones
            $curriculum = $this->getCurriculumData($internship->id);
            $newCurriculumIds = array_column($curriculum, 'id');

            // Handle legacy Task 1 (task_a1gt2e4b) mapping to task_ac_01
            $firstTaskData = $curriculum[0];
            Task::updateOrCreate(
                ['id' => $firstTaskData['id']],
                $firstTaskData
            );

            // Re-point any submissions referencing the legacy task_a1gt2e4b to task_ac_01
            if (Task::where('id', 'task_a1gt2e4b')->exists()) {
                Submission::where('task_id', 'task_a1gt2e4b')->update(['task_id' => 'task_ac_01']);
                Task::where('id', 'task_a1gt2e4b')->delete();
            }

            // Create or update remaining 9 tasks
            for ($k = 1; $k < count($curriculum); $k++) {
                Task::updateOrCreate(
                    ['id' => $curriculum[$k]['id']],
                    $curriculum[$k]
                );
            }

            // Clean up obsolete tasks (task_ac_11 .. task_ac_24)
            $obsoleteTasks = Task::where('internship_id', $internship->id)
                ->whereNotIn('id', $newCurriculumIds)
                ->get();

            foreach ($obsoleteTasks as $oldTask) {
                // Delete test submissions on obsolete tasks 11..24
                Submission::where('task_id', $oldTask->id)->delete();
                $oldTask->delete();
            }

            // 3. Re-synchronize total_tasks on internship
            $actualCount = Task::where('internship_id', $internship->id)->count();
            $internship->update(['total_tasks' => $actualCount]);

            // 4. Update progress calculations for enrolled students
            $enrollments = Enrollment::where('internship_id', $internship->id)->get();
            foreach ($enrollments as $enrollment) {
                $approvedCount = Submission::where('user_id', $enrollment->user_id)
                    ->where('internship_id', $internship->id)
                    ->where('status', 'approved')
                    ->distinct('task_id')
                    ->count('task_id');

                $enrollment->completed_tasks = $approvedCount;
                $enrollment->progress_percent = min(100.0, round(($approvedCount / max(1, $actualCount)) * 100, 2));
                $enrollment->save();
            }
        });
    }

    /**
     * Complete curriculum data for all 10 assignments for Everest Traders & Supplies Pvt. Ltd.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // ASSIGNMENT 01 — Understand the Business and Financial Documents
            // =========================================================================
            [
                'id' => 'task_ac_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Understand the Business and Financial Documents',
                'short_description' => 'Review the Everest Traders corporate brief, inspect commercial sales invoices, purchase bills, and expense vouchers, and classify financial documents across asset, liability, equity, revenue, and expense categories.',
                'background_context' => "Welcome to Everest Traders & Supplies Pvt. Ltd.! You have joined our accounts and finance department in Putalisadak, Kathmandu as a Junior Accounts & Finance Intern.\n\nSupervisor Guidance from Binod Shrestha (Senior Finance Manager):\n'Welcome to the finance team! Before posting journal entries or opening ledger sheets, an accounts professional must thoroughly understand the business model and its source documents. Study our company brief, sales invoices, supplier bills, and payment vouchers. Your first deliverable is a comprehensive Financial Document Classification Workbook and an executive overview of the company's financial records.'",
                'instructions' => "### Objective
Inspect the supplied financial document packet for Everest Traders & Supplies Pvt. Ltd., understand the retail and distribution business model, classify source documents into fundamental accounting categories, and compile a Financial Document Classification Workbook.

### Supervisor Guidance
*\"Every accounting number originates from a source document. If you cannot trace a transaction back to an authorized invoice, receipt, or voucher, it does not belong in the general ledger. Understand what each document proves and how it impacts the balance sheet.\"* — **Binod Shrestha, Senior Finance Manager**

### Why This Work Matters
Reliable financial accounting depends on verifiable audit trails. Categorizing source documents correctly upfront prevents misclassification between operating expenses, inventory assets, and liabilities.

### Step-by-Step Instructions
1. **Review the Company Brief & Simulation Guide**:
   - Download *Everest_Traders_Company_Brief.pdf* and *Everest_Dataset_README.pdf*.
   - Note the three revenue channels (Office Supplies, IT Accessories, General Products) and Putalisadak commercial operations.
2. **Inspect the Sample Source Document Packets**:
   - Review *Everest_Sales_Invoices.pdf*, *Everest_Purchase_Invoices.pdf*, and *Everest_Expense_Vouchers.pdf*.
   - Identify counterparty names, terms of trade (e.g. Net 30 days credit), VAT applicability (13%), and authorization signatures.
3. **Classify Financial Documents**:
   - Open *Financial_Document_Classification_Workbook.xlsx*.
   - For each supplied document, record the document reference, document type, transaction date, counterparty, primary accounting category (Asset, Liability, Equity, Revenue, Expense), debited account, credited account, and gross amount in NPR.
4. **Author a Company Financial Overview**:
   - Write a 2-3 page document outlining Everest Traders' operational model, document flow, and internal control requirements.

### Deliverables
- Completed Financial Document Classification Workbook (`XLSX`).
- Company Financial Overview & Document Purpose Summary (`PDF` or `DOCX`).

### Acceptance Criteria
- Complete inspection and classification of all supplied sample source documents.
- Correct identification of fundamental accounting categories (Assets, Liabilities, Equity, Revenue, Expenses).
- Identification of credit terms, payment methods, and VAT considerations.
- Professional documentation with clear business reasoning.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Financial Document Classification Workbook in XLSX',
                    'Company Financial Overview & Document Purpose Summary in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Document Categorization & Typology', 'title' => 'Document Categorization & Typology', 'points' => 25, 'maxScore' => 25, 'description' => 'Precision in identifying and classifying sales invoices, vendor bills, petty cash vouchers, and bank transfers.'],
                    ['criterion' => 'Transaction Identification & Impact', 'title' => 'Transaction Identification & Impact', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate analysis of business events and fundamental balance sheet effects across financial elements.'],
                    ['criterion' => 'Commercial Scenario Understanding', 'title' => 'Commercial Scenario Understanding', 'points' => 25, 'maxScore' => 25, 'description' => 'Comprehension of Everest Traders wholesale/retail operations, customer segments, and supplier terms.'],
                    ['criterion' => 'Professional Reporting & Documentation', 'title' => 'Professional Reporting & Documentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Polished tabular layout, clean formatting, and clear business communication.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Financial Documentation',
                    'team' => 'Finance & Accounts',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Everest_Traders_Company_Brief.pdf', 'title' => 'Company Brief & Business Scenario (PDF)', 'size' => '8 KB'],
                        ['filename' => 'Everest_Dataset_README.pdf', 'title' => 'Dataset README & Audit Guide (PDF)', 'size' => '6 KB'],
                        ['filename' => 'Financial_Document_Classification_Workbook.xlsx', 'title' => 'Financial Document Classification Workbook (XLSX)', 'size' => '2 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Corporate Finance Institute: Source Documents in Accounting', 'url' => 'https://corporatefinanceinstitute.com/resources/accounting/source-documents/', 'type' => 'Accounting Guide'],
                        ['title' => 'AccountingCoach: Accounting Basics & Source Document Introduction', 'url' => 'https://www.accountingcoach.com/accounting-basics/explanation', 'type' => 'Course Notes'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 02 — Build the Chart of Accounts
            // =========================================================================
            [
                'id' => 'task_ac_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Build the Chart of Accounts',
                'short_description' => 'Design a standardized 4-digit Chart of Accounts for Everest Traders covering Assets (1000s), Liabilities (2000s), Equity (3000s), Revenue (4000s), Cost of Goods Sold (5000s), and Operating Expenses (6000s).',
                'background_context' => "A haphazard list of accounts makes financial consolidation impossible. Everest Traders requires a standardized, expandable Chart of Accounts structure.\n\nSupervisor Guidance from Binod Shrestha:\n'We need a structured 4-digit Chart of Accounts for Everest Traders & Supplies that accommodates our multi-channel sales, inventory holding, vehicle delivery logistics, and commercial bank loans. Make sure each account is assigned to its proper category, specifies its normal debit or credit balance, and maps to the appropriate financial statement.'",
                'instructions' => "### Objective
Establish a formal 4-digit Chart of Accounts (COA) for Everest Traders & Supplies Pvt. Ltd., define account classifications, determine normal balances, and author an Account Architecture Memo.

### Supervisor Guidance
*\"A Chart of Accounts is the skeleton of an accounting information system. Follow the standard numbering logic: 1000s for Assets, 2000s for Liabilities, 3000s for Equity, 4000s for Revenue, 5000s for COGS, and 6000s for Expenses. Never mix categories.\"* — **Binod Shrestha, Senior Finance Manager**

### Step-by-Step Instructions
1. **Study the Architecture Specifications**:
   - Download *Chart_of_Accounts_Architecture_Template.xlsx* and *Everest_Data_Dictionary.pdf*.
2. **Structure Account Groups**:
   - **1000–1499**: Current Assets (Cash, Bank, Accounts Receivable, Inventory, Prepayments).
   - **1500–1999**: Non-Current Assets (Office Equipment, Delivery Van, Accumulated Depreciation).
   - **2000–2499**: Current Liabilities (Accounts Payable, Accrued Expenses, VAT Payable, Short-Term Loan).
   - **3000–3999**: Owner's Equity (Share Capital, Retained Earnings, Drawings).
   - **4000–4999**: Operating Revenue (Sales Office Supplies, Sales Electronics, Sales Business Products, Discounts).
   - **5000–5999**: Cost of Goods Sold (Purchases Merchandise, Freight-In, Purchase Discounts).
   - **6000–6999**: Operating Expenses (Rent, Salaries, Utilities, Advertising, Stationery, Vehicle Fuel, Depreciation).
3. **Assign Normal Balances & Financial Statements**:
   - Specify whether each account has a normal **Debit** or **Credit** balance.
   - Designate whether the account reports on the **Balance Sheet** or **Income Statement**.
4. **Compile the Architecture Memo**:
   - Author a 2-page document explaining the design principles, internal control logic, and guidelines for adding new accounts.

### Deliverables
- Completed Chart of Accounts Workbook (`XLSX`).
- Account Classification & Architecture Memo (`PDF` or `DOCX`).

### Acceptance Criteria
- Complete 4-digit account numbering adhering to professional standards.
- Accurate assignment of normal balances across all six major account categories.
- Thorough coverage of Everest Traders commercial operations.
- Professional formatting and clear operational guidelines.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Chart of Accounts Architecture Workbook in XLSX',
                    'Account Classification & Architecture Memo in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Account Numbering & Structural Logic', 'title' => 'Account Numbering & Structural Logic', 'points' => 30, 'maxScore' => 30, 'description' => 'Systematic 4-digit code hierarchy, logical sub-account groupings, and expandability.'],
                    ['criterion' => 'Category Classification & Normal Balances', 'title' => 'Category Classification & Normal Balances', 'points' => 30, 'maxScore' => 30, 'description' => 'Accuracy in classifying elements into Assets, Liabilities, Equity, Revenue, COGS, and Expenses with correct normal balances.'],
                    ['criterion' => 'Commercial Operations Coverage', 'title' => 'Commercial Operations Coverage', 'points' => 20, 'maxScore' => 20, 'description' => 'Completeness in covering inventory, freight, bank loan interest, customer receivables, and accrued liabilities.'],
                    ['criterion' => 'Architecture Documentation & Guidelines', 'title' => 'Architecture Documentation & Guidelines', 'points' => 20, 'maxScore' => 20, 'description' => 'Clarity of account definitions, guidance notes, and professional presentation.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Chart of Accounts',
                    'team' => 'Finance & Accounts',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Chart_of_Accounts_Architecture_Template.xlsx', 'title' => 'Chart of Accounts Architecture Template (XLSX)', 'size' => '6 KB'],
                        ['filename' => 'Everest_Data_Dictionary.pdf', 'title' => 'Financial Data Dictionary (PDF)', 'size' => '7 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'AccountingCoach: Chart of Accounts Explanation & Examples', 'url' => 'https://www.accountingcoach.com/chart-of-accounts/explanation', 'type' => 'Accounting Guide'],
                        ['title' => 'Investopedia: Chart of Accounts (COA) Definition and Guide', 'url' => 'https://www.investopedia.com/terms/c/chart-accounts.asp', 'type' => 'Reference Article'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 03 — Record Financial Transactions
            // =========================================================================
            [
                'id' => 'task_ac_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Record Financial Transactions',
                'short_description' => 'Analyze Q1 transaction records, rectify deliberate bookkeeping anomalies, and prepare standard double-entry journal entries for sales, purchases, operating expenses, and credit settlements.',
                'background_context' => "Transaction journalizing is the foundation of the double-entry accounting method. Every debit must have an equal credit.\n\nSupervisor Guidance from Binod Shrestha:\n'You have been provided with our raw Q1 2024 transaction records (113 records) for Everest Traders & Supplies. Notice that our previous junior clerk made several deliberate errors: a duplicate entry on Alpine Media, a missing reference, inconsistent date formatting, and critically—a new Lenovo ThinkPad accounting laptop was debited to Office Stationery expense instead of being capitalized as an equipment asset! Your job is to audit these entries, correct the errors, and prepare a clean General Journal workbook.'",
                'instructions' => "### Objective
Analyze the supplied operational transactions, identify and correct intentional simulation errors, formulate double-entry journal entries, and compile a comprehensive General Journal Workbook.

### Supervisor Guidance
*\"Remember the golden rules of double-entry bookkeeping: Debit what comes in / increases assets and expenses; Credit what goes out / increases liabilities, equity, and revenues. Pay special attention to capital expenditures: an office laptop lasting 4 years is an asset, not a one-time printing expense.\"* — **Binod Shrestha, Senior Finance Manager**

### Step-by-Step Instructions
1. **Download Raw Transactions & Journal Template**:
   - Download *Everest_Financial_Transactions.xlsx* (or `.csv`) and *General_Journal_Recording_Workbook.xlsx*.
2. **Audit & Rectify Intentional Simulation Quirks**:
   - **Duplicate Entry**: Identify duplicate entries `TXN-2024-038` and `TXN-2024-039` for Alpine Media (NPR 18,500) and remove the redundant record.
   - **Missing Reference**: Trace `TXN-2024-064` and assign an audit-validated reference `CSH-00817-B`.
   - **Date Inconsistency**: Normalize `TXN-2024-045` (`15/02/2024`) to standard ISO `2024-02-15`.
   - **Capital Expenditure Misclassification**: Rectify `TXN-2024-082` (Lenovo ThinkPad laptop, NPR 95,000) by debiting `1510 Office Equipment & Computers` rather than `6050 Office Printing & Stationery`.
   - **Invoice Arithmetic Typo**: Note and adjust the NPR 1,000 subtotal error on invoice `INV-2024-010`.
3. **Construct Double-Entry Journal Entries**:
   - Record each transaction with Date, Account Code, Account Title, Source Reference, Debit (NPR), Credit (NPR), and concise explanatory narration.
4. **Author Transaction Narration & Audit Memo**:
   - Summarize the corrections made and explain the accounting justification for each adjustment.

### Deliverables
- Completed General Journal Workbook (`XLSX`).
- Transaction Narration & Audit Rectification Memo (`PDF` or `DOCX`).

### Acceptance Criteria
- Full double-entry balance where Total Debits equal Total Credits across all entries.
- Explicit rectification of all 5 documented simulation anomalies.
- Correct capitalization of the office laptop asset.
- Clear, standardized journal narrations and professional presentation.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'General Journal Recording Workbook in XLSX',
                    'Transaction Narration & Audit Rectification Memo in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Double-Entry Accounting Precision', 'title' => 'Double-Entry Accounting Precision', 'points' => 35, 'maxScore' => 35, 'description' => 'Mathematical debit/credit equality, accurate account codes, and adherence to double-entry principles.'],
                    ['criterion' => 'Correction of Simulation Anomalies', 'title' => 'Correction of Simulation Anomalies', 'points' => 25, 'maxScore' => 25, 'description' => 'Detection and correction of duplicate records, missing references, date formatting, and subtotal errors.'],
                    ['criterion' => 'Capital vs. Revenue Expenditure Treatment', 'title' => 'Capital vs. Revenue Expenditure Treatment', 'points' => 20, 'maxScore' => 20, 'description' => 'Proper capitalization of the Lenovo ThinkPad laptop to Equipment Asset instead of expense.'],
                    ['criterion' => 'Journal Formatting & Narration Quality', 'title' => 'Journal Formatting & Narration Quality', 'points' => 20, 'maxScore' => 20, 'description' => 'Clean tabular design, clear transaction dates, source document references, and professional narrations.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — General Journal',
                    'team' => 'Finance & Accounts',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'General_Journal_Recording_Workbook.xlsx', 'title' => 'General Journal Recording Workbook (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'Everest_Financial_Transactions.xlsx', 'title' => 'Q1 Financial Transactions Dataset (XLSX)', 'size' => '20 KB'],
                        ['filename' => 'Everest_Dataset_README.pdf', 'title' => 'Dataset README & Audit Guide (PDF)', 'size' => '6 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'AccountingCoach: General Journal Entries & Double-Entry Examples', 'url' => 'https://www.accountingcoach.com/journal-entries/explanation', 'type' => 'Accounting Guide'],
                        ['title' => 'Corporate Finance Institute: Journal Entries Guide & Rules', 'url' => 'https://corporatefinanceinstitute.com/resources/accounting/journal-entries-guide/', 'type' => 'Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 04 — Prepare the General Ledger and Trial Balance
            // =========================================================================
            [
                'id' => 'task_ac_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Prepare the General Ledger and Trial Balance',
                'short_description' => 'Post all journal entries into individual T-account General Ledgers, integrate opening balances, compute period-end balances, and compile a mathematically balanced Unadjusted Trial Balance.',
                'background_context' => "After journalizing, transactions must be accumulated by account in the General Ledger to determine period-end account balances.\n\nSupervisor Guidance from Binod Shrestha:\n'Take your approved journal entries from Task 3 and post them into individual General Ledger accounts for Everest Traders. Make sure to bring forward our opening trial balance as of January 1, 2024. Once all accounts are totaled and balanced, extract the balances into an Unadjusted Trial Balance. Total debits must equal total credits.'",
                'instructions' => "### Objective
Post journal entries to General Ledger T-accounts, combine with opening balances, calculate closing account balances, and construct a balanced Unadjusted Trial Balance.

### Supervisor Guidance
*\"The trial balance is the ultimate mathematical check of the double-entry system. If your trial balance does not balance, do not force the numbers! Trace your postings back to the journal: check for transposed digits, debits entered as credits, or omitted entries.\"* — **Binod Shrestha, Senior Finance Manager**

### Step-by-Step Instructions
1. **Download Opening Balances & Ledger Model**:
   - Download *Everest_Opening_Balances.xlsx* and *General_Ledger_and_Trial_Balance_Model.xlsx*.
2. **Post Opening Balances**:
   - Set up opening balances for Cash (NPR 45,000), Bank (NPR 1,250,000), Accounts Receivable (NPR 385,000), Inventory (NPR 850,000), Equipment, Vehicles, Accounts Payable, Loans, and Share Capital.
3. **Execute Ledger Postings**:
   - Post each journal debit and credit to its respective general ledger account.
   - Maintain date, reference, and running balance columns.
4. **Compute Account Balances**:
   - Total period debits and credits for each account to determine net ending debit or credit balances.
5. **Compile the Unadjusted Trial Balance**:
   - List all accounts with their ending debit or credit balances.
   - Verify that Total Debits equal Total Credits.

### Deliverables
- Completed General Ledger Posting Workbook in `XLSX`.
- Unadjusted Trial Balance Schedule in `XLSX` or `PDF`.

### Acceptance Criteria
- Complete and accurate posting from the General Journal to all ledger accounts.
- Accurate integration of January 1, 2024 opening balances.
- Perfect debit/credit equality on the Unadjusted Trial Balance.
- Clean spreadsheet structure with verified formulas.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'General Ledger Posting Workbook in XLSX',
                    'Unadjusted Trial Balance Schedule in XLSX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Posting Accuracy & Ledger Integration', 'title' => 'Posting Accuracy & Ledger Integration', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in posting journal entries to corresponding ledger accounts with correct opening balances.'],
                    ['criterion' => 'Account Balance Computations', 'title' => 'Account Balance Computations', 'points' => 25, 'maxScore' => 25, 'description' => 'Mathematical accuracy in calculating net ending debit and credit balances for every account.'],
                    ['criterion' => 'Trial Balance Equality & Proof', 'title' => 'Trial Balance Equality & Proof', 'points' => 30, 'maxScore' => 30, 'description' => 'Unadjusted Trial Balance achieves exact debit/credit equality with zero mathematical variance.'],
                    ['criterion' => 'Spreadsheet Modeling & Presentation', 'title' => 'Spreadsheet Modeling & Presentation', 'points' => 15, 'maxScore' => 15, 'description' => 'Professional ledger formatting, formula consistency, and auditability.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2–3 — General Ledger & Trial Balance',
                    'team' => 'Finance & Accounts',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'General_Ledger_and_Trial_Balance_Model.xlsx', 'title' => 'General Ledger and Trial Balance Model (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'Everest_Opening_Balances.xlsx', 'title' => 'Opening Balances as of Jan 1, 2024 (XLSX)', 'size' => '3 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'AccountingCoach: General Ledger & Ledger Accounts', 'url' => 'https://www.accountingcoach.com/general-ledger/explanation', 'type' => 'Accounting Guide'],
                        ['title' => 'AccountingCoach: Trial Balance Explanation & Verification', 'url' => 'https://www.accountingcoach.com/trial-balance/explanation', 'type' => 'Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 05 — Perform Bank Reconciliation
            // =========================================================================
            [
                'id' => 'task_ac_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Perform Bank Reconciliation',
                'short_description' => 'Compare internal cash book records against Himalayan Bank Ltd. quarterly statement, isolate deposits in transit, outstanding cheques, unrecorded interest, and bank debits, and prepare an adjusted reconciliation statement.',
                'background_context' => "Cash is the lifeblood of business operations. Bank statements and company books rarely agree due to timing differences and bank-originated charges.\n\nSupervisor Guidance from Binod Shrestha:\n'Compare our internal cash book for Everest Traders with the Himalayan Bank Q1 bank statement (closing balance NPR 1,074,000). You will discover deposits in transit, unpresented supplier cheques, bank loan interest debits, and unrecorded credit interest. Prepare a formal Bank Reconciliation Statement and specify the required adjusting entries to align our general ledger with reality.'",
                'instructions' => "### Objective
Execute a comprehensive Bank Reconciliation for Himalayan Bank Ltd. Current Account as of March 31, 2024, identify timing and recording discrepancies, calculate the adjusted cash balance, and document findings.

### Supervisor Guidance
*\"A bank reconciliation follows two parallel tracks: Adjust the Bank Balance for items the bank does not know about yet (deposits in transit, outstanding cheques); Adjust the Book Balance for items the company did not know about until the statement arrived (bank fees, loan interest debits, credit interest). Both tracks must arrive at the exact same adjusted number.\"* — **Binod Shrestha, Senior Finance Manager**

### Step-by-Step Instructions
1. **Download Bank Statement & Reconciliation Template**:
   - Download *Everest_Bank_Statement.xlsx* and *Bank_Reconciliation_Statement_Template.xlsx*.
2. **Compare Cash Book Debits vs. Bank Statement Credits**:
   - Identify uncredited deposits (deposits in transit) deposited near month-end but pending clearing.
3. **Compare Cash Book Credits vs. Bank Statement Debits**:
   - Identify outstanding unpresented cheques issued to vendors (e.g. Cheque CHQ-48206 to Surya Logistics).
4. **Isolate Bank-Originated Items**:
   - Note direct loan interest debits and bank folio maintenance charges.
   - Note operating credit interest of NPR 14,850 credited by the bank on March 31.
5. **Construct the Bank Reconciliation Schedule**:
   - Reconcile both sides until Adjusted Cash Book Balance equals Adjusted Bank Balance.
6. **Author Adjusting Entries & Memo**:
   - Formulate the journal entries needed to record interest income and bank charges into the company's books.

### Deliverables
- Bank Reconciliation Statement in `XLSX`.
- Bank Reconciliation Findings & Internal Control Memo in `PDF` or `DOCX`.

### Acceptance Criteria
- Exact equality between Adjusted Cash Book and Adjusted Bank Statement balances.
- Proper categorization of deposits in transit, outstanding cheques, and bank adjustments.
- Formulation of required adjusting entries for unrecorded items.
- Professional memo outlining internal cash control recommendations.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Bank Reconciliation Statement in XLSX',
                    'Bank Reconciliation Findings & Internal Control Memo in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Reconciliation Accuracy & Agreement', 'title' => 'Reconciliation Accuracy & Agreement', 'points' => 35, 'maxScore' => 35, 'description' => 'Adjusted bank balance equals adjusted cash book balance with zero unexplained discrepancy.'],
                    ['criterion' => 'Identification of Reconciling Items', 'title' => 'Identification of Reconciling Items', 'points' => 25, 'maxScore' => 25, 'description' => 'Precision in identifying deposits in transit, unpresented cheques, bank fees, and credit interest.'],
                    ['criterion' => 'Adjusting Entries for Bank Items', 'title' => 'Adjusting Entries for Bank Items', 'points' => 20, 'maxScore' => 20, 'description' => 'Accurate preparation of journal entries needed to bring internal cash records up to date.'],
                    ['criterion' => 'Internal Control Insights & Memo', 'title' => 'Internal Control Insights & Memo', 'points' => 20, 'maxScore' => 20, 'description' => 'Actionable internal control recommendations to manage working capital and prevent overdraft charges.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — Bank Reconciliation',
                    'team' => 'Finance & Accounts',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Bank_Reconciliation_Statement_Template.xlsx', 'title' => 'Bank Reconciliation Statement Template (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'Everest_Bank_Statement.xlsx', 'title' => 'Himalayan Bank Statement Q1 2024 (XLSX)', 'size' => '3 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'AccountingCoach: Bank Reconciliation Statement & Adjustments', 'url' => 'https://www.accountingcoach.com/bank-reconciliation/explanation', 'type' => 'Accounting Guide'],
                        ['title' => 'Corporate Finance Institute: Bank Reconciliation Guide', 'url' => 'https://corporatefinanceinstitute.com/resources/accounting/bank-reconciliation/', 'type' => 'Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 06 — Prepare Adjusting Entries and Financial Statements
            // =========================================================================
            [
                'id' => 'task_ac_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Prepare Adjusting Entries and Financial Statements',
                'short_description' => 'Formulate period-end adjusting entries for depreciation, prepaid rent amortization, accrued utilities, and bad debt allowance, and synthesize a formal Multi-Step Income Statement and Classified Balance Sheet.',
                'background_context' => "Accrual accounting requires revenues and expenses to be matched in the period they occur, regardless of cash timing.\n\nSupervisor Guidance from Binod Shrestha:\n'At the end of Q1, we must record periodic adjustments for Everest Traders & Supplies: amortize 3 months of prepaid rent (NPR 40k/month), recognize straight-line depreciation on computers/equipment (15% p.a.) and delivery vehicles (20% p.a.), accrue March unpaid utilities, and adjust the bad debt allowance. Then, synthesize our primary financial statements: the Multi-Step Income Statement and the Classified Balance Sheet.'",
                'instructions' => "### Objective
Calculate and record Q1 adjusting entries under accrual accounting principles, prepare an Adjusted Trial Balance, and construct a formal Multi-Step Income Statement and Classified Balance Sheet.

### Supervisor Guidance
*\"Financial statements are the ultimate report card of a commercial enterprise. Structure your Income Statement to clearly show Gross Profit, Operating Expenses, and Net Profit. In your Balance Sheet, segregate Current Assets from Non-Current Assets, and Current Liabilities from Long-Term Debt.\"* — **Binod Shrestha, Senior Finance Manager**

### Step-by-Step Instructions
1. **Download Financial Statements Model**:
   - Download *Adjusting_Entries_and_Financial_Statements_Model.xlsx*.
2. **Calculate Period-End Adjusting Entries**:
   - **Depreciation**: Calculate quarterly straight-line depreciation on Office Equipment (15% p.a. on original cost + capitalized laptop) and Delivery Vehicle (20% p.a.).
   - **Prepaid Rent Amortization**: Amortize 3 months of Putalisadak commercial rent (NPR 120,000 total).
   - **Prepaid Insurance**: Amortize 1 quarter of insurance (NPR 7,500).
   - **Accruals**: Record accrued March utility liabilities (NPR 17,200).
3. **Synthesize the Multi-Step Income Statement**:
   - Report Revenue by channel (Office Supplies, IT Accessories, General Products) less discounts.
   - Deduct COGS to arrive at Gross Profit.
   - Deduct Operating Expenses (Administrative, Selling, Depreciation) to arrive at Operating Profit (EBIT).
   - Deduct Net Finance Costs to compute Net Profit Before Tax.
4. **Construct the Classified Balance Sheet**:
   - Balance Sheet equation: **Assets = Liabilities + Owner's Equity**.
   - Show contra-asset accumulated depreciation and bad debt allowance.

### Deliverables
- Adjusting Journal Entries Schedule in `XLSX`.
- Multi-Step Income Statement in `XLSX` or `PDF`.
- Classified Balance Sheet (Statement of Financial Position) in `XLSX` or `PDF`.

### Acceptance Criteria
- Accurate computation of all period-end adjustments under stated assumptions.
- Structured Multi-Step Income Statement showing Gross, Operating, and Net margins.
- Balanced Classified Balance Sheet with complete mathematical verification.
- Professional financial statement formatting.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Adjusting Journal Entries Schedule in XLSX',
                    'Multi-Step Income Statement in XLSX or PDF',
                    'Classified Balance Sheet in XLSX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Adjusting Entry Formulation & Accuracy', 'title' => 'Adjusting Entry Formulation & Accuracy', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in calculating depreciation, rent amortization, insurance, and accruals under accrual principles.'],
                    ['criterion' => 'Income Statement Multi-Step Structuring', 'title' => 'Income Statement Multi-Step Structuring', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear presentation of channel revenues, COGS, Gross Profit, Operating Expenses, and Net Profit.'],
                    ['criterion' => 'Balance Sheet Equality & Classification', 'title' => 'Balance Sheet Equality & Classification', 'points' => 25, 'maxScore' => 25, 'description' => 'Assets equal Liabilities plus Equity; proper classification of current and non-current elements.'],
                    ['criterion' => 'Financial Presentation Polish & Notes', 'title' => 'Financial Presentation Polish & Notes', 'points' => 20, 'maxScore' => 20, 'description' => 'Professional typography, accounting underlines, currency indicators, and supporting notes.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Financial Statements',
                    'team' => 'Finance & Accounts',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Adjusting_Entries_and_Financial_Statements_Model.xlsx', 'title' => 'Adjusting Entries and Financial Statements Model (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'Everest_Data_Dictionary.pdf', 'title' => 'Financial Data Dictionary (PDF)', 'size' => '7 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'AccountingCoach: Adjusting Entries Explanation', 'url' => 'https://www.accountingcoach.com/adjusting-entries/explanation', 'type' => 'Accounting Guide'],
                        ['title' => 'AccountingCoach: Income Statement & Balance Sheet Guide', 'url' => 'https://www.accountingcoach.com/income-statement/explanation', 'type' => 'Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 07 — Analyze Financial Ratios and Business Performance
            // =========================================================================
            [
                'id' => 'task_ac_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Analyze Financial Ratios and Business Performance',
                'short_description' => 'Compute essential financial ratios across Liquidity (Current, Quick), Profitability (Gross Margin %, Net Margin %), Efficiency (DSO, Inventory Turnover), and Leverage (Debt-to-Equity), and interpret findings.',
                'background_context' => "Financial figures alone do not convey business health without comparative ratio analysis.\n\nSupervisor Guidance from Binod Shrestha:\n'Now that we have formal financial statements for Everest Traders, calculate our core financial ratios. Evaluate our Liquidity (Current & Quick ratio), Profitability (Gross & Net margin %), Working Capital Efficiency (Days Sales Outstanding & Inventory Turnover), and Leverage (Debt-to-Equity). Author a performance memo explaining what these numbers mean for our commercial strategy.'",
                'instructions' => "### Objective
Calculate 7 core financial ratios for Everest Traders & Supplies Pvt. Ltd. from the Q1 financial statements, benchmark results against commercial distribution standards, and author a Performance Diagnostic Memo.

### Supervisor Guidance
*\"A ratio without context is just a math formula. Tell me the commercial story: If our DSO is 44.5 days, why are institutional clients like colleges taking 6 weeks to settle invoices? If our Current Ratio is 2.85, are we holding too much idle inventory in our Putalisadak warehouse?\"* — **Binod Shrestha, Senior Finance Manager**

### Step-by-Step Instructions
1. **Download Ratio Analysis Workbook**:
   - Download *Financial_Ratio_and_Performance_Analysis_Workbook.xlsx*.
2. **Calculate Diagnostic Financial Ratios**:
   - **Liquidity**: Current Ratio (`Current Assets / Current Liabilities`), Quick Ratio (`(Cash + Bank + Receivables) / Current Liabilities`).
   - **Profitability**: Gross Profit Margin (`Gross Profit / Revenue`), Net Profit Margin (`Net Profit / Revenue`).
   - **Efficiency**: Inventory Turnover Ratio (`COGS / Avg Inventory`), Days Sales Outstanding (`(Avg AR / Credit Sales) * 90`).
   - **Leverage**: Debt-to-Equity Ratio (`Total Liabilities / Total Equity`).
3. **Benchmark & Interpret Findings**:
   - Compare Q1 performance against industry benchmarks.
4. **Compile the Performance Diagnostic Report**:
   - Author a 3-page report synthesizing strengths, operational vulnerabilities, and working capital recommendations.

### Deliverables
- Financial Ratio Analysis Workbook (`XLSX`) with clear formulas.
- Financial Performance & Diagnostic Report (`PDF` or `DOCX`).

### Acceptance Criteria
- Exact mathematical calculation of all 7 specified financial ratios with explicit formulas.
- Comprehensive interpretation of liquidity, profitability, efficiency, and solvency.
- Realistic commercial recommendations tailored to Everest Traders.
- Executive-ready formatting and clear graphical presentation.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Financial Ratio and Performance Analysis Workbook in XLSX',
                    'Financial Performance & Diagnostic Report in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Ratio Computation Accuracy & Formulas', 'title' => 'Ratio Computation Accuracy & Formulas', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in calculating liquidity, profitability, efficiency, and leverage ratios with dynamic formulas.'],
                    ['criterion' => 'Liquidity & Solvency Evaluation', 'title' => 'Liquidity & Solvency Evaluation', 'points' => 25, 'maxScore' => 25, 'description' => 'Analysis of current buffer, quick liquidity, and bank loan obligations.'],
                    ['criterion' => 'Profitability & Efficiency Synthesis', 'title' => 'Profitability & Efficiency Synthesis', 'points' => 25, 'maxScore' => 25, 'description' => 'Assessment of gross margin health, DSO receivables collection lag, and inventory velocity.'],
                    ['criterion' => 'Commercial Diagnostics & Executive Memo', 'title' => 'Commercial Diagnostics & Executive Memo', 'points' => 20, 'maxScore' => 20, 'description' => 'Actionable insights framed clearly for non-financial executive management.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4–5 — Financial Ratio Analysis',
                    'team' => 'Finance & Accounts',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Financial_Ratio_and_Performance_Analysis_Workbook.xlsx', 'title' => 'Financial Ratio and Performance Analysis Workbook (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'Everest_Traders_Company_Brief.pdf', 'title' => 'Company Brief & Scenario Overview (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Corporate Finance Institute: Financial Ratios Analysis Guide', 'url' => 'https://corporatefinanceinstitute.com/resources/accounting/financial-ratios/', 'type' => 'Accounting Guide'],
                        ['title' => 'Investopedia: Key Financial Ratios for Business Performance', 'url' => 'https://www.investopedia.com/financial-ratios-4689817', 'type' => 'Reference Article'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 08 — Prepare a Cash Flow Statement and Cash Forecast
            // =========================================================================
            [
                'id' => 'task_ac_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Prepare a Cash Flow Statement and Cash Forecast',
                'short_description' => 'Construct a Statement of Cash Flows categorized into Operating, Investing, and Financing activities, and build a forward-looking 3-month rolling cash budget.',
                'background_context' => "Profit is an accounting opinion, but cash is a factual reality. A profitable company can still go bankrupt without cash flow discipline.\n\nSupervisor Guidance from Binod Shrestha:\n'Prepare a formal Statement of Cash Flows for Q1 2024 for Everest Traders & Supplies, segregating cash flows from Operating, Investing, and Financing activities. Then, build a 3-month forward-looking Cash Forecast for Q2 (April, May, June 2024). We need to anticipate whether our collections will cover upcoming supplier payments and staff payroll without triggering bank overdraft fees.'",
                'instructions' => "### Objective
Construct a formal Statement of Cash Flows for Q1 2024, reconcile net income to operating cash flows, and build a forward-looking 3-Month Rolling Cash Forecast with explicit assumptions.

### Supervisor Guidance
*\"Separate operational cash generation from capital outlays and bank borrowings. Look ahead into Q2: colleges will place massive exam paper orders in May, but payment won't arrive until July. How will we bridge that working capital gap?\"* — **Binod Shrestha, Senior Finance Manager**

### Step-by-Step Instructions
1. **Download Cash Flow Model**:
   - Download *Cash_Flow_Statement_and_Forecasting_Model.xlsx*.
2. **Construct Statement of Cash Flows**:
   - **Operating Activities**: Cash receipts from clients less cash payments to suppliers and operating expenses.
   - **Investing Activities**: Capital cash outflows for the Lenovo ThinkPad laptop.
   - **Financing Activities**: Net borrowings/repayments on the Himalayan Bank credit facility.
   - Reconcile Net Cash Change to beginning and ending cash & bank balances.
3. **Build 3-Month Forward Cash Forecast**:
   - Model projected cash inflows (cash sales + credit collections under 45-day lag).
   - Model projected cash disbursements (merchandise purchases, rent, salaries, utilities, loan interest).
   - Calculate projected end-of-month cash balances for April, May, and June 2024.
4. **Document Assumptions & Working Capital Risks**:
   - Identify potential liquidity deficits and specify buffer strategies.

### Deliverables
- Statement of Cash Flows (`XLSX` or `PDF`).
- 3-Month Rolling Cash Forecast Model (`XLSX`) with stated assumptions.

### Acceptance Criteria
- Full mathematical reconciliation of net cash flows to ending bank/cash position.
- Logical segregation of Operating, Investing, and Financing activities.
- Realistic 3-month forward cash forecast with transparent assumptions.
- Identification of potential liquidity vulnerabilities.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Cash Flow Statement and Forecasting Model in XLSX',
                    'Cash Flow Analysis & Forecast Memo in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Cash Flow Classification & Accuracy', 'title' => 'Cash Flow Classification & Accuracy', 'points' => 30, 'maxScore' => 30, 'description' => 'Proper segregation into Operating, Investing, and Financing activities; reconciliation to closing cash.'],
                    ['criterion' => 'Forward Cash Forecasting Logic', 'title' => 'Forward Cash Forecasting Logic', 'points' => 30, 'maxScore' => 30, 'description' => 'Realistic collection cycles, supplier payment schedules, and payroll projections.'],
                    ['criterion' => 'Working Capital & Liquidity Analysis', 'title' => 'Working Capital & Liquidity Analysis', 'points' => 20, 'maxScore' => 20, 'description' => 'Identification of cash pinch points and overdraft utilization buffers.'],
                    ['criterion' => 'Model Formatting & Assumptions', 'title' => 'Model Formatting & Assumptions', 'points' => 20, 'maxScore' => 20, 'description' => 'Dynamic spreadsheet linking, clearly labeled input assumptions, and executive notes.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 5 — Cash Flow & Forecasting',
                    'team' => 'Finance & Accounts',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Cash_Flow_Statement_and_Forecasting_Model.xlsx', 'title' => 'Cash Flow Statement and Forecasting Model (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'Everest_Bank_Statement.xlsx', 'title' => 'Himalayan Bank Statement Q1 2024 (XLSX)', 'size' => '3 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'AccountingCoach: Cash Flow Statement Explanation', 'url' => 'https://www.accountingcoach.com/cash-flow-statement/explanation', 'type' => 'Accounting Guide'],
                        ['title' => 'Corporate Finance Institute: Cash Flow Forecasting & Budgeting', 'url' => 'https://corporatefinanceinstitute.com/resources/financial-modeling/cash-flow-forecast/', 'type' => 'Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 09 — Prepare a Budget and Variance Analysis
            // =========================================================================
            [
                'id' => 'task_ac_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'Prepare a Budget and Variance Analysis',
                'short_description' => 'Compare Q1 actual financial performance against management\'s operational budget, compute absolute and percentage variances, classify variances as Favorable/Unfavorable, and investigate operational root causes.',
                'background_context' => "A budget is management's financial blueprint. Comparing actual performance against budgeted targets reveals operational successes and cost overruns.\n\nSupervisor Guidance from Binod Shrestha:\n'Compare our Q1 actual results for Everest Traders & Supplies against our initial operational budget. Compute dollar and percentage variances for revenue lines, COGS, salaries, rent, vehicle fuel, and marketing. Classify each variance as Favorable (F) or Unfavorable (U). Notice our vehicle fuel expense blew past budget by 30% due to emergency dispatches, while paper sales surged by 6.4%. Author an executive variance analysis report with corrective recommendations.'",
                'instructions' => "### Objective
Execute a comprehensive Budget versus Actual Variance Analysis for Q1 2024, quantify dollar and percentage variances, identify favorable and unfavorable divergences, investigate operational causes, and formulate management recommendations.

### Supervisor Guidance
*\"Variance analysis is about accountability. Don't just say 'fuel was NPR 12,300 over budget'. Investigate why: Was it rising pump prices, extra delivery trips across Lalitpur, or vehicle maintenance neglect? Then advise the board on how to fix it.\"* — **Binod Shrestha, Senior Finance Manager**

### Step-by-Step Instructions
1. **Download Variance Model**:
   - Download *Budget_and_Variance_Analysis_Model.xlsx*.
2. **Compute Variances**:
   - For each revenue and expense line, compute:
     - **Variance Amount (NPR)**: `Actual - Budget` (for Revenues); `Budget - Actual` (for Expenses).
     - **Variance %**: `(Variance Amount / Budgeted Amount) * 100`.
3. **Classify Variance Status**:
   - Tag each line as **Favorable (F)** or **Unfavorable (U)** based on its impact on operating profit.
4. **Investigate Operational Drivers**:
   - Office Supplies sales windfall (+NPR 45,000, Favorable).
   - Electronics Accessories supply lag (-NPR 35,000, Unfavorable).
   - Inward freight cost escalation (-NPR 25,000, Unfavorable).
   - Delivery van fuel & servicing overrun (-NPR 12,300 / -30.8%, Unfavorable).
5. **Author Executive Variance Report**:
   - Author a 3-page report providing managerial recommendations for Q2 budget discipline.

### Deliverables
- Budget versus Actual Variance Model (`XLSX`).
- Management Variance Analysis Report (`PDF` or `DOCX`).

### Acceptance Criteria
- Accurate mathematical computation of variance rupees and percentages across all lines.
- Correct classification of Favorable vs. Unfavorable impacts.
- Evidence-based investigation of commercial root causes.
- Practical, feasible management interventions proposed.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Budget and Variance Analysis Model in XLSX',
                    'Management Variance Analysis Report in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Variance Calculation & Schedule Completeness', 'title' => 'Variance Calculation & Schedule Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in computing rupee and percentage variances across all revenue and cost line items.'],
                    ['criterion' => 'Favorable vs. Unfavorable Classification', 'title' => 'Favorable vs. Unfavorable Classification', 'points' => 20, 'maxScore' => 20, 'description' => 'Accurate assignment of favorable and unfavorable variance flags based on net profit impact.'],
                    ['criterion' => 'Operational Root-Cause Investigation', 'title' => 'Operational Root-Cause Investigation', 'points' => 30, 'maxScore' => 30, 'description' => 'Evidence-based diagnosis of fuel overruns, paper surge demand, and IT accessory shipping delays.'],
                    ['criterion' => 'Managerial Recommendations & Tone', 'title' => 'Managerial Recommendations & Tone', 'points' => 20, 'maxScore' => 20, 'description' => 'Practical, commercial interventions proposed for executive management and Q2 cost controls.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 5–6 — Budget & Variance Analysis',
                    'team' => 'Finance & Accounts',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Budget_and_Variance_Analysis_Model.xlsx', 'title' => 'Budget and Variance Analysis Model (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'Everest_Traders_Company_Brief.pdf', 'title' => 'Company Brief & Scenario Overview (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Corporate Finance Institute: Variance Analysis Guide', 'url' => 'https://corporatefinanceinstitute.com/resources/accounting/variance-analysis/', 'type' => 'Accounting Guide'],
                        ['title' => 'AccountingCoach: Standard Costing and Variance Analysis', 'url' => 'https://www.accountingcoach.com/standard-costing/explanation', 'type' => 'Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 10 — Final Financial Reporting Project
            // =========================================================================
            [
                'id' => 'task_ac_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'Final Financial Reporting Project',
                'short_description' => 'Consolidate the complete Q1 accounting cycle into a professional Financial Reporting Package, featuring executive commentary, full financial statements, ratio diagnostics, variance analysis, and a 12-slide boardroom presentation.',
                'background_context' => "The capstone project consolidates your entire 6-week virtual internship into an audit-ready, boardroom-grade financial reporting package.\n\nSupervisor Guidance from Binod Shrestha:\n'Congratulations on reaching the final milestone! You will now synthesize your entire quarter's work for Everest Traders & Supplies: company overview, Chart of Accounts, journal and ledger proofs, bank reconciliation, adjusting entries, formal financial statements, ratio analysis, cash flow forecasts, and budget variance recommendations. Package this into a master 15-section report, a consolidated workbook, and an executive presentation slide deck for Managing Director Rameshwor Sharma and the Board.'",
                'instructions' => "### Objective
Synthesize the complete accounting cycle for Everest Traders & Supplies Pvt. Ltd. into an executive Financial Reporting Dossier, consolidated master spreadsheet, and boardroom slide deck.

### Supervisor Guidance
*\"This capstone is your signature portfolio project. Any future finance director reviewing your work will see that you can take messy, real-world commercial records and transform them into audited ledgers, formal financial statements, and strategic executive recommendations.\"* — **Binod Shrestha, Senior Finance Manager**

### Step-by-Step Instructions
1. **Download Capstone Dossier & Presentation Templates**:
   - Download *Final_Financial_Reporting_Package_Template.docx* and *Executive_Financial_Presentation_Template.pptx*.
2. **Consolidate Financial Schedules into Master Workbook**:
   - Combine Chart of Accounts, General Journal, General Ledger, Trial Balance, Bank Reconciliation, Financial Statements, Ratios, Cash Flows, and Budget Variances into one cohesive workbook.
3. **Author the Comprehensive 15-Section Financial Report**:
   - 1. Executive Summary
   - 2. Company Background & Operations
   - 3. Financial Source Records Overview
   - 4. Chart of Accounts Architecture
   - 5. Transaction Recording & Double-Entry Methodology
   - 6. General Ledger Posting & Trial Balance
   - 7. Bank Reconciliation Analysis
   - 8. Period-End Adjusting Entries & Assumptions
   - 9. Formal Financial Statements (Income Statement, Balance Sheet)
   - 10. Financial Ratio Diagnostic
   - 11. Statement of Cash Flows & 3-Month Forecast
   - 12. Budget vs. Actual Variance Analysis
   - 13. Key Financial Observations & Operational Risks
   - 14. Actionable Management Recommendations (5 key interventions)
   - 15. Educational Simulation Disclosures & References
4. **Prepare the 12-Slide Boardroom Presentation**:
   - Create a polished slide deck summarizing executive highlights, revenue mix, expense drivers, cash position, and strategic advice.

### Deliverables
- Final Financial Reporting Package in `PDF` or `DOCX` (covering all 15 sections).
- Consolidated Financial Master Workbook in `XLSX`.
- Executive Boardroom Presentation Deck in `PPTX` or `PDF`.

### Acceptance Criteria
- Comprehensive coverage of all 15 mandatory reporting sections.
- Flawless technical accounting consistency across all statements and schedules.
- Strategic, feasible management recommendations.
- Boardroom-grade design, professional formatting, and executive communication.",
                'estimated_hours' => '10-12 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Final Financial Reporting Package in PDF or DOCX',
                    'Consolidated Financial Master Workbook in XLSX',
                    'Executive Boardroom Presentation Deck in PPTX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Comprehensive Reporting & Synthesis', 'title' => 'Comprehensive Reporting & Synthesis', 'points' => 30, 'maxScore' => 30, 'description' => 'Complete coverage of all 15 report sections, seamless synthesis of accounting cycle elements, and narrative flow.'],
                    ['criterion' => 'Technical Rigor & Mathematical Integrity', 'title' => 'Technical Rigor & Mathematical Integrity', 'points' => 25, 'maxScore' => 25, 'description' => 'Error-free financial statements, balanced trial balances, reconciled bank accounts, and mathematical consistency.'],
                    ['criterion' => 'Executive Recommendations & Insight', 'title' => 'Executive Recommendations & Insight', 'points' => 25, 'maxScore' => 25, 'description' => 'Strategic quality, operational feasibility, and commercial relevance of proposed financial interventions.'],
                    ['criterion' => 'Professional Presentation & Slide Deck', 'title' => 'Professional Presentation & Slide Deck', 'points' => 20, 'maxScore' => 20, 'description' => 'Boardroom-grade formatting, polished typography, and effective visual data communication in the executive deck.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 6 — Capstone Financial Reporting',
                    'team' => 'Finance & Accounts',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.xlsx', '.pptx', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Final_Financial_Reporting_Package_Template.docx', 'title' => 'Final Financial Reporting Package Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'Executive_Financial_Presentation_Template.pptx', 'title' => 'Executive Financial Presentation Template (PPTX)', 'size' => '2 KB'],
                        ['filename' => 'Everest_Traders_Company_Brief.pdf', 'title' => 'Company Brief & Scenario Overview (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Corporate Finance Institute: Financial Presentation to Executives', 'url' => 'https://corporatefinanceinstitute.com/resources/financial-modeling/board-presentation/', 'type' => 'Presentation Guide'],
                        ['title' => 'Harvard Business Review: How to Talk Finance to the Board', 'url' => 'https://hbr.org/2015/04/how-to-present-financial-data', 'type' => 'Executive Article'],
                    ],
                ],
            ],
        ];
    }
}
