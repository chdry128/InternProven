<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataAnalysisCurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds to install the complete 24-task Data Analysis Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Locate and update the Data Analysis Internship record
            $internship = Internship::where('id', 'int_data_06')
                ->orWhere('slug', 'data-analysis-internship')
                ->firstOrFail();

            $internship->update([
                'title' => 'Data Analysis Internship',
                'level' => 'Intermediate',
                'estimated_duration' => '8 weeks',
                'weekly_effort' => '8-10 hrs/week',
                'total_tasks' => 24,
                'description' => 'A comprehensive 8-week virtual data analytics consulting simulation where you join DataBridge Analytics as a Junior Data Analyst. Guided by senior analytics supervisors, you will clean raw commercial datasets, formulate business KPIs, query relational databases using SQL, build data transformation pipelines in Python with Pandas and NumPy, perform exploratory data analysis and descriptive statistics, build interactive sales performance dashboards in Power BI and Excel, conduct customer segmentation and cohort analysis, and deliver boardroom-ready data storytelling presentations for client ShopEase Retail.',
                'learning_outcomes' => [
                    'Master professional data cleaning, hygiene, and data validation across Excel, SQL, and Python',
                    'Formulate core retail business metrics including Gross Revenue, Net Margin, Average Order Value (AOV), and Customer Lifetime Value (CLV)',
                    'Write complex multi-table SQL queries utilizing aggregation, GROUP BY, HAVING, and relational JOIN operations',
                    'Manipulate and transform structured tabular datasets with Python, Pandas, and NumPy',
                    'Conduct rigorous Exploratory Data Analysis (EDA) and interpret descriptive statistics to uncover business patterns',
                    'Design interactive, executive-ready KPI dashboards in Power BI Desktop, Looker Studio, or Excel',
                    'Translate analytical discoveries into compelling data narratives and actionable commercial recommendations',
                ],
                'prerequisites' => [
                    'Basic computer literacy and comfort with spreadsheets (Excel or Google Sheets)',
                    'Curiosity about business problem-solving, numbers, and data-driven decision making',
                    'A personal computer capable of running spreadsheet software, Python 3 / Jupyter Notebooks, and a modern web browser',
                ],
                'instructor_name' => 'DataBridge Analytics Practice Board',
                'instructor_title' => 'Lead Data Analytics Director',
                'instructor_organization' => 'DataBridge Analytics & Pathway',
                'next_task_id' => 'task_data_01',
                'next_task_title' => 'DA-01: Welcome to the Analytics Team',
            ]);

            // 2. Define the 24 curriculum milestones
            $curriculum = $this->getCurriculumData($internship->id);

            foreach ($curriculum as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // 3. Re-synchronize total_tasks count on internship
            $actualCount = Task::where('internship_id', $internship->id)->count();
            $internship->update(['total_tasks' => $actualCount]);

            // 4. Re-calculate enrollment progress percentages for enrolled students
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
     * Complete curriculum data for all 24 tasks across 8 weeks for DataBridge Analytics & ShopEase Retail.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // WEEK 1 — Data Analytics Onboarding and Fundamentals
            // =========================================================================
            [
                'id' => 'task_data_01', // Preserved for foreign key and existing submission backward compatibility
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'DA-01: Welcome to the Analytics Team',
                'short_description' => 'Understand junior data analyst responsibilities, explore the ShopEase Retail client engagement, and master analytics workflows and data ethics.',
                'background_context' => "Welcome to DataBridge Analytics! You have officially joined our Retail & Commercial Intelligence Practice as a Junior Data Analyst. DataBridge provides strategic analytics, business intelligence modeling, and data engineering to enterprise clients.\n\nYour direct supervisor, Dr. Aris Thorne (Lead Data Analytics Director), has briefed you on our primary client engagement: ShopEase Retail. ShopEase is a growing mid-sized retail firm operating an e-commerce storefront and three physical retail showrooms. While sales volume has expanded, leadership struggles to identify product margins, customer churn, and inventory bottlenecks due to fragmented data records.\n\nBefore diving into raw datasets, you must understand your professional role, data privacy principles, commercial confidentiality, and the standard data analytics lifecycle (Ask, Prepare, Process, Analyze, Share, Act).",
                'instructions' => "### Objective\nUnderstand the responsibilities of a Junior Data Analyst, review the ShopEase Retail consulting engagement scope, and complete the Data Analytics Onboarding Questionnaire.\n\n### Workplace Context\nIn enterprise analytics, data analysts must bridge technical rigor with commercial acumen. Data integrity, confidentiality of customer personally identifiable information (PII), and reproducible workflows are mandatory. Analysts never manipulate numbers to support preconceived biases; they follow empirical evidence.\n\n### Step-by-Step Instructions\n1. **Review Junior Data Analyst Core Duties**:\n   - Ingesting, inspecting, and standardizing transactional business records\n   - Formulating key performance indicators (KPIs) and data dictionary specifications\n   - Querying relational database tables using SQL to extract analytical subsets\n   - Building reproducible cleaning and transformation pipelines in Python\n   - Creating intuitive visual dashboards and presenting evidence-based recommendations\n2. **Study the ShopEase Retail Project Context**:\n   - Client: ShopEase Retail (12-month commercial transaction history across 5 departments: Electronics, Home & Kitchen, Office Supplies, Apparel, Health & Beauty).\n   - Challenge: Margin compression, high product return rates in select categories, and inconsistent customer repeat purchase patterns.\n   - Goal: Build a clean unified analytics pipeline, identify high-margin customer segments, and present executive growth recommendations.\n3. **Complete the Analytics Onboarding Questionnaire**:\n   - Prompt 1: Detail the 6 phases of the Data Analytics Lifecycle (Ask, Prepare, Process, Analyze, Share, Act) and explain why 'Ask' precedes technical execution.\n   - Prompt 2: What is the ethical importance of data confidentiality and customer anonymization in commercial retail analytics?\n   - Prompt 3: What is the practical difference between descriptive, diagnostic, predictive, and prescriptive analytics?\n   - Prompt 4: Explain why reproducibility (documenting code and data cleaning steps) is essential for enterprise business intelligence.\n4. **Personal Introduction & Professional Goals**:\n   - Write a 150-250 word professional statement detailing your background, analytical interests, and specific 8-week learning goals.\n\n### Deliverables\n- Completed Analytics Onboarding Questionnaire responses\n- Personal Analyst Profile & 8-Week Professional Goals Statement\n\n### Acceptance Criteria\n- All 4 onboarding prompts answered thoroughly with accurate data analytics terminology\n- Clear understanding of the data analytics lifecycle and ethical data stewardship\n- Articulate, professional writing suitable for an enterprise consulting firm",
                'estimated_hours' => '4-5 hours',
                'submission_type' => 'written_answer',
                'deliverables' => [
                    'Completed Analytics Onboarding Questionnaire responses',
                    'Personal Analyst Profile & 8-Week Goals statement',
                ],
                'rubric' => [
                    ['criterion' => 'Analytics Lifecycle & Role Understanding', 'title' => 'Analytics Lifecycle & Role Understanding', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate comprehension of data analyst duties, lifecycle phases, and evidence-based standards.'],
                    ['criterion' => 'Client Engagement Context', 'title' => 'Client Engagement Context', 'points' => 25, 'maxScore' => 25, 'description' => 'Applies analytics principles specifically to ShopEase Retail commercial business model.'],
                    ['criterion' => 'Data Ethics & Confidentiality', 'title' => 'Data Ethics & Confidentiality', 'points' => 20, 'maxScore' => 20, 'description' => 'Demonstrates deep understanding of PII protection, data confidentiality, and objectivity.'],
                    ['criterion' => 'Goal Setting & Professional Readiness', 'title' => 'Goal Setting & Professional Readiness', 'points' => 15, 'maxScore' => 15, 'description' => 'Articulates clear, realistic 8-week learning milestones aligned with business analytics.'],
                    ['criterion' => 'Formatting & Professional Presentation', 'title' => 'Formatting & Professional Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Adheres to formal corporate communication standards with polished formatting.'],
                ],
            ],
            [
                'id' => 'task_da_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'DA-02: Understanding Data and Business Metrics',
                'short_description' => 'Distinguish structured vs unstructured data, classify variables, and formulate core retail business KPIs for ShopEase Retail.',
                'background_context' => "Before analyzing raw transactions, a data analyst must master data typologies and translate commercial goals into mathematical metrics. Dr. Aris Thorne has asked you to audit ShopEase's data architecture, classify attributes into qualitative and quantitative types, and define the core Key Performance Indicators (KPIs) that leadership will track.",
                'instructions' => "### Objective\nCategorize data structures and variable types, define standard retail business metrics, and construct a comprehensive KPI Specification Table for ShopEase Retail.\n\n### Workplace Context\nMisinterpreting variable types (e.g., treating ZIP codes or Customer IDs as numerical averages) leads to flawed calculations. Furthermore, stakeholders often confuse vanity metrics (total page views) with financial health metrics (Net Margin, AOV, Customer Repeat Rate).\n\n### Core Retail Metrics to Formulate\n1. **Gross Revenue**: \$\text{Gross Revenue} = \sum (\text{Quantity} \times \text{Unit Price})\$\n2. **Net Revenue**: \$\text{Net Revenue} = \sum [\text{Quantity} \times \text{Unit Price} \times (1 - \text{Discount Rate})]\$\n3. **Gross Profit**: \$\text{Gross Profit} = \text{Net Revenue} - \text{COGS}\$\n4. **Gross Profit Margin (%)**: \$\text{Gross Margin} = (\text{Gross Profit} / \text{Net Revenue}) \times 100\%\$\n5. **Average Order Value (AOV)**: \$\text{AOV} = \text{Net Revenue} / \text{Total Orders}\$\n6. **Units Per Transaction (UPT)**: \$\text{UPT} = \text{Total Units Sold} / \text{Total Orders}\$\n\n### Step-by-Step Instructions\n1. **Data Classification Worksheet**:\n   - Define Structured vs Semi-Structured vs Unstructured data with retail examples.\n   - Classify 10 retail attributes into Nominal, Ordinal, Interval, and Ratio (e.g., Customer ID, Customer Satisfaction Rating 1-5, Transaction Date, Order Amount, Temperature).\n2. **KPI Identification Matrix**:\n   - Complete a structured table for 8 retail KPIs specifying: Metric Name, Business Definition, Mathematical Formula, Unit of Measurement, Target Direction (Maximize / Minimize), and Stakeholder Owner.\n3. **ShopEase Retail Metric Application**:\n   - Explain how discount rates affect both Net Margin and AOV, and provide a 200-word advisory memo on why high gross revenue can coexist with negative operating cash flow.\n\n### Deliverables\n- Data Fundamentals & Variable Classification Worksheet (`.xlsx` or `.pdf`)\n- Retail KPI Specification & Business Metric Matrix (`.xlsx` or `.pdf`)\n\n### Acceptance Criteria\n- Complete categorization of structured/unstructured types and 10 variable types without errors\n- Exact mathematical formulas provided for all 8 business metrics\n- Clear, professional explanation of retail trade-offs between volume and profitability",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Data Fundamentals & Variable Classification Worksheet (.xlsx or .pdf)',
                    'Retail KPI Specification & Business Metric Matrix (.xlsx or .pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Data Classification Rigor', 'title' => 'Data Classification Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate distinction between structured/unstructured data and correct classification of nominal, ordinal, interval, and ratio variables.'],
                    ['criterion' => 'Mathematical Metric Formulation', 'title' => 'Mathematical Metric Formulation', 'points' => 25, 'maxScore' => 25, 'description' => 'Correct mathematical formulas and operational definitions for all retail business KPIs.'],
                    ['criterion' => 'Business Context & Trade-Off Analysis', 'title' => 'Business Context & Trade-Off Analysis', 'points' => 20, 'maxScore' => 20, 'description' => 'Insightful commercial understanding of margin compression, discounting impacts, and unit economics.'],
                    ['criterion' => 'KPI Matrix Completeness', 'title' => 'KPI Matrix Completeness', 'points' => 15, 'maxScore' => 15, 'description' => 'Thorough documentation of units, target directions, and stakeholder responsibilities for each metric.'],
                    ['criterion' => 'Documentation & Tabular Layout', 'title' => 'Documentation & Tabular Layout', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean, professional spreadsheet design with consistent typography and formulas.'],
                ],
            ],
            [
                'id' => 'task_da_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'DA-03: Set Up the Data Analysis Environment',
                'short_description' => 'Configure Python 3, Jupyter Notebook / VS Code or Google Colab, verify Pandas/NumPy, and establish a version-controlled project repository.',
                'background_context' => "A professional data analyst relies on a disciplined, reproducible computational environment. Dr. Aris Thorne has asked you to configure your local data analysis stack, verify package installations (Python 3, Pandas, NumPy, Matplotlib, Seaborn), establish a standardized project folder structure, initialize a Git repository on GitHub, and execute an environment validation test script.",
                'instructions' => "### Objective\nSet up a standardized data analytics environment, configure required Python libraries, establish folder architecture, and execute an environment verification notebook.\n\n### Standard Project Folder Structure\n```\nshopease-data-analysis/\n├── data/\n│   ├── raw/             # Unmodified source datasets\n│   └── processed/       # Cleaned and transformed datasets\n├── notebooks/           # Jupyter exploratory notebooks (.ipynb)\n├── scripts/             # Python reusable scripts (.py)\n├── sql/                 # SQL database scripts (.sql)\n├── reports/             # PDF reports and documentation\n│   └── figures/         # Exported chart graphics\n├── .gitignore           # Git ignore file for temp and large data files\n└── README.md            # Project overview and setup instructions\n```\n\n### Step-by-Step Instructions\n1. **Environment Installation & Verification**:\n   - Install or verify Python 3.9+ (via Anaconda, Miniconda, or standard Python).\n   - Verify installation of core packages: `pandas`, `numpy`, `matplotlib`, `seaborn`, `openpyxl`.\n   - Alternative: Configure Google Colab or VS Code Jupyter extension.\n2. **Environment Verification Notebook**:\n   - Create `notebooks/00_environment_check.ipynb`.\n   - Import all libraries and print their versions:\n     ```python\n     import sys, pandas as pd, numpy as np, matplotlib, seaborn as sns\n     print(f'Python: {sys.version}')\n     print(f'Pandas: {pd.__version__}')\n     print(f'NumPy: {np.__version__}')\n     print(f'Matplotlib: {matplotlib.__version__}')\n     print(f'Seaborn: {sns.__version__}')\n     ```\n   - Generate a quick test DataFrame with 5 fictional retail transactions and render a sample summary bar chart.\n3. **GitHub Repository Initialization**:\n   - Initialize a local git repository, create a professional `README.md` and `.gitignore`.\n   - Push repository to GitHub or document local version control history.\n\n### Deliverables\n- Environment Setup Verification Report (`.pdf`) with terminal outputs and test plots\n- Environment Check Jupyter Notebook (`00_environment_check.ipynb` or `.py`)\n- Public GitHub Repository URL or folder structure snapshot\n\n### Acceptance Criteria\n- Verifiable proof of Python 3, Pandas, NumPy, and visualization libraries installed and operational\n- Standardized directory tree adhering to professional data engineering conventions\n- Clean execution of test script with zero import or runtime exceptions",
                'estimated_hours' => '4-5 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Environment Setup Verification Report (.pdf)',
                    'Environment Check Jupyter Notebook (.ipynb or .py)',
                    'GitHub Repository link or project directory tree snapshot',
                ],
                'rubric' => [
                    ['criterion' => 'Environment Configuration & Verification', 'title' => 'Environment Configuration & Verification', 'points' => 30, 'maxScore' => 30, 'description' => 'Successful setup of Python 3, Jupyter/Colab, and verification of Pandas, NumPy, Matplotlib, and Seaborn.'],
                    ['criterion' => 'Project Folder Architecture', 'title' => 'Project Folder Architecture', 'points' => 25, 'maxScore' => 25, 'description' => 'Strict adherence to standard professional directory structure (data/raw, data/processed, notebooks, reports).'],
                    ['criterion' => 'Code Execution & Reproducibility', 'title' => 'Code Execution & Reproducibility', 'points' => 20, 'maxScore' => 20, 'description' => 'Verification script executes smoothly, generating version outputs and sample data visualizations.'],
                    ['criterion' => 'Version Control & Git Setup', 'title' => 'Version Control & Git Setup', 'points' => 15, 'maxScore' => 15, 'description' => 'Proper repository initialization, thoughtful .gitignore configuration, and descriptive README documentation.'],
                    ['criterion' => 'Documentation & Report Presentation', 'title' => 'Documentation & Report Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-organized verification report with clear screenshots and technical annotations.'],
                ],
            ],

            // =========================================================================
            // WEEK 2 — Spreadsheet Analysis and Data Preparation
            // =========================================================================
            [
                'id' => 'task_da_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'DA-04: Explore and Understand the Sales Dataset',
                'short_description' => 'Inspect the raw ShopEase Retail sales dataset in Excel/Sheets, audit column data types, catalog missing values, and construct a data dictionary.',
                'background_context' => "Dr. Aris Thorne has provided the raw transactional export from ShopEase Retail's point-of-sale system: `shopease_raw_sales_2025.csv` (1,250 transactions, 10 columns across calendar year 2025). Before running calculations, your task is to conduct an initial dataset inspection in Excel or Google Sheets, identify anomalies, catalog missing values, and build a formal Data Dictionary.",
                'instructions' => "### Objective\nConduct a structured data exploration of the raw ShopEase sales dataset, audit data schema integrity, and document all fields in an enterprise Data Dictionary.\n\n### ShopEase Raw Dataset Schema (10 Columns, 1,250 Rows)\n- `Transaction_ID`: Unique order string (e.g., `TXN-2025-0001` to `TXN-2025-1250`)\n- `Date`: Transaction date (varying formats: `YYYY-MM-DD`, `MM/DD/YYYY`, text strings)\n- `Customer_ID`: Unique client code (e.g., `CUST-1001` to `CUST-1250`, with occasional nulls)\n- `Product_Category`: Retail department (`Electronics`, `Home & Kitchen`, `Office Supplies`, `Apparel`, `Health & Beauty`, with casing variations)\n- `Product_Name`: Specific merchandise item (e.g., `Wireless Noise-Canceling Headphones`, `Ergonomic Office Chair`)\n- `Quantity`: Units purchased (integers from 1 to 12, with occasional negative numbers or zeros)\n- `Unit_Price`: Base selling price per unit in USD (\$4.50 to \$899.00)\n- `Discount`: Applied promotional discount (0.00 to 0.25, with text percentages like `15%`)\n- `Payment_Method`: `Credit Card`, `PayPal`, `Direct Debit`, `Cash`\n- `Store_Channel`: `Online E-Commerce`, `Chicago Flagship`, `Seattle Store`, `Portland Outlet`\n\n### Step-by-Step Instructions\n1. **Dataset Inspection & Structural Profiling**:\n   - Open the dataset in Excel or Google Sheets.\n   - Count total rows, columns, and memory footprint.\n   - Document data types for each column (Text, Integer, Float, Date).\n2. **Anomaly & Missing Value Cataloging**:\n   - Use `COUNTBLANK`, conditional formatting, or AutoFilter to identify columns with missing values.\n   - Identify inconsistent date formats, mixed text representations (e.g., `electr.`, `ELECTRONICS`), and anomalous negative quantities.\n3. **Data Dictionary Formulation**:\n   - Build a formal Data Dictionary table containing: Column Name, Data Type, Description, Allowable Values/Range, Primary/Foreign Key Status, Nullability, and Quality Notes.\n4. **Executive Dataset Summary Memo**:\n   - Write a 1-page memo summarizing the dataset scale, business scope, discovered data hygiene issues, and risks of analyzing raw data without preparation.\n\n### Deliverables\n- Dataset Exploration & Data Dictionary Workbook (`.xlsx` or Google Sheets export)\n- Raw Dataset Inspection & Quality Audit Memo (`.pdf`)\n\n### Acceptance Criteria\n- Complete Data Dictionary covering all 10 columns with accurate operational descriptions\n- Quantified inventory of missing values, negative anomalies, and format inconsistencies\n- Professional memo outlining data hygiene risks and preparation recommendations",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Dataset Exploration & Data Dictionary Workbook (.xlsx)',
                    'Raw Dataset Inspection & Quality Audit Memo (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Data Dictionary Completeness & Rigor', 'title' => 'Data Dictionary Completeness & Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Exhaustive data dictionary documenting all 10 fields with precise data types, constraints, and descriptions.'],
                    ['criterion' => 'Anomaly & Defect Identification', 'title' => 'Anomaly & Defect Identification', 'points' => 25, 'maxScore' => 25, 'description' => 'Accurate discovery and cataloging of missing values, negative quantities, and date formatting inconsistencies.'],
                    ['criterion' => 'Business Context Interpretation', 'title' => 'Business Context Interpretation', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear explanation of how data defects distort revenue, tax, and inventory reporting.'],
                    ['criterion' => 'Spreadsheet Formatting & Hygiene', 'title' => 'Spreadsheet Formatting & Hygiene', 'points' => 15, 'maxScore' => 15, 'description' => 'Clean tabular presentation, proper column auto-sizing, and frozen headers.'],
                    ['criterion' => 'Professional Audit Memo Quality', 'title' => 'Professional Audit Memo Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-structured executive memo with concise executive summary and risk assessment.'],
                ],
            ],
            [
                'id' => 'task_da_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'DA-05: Organize and Clean Data Using Spreadsheets',
                'short_description' => 'Clean and standardize the ShopEase sales dataset using Excel formulas, remove duplicates, handle missing values, and maintain a transformation log.',
                'background_context' => "Raw transactional exports are rarely ready for analytical modeling. Dr. Aris Thorne has assigned you to clean the `shopease_raw_sales_2025` dataset in Excel or Google Sheets. You must remove duplicates, handle missing records, standardize category labels, convert inconsistent dates into ISO 8601 (`YYYY-MM-DD`), correct negative return quantities, and maintain an audit-proof Data Cleaning Transformation Log.",
                'instructions' => "### Objective\nExecute end-to-end spreadsheet data cleaning on the ShopEase sales dataset, create a standardized cleaned dataset, and document every transformation step in an audit log.\n\n### Step-by-Step Instructions\n1. **Preserve Original Raw Data**:\n   - Duplicate the raw worksheet into `raw_data_backup` and perform all cleaning on a fresh sheet `cleaned_sales_data`.\n2. **De-Duplication**:\n   - Audit `Transaction_ID` for duplicate rows. Identify and remove identical duplicate records, documenting duplicate IDs.\n3. **Handle Missing Values & Anomalies**:\n   - For missing `Customer_ID`: Impute with standardized code `CUST-UNKNOWN-GUEST`.\n   - For negative or zero `Quantity`: Separate into a dedicated `returns_refunds` sheet or flag as `Order_Status = 'Return'`.\n   - For missing `Payment_Method`: Investigate channel defaults or tag as `Unspecified`.\n4. **Standardize Categories & Text Fields**:\n   - Use `TRIM()`, `PROPER()`, or `UPPER()` to eliminate trailing spaces.\n   - Standardize category names using `SWITCH()` or nested `IF()` (e.g., convert `electr.`, `Electronics `, `ELECTRONICS` to `Electronics`).\n5. **Standardize Dates & Numerical Formats**:\n   - Convert all dates to standard `YYYY-MM-DD` using `DATE()`, `DATEVALUE()`, or Text-to-Columns.\n   - Ensure `Unit_Price` is formatted as Currency (`$#,##0.00`) and `Discount` is standardized to decimal (0.00 to 0.25).\n6. **Create Data Cleaning Audit Log**:\n   - Maintain a transformation table: Step #, Field Affected, Issue Identified, Cleaning Action / Formula Applied, Rows Modified, Verification Method.\n\n### Deliverables\n- Cleaned Workbook (`shopease_cleaned_sales.xlsx`) containing raw, cleaned, and returns sheets\n- Data Cleaning Audit & Transformation Log Document (`.pdf` or worksheet tab)\n\n### Acceptance Criteria\n- Zero unaddressed duplicates, leading/trailing spaces, or malformed date strings in cleaned worksheet\n- All category names consolidated into exactly 5 canonical departments\n- Fully traceable transformation log detailing every formula and modification",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Cleaned Sales Workbook (.xlsx)',
                    'Data Cleaning Audit & Transformation Log (.pdf or embedded sheet)',
                ],
                'rubric' => [
                    ['criterion' => 'Cleaning Accuracy & Completeness', 'title' => 'Cleaning Accuracy & Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Flawless resolution of duplicates, trailing spaces, null values, and inconsistent category nomenclature.'],
                    ['criterion' => 'Date & Numerical Standardization', 'title' => 'Date & Numerical Standardization', 'points' => 25, 'maxScore' => 25, 'description' => 'Consistent ISO 8601 date formatting and proper numerical/currency parsing across all 1,250 records.'],
                    ['criterion' => 'Transformation Traceability & Audit Log', 'title' => 'Transformation Traceability & Audit Log', 'points' => 20, 'maxScore' => 20, 'description' => 'Comprehensive cleaning log detailing issue, formula applied, and rows affected for complete reproducibility.'],
                    ['criterion' => 'Data Integrity & Anomaly Separation', 'title' => 'Data Integrity & Anomaly Separation', 'points' => 15, 'maxScore' => 15, 'description' => 'Proper handling and separation of returns/refunds without corrupting base sales records.'],
                    ['criterion' => 'Spreadsheet Structure & Professional Polish', 'title' => 'Spreadsheet Structure & Professional Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Organized workbook with clear tab names, color-coded headers, and frozen panes.'],
                ],
            ],
            [
                'id' => 'task_da_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'DA-06: Perform Basic Business Analysis Using Excel',
                'short_description' => 'Analyze the cleaned ShopEase dataset using Excel formulas (SUMIF, COUNTIF, VLOOKUP/XLOOKUP) and Pivot Tables to calculate revenue, orders, and AOV.',
                'background_context' => "With the sales dataset cleaned and verified, Dr. Aris Thorne has requested a baseline financial and commercial performance analysis. You will use Excel formulas (`SUM`, `AVERAGE`, `COUNTIF`, `SUMIFS`, `XLOOKUP`) and Pivot Tables to calculate top-line business metrics, summarize revenue across product categories and sales channels, and visualize monthly trends.",
                'instructions' => "### Objective\nConstruct an analytical summary model in Excel using formulas and Pivot Tables, evaluate commercial performance across departments, and draft a business analysis report.\n\n### Required Analysis Calculations\n1. **Top-Line Summary Metrics**:\n   - Total Gross Revenue, Total Discount Amount, Total Net Revenue\n   - Total Orders Completed, Total Units Sold\n   - Overall Average Order Value (AOV) and Average Units Per Order (UPT)\n2. **Category Performance Table**:\n   - For each of the 5 categories (`Electronics`, `Home & Kitchen`, `Office Supplies`, `Apparel`, `Health & Beauty`):\n     - Total Orders, Total Units, Net Revenue, % of Total Revenue, Average Selling Price\n   - Formulas required: `SUMIFS()`, `COUNTIFS()`, and percentage share calculations\n3. **Channel Comparison (Pivot Table)**:\n   - Pivot Table cross-tabulating `Store_Channel` vs `Product_Category` by Net Revenue and Order Volume\n   - Identify which channel produces the highest Average Order Value\n4. **Monthly Revenue Trend (Pivot Table & Chart)**:\n   - Group transactions by Month (January to December 2025)\n   - Generate a clean 2D clustered column or line chart displaying monthly revenue trajectory\n5. **Executive Summary Findings**:\n   - Write a 1-page executive summary interpreting the numbers: Which category drives the most revenue? Which channel yields highest AOV? Where are the growth bottlenecks?\n\n### Deliverables\n- Business Analysis Excel Workbook (`shopease_business_analysis.xlsx`) with formulas and Pivot Tables\n- Executive Commercial Performance Findings Report (`.pdf`)\n\n### Acceptance Criteria\n- All summary formulas mathematically verified without `#REF!`, `#VALUE!`, or `#DIV/0!` errors\n- Dynamic Pivot Tables with clear formatting and currency symbols\n- Concise, data-driven narrative explaining key revenue drivers and channel dynamics",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Business Analysis Excel Workbook (.xlsx)',
                    'Executive Commercial Performance Findings Report (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Formula Accuracy & Model Construction', 'title' => 'Formula Accuracy & Model Construction', 'points' => 30, 'maxScore' => 30, 'description' => 'Correct use of SUMIFS, COUNTIFS, AVERAGE, and dynamic formulas with zero calculation errors.'],
                    ['criterion' => 'Pivot Table Design & Cross-Tabulation', 'title' => 'Pivot Table Design & Cross-Tabulation', 'points' => 25, 'maxScore' => 25, 'description' => 'Well-structured Pivot Tables effectively segmenting revenue and order counts across channels and categories.'],
                    ['criterion' => 'Commercial Interpretation & Insights', 'title' => 'Commercial Interpretation & Insights', 'points' => 20, 'maxScore' => 20, 'description' => 'Accurate, insightful commercial interpretation of AOV variations and department revenue concentration.'],
                    ['criterion' => 'Chart Quality & Visual Communication', 'title' => 'Chart Quality & Visual Communication', 'points' => 15, 'maxScore' => 15, 'description' => 'Clear, uncluttered charts with legible axis titles, currency data labels, and clean legends.'],
                    ['criterion' => 'Executive Presentation & Polish', 'title' => 'Executive Presentation & Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Professional report formatting suitable for C-level presentation.'],
                ],
            ],

            // =========================================================================
            // WEEK 3 — SQL and Database Analysis
            // =========================================================================
            [
                'id' => 'task_da_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'DA-07: Understand Relational Databases and SQL',
                'short_description' => 'Deconstruct relational database architecture, design an Entity-Relationship (ER) diagram for ShopEase Retail, and understand primary and foreign keys.',
                'background_context' => "Spreadsheets work well for isolated analyses, but scalable retail operations rely on relational databases (RDBMS) like MySQL or PostgreSQL. Dr. Aris Thorne has asked you to transition ShopEase's flat spreadsheet into a normalized relational schema. You will design a 3NF Entity-Relationship Diagram (ERD) defining tables, primary keys, foreign keys, and cardinalities.",
                'instructions' => "### Objective\nDesign a normalized relational database schema for ShopEase Retail, construct an Entity-Relationship Diagram (ERD), and complete the Relational Architecture Worksheet.\n\n### Target Relational Tables for ShopEase Retail\n1. `customers`:\n   - `customer_id` (VARCHAR PK), `first_name`, `last_name`, `email`, `city`, `state`, `signup_date`, `customer_segment`\n2. `products`:\n   - `product_id` (VARCHAR PK), `product_name`, `category_id` (FK), `unit_cost`, `unit_price`, `stock_quantity`\n3. `categories`:\n   - `category_id` (INT PK), `category_name`, `department_head`, `target_margin`\n4. `orders`:\n   - `order_id` (VARCHAR PK), `order_date`, `customer_id` (FK), `store_channel`, `payment_method`, `order_status`\n5. `order_items`:\n   - `order_item_id` (INT AUTO_INCREMENT PK), `order_id` (FK), `product_id` (FK), `quantity`, `unit_price_charged`, `discount_rate`\n\n### Step-by-Step Instructions\n1. **Relational Theory & Normalization Analysis**:\n   - Explain 1NF, 2NF, and 3NF with specific examples showing why storing customer emails directly in sales transaction rows causes update anomalies.\n2. **Entity-Relationship Diagram (ERD)**:\n   - Create an ER diagram (using draw.io, Lucidchart, or Mermaid) showing entities, attributes, primary keys (`PK`), foreign keys (`FK`), and cardinalities (1:M, M:N).\n3. **SQL Data Definition Language (DDL) Script**:\n   - Draft SQL `CREATE TABLE` statements establishing primary keys, foreign key constraints (`ON DELETE RESTRICT`), and appropriate column data types (`VARCHAR`, `DECIMAL(10,2)`, `INT`, `DATE`).\n4. **Relational Architecture Worksheet**:\n   - Answer 4 technical prompts detailing referential integrity, indexing strategies for analytical queries, and benefits of relational normalization.\n\n### Deliverables\n- Entity-Relationship Diagram (ERD) Diagram (`.pdf` or `.png`)\n- SQL DDL Schema Definition Script (`shopease_schema.sql`)\n- Relational Database Architecture Worksheet (`.pdf`)\n\n### Acceptance Criteria\n- Complete ERD accurately depicting all 5 entities with proper 1-to-many relationship connectors\n- Valid SQL DDL script with functional primary and foreign key constraints\n- Lucid explanation of normalization benefits and referential integrity protection",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Entity-Relationship Diagram (ERD) (.pdf or .png)',
                    'SQL DDL Schema Definition Script (shopease_schema.sql)',
                    'Relational Database Architecture Worksheet (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Relational Schema Design & Normalization', 'title' => 'Relational Schema Design & Normalization', 'points' => 30, 'maxScore' => 30, 'description' => 'Logical 3NF schema eliminating data redundancy while maintaining analytical integrity.'],
                    ['criterion' => 'ERD Diagramming & Cardinality Precision', 'title' => 'ERD Diagramming & Cardinality Precision', 'points' => 25, 'maxScore' => 25, 'description' => 'Accurate ERD depicting primary keys, foreign keys, and 1:M relationships across all 5 tables.'],
                    ['criterion' => 'SQL DDL Syntax & Constraint Accuracy', 'title' => 'SQL DDL Syntax & Constraint Accuracy', 'points' => 20, 'maxScore' => 20, 'description' => 'Syntactically valid CREATE TABLE scripts with appropriate data types and referential constraints.'],
                    ['criterion' => 'Theoretical Database Understanding', 'title' => 'Theoretical Database Understanding', 'points' => 15, 'maxScore' => 15, 'description' => 'Clear grasp of referential integrity, update anomalies, and indexing advantages.'],
                    ['criterion' => 'Documentation Polish & Presentation', 'title' => 'Documentation Polish & Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean visual diagram layout and professional worksheet formatting.'],
                ],
            ],
            [
                'id' => 'task_da_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'DA-08: Retrieve and Filter Business Data Using SQL',
                'short_description' => 'Write SQL SELECT queries using WHERE, ORDER BY, LIMIT, and logical operators (AND, OR, BETWEEN, IN, LIKE) to extract targeted sales data.',
                'background_context' => "ShopEase's relational database is now populated on DataBridge's MySQL server. Dr. Aris Thorne has assigned you a set of commercial retrieval tickets from marketing and inventory teams. You must write clean, optimized SQL queries using `SELECT`, `WHERE`, `ORDER BY`, `LIMIT`, `DISTINCT`, and filtering operators (`BETWEEN`, `IN`, `LIKE`) to answer specific retail questions.",
                'instructions' => "### Objective\nAuthor and test structured SQL retrieval queries against the ShopEase database, document query logic, and compile query execution outputs.\n\n### Assigned Commercial SQL Query Tickets\n1. **Ticket 1 — High-Value Orders**: Retrieve all orders where quantity is greater than or equal to 5 and unit price exceeds \$100, ordered by unit price descending.\n2. **Ticket 2 — Premium Electronics**: Extract all products in the 'Electronics' category with prices between \$150.00 and \$600.00, sorted alphabetically by product name.\n3. **Ticket 3 — Regional Customers**: Find all unique customer cities and states in the Pacific Northwest (`state IN ('WA', 'OR', 'ID')`), removing duplicates with `DISTINCT`.\n4. **Ticket 4 — Summer Promotional Sales**: Retrieve all orders transacted between `2025-06-01` and `2025-08-31` paid via `Credit Card` or `PayPal`, limited to the top 20 earliest orders.\n5. **Ticket 5 — Headphone & Audio Search**: Search for all products with 'Headphone' or 'Wireless' in their description using `LIKE` wildcards (`%Headphone%`).\n6. **Ticket 6 — Discounted Orders**: Identify orders that received a discount rate greater than 0.15 where payment method was `Cash` or `Direct Debit`.\n\n### Step-by-Step Instructions\n1. **Write SQL Query File** (`shopease_retrieval_queries.sql`):\n   - Include header comments, ticket IDs, and formatted SQL statements adhering to SQL style guides (uppercase keywords, lowercase table/column names).\n2. **Execute Queries & Capture Results**:\n   - Execute queries in MySQL Workbench, DBeaver, phpMyAdmin, or SQLite.\n   - Capture screenshots or export tabular query result sets (`.csv`).\n3. **Query Explanation & Business Utility Brief**:\n   - For each query, explain: Query objective, filtering logic, row count returned, and how store managers use this insight.\n\n### Deliverables\n- SQL Retrieval Script (`shopease_retrieval_queries.sql`)\n- Query Execution Results & Verification Document (`.pdf`) with screenshots and record counts\n\n### Acceptance Criteria\n- All 6 SQL queries execute without syntax errors and return accurate record sets\n- Clean SQL formatting adhering to uppercase keyword conventions\n- Clear explanation of business utility for each query output",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'SQL Retrieval Script (shopease_retrieval_queries.sql)',
                    'Query Execution Results & Verification Document (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'SQL Syntax & Filtering Precision', 'title' => 'SQL Syntax & Filtering Precision', 'points' => 30, 'maxScore' => 30, 'description' => 'Flawless execution of WHERE, ORDER BY, LIMIT, DISTINCT, BETWEEN, IN, and LIKE clauses.'],
                    ['criterion' => 'Query Correctness & Result Set Validity', 'title' => 'Query Correctness & Result Set Validity', 'points' => 25, 'maxScore' => 25, 'description' => 'All 6 query tickets return exact, verifiable data subsets matching business criteria.'],
                    ['criterion' => 'SQL Code Formatting & Documentation', 'title' => 'SQL Code Formatting & Documentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Adherence to standard SQL style guides with uppercase keywords, indentation, and comments.'],
                    ['criterion' => 'Business Utility Interpretation', 'title' => 'Business Utility Interpretation', 'points' => 15, 'maxScore' => 15, 'description' => 'Clear explanation of how commercial stakeholders utilize each filtered query result.'],
                    ['criterion' => 'Execution Evidence & Output Presentation', 'title' => 'Execution Evidence & Output Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Organized submission containing query script and clear result set screenshots.'],
                ],
            ],
            [
                'id' => 'task_da_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'DA-09: Perform Business Analysis Using SQL Queries',
                'short_description' => 'Execute aggregate functions (SUM, AVG, COUNT), GROUP BY, HAVING, and relational JOIN operations to compute department revenues and identify top products.',
                'background_context' => "Advanced business intelligence requires connecting disparate tables and aggregating metrics. Dr. Aris Thorne has assigned you to analyze ShopEase's annual performance using multi-table SQL queries. You will utilize `INNER JOIN`, `LEFT JOIN`, `GROUP BY`, `HAVING`, and aggregate functions (`SUM`, `COUNT`, `AVG`, `MIN`, `MAX`) to calculate revenue by product category, determine average customer spend, and identify underperforming inventory.",
                'instructions' => "### Objective\nConstruct complex multi-table SQL analytical queries, join relational tables, perform multi-level aggregations, and interpret commercial findings.\n\n### Analytical SQL Query Requirements\n1. **Query 1 — Revenue & Volume by Category (INNER JOIN + GROUP BY)**:\n   - Join `order_items`, `products`, and `categories`.\n   - Calculate: Total Units Sold, Total Net Revenue (`SUM(quantity * unit_price_charged * (1 - discount_rate))`), and Average Order Item Value per category.\n   - Order results by Net Revenue descending.\n2. **Query 2 — High-Performance Customer Analysis (JOIN + GROUP BY + HAVING)**:\n   - Join `customers`, `orders`, and `order_items`.\n   - Compute total expenditure and order count per customer.\n   - Filter with `HAVING SUM(...) >= 1500.00` to isolate 'VIP' customer accounts.\n3. **Query 3 — Top 10 Bestselling Products (JOIN + Aggregation + LIMIT)**:\n   - Identify top 10 products by total revenue and total units sold.\n   - Compute average discount applied to each bestselling item.\n4. **Query 4 — Inactive Customer Discovery (LEFT JOIN + IS NULL)**:\n   - Perform a `LEFT JOIN` between `customers` and `orders` to identify registered customers who placed zero orders during calendar year 2025.\n5. **Query 5 — Channel Performance Comparison (Multi-Table Aggregation)**:\n   - Calculate total orders, net revenue, and average transaction size across each `store_channel`.\n\n### Step-by-Step Instructions\n1. **Develop SQL Script** (`shopease_advanced_sql_analysis.sql`):\n   - Write each analytical query with explanatory comments, table aliases (`c`, `p`, `o`, `oi`), and explicit join predicates.\n2. **Run Queries & Document Result Tables**:\n   - Execute queries against the database and record execution metrics (rows returned, query runtime).\n3. **Business Performance Insights Memo**:\n   - Draft a 2-page report interpreting the aggregate findings: Which category is the commercial flagship? What percentage of revenue is driven by VIP customers? What is the re-engagement strategy for inactive accounts?\n\n### Deliverables\n- Advanced SQL Analysis Script (`shopease_advanced_sql_analysis.sql`)\n- SQL Analysis Results & Business Insights Report (`.pdf`)\n\n### Acceptance Criteria\n- Flawless SQL joins and group aggregations without Cartesian products or grouping errors\n- Exact calculation of Net Revenue factoring in individual item discount rates\n- Actionable business interpretation translating SQL query results into retail insights",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Advanced SQL Analysis Script (shopease_advanced_sql_analysis.sql)',
                    'SQL Analysis Results & Business Insights Report (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Relational JOIN Implementation', 'title' => 'Relational JOIN Implementation', 'points' => 30, 'maxScore' => 30, 'description' => 'Correct use of INNER JOIN, LEFT JOIN, and multi-table joins without orphaned or duplicate rows.'],
                    ['criterion' => 'Aggregate Functions & GROUP BY Logic', 'title' => 'Aggregate Functions & GROUP BY Logic', 'points' => 25, 'maxScore' => 25, 'description' => 'Mastery of SUM, AVG, COUNT, GROUP BY, and HAVING clauses to compute complex financial metrics.'],
                    ['criterion' => 'Commercial Analysis & Insights', 'title' => 'Commercial Analysis & Insights', 'points' => 20, 'maxScore' => 20, 'description' => 'Insightful interpretation of VIP customer concentration, channel dynamics, and inactive accounts.'],
                    ['criterion' => 'SQL Optimization & Style', 'title' => 'SQL Optimization & Style', 'points' => 15, 'maxScore' => 15, 'description' => 'Use of meaningful table aliases, explicit column projections, clean indentation, and comments.'],
                    ['criterion' => 'Report Quality & Verification Evidence', 'title' => 'Report Quality & Verification Evidence', 'points' => 10, 'maxScore' => 10, 'description' => 'High-quality analytical report featuring structured result tables and professional layout.'],
                ],
            ],

            // =========================================================================
            // WEEK 4 — Python for Data Analysis
            // =========================================================================
            [
                'id' => 'task_da_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'DA-10: Learn Python Fundamentals for Data Analysis',
                'short_description' => 'Master core Python concepts (data types, lists, dictionaries, loops, functions, and file I/O) applied to retail data calculations.',
                'background_context' => "Python is the industry-standard programming language for data analytics, offering unmatched automation and statistical libraries. Dr. Aris Thorne has asked you to demonstrate proficiency in Python programming fundamentals before transitioning to heavy Pandas pipelines. You will write clean, documented Python scripts utilizing core data structures, control flow, functions, and basic CSV reading without external libraries.",
                'instructions' => "### Objective\nDemonstrate mastery of core Python programming fundamentals by authoring clean, modular scripts that parse raw retail data, execute business calculations, and handle files.\n\n### Step-by-Step Instructions\n1. **Data Structures & Collections**:\n   - Create a list of 5 product categories.\n   - Create a dictionary storing product catalog records (`{'sku': 'PROD-101', 'name': 'Wireless Headphones', 'price': 149.99, 'stock': 45}`).\n   - Access, update, and iterate over dictionary keys and values.\n2. **Control Flow & Conditional Logic**:\n   - Write a function `calculate_discounted_price(price, customer_tier)` that applies 10% discount for 'Silver', 20% for 'Gold', and 0% for standard customers using `if-elif-else`.\n   - Write a `for` loop that iterates through a list of transaction values, filtering orders over \$100.\n3. **Modular Function Design**:\n   - Write a reusable function `compute_order_total(items)` that accepts a list of item dictionaries `[{'price': 25.0, 'qty': 2}, {'price': 50.0, 'qty': 1}]` and returns gross total, tax (8%), and net total.\n4. **CSV File Parsing with Standard Library**:\n   - Write a script using Python's built-in `csv` module (without Pandas) to read a 20-row sample of `shopease_raw_sales_2025.csv`.\n   - Calculate the sum of `Quantity` and print the average `Unit_Price`.\n5. **Execution & Documentation**:\n   - Package your code in `python_fundamentals.py` or a Jupyter notebook with docstrings and type hints.\n\n### Deliverables\n- Python Source Code (`python_fundamentals.py` or `.ipynb`)\n- Execution Output & Code Explanation Report (`.pdf`)\n\n### Acceptance Criteria\n- All Python scripts execute with zero syntax errors, indent errors, or unhandled exceptions\n- Correct implementation of lists, dictionaries, conditional branches, loops, and custom functions\n- Clean code formatting adhering to PEP 8 standards with comments and type annotations",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Python Source Code (python_fundamentals.py or .ipynb)',
                    'Execution Output & Code Explanation Report (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Python Syntax & Logic Correctness', 'title' => 'Python Syntax & Logic Correctness', 'points' => 30, 'maxScore' => 30, 'description' => 'Correct use of variables, data types, conditional statements, and iterative loops.'],
                    ['criterion' => 'Data Structures & Dictionary Mastery', 'title' => 'Data Structures & Dictionary Mastery', 'points' => 25, 'maxScore' => 25, 'description' => 'Effective manipulation of lists, dictionaries, and nested data structures for retail records.'],
                    ['criterion' => 'Modular Function Design & Reusability', 'title' => 'Modular Function Design & Reusability', 'points' => 20, 'maxScore' => 20, 'description' => 'Well-architected functions with parameter passing, return values, docstrings, and type hints.'],
                    ['criterion' => 'File I/O & Standard Library Parsing', 'title' => 'File I/O & Standard Library Parsing', 'points' => 15, 'maxScore' => 15, 'description' => 'Proper reading of CSV records using standard library context managers (with open...).'],
                    ['criterion' => 'PEP 8 Style & Documentation', 'title' => 'PEP 8 Style & Documentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Adherence to PEP 8 guidelines, clean variable naming, and comprehensive explanation report.'],
                ],
            ],
            [
                'id' => 'task_da_11',
                'internship_id' => $internshipId,
                'task_number' => 11,
                'title' => 'DA-11: Analyze Datasets Using Pandas and NumPy',
                'short_description' => 'Ingest the ShopEase sales dataset into Pandas DataFrames, manipulate arrays with NumPy, filter subsets, and generate summary statistics.',
                'background_context' => "Pandas and NumPy form the computational backbone of modern data science. Dr. Aris Thorne has assigned you to ingest ShopEase's annual sales dataset into a Pandas DataFrame, perform multi-dimensional slicing, leverage NumPy vectorized operations, and generate descriptive summaries.",
                'instructions' => "### Objective\nUtilize Pandas and NumPy to load, inspect, filter, slice, and statistically profile the ShopEase sales dataset in a Jupyter Notebook.\n\n### Step-by-Step Instructions\n1. **Data Ingestion & Structural Inspection**:\n   - Load `shopease_raw_sales_2025.csv` using `pd.read_csv()`.\n   - Execute `df.head(10)`, `df.tail()`, `df.info()`, and `df.shape`.\n   - Inspect memory consumption and verify column data types.\n2. **NumPy Vectorized Calculations**:\n   - Convert price and quantity columns to NumPy arrays (`df['Unit_Price'].to_numpy()`).\n   - Calculate array-based metrics using `np.mean()`, `np.median()`, `np.std()`, `np.percentile()`, and `np.sum()`.\n   - Demonstrate the computational speed advantage of vectorized operations over standard Python loops.\n3. **Data Slicing & Boolean Indexing**:\n   - Filter orders where `Product_Category == 'Electronics'` and `Quantity >= 3`.\n   - Extract all transactions occurring in Q4 (October through December 2025).\n   - Select specific column subsets using `.loc[]` and `.iloc[]`.\n4. **Grouping & Summary Statistics**:\n   - Use `df.groupby('Product_Category')['Unit_Price'].agg(['count', 'mean', 'median', 'std', 'min', 'max'])`.\n   - Compute summary statistics for numerical columns using `df.describe()`.\n5. **Notebook Documentation**:\n   - Organize code cells with Markdown headers, code explanations, and business takeaways.\n\n### Deliverables\n- Pandas & NumPy Analysis Notebook (`02_pandas_numpy_analysis.ipynb` or `.py`)\n- Analytical Output & Summary Statistics Report (`.pdf`)\n\n### Acceptance Criteria\n- Jupyter notebook executes sequentially from top to bottom with 0 runtime errors\n- Proper use of Pandas indexing (`.loc`, `.iloc`, Boolean filtering) and NumPy vectorization\n- Clear Markdown narrative explaining analytical insights and computational findings",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Pandas & NumPy Analysis Notebook (.ipynb or .py)',
                    'Analytical Output & Summary Statistics Report (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Pandas Ingestion & DataFrame Profiling', 'title' => 'Pandas Ingestion & DataFrame Profiling', 'points' => 30, 'maxScore' => 30, 'description' => 'Correct data loading, accurate type inspection, and thorough profiling using df.info() and df.describe().'],
                    ['criterion' => 'NumPy Vectorization & Performance', 'title' => 'NumPy Vectorization & Performance', 'points' => 25, 'maxScore' => 25, 'description' => 'Skillful use of NumPy arrays and statistical methods demonstrating vectorized calculation benefits.'],
                    ['criterion' => 'Boolean Filtering & Indexing Rigor', 'title' => 'Boolean Filtering & Indexing Rigor', 'points' => 20, 'maxScore' => 20, 'description' => 'Accurate multi-condition filtering and precise selection using .loc and .iloc operators.'],
                    ['criterion' => 'Aggregation & GroupBy Execution', 'title' => 'Aggregation & GroupBy Execution', 'points' => 15, 'maxScore' => 15, 'description' => 'Proper aggregation pipelines calculating count, mean, median, and variance across categories.'],
                    ['criterion' => 'Notebook Structure & Documentation', 'title' => 'Notebook Structure & Documentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-structured notebook with clean cell execution counts, Markdown notes, and exported PDF summary.'],
                ],
            ],
            [
                'id' => 'task_da_12',
                'internship_id' => $internshipId,
                'task_number' => 12,
                'title' => 'DA-12: Clean and Transform Data Using Python',
                'short_description' => 'Build an automated data cleaning pipeline in Python: handle missing data, drop duplicates, parse datetimes, engineer features, and export clean CSV.',
                'background_context' => "While manual Excel cleaning works for one-off tasks, enterprise analytics demands automated, repeatable Python pipelines that can process daily transactional updates. Dr. Aris Thorne has asked you to write a production-ready Python cleaning pipeline for ShopEase Retail using Pandas to detect nulls, eliminate duplicates, parse dates, engineer commercial features, and export the cleaned dataset.",
                'instructions' => "### Objective\nDevelop an automated, modular data cleaning and feature engineering pipeline in Python with Pandas, validate data hygiene, and export clean datasets.\n\n### Pipeline Transformation Requirements\n1. **Missing Value Treatment**:\n   - Quantify missingness: `df.isnull().sum()` and percentage of nulls per column.\n   - Impute missing customer IDs with `'CUST-UNKNOWN-GUEST'`.\n   - Drop rows where critical transaction identifiers or dates are missing.\n2. **Duplicate Elimination**:\n   - Identify duplicates: `df.duplicated(subset=['Transaction_ID']).sum()`.\n   - Drop duplicate rows while keeping the first occurrence: `df.drop_duplicates()`.\n3. **String Hygiene & Categorical Harmonization**:\n   - Strip whitespace: `df['Product_Category'] = df['Product_Category'].str.strip()`.\n   - Standardize category names using `.replace()` or mapping dictionary to the 5 canonical departments.\n4. **Datetime Standardization & Feature Engineering**:\n   - Convert date strings to datetime: `pd.to_datetime(df['Date'], errors='coerce')`.\n   - Engineer temporal features: `df['Year']`, `df['Month']`, `df['Month_Name']`, `df['Day_of_Week']`, `df['Quarter']`.\n   - Engineer financial features:\n     - `Gross_Amount = df['Quantity'] * df['Unit_Price']`\n     - `Discount_Amount = Gross_Amount * df['Discount']`\n     - `Net_Amount = Gross_Amount - Discount_Amount`\n5. **Validation & Clean Export**:\n   - Validate that cleaned DataFrame has zero nulls in essential fields.\n   - Export cleaned data: `df.to_csv('data/processed/shopease_cleaned_sales_2025.csv', index=False)`.\n\n### Deliverables\n- Python Cleaning Script or Notebook (`03_data_cleaning_pipeline.py` or `.ipynb`)\n- Cleaned Master Dataset (`shopease_cleaned_sales_2025.csv`)\n- Data Cleaning Pipeline Verification Report (`.pdf`)\n\n### Acceptance Criteria\n- Executable Python script transforming raw data into cleaned data in a single run\n- Cleaned CSV has 0 nulls, correct ISO datetimes, and all 4 engineered feature columns\n- Detailed report showing before-and-after DataFrame shapes and data type audits",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Python Cleaning Pipeline Script or Notebook (.py or .ipynb)',
                    'Cleaned Master Dataset (shopease_cleaned_sales_2025.csv)',
                    'Data Cleaning Pipeline Verification Report (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Pipeline Automation & Modularity', 'title' => 'Pipeline Automation & Modularity', 'points' => 30, 'maxScore' => 30, 'description' => 'End-to-end automated script executing all cleaning and transformation steps reproducibly.'],
                    ['criterion' => 'Data Hygiene & Quality Validation', 'title' => 'Data Hygiene & Quality Validation', 'points' => 25, 'maxScore' => 25, 'description' => 'Zero remaining nulls, duplicates, or corrupted category values in the exported dataset.'],
                    ['criterion' => 'Feature Engineering Precision', 'title' => 'Feature Engineering Precision', 'points' => 20, 'maxScore' => 20, 'description' => 'Accurate derivation of financial (Gross, Discount, Net) and temporal (Month, Quarter, Day) attributes.'],
                    ['criterion' => 'Datetime Parsing & Type Casting', 'title' => 'Datetime Parsing & Type Casting', 'points' => 15, 'maxScore' => 15, 'description' => 'Robust datetime conversion handling inconsistent input formats without silent NaT errors.'],
                    ['criterion' => 'Code Quality & Documentation', 'title' => 'Code Quality & Documentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean code structure, informative comments, and comprehensive verification report.'],
                ],
            ],

            // =========================================================================
            // WEEK 5 — Exploratory Data Analysis and Statistics
            // =========================================================================
            [
                'id' => 'task_da_13',
                'internship_id' => $internshipId,
                'task_number' => 13,
                'title' => 'DA-13: Perform Exploratory Data Analysis',
                'short_description' => 'Conduct thorough Exploratory Data Analysis (EDA) on cleaned ShopEase data: examine distributions, detect outliers, and uncover correlations.',
                'background_context' => "Exploratory Data Analysis (EDA) is where raw data begins telling its story. Dr. Aris Thorne has asked you to perform an exhaustive EDA on the cleaned ShopEase dataset. You will examine the shape and distribution of variables, identify statistical outliers using the Interquartile Range (IQR) method, examine correlation matrices between numerical variables, and formulate hypotheses regarding retail performance drivers.",
                'instructions' => "### Objective\nExecute an exhaustive Exploratory Data Analysis (EDA) in Python, detect distribution skews and outliers, analyze variable relationships, and document commercial hypotheses.\n\n### Step-by-Step Instructions\n1. **Univariate Analysis**:\n   - Plot histograms and KDE distribution curves for `Net_Amount`, `Unit_Price`, and `Quantity`.\n   - Plot frequency bar charts for categorical variables (`Product_Category`, `Store_Channel`, `Payment_Method`).\n   - Assess skewness: Are order values normally distributed or right-skewed?\n2. **Outlier Detection via IQR Method**:\n   - Calculate Q1 (25th percentile), Q3 (75th percentile), and IQR for `Net_Amount`:\n     - \$\text{IQR} = Q3 - Q1\$\n     - \$\text{Lower Bound} = Q1 - 1.5 \times \text{IQR}\$\n     - \$\text{Upper Bound} = Q3 + 1.5 \times \text{IQR}\$\n   - Identify how many transactions exceed the upper bound. Determine whether these represent bulk wholesale purchases or data entry anomalies.\n3. **Bivariate & Multivariate Analysis**:\n   - Generate box plots of `Net_Amount` across the 5 product categories.\n   - Create a correlation matrix for numerical variables (`Quantity`, `Unit_Price`, `Discount`, `Net_Amount`) using `df.corr()` and display a heatmap.\n   - Investigate: Does higher discounting correlate with higher transaction volume?\n4. **Hypothesis Formulation**:\n   - Draft 3 testable business hypotheses based on your EDA observations (e.g., 'E-commerce channel generates significantly lower AOV due to promotional discount exploitation').\n\n### Deliverables\n- Comprehensive EDA Jupyter Notebook (`04_exploratory_data_analysis.ipynb`)\n- EDA Findings & Outlier Investigation Memo (`.pdf`)\n\n### Acceptance Criteria\n- Complete univariate and bivariate statistical analysis across all key variables\n- Rigorous mathematical application of the 1.5 x IQR outlier detection method\n- Well-substantiated commercial hypotheses derived directly from statistical observations",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Comprehensive EDA Jupyter Notebook (.ipynb)',
                    'EDA Findings & Outlier Investigation Memo (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'EDA Depth & Methodology', 'title' => 'EDA Depth & Methodology', 'points' => 30, 'maxScore' => 30, 'description' => 'Thorough univariate, bivariate, and multivariate analysis examining all primary variables.'],
                    ['criterion' => 'Statistical Outlier Analysis (IQR)', 'title' => 'Statistical Outlier Analysis (IQR)', 'points' => 25, 'maxScore' => 25, 'description' => 'Correct mathematical computation of quartiles, IQR bounds, and contextual investigation of anomalies.'],
                    ['criterion' => 'Correlation & Relationship Discovery', 'title' => 'Correlation & Relationship Discovery', 'points' => 20, 'maxScore' => 20, 'description' => 'Accurate correlation matrix generation and insightful interpretation of price/discount relationships.'],
                    ['criterion' => 'Hypothesis Formulation Rigor', 'title' => 'Hypothesis Formulation Rigor', 'points' => 15, 'maxScore' => 15, 'description' => 'Formulation of testable, data-grounded commercial hypotheses explaining retail dynamics.'],
                    ['criterion' => 'Visual Quality & Documentation', 'title' => 'Visual Quality & Documentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean, readable visualization plots with clear labels and well-structured Markdown notes.'],
                ],
            ],
            [
                'id' => 'task_da_14',
                'internship_id' => $internshipId,
                'task_number' => 14,
                'title' => 'DA-14: Apply Descriptive Statistics to Business Data',
                'short_description' => 'Compute measures of central tendency, dispersion, and percentiles for ShopEase sales data, and explain their commercial meaning to stakeholders.',
                'background_context' => "Relying solely on average values can severely mislead retail managers when order sizes are heavily skewed by a few enterprise purchases. Dr. Aris Thorne has asked you to compute a complete suite of descriptive statistics for ShopEase's financial metrics—including mean, median, mode, variance, standard deviation, and percentiles (p10, p25, p50, p75, p90, p99)—and interpret what these metrics reveal about customer purchasing behaviors.",
                'instructions' => "### Objective\nCalculate measures of central tendency, dispersion, and percentiles for ShopEase sales metrics, compare mean vs median, and author a Stakeholder Statistical Interpretation Memo.\n\n### Statistical Toolkit Requirements\n1. **Measures of Central Tendency**:\n   - Mean (\$\bar{x}\$), Median (\$\tilde{x}\$), and Mode for `Net_Amount`, `Unit_Price`, and `Quantity`\n   - Compare Mean vs Median: Explain why Mean Net Amount is higher than Median Net Amount (positive skewness)\n2. **Measures of Dispersion & Spread**:\n   - Minimum, Maximum, and Range\n   - Variance (\$\sigma^2\$) and Standard Deviation (\$\sigma\$)\n   - Coefficient of Variation (\$CV = \sigma / \bar{x}\$) across product categories to compare volatility in order sizes\n3. **Percentile Distribution Profiling**:\n   - Calculate 10th, 25th, 50th, 75th, 90th, and 99th percentiles for transaction size\n   - Define the 'Typical Order Window' (Interquartile Range: p25 to p75)\n   - Define the 'Wholesale / VIP Threshold' (top 1% orders at p99)\n4. **Executive Statistical Brief**:\n   - Write a 2-page brief for non-technical retail executives explaining: Why budgeting based on average order value overestimates typical customer spend, and how percentile benchmarks should be used for promotional tiering.\n\n### Deliverables\n- Descriptive Statistics Workbook or Notebook (`05_descriptive_statistics.ipynb` or `.xlsx`)\n- Stakeholder Statistical Interpretation Memo (`.pdf`)\n\n### Acceptance Criteria\n- Exact calculation of central tendency, dispersion, and percentiles across all financial variables\n- Lucid explanation of right-skewed distributions and the mathematical divergence between mean and median\n- Executive-ready memo translating statistical metrics into practical retail merchandising rules",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Descriptive Statistics Workbook or Notebook (.ipynb or .xlsx)',
                    'Stakeholder Statistical Interpretation Memo (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Statistical Computation Precision', 'title' => 'Statistical Computation Precision', 'points' => 30, 'maxScore' => 30, 'description' => 'Exact calculation of mean, median, mode, standard deviation, variance, and percentile cuts.'],
                    ['criterion' => 'Skewness & Distribution Interpretation', 'title' => 'Skewness & Distribution Interpretation', 'points' => 25, 'maxScore' => 25, 'description' => 'Deep mathematical understanding of right-skewness and why median is more robust than mean for retail sales.'],
                    ['criterion' => 'Dispersion & Volatility Analysis', 'title' => 'Dispersion & Volatility Analysis', 'points' => 20, 'maxScore' => 20, 'description' => 'Insightful application of standard deviation and coefficient of variation across categories.'],
                    ['criterion' => 'Percentile Benchmarking for Business', 'title' => 'Percentile Benchmarking for Business', 'points' => 15, 'maxScore' => 15, 'description' => 'Practical translation of p25-p75 and p99 percentiles into commercial order brackets.'],
                    ['criterion' => 'Executive Communication & Polish', 'title' => 'Executive Communication & Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean, persuasive writing free of unnecessary jargon, suitable for C-level leadership.'],
                ],
            ],
            [
                'id' => 'task_da_15',
                'internship_id' => $internshipId,
                'task_number' => 15,
                'title' => 'DA-15: Identify Trends and Patterns in Sales Data',
                'short_description' => 'Aggregate sales by day, week, and month to identify seasonal spikes, holiday surges, day-of-week purchasing patterns, and category momentum.',
                'background_context' => "Retail demand fluctuates with seasonal changes, promotional events, and days of the week. Dr. Aris Thorne has assigned you to analyze time-series patterns in ShopEase's 2025 sales data. You will resample transactions into daily, weekly, and monthly intervals, analyze day-of-week demand surges, identify holiday shopping trends (e.g., Black Friday / Cyber Monday / Holiday Q4 spikes), and isolate seasonal momentum across product categories.",
                'instructions' => "### Objective\nConduct time-series trend analysis on ShopEase retail transactions, identify seasonality and cyclical purchasing patterns, and deliver an analytical Trends Report.\n\n### Step-by-Step Instructions\n1. **Time-Series Resampling & Trend Trajectory**:\n   - Set `Date` as DataFrame index.\n   - Resample transactions by Month (`'ME'`) and Week (`'W'`) to plot 12-month net revenue trajectories.\n   - Calculate 7-day and 30-day moving averages (`.rolling(window=7).mean()`) to smooth short-term variance.\n2. **Day-of-Week & Hourly Purchasing Patterns**:\n   - Aggregate revenue and order counts by Day of Week (Monday through Sunday).\n   - Identify peak shopping days: Which days produce highest volume vs highest average spend?\n   - Evaluate whether weekend online traffic converts higher than weekday corporate traffic.\n3. **Holiday & Promotional Spike Analysis**:\n   - Isolate Q4 holiday performance (November - December) vs baseline Q1-Q3 performance.\n   - Quantify the revenue lift during Black Friday / Cyber Week.\n4. **Category Seasonality Breakdown**:\n   - Track monthly revenue share across all 5 departments.\n   - Identify seasonal patterns (e.g., 'Home & Kitchen' surges in spring, 'Electronics' spikes in Q4, 'Office Supplies' peaks in August back-to-school).\n5. **Sales Trends Findings Report**:\n   - Compile findings into a 2-page report detailing seasonal patterns, inventory stocking implications, and staffing recommendations.\n\n### Deliverables\n- Time-Series Analysis Notebook (`06_sales_trend_analysis.ipynb`)\n- Sales Seasonality & Trend Findings Report (`.pdf`)\n\n### Acceptance Criteria\n- Flawless time-series aggregation with moving averages and monthly growth computations\n- Accurate identification of peak day-of-week patterns and holiday promotional surges\n- Practical commercial recommendations for inventory procurement and marketing schedules",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Time-Series Analysis Notebook (.ipynb)',
                    'Sales Seasonality & Trend Findings Report (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Time-Series Resampling & Moving Averages', 'title' => 'Time-Series Resampling & Moving Averages', 'points' => 30, 'maxScore' => 30, 'description' => 'Correct temporal resampling, rolling window smoothing, and growth rate computations.'],
                    ['criterion' => 'Seasonality & Holiday Surge Detection', 'title' => 'Seasonality & Holiday Surge Detection', 'points' => 25, 'maxScore' => 25, 'description' => 'Precise identification and quantification of Q4 holiday surges and monthly sales momentum.'],
                    ['criterion' => 'Day-of-Week & Behavioral Analysis', 'title' => 'Day-of-Week & Behavioral Analysis', 'points' => 20, 'maxScore' => 20, 'description' => 'Insightful segmentation of customer purchasing behavior by weekday vs weekend.'],
                    ['criterion' => 'Inventory & Operational Recommendations', 'title' => 'Inventory & Operational Recommendations', 'points' => 15, 'maxScore' => 15, 'description' => 'Actionable operational guidance regarding inventory stocking schedules and staffing.'],
                    ['criterion' => 'Visual Charts & Report Quality', 'title' => 'Visual Charts & Report Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Polished time-series trend charts with annotated holiday callouts and executive report layout.'],
                ],
            ],

            // =========================================================================
            // WEEK 6 — Data Visualization and Dashboards
            // =========================================================================
            [
                'id' => 'task_da_16',
                'internship_id' => $internshipId,
                'task_number' => 16,
                'title' => 'DA-16: Create Business Data Visualizations',
                'short_description' => 'Build publication-grade business charts using Matplotlib and Seaborn: bar charts, line plots, box plots, and heatmaps adhering to data visualization best practices.',
                'background_context' => "Data visualizations must communicate insights instantly without misleading the audience. Dr. Aris Thorne has asked you to produce a publication-grade visual gallery of ShopEase's annual performance using Python (Matplotlib and Seaborn) or Excel/BI tools. You will select appropriate chart typologies, format titles and axes, apply professional color palettes, and avoid visual chart junk.",
                'instructions' => "### Objective\nDesign and code 5 publication-ready business charts in Python (or BI tool), adhering to Edward Tufte's data-ink ratio principles and visualization best practices.\n\n### Required Visualizations\n1. **Chart 1 — Department Net Revenue (Horizontal Bar Chart)**:\n   - Horizontal bar chart comparing Net Revenue across the 5 categories.\n   - Sorted in descending order, with direct currency labels at the end of each bar, subtle gridlines, and clear title.\n2. **Chart 2 — 12-Month Net Revenue Trend (Line Chart with Shaded Area)**:\n   - Line plot displaying monthly revenue trajectory.\n   - Data markers at each month, annotated maximum and minimum revenue points, and shaded fill beneath the curve.\n3. **Chart 3 — Order Value Distribution by Channel (Box Plot / Violin Plot)**:\n   - Box plot comparing `Net_Amount` spread across the 4 sales channels.\n   - Visualizes median, IQR, and outliers clearly.\n4. **Chart 4 — Product Price vs Quantity Sold (Scatter Plot with Trendline)**:\n   - Scatter plot examining price elasticity.\n   - Linear regression trendline showing demand sensitivity as unit prices increase.\n5. **Chart 5 — Monthly Category Performance Matrix (Heatmap)**:\n   - 2D Heatmap with Months on x-axis, Categories on y-axis, and cell color intensity representing Net Revenue.\n\n### Step-by-Step Instructions\n1. **Implement Chart Scripts**:\n   - Use `matplotlib.pyplot` and `seaborn` with custom styling (`sns.set_theme(style='whitegrid')`).\n   - Ensure all charts have informative titles, subtitle context, explicit axis units (e.g., 'Revenue ($ USD)'), and no truncated labels.\n2. **Visual Best Practice Audit**:\n   - Avoid 3D effects, garish color schemes, or pie charts with more than 3 slices.\n   - Ensure accessible contrast ratios.\n3. **Visual Gallery Document**:\n   - Export charts as high-resolution PNGs (300 DPI) and compile into an annotated visual portfolio report.\n\n### Deliverables\n- Visualization Script or Notebook (`07_business_visualizations.ipynb` or `.py`)\n- Publication-Grade Business Visualization Gallery Report (`.pdf`)\n\n### Acceptance Criteria\n- All 5 specified chart types generated cleanly with zero code exceptions\n- High visual polish: clear typography, direct data labeling, appropriate aspect ratios\n- Short written justification for each chart explaining why that visual format was chosen",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Visualization Script or Notebook (.ipynb or .py)',
                    'Business Visualization Gallery Report (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Visual Typology & Encoding Suitability', 'title' => 'Visual Typology & Encoding Suitability', 'points' => 30, 'maxScore' => 30, 'description' => 'Perfect selection of chart formats (bar, line, box, scatter, heatmap) aligned with underlying data relationships.'],
                    ['criterion' => 'Aesthetic Polish & Data-Ink Ratio', 'title' => 'Aesthetic Polish & Data-Ink Ratio', 'points' => 25, 'maxScore' => 25, 'description' => 'Clean, professional styling free of clutter, chart junk, or misleading visual distortions.'],
                    ['criterion' => 'Labeling, Typography & Context', 'title' => 'Labeling, Typography & Context', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear titles, contextual subtitles, explicit axis units, and direct data labels.'],
                    ['criterion' => 'Code Execution & Vectorized Plotting', 'title' => 'Code Execution & Vectorized Plotting', 'points' => 15, 'maxScore' => 15, 'description' => 'Efficient, clean Python plotting code leveraging Seaborn and Matplotlib subplots.'],
                    ['criterion' => 'Report Layout & Graphic Presentation', 'title' => 'Report Layout & Graphic Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'High-resolution image rendering and polished executive gallery compilation.'],
                ],
            ],
            [
                'id' => 'task_da_17',
                'internship_id' => $internshipId,
                'task_number' => 17,
                'title' => 'DA-17: Build a Sales Performance Dashboard',
                'short_description' => 'Construct an interactive, multi-metric sales performance dashboard in Power BI Desktop, Looker Studio, or Excel featuring KPIs, trends, and slicers.',
                'background_context' => "Executive leadership requires real-time, interactive visibility into commercial operations without having to read raw code or static tables. Dr. Aris Thorne has assigned you to build an executive Sales Performance Dashboard for ShopEase Retail using Power BI Desktop, Looker Studio, or an interactive Excel Dashboard with slicers. Your dashboard must consolidate top-line KPIs, department breakdowns, channel performance, and interactive filters.",
                'instructions' => "### Objective\nDesign and build an interactive, professional Sales Performance Dashboard for ShopEase Retail, test user filtering interactions, and produce an executive dashboard user guide.\n\n### Dashboard Architecture Requirements\n1. **Executive KPI Scorecards (Top Banner)**:\n   - Total Net Revenue (formatted as \$X.XX M or \$XXX.X K)\n   - Total Orders Completed\n   - Overall Average Order Value (AOV)\n   - Total Units Sold and Return Rate (%)\n2. **Visual Components**:\n   - **Visual A (Trend)**: Monthly Net Revenue Line/Area Chart showing seasonality\n   - **Visual B (Category)**: Clustered Bar Chart of Net Revenue and Profit Margin by Department\n   - **Visual C (Channel)**: Donut or Stacked Bar Chart of Orders by Store Channel\n   - **Visual D (Leaderboard)**: Top 5 Bestselling Products Table with Units and Revenue\n3. **Interactive Slicers / Filters**:\n   - Store Channel Slicer (`All`, `Online`, `Chicago`, `Seattle`, `Portland`)\n   - Product Category Slicer (`Electronics`, `Home & Kitchen`, `Office Supplies`, etc.)\n   - Date Range Slider / Quarter Selector\n4. **Dashboard Layout & UX Principles**:\n   - Visual hierarchy: Most critical KPIs in upper-left quadrant (F-pattern reading path).\n   - Cohesive corporate color palette (avoid rainbow schemes; use branded blues/slates with neutral backgrounds).\n\n### Deliverables\n- Dashboard Project File (`shopease_sales_dashboard.pbix`, `.xlsx`, or public Looker Studio link)\n- High-Resolution Dashboard Screenshots (`.pdf` or `.png`)\n- Executive Dashboard User Guide & KPI Documentation (`.pdf`)\n\n### Acceptance Criteria\n- Interactive dashboard operational with functional slicers that dynamically update all KPI cards and charts\n- Clean visual layout adhering to professional business intelligence standards\n- User guide explaining metric definitions, data refresh intervals, and filter interactions",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Dashboard Project File (.pbix, .xlsx, or Looker Studio link)',
                    'High-Resolution Dashboard Screenshots (.pdf or .png)',
                    'Executive Dashboard User Guide & KPI Documentation (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Dashboard Architecture & Layout Hierarchy', 'title' => 'Dashboard Architecture & Layout Hierarchy', 'points' => 30, 'maxScore' => 30, 'description' => 'Logical layout following the F-pattern with prominent top-line KPI cards and organized visual panels.'],
                    ['criterion' => 'Interactivity & Filter Functionality', 'title' => 'Interactivity & Filter Functionality', 'points' => 25, 'maxScore' => 25, 'description' => 'Seamless cross-filtering, functional slicers (channel, category, date), and dynamic card updates.'],
                    ['criterion' => 'Visual Polish & Usability', 'title' => 'Visual Polish & Usability', 'points' => 20, 'maxScore' => 20, 'description' => 'Sophisticated corporate palette, accessible contrast, readable typography, and zero chart clutter.'],
                    ['criterion' => 'Analytical Value & KPI Selection', 'title' => 'Analytical Value & KPI Selection', 'points' => 15, 'maxScore' => 15, 'description' => 'Inclusion of high-value commercial metrics (Revenue, Orders, AOV, Top Products) answering business questions.'],
                    ['criterion' => 'User Guide & Documentation Quality', 'title' => 'User Guide & Documentation Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Clear documentation explaining KPI calculations, interactive usage, and navigation instructions.'],
                ],
            ],
            [
                'id' => 'task_da_18',
                'internship_id' => $internshipId,
                'task_number' => 18,
                'title' => 'DA-18: Communicate Insights Through Data Storytelling',
                'short_description' => 'Transform technical charts and analytics into an executive narrative: situation, complication, resolution, data evidence, and call to action.',
                'background_context' => "Data without context is noise; numbers only influence leadership when framed as a compelling story. Dr. Aris Thorne has asked you to translate your analytical discoveries from Weeks 1-6 into an executive Data Storytelling narrative for ShopEase Retail's leadership team. You will utilize the classical narrative arc (Context/Situation, Complication/Friction, Analytical Climax/Discovery, Resolution/Actionable Strategy) supported by annotated charts.",
                'instructions' => "### Objective\nAuthor an executive data storytelling presentation and narrative memo, framing technical retail analytics within a structured commercial storyline.\n\n### The Data Storytelling Framework\n1. **Act I — The Situation (Context)**:\n   - ShopEase Retail expanded sales across 4 channels in 2025, reaching \$1.4M+ in gross sales.\n   - Customer footprint grew, but executives lack clarity on which categories truly generate net profit.\n2. **Act II — The Complication (The Core Problem)**:\n   - High discounting (up to 25%) in Online E-Commerce is eroding profit margins.\n   - The Apparel category exhibits an alarming return rate, while customer churn in Q3 dampened growth.\n3. **Act III — The Turning Point (Analytical Evidence)**:\n   - Data proves that 20% of customers drive 68% of net profit.\n   - High-AOV purchases originate primarily from in-store showrooms (Chicago/Seattle), not the heavily discounted website.\n4. **Act IV — The Resolution (Strategic Action Plan)**:\n   - Re-balance promotional discounting rules.\n   - Expand omnichannel showroom-to-online re-engagement campaigns.\n   - Overhaul sizing/quality controls in Apparel to stem return losses.\n\n### Step-by-Step Instructions\n1. **Develop Narrative Presentation Deck** (8–10 slides):\n   - Slide 1: Executive Title & Engagement Overview\n   - Slide 2: Context — ShopEase 2025 Growth Overview\n   - Slide 3: Complication — Margin Compression & Promotional Friction\n   - Slide 4: Chart Evidence — Discounting vs Net Margin Scatter Plot\n   - Slide 5: Discovery — Channel Value Divergence (Showroom vs Online)\n   - Slide 6: Customer Insight — The VIP Concentration\n   - Slide 7: Action Strategy — The 3 Strategic Interventions\n   - Slide 8: Projected Impact & Financial ROI\n2. **Executive Narrative Companion Memo** (2 pages):\n   - Narrative prose elaborating on the slides with detailed rationale and stakeholder impact.\n\n### Deliverables\n- Executive Data Storytelling Presentation (`.pptx` or `.pdf`, 8–10 slides)\n- Data Narrative Strategy Companion Memo (`.pdf`)\n\n### Acceptance Criteria\n- Compelling storytelling structure with clear situation, complication, analytical evidence, and resolution\n- Direct integration of annotated data charts supporting every strategic assertion\n- Persuasive, professional executive tone suitable for corporate board members",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Executive Data Storytelling Presentation (.pptx or .pdf)',
                    'Data Narrative Strategy Companion Memo (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Narrative Structure & Story Arc', 'title' => 'Narrative Structure & Story Arc', 'points' => 30, 'maxScore' => 30, 'description' => 'Mastery of narrative structure: clear context, friction points, data climax, and resolved strategy.'],
                    ['criterion' => 'Evidence-Based Visual Integration', 'title' => 'Evidence-Based Visual Integration', 'points' => 25, 'maxScore' => 25, 'description' => 'Annotated charts and data callouts directly supporting each business assertion.'],
                    ['criterion' => 'Commercial Impact & Strategic Action', 'title' => 'Commercial Impact & Strategic Action', 'points' => 20, 'maxScore' => 20, 'description' => 'Concrete, feasible commercial recommendations linked to identified data bottlenecks.'],
                    ['criterion' => 'Audience Adaptation & Tone', 'title' => 'Audience Adaptation & Tone', 'points' => 15, 'maxScore' => 15, 'description' => 'Executive-level communication style translating complex statistical metrics into strategic language.'],
                    ['criterion' => 'Slide Design & Visual Polish', 'title' => 'Slide Design & Visual Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'High-impact slide layouts, legible typography, strong contrast, and minimal text crowding.'],
                ],
            ],

            // =========================================================================
            // WEEK 7 — Business Intelligence and Decision-Making
            // =========================================================================
            [
                'id' => 'task_da_19',
                'internship_id' => $internshipId,
                'task_number' => 19,
                'title' => 'DA-19: Analyze Customer and Product Performance',
                'short_description' => 'Conduct RFM customer segmentation, evaluate repeat purchase rates, and analyze product category profitability using Pareto 80/20 analysis.',
                'background_context' => "Sustainable retail profitability depends on retaining high-value customers and optimizing product mix. Dr. Aris Thorne has tasked you with executing an advanced customer and product performance evaluation. You will perform Recency, Frequency, Monetary (RFM) customer segmentation, calculate customer repeat purchase rates, and conduct a Pareto (80/20) analysis on product catalog profitability.",
                'instructions' => "### Objective\nExecute RFM customer segmentation, calculate commercial loyalty metrics, perform Pareto 80/20 revenue analysis, and deliver a Customer & Product Strategy Brief.\n\n### Analytical Methodologies\n1. **RFM Customer Segmentation (Recency, Frequency, Monetary)**:\n   - **Recency (R)**: Days since last transaction relative to Dec 31, 2025\n   - **Frequency (F)**: Total number of orders placed in 2025\n   - **Monetary Value (M)**: Total Net Revenue spent in 2025\n   - Assign RFM score tiers (1 to 4) using quartiles: Segregate customers into `Champions`, `Loyal Customers`, `At-Risk / Lapsed`, and `One-Time Bargain Hunters`.\n2. **Repeat Purchase Rate (RPR)**:\n   - \$\text{RPR} = (\text{Customers with} \ge 2 \text{ orders} / \text{Total Unique Customers}) \times 100\%\$\n   - Compare RPR across sales channels.\n3. **Product Pareto 80/20 Analysis**:\n   - Rank all products by Net Revenue descending.\n   - Calculate cumulative revenue percentage: What percentage of product SKUs generate 80% of ShopEase's revenue?\n   - Identify the 'Dead Inventory' tail: Products generating <1% of revenue.\n4. **Strategic Merchandising Recommendations**:\n   - Draft a 2-page brief proposing: VIP loyalty perks for Champions, win-back email sequences for At-Risk customers, and SKU rationalization / bundle discounts for slow-moving inventory.\n\n### Deliverables\n- RFM Segmentation & Pareto Model Workbook (`08_customer_product_rfm.xlsx` or `.ipynb`)\n- Customer & Product Performance Strategy Brief (`.pdf`)\n\n### Acceptance Criteria\n- Mathematical segmentation of all customer records into distinct RFM cohorts\n- Cumulative Pareto curve calculation identifying the exact 80/20 SKU threshold\n- Actionable retention and merchandising strategies tailored to each identified customer tier",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'RFM Segmentation & Pareto Model Workbook (.xlsx or .ipynb)',
                    'Customer & Product Performance Strategy Brief (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'RFM Segmentation Rigor', 'title' => 'RFM Segmentation Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Correct mathematical scoring of Recency, Frequency, and Monetary dimensions into distinct customer tiers.'],
                    ['criterion' => 'Pareto 80/20 Product Analysis', 'title' => 'Pareto 80/20 Product Analysis', 'points' => 25, 'maxScore' => 25, 'description' => 'Precise ranking and cumulative percentage calculation identifying core profit-driving SKUs.'],
                    ['criterion' => 'Repeat Purchase & Loyalty Metrics', 'title' => 'Repeat Purchase & Loyalty Metrics', 'points' => 20, 'maxScore' => 20, 'description' => 'Accurate computation of customer retention rates and channel-specific loyalty dynamics.'],
                    ['criterion' => 'Merchandising & Retention Strategy', 'title' => 'Merchandising & Retention Strategy', 'points' => 15, 'maxScore' => 15, 'description' => 'Pragmatic, targeted recommendations for win-back campaigns and SKU rationalization.'],
                    ['criterion' => 'Model Architecture & Report Polish', 'title' => 'Model Architecture & Report Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean workbook modeling, dynamic formulas, and executive brief presentation.'],
                ],
            ],
            [
                'id' => 'task_da_20',
                'internship_id' => $internshipId,
                'task_number' => 20,
                'title' => 'DA-20: Perform Comparative and Trend Analysis',
                'short_description' => 'Evaluate period-over-period growth (QoQ, MoM), calculate percentage changes, benchmark store locations, and document analytical limitations.',
                'background_context' => "Understanding momentum requires comparing performance across reporting intervals and retail units. Dr. Aris Thorne has assigned you to conduct a comparative variance analysis of ShopEase Retail. You will compute Month-over-Month (MoM) and Quarter-over-Quarter (QoQ) revenue and volume growth rates, benchmark performance across the 4 physical and digital storefronts, and document analytical caveats and data limitations.",
                'instructions' => "### Objective\nCompute period-over-period variance metrics, benchmark store locations, identify momentum shifts, and establish analytical limitations.\n\n### Required Variance Calculations\n1. **Period-over-Period Variance Analysis**:\n   - **Absolute Change**: \$\Delta = \text{Revenue}_{t} - \text{Revenue}_{t-1}\$\n   - **Percentage Change**: \$\% \Delta = [(\text{Revenue}_{t} - \text{Revenue}_{t-1}) / \text{Revenue}_{t-1}] \times 100\%\$\n   - Compute MoM growth for all 12 months and QoQ growth across Q1, Q2, Q3, and Q4.\n2. **Store Location Benchmarking**:\n   - Compare the 4 store channels:\n     - `Online E-Commerce`\n     - `Chicago Flagship`\n     - `Seattle Store`\n     - `Portland Outlet`\n   - Metrics to compare: Total Revenue, Average Order Value (AOV), Average Discount Rate, Return Rate, and Revenue per Square Foot proxy.\n3. **Momentum & Decline Identification**:\n   - Pinpoint the exact month where revenue growth slowed down.\n   - Identify which categories experienced contracting market share during the second half of 2025.\n4. **Analytical Caveats & Data Limitations**:\n   - Author a critical section detailing: Absence of web traffic bounce data, lack of marketing spend data by channel, and potential external macroeconomic factors (inflation, competitor promotions).\n\n### Deliverables\n- Comparative Variance Analysis Workbook (`09_comparative_trend_analysis.xlsx` or `.ipynb`)\n- Store Benchmark & Variance Findings Report (`.pdf`)\n\n### Acceptance Criteria\n- Exact calculation of absolute and percentage variance metrics across months, quarters, and stores\n- Comprehensive cross-channel benchmark comparing profitability, AOV, and return rates\n- Honest, rigorous discussion of data limitations and assumptions",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Comparative Variance Analysis Workbook (.xlsx or .ipynb)',
                    'Store Benchmark & Variance Findings Report (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Variance & Growth Rate Calculation', 'title' => 'Variance & Growth Rate Calculation', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate computation of absolute differences and percentage changes across MoM and QoQ intervals.'],
                    ['criterion' => 'Channel & Store Benchmarking', 'title' => 'Channel & Store Benchmarking', 'points' => 25, 'maxScore' => 25, 'description' => 'Thorough comparative analysis of retail locations evaluating AOV, margins, and operational efficiency.'],
                    ['criterion' => 'Momentum Shift Identification', 'title' => 'Momentum Shift Identification', 'points' => 20, 'maxScore' => 20, 'description' => 'Insightful detection of inflection points and declining department trends in H2 2025.'],
                    ['criterion' => 'Data Limitations & Critical Thinking', 'title' => 'Data Limitations & Critical Thinking', 'points' => 15, 'maxScore' => 15, 'description' => 'Mature reflection on missing data variables, confounding factors, and model boundaries.'],
                    ['criterion' => 'Documentation & Tabular Layout', 'title' => 'Documentation & Tabular Layout', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean comparative tables with conditional color formatting (+ green / - red) and professional report styling.'],
                ],
            ],
            [
                'id' => 'task_da_21',
                'internship_id' => $internshipId,
                'task_number' => 21,
                'title' => 'DA-21: Prepare Business Insights and Recommendations',
                'short_description' => 'Synthesize analytics findings into prioritized, evidence-based strategic recommendations for ShopEase Retail leadership with estimated ROI.',
                'background_context' => "Data analysis creates value only when it drives commercial action. Dr. Aris Thorne has asked you to synthesize all discoveries from Weeks 1 through 7 into a comprehensive Strategic Insights and Recommendations Report for ShopEase Retail's Executive Committee. You will formulate 4 high-priority business recommendations backed by empirical data, calculate projected revenue/profit impact, and outline implementation roadmaps.",
                'instructions' => "### Objective\nSynthesize multi-week analytics findings into a formal Executive Strategic Recommendations Report, calculate expected financial ROI, and define operational milestones.\n\n### 4 Core Strategic Focus Areas\n1. **Recommendation 1 — Promotional Discount Optimization**:\n   - Issue: Online discount rates averaging 18% erode operating margin without increasing order volume proportionately.\n   - Strategy: Cap online cart discounts at 10% and introduce a \$75 minimum order threshold for free shipping.\n   - Projected Impact: Estimated +4.2% margin recovery on e-commerce sales.\n2. **Recommendation 2 — High-Value VIP Retention Program**:\n   - Issue: The top 18% of customers generate 64% of net profit, yet receive generic marketing.\n   - Strategy: Launch an exclusive VIP membership offering early product access and dedicated customer service.\n   - Projected Impact: Estimated +12% increase in annual repeat purchase frequency.\n3. **Recommendation 3 — Apparel Quality & Sizing Overhaul**:\n   - Issue: Apparel department suffers a 14.8% return rate, incurring \$42K in reverse logistics.\n   - Strategy: Revamp online sizing charts, incorporate customer fit reviews, and discontinue top 3 high-return SKUs.\n   - Projected Impact: Reduce return rate to <8%, saving \$22K annually.\n4. **Recommendation 4 — Omnichannel Showroom Synergy**:\n   - Issue: In-store customers spend 35% higher AOV but rarely transition to digital ordering.\n   - Strategy: Equip showroom staff with QR code customer signup incentives offering a 10% first-online-order coupon.\n\n### Step-by-Step Instructions\n1. **Executive Recommendations Report** (4–6 pages):\n   - Executive Summary\n   - Empirical Problem Statements & Data Evidence\n   - Detailed Recommendations with Projected Financial Impact\n   - Implementation Priority Matrix (Effort vs Impact)\n   - Risk Mitigation & Long-Term Monitoring KPIs\n2. **Supporting Financial Modeling Worksheet**:\n   - Calculations modeling projected revenue increases and margin improvements.\n\n### Deliverables\n- Executive Business Insights and Recommendations Report (`.pdf`)\n- Financial Impact Modeling Workbook (`.xlsx` or embedded appendix)\n\n### Acceptance Criteria\n- All recommendations supported directly by empirical findings from previous analysis weeks\n- Quantified financial impact modeling with transparent baseline assumptions\n- Professional executive formatting suitable for C-suite presentation",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Executive Business Insights and Recommendations Report (.pdf)',
                    'Financial Impact Modeling Workbook (.xlsx or embedded in report)',
                ],
                'rubric' => [
                    ['criterion' => 'Empirical Evidence & Analytical Synthesis', 'title' => 'Empirical Evidence & Analytical Synthesis', 'points' => 30, 'maxScore' => 30, 'description' => 'Recommendations rooted deeply in quantitative findings from exploratory, SQL, and statistical analysis.'],
                    ['criterion' => 'Financial Modeling & ROI Feasibility', 'title' => 'Financial Modeling & ROI Feasibility', 'points' => 25, 'maxScore' => 25, 'description' => 'Credible mathematical modeling of margin recovery, cost savings, and revenue projections.'],
                    ['criterion' => 'Strategic Feasibility & Prioritization', 'title' => 'Strategic Feasibility & Prioritization', 'points' => 20, 'maxScore' => 20, 'description' => 'Practical Effort vs Impact prioritization of retail interventions with realistic timelines.'],
                    ['criterion' => 'Risk Assessment & Monitoring KPIs', 'title' => 'Risk Assessment & Monitoring KPIs', 'points' => 15, 'maxScore' => 15, 'description' => 'Identification of implementation risks and definition of leading/lagging KPIs to monitor success.'],
                    ['criterion' => 'Executive Presentation & Structure', 'title' => 'Executive Presentation & Structure', 'points' => 10, 'maxScore' => 10, 'description' => 'Polished C-level document layout with executive summary, callout metrics, and clean formatting.'],
                ],
            ],

            // =========================================================================
            // WEEK 8 — Final Analytics Project and Handover
            // =========================================================================
            [
                'id' => 'task_da_22',
                'internship_id' => $internshipId,
                'task_number' => 22,
                'title' => 'DA-22: Conduct the Complete Retail Data Analysis',
                'short_description' => 'Execute the end-to-end Capstone technical pipeline: raw data ingestion, SQL relational modeling, Python automated cleaning, EDA, and statistical validation.',
                'background_context' => "The final two weeks represent your capstone project for DataBridge Analytics and ShopEase Retail. Dr. Aris Thorne has assigned you to execute the complete, end-to-end technical data analysis pipeline consolidating everything learned across the previous 7 weeks. You will integrate raw multi-table exports, run SQL transformations, execute your Python cleaning and feature engineering pipeline, conduct final statistical validation, and produce a Master Cleaned Dataset.",
                'instructions' => "### Objective\nExecute an unbroken, end-to-end technical data analysis pipeline for ShopEase Retail, consolidating SQL queries, Python scripts, cleaned master datasets, and methodology documentation.\n\n### Capstone Technical Pipeline Stages\n1. **Stage 1 — Data Ingestion & Relational Architecture**:\n   - Re-verify raw relational tables (`customers`, `products`, `orders`, `order_items`).\n   - Execute master SQL extraction script creating the denormalized transactional analytical view.\n2. **Stage 2 — Automated Python Cleaning & Feature Engineering**:\n   - Execute master Python pipeline script `shopease_capstone_pipeline.py`.\n   - Ensure zero missing values, standardized categories, parsed dates, and engineered financial attributes (`Gross_Revenue`, `Discount_Amount`, `Net_Revenue`, `Margin`).\n3. **Stage 3 — Statistical Quality Assurance**:\n   - Run descriptive statistical profiling: Verify row count (1,250), total Net Revenue ($1,428,500 ± $500), and outlier boundaries.\n4. **Stage 4 — Final Master Cleaned Dataset Export**:\n   - Export `shopease_master_analytics_2025.csv` and verify data integrity hashes (row count, column count, null check).\n5. **Stage 5 — Technical Methodology Report**:\n   - Author an exhaustive 6–8 page Technical Methodology Report detailing data lineage, transformations, code architecture, and statistical profiles.\n\n### Deliverables\n- Master Capstone Analysis Notebook (`shopease_capstone_pipeline.ipynb` or `.py`)\n- Master Cleaned Retail Dataset (`shopease_master_analytics_2025.csv`)\n- Consolidated SQL Pipeline Script (`shopease_master_pipeline.sql`)\n- Technical Methodology & Data Lineage Report (`.pdf`)\n\n### Acceptance Criteria\n- Complete technical pipeline executes seamlessly from raw CSV/SQL to clean master analytical table\n- Clean master dataset verified with zero missing values or data type corruptions\n- Comprehensive technical report documenting complete data lineage and transformation rules",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Master Capstone Analysis Notebook (.ipynb or .py)',
                    'Master Cleaned Retail Dataset (shopease_master_analytics_2025.csv)',
                    'Consolidated SQL Pipeline Script (shopease_master_pipeline.sql)',
                    'Technical Methodology & Data Lineage Report (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'End-to-End Pipeline Reproducibility', 'title' => 'End-to-End Pipeline Reproducibility', 'points' => 30, 'maxScore' => 30, 'description' => 'Unbroken execution of SQL queries and Python pipeline transforming raw inputs into clean output.'],
                    ['criterion' => 'Data Quality & Master Dataset Integrity', 'title' => 'Data Quality & Master Dataset Integrity', 'points' => 25, 'maxScore' => 25, 'description' => 'Flawless master CSV export verified with complete data hygiene and accurate calculations.'],
                    ['criterion' => 'Technical Methodology & Data Lineage', 'title' => 'Technical Methodology & Data Lineage', 'points' => 20, 'maxScore' => 20, 'description' => 'Thorough documentation of schema mappings, transformation steps, and validation checks.'],
                    ['criterion' => 'Code Architecture & Standards', 'title' => 'Code Architecture & Standards', 'points' => 15, 'maxScore' => 15, 'description' => 'Modular, well-commented code adhering to PEP 8 standards and SQL best practices.'],
                    ['criterion' => 'Report Structure & Documentation Polish', 'title' => 'Report Structure & Documentation Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'High-caliber technical document with clear diagrams, tables, and executive summary.'],
                ],
            ],
            [
                'id' => 'task_da_23',
                'internship_id' => $internshipId,
                'task_number' => 23,
                'title' => 'DA-23: Build the Final Analytics Dashboard and Report',
                'short_description' => 'Construct the final executive Power BI/Excel dashboard and author the Comprehensive Retail Analytics Capstone Report (12-16 pages).',
                'background_context' => "With the master dataset cleaned and verified, you will construct the final deliverables for ShopEase Retail. Dr. Aris Thorne has asked you to finalize the interactive executive dashboard and author the formal Comprehensive Retail Analytics Capstone Report (12–16 pages). This capstone deliverable serves as DataBridge's official consulting deliverable to ShopEase Retail's Board of Directors.",
                'instructions' => "### Objective\nAssemble the final executive retail dashboard and author the Comprehensive Retail Analytics Capstone Report synthesizing 8 weeks of data analytics.\n\n### Capstone Report Structure (12–16 Pages)\n1. **Title Page & Executive Summary**\n2. **Engagement Background & Client Profile** (ShopEase Retail business model)\n3. **Data Architecture & Hygiene Audit** (Data dictionary, cleaning transformations)\n4. **Exploratory Analysis & Statistical Profiling** (Distributions, outliers, variance)\n5. **Department & Product Performance** (Revenue, AOV, margins, Pareto 80/20 analysis)\n6. **Channel Dynamics & Omnichannel Friction** (Online vs Showroom benchmarks)\n7. **Customer Segmentation & Loyalty** (RFM cohorts, repeat purchase rate, churn)\n8. **Seasonality & Time-Series Trends** (Holiday spikes, day-of-week patterns)\n9. **Interactive Dashboard Architecture** (Screenshots, component guide, user workflows)\n10. **Strategic Recommendations & Financial ROI** (4 prioritized initiatives, 12-month projected ROI)\n11. **Technical Appendix & Code Lineage**\n\n### Final Dashboard Requirements\n- Consolidated Power BI (`.pbix`), Excel Dashboard (`.xlsx`), or accessible Looker Studio dashboard featuring executive KPI cards, monthly revenue trend line, category margin matrix, channel slicers, and customer cohort filters.\n\n### Deliverables\n- Comprehensive Retail Analytics Capstone Report (`.pdf`, 12–16 pages)\n- Final Executive Sales Performance Dashboard (`.pbix`, `.xlsx`, or verified URL)\n- Dashboard High-Resolution Screenshot Appendix (`.pdf`)\n\n### Acceptance Criteria\n- Complete, rigorous 12–16 page formal consulting report covering all analytical domains\n- Fully functional interactive dashboard with dynamic KPI cards, visual charts, and slicers\n- Professional typography, table of contents, executive charts, and financial models",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Comprehensive Retail Analytics Capstone Report (.pdf)',
                    'Final Executive Sales Performance Dashboard (.pbix, .xlsx, or link)',
                    'Dashboard High-Resolution Screenshot Appendix (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Capstone Report Depth & Completeness', 'title' => 'Capstone Report Depth & Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Exhaustive 12-16 page formal report synthesizing technical, statistical, and business domains.'],
                    ['criterion' => 'Dashboard Interactivity & Analytics Power', 'title' => 'Dashboard Interactivity & Analytics Power', 'points' => 25, 'maxScore' => 25, 'description' => 'Sophisticated, fully functional dashboard with dynamic slicers and accurate cross-filtering.'],
                    ['criterion' => 'Commercial Insights & Recommendations', 'title' => 'Commercial Insights & Recommendations', 'points' => 20, 'maxScore' => 20, 'description' => 'Evidence-grounded strategic roadmap with realistic financial ROI projections for ShopEase.'],
                    ['criterion' => 'Data Integrity & Calculation Accuracy', 'title' => 'Data Integrity & Calculation Accuracy', 'points' => 15, 'maxScore' => 15, 'description' => '100% mathematical consistency across all report tables, charts, and dashboard cards.'],
                    ['criterion' => 'Executive Presentation & Visual Polish', 'title' => 'Executive Presentation & Visual Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Flawless corporate document design, professional typography, and boardroom-ready styling.'],
                ],
            ],
            [
                'id' => 'task_da_24',
                'internship_id' => $internshipId,
                'task_number' => 24,
                'title' => 'DA-24: Present Findings to the Analytics Supervisor',
                'short_description' => 'Deliver the final executive presentation to the DataBridge Analytics team, present the dashboard, defend recommendations, and compile your career portfolio.',
                'background_context' => "The final milestone of your internship is the executive presentation and project handover. Dr. Aris Thorne and the senior leadership team at DataBridge Analytics have invited you to present your completed ShopEase Retail analytics engagement. You will deliver a 12–15 slide executive slide deck, walk through the interactive dashboard, defend your commercial recommendations, discuss analytical challenges and lessons learned, and assemble your complete 8-week professional portfolio.",
                'instructions' => "### Objective\nDeliver the final executive slide presentation to the DataBridge Analytics committee, defend strategic recommendations, and compile a comprehensive 8-week data analytics career portfolio.\n\n### Presentation Structure (12–15 Slides)\n- Slide 1: Title Slide & Project Scope Overview\n- Slide 2: Client Profile & Business Problem (ShopEase Retail)\n- Slide 3: Analytics Methodology & Data Pipeline Architecture\n- Slide 4: Data Quality Audit & Cleaning Transformations\n- Slide 5: Core Top-Line Performance (Revenue, Orders, AOV)\n- Slide 6: Product & Category Performance (The 80/20 Pareto Curve)\n- Slide 7: Store Channel Comparison (Online vs In-Store Showroom Dynamics)\n- Slide 8: Customer Segmentation (RFM Cohorts & Repeat Purchase Behaviors)\n- Slide 9: Seasonality & Time-Series Trends (Holiday Peaks)\n- Slide 10: Live Dashboard Demonstration & Architecture Walkthrough\n- Slide 11: Strategic Business Recommendations (The 4 Commercial Pillars)\n- Slide 12: Projected 12-Month Financial ROI & Risk Mitigation\n- Slide 13: Technical Challenges, Edge Cases & How They Were Resolved\n- Slide 14: Personal Career Reflection & Technical Growth\n- Slide 15: Q&A and Stakeholder Handover Acknowledgement\n\n### Step-by-Step Instructions\n1. **Slide Deck Development**:\n   - Create a clean 12–15 slide executive deck (`.pptx` or `.pdf`) with high-impact visual design, data charts, and bullet summaries.\n2. **Presentation Speaker Notes**:\n   - Include detailed speaker notes for each slide explaining the narrative points and talking track.\n3. **Internship Career Portfolio & Reflection**:\n   - Compile an annotated index of all 24 completed milestones with artifact links.\n   - Write a 300–500 word career reflection detailing your growth from spreadsheet basics to advanced SQL, Python pipelines, and executive consulting presentations.\n\n### Deliverables\n- Executive Boardroom Presentation Slides (`.pptx` or `.pdf`, 12–15 slides with speaker notes)\n- 8-Week Professional Internship Portfolio Index & Career Reflection Statement (`.pdf`)\n\n### Acceptance Criteria\n- Compelling 12–15 slide executive presentation effectively communicating technical results to business leadership\n- Exhaustive speaker notes providing rich context for each slide\n- Comprehensive portfolio indexing all 24 milestones and reflecting deep professional growth",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Executive Boardroom Presentation Slides (.pptx or .pdf)',
                    '8-Week Professional Internship Portfolio Index & Career Reflection Statement (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Executive Presentation & Strategic Storytelling', 'title' => 'Executive Presentation & Strategic Storytelling', 'points' => 30, 'maxScore' => 30, 'description' => 'Skillful translation of technical data discoveries into board-level strategic insights and ROI.'],
                    ['criterion' => 'Slide Quality, Visualization & Polish', 'title' => 'Slide Quality, Visualization & Polish', 'points' => 25, 'maxScore' => 25, 'description' => 'Elegant, professional slide design with high-impact chart visuals, clear hierarchy, and zero clutter.'],
                    ['criterion' => 'Technical Defense & Problem-Solving Insight', 'title' => 'Technical Defense & Problem-Solving Insight', 'points' => 20, 'maxScore' => 20, 'description' => 'Articulate explanation of technical challenges, edge case handling, and pipeline architecture.'],
                    ['criterion' => 'Portfolio Completeness & Career Reflection', 'title' => 'Portfolio Completeness & Career Reflection', 'points' => 15, 'maxScore' => 15, 'description' => 'Comprehensive portfolio indexing all 24 project milestones and thoughtful career growth reflection.'],
                    ['criterion' => 'Speaker Notes & Professional Delivery', 'title' => 'Speaker Notes & Professional Delivery', 'points' => 10, 'maxScore' => 10, 'description' => 'Detailed, professional speaker notes demonstrating executive communication readiness.'],
                ],
            ],
        ];
    }
}

