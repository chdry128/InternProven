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
     * Run the database seeds to install the complete 10-assignment Data Analysis & BI Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Locate and update the Data Analysis Internship record
            $internship = Internship::where('id', 'int_data_06')
                ->orWhere('slug', 'data-analysis-internship')
                ->firstOrFail();

            $internship->update([
                'title' => 'Data Analysis & Business Intelligence Internship',
                'slug' => 'data-analysis-internship',
                'discipline' => 'Data & Business Intelligence',
                'level' => 'Intermediate',
                'estimated_duration' => '8 weeks',
                'weekly_effort' => '8–10 hours per week',
                'total_tasks' => 10,
                'featured' => true,
                'recommended' => true,
                'instructor_name' => 'Pooja Karki',
                'instructor_title' => 'Lead Analytics Director',
                'instructor_organization' => 'Pathway Data Practice & Himalayan Analytics',
                'description' => 'An intensive 8-week virtual data analytics consulting simulation where you join Himalayan Retail Analytics as a Junior Data Analyst Intern. Guided by senior analytics mentors, you will audit and clean raw transactional data across Nepal retail branches, model relational databases in SQL, execute exploratory data analysis (EDA), compute executive retail KPIs, build an interactive management dashboard in Power BI or Looker Studio, investigate store and margin bottlenecks, and deliver a boardroom-ready Business Intelligence Capstone Project.',
                'learning_outcomes' => [
                    'Understand commercial retail problem briefs and translate management dilemmas into actionable analytical requirements',
                    'Execute systematic data profiling, audit anomalies, and build transparent data-cleaning decision logs',
                    'Design normalized relational SQL schemas and write complex queries utilizing aggregates, multi-table JOINs, and CTEs',
                    'Perform rigorous Exploratory Data Analysis (EDA) and calculate descriptive statistics to uncover sales trends',
                    'Compute core retail KPIs including Gross Margin %, AOV, Sales per Sq. Ft., and Return Rates with clear formulas',
                    'Construct interactive, executive-ready BI dashboards in Power BI Desktop, Looker Studio, or Excel with dynamic slicers',
                    'Conduct root-cause business investigations and deliver defensible, evidence-based commercial recommendations',
                ],
                'prerequisites' => [
                    'Basic numeracy and familiarity with spreadsheets (Microsoft Excel or Google Sheets)',
                    'Curiosity about data exploration, retail business models, and problem-solving',
                    'A computer capable of running spreadsheet software, a modern web browser, and optionally Python / SQL tools',
                ],
            ]);

            // 2. Define the exact 10 curriculum milestones
            $curriculum = $this->getCurriculumData($internship->id);
            $newCurriculumIds = array_column($curriculum, 'id');

            foreach ($curriculum as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // Remove obsolete placeholder tasks (task_data_11 .. task_data_24) with no submissions
            $tasksToDelete = Task::where('internship_id', $internship->id)
                ->whereNotIn('id', $newCurriculumIds)
                ->get();

            foreach ($tasksToDelete as $oldTask) {
                $hasSubs = Submission::where('task_id', $oldTask->id)->exists();
                if (!$hasSubs) {
                    $oldTask->delete();
                }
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
     * Complete curriculum data for all 10 assignments for Himalayan Retail Analytics.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // ASSIGNMENT 01 — Understand the Business & Analytics Requirements
            // =========================================================================
            [
                'id' => 'task_data_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Understand the Business & Analytics Requirements',
                'short_description' => 'Review the Himalayan Retail Analytics business brief, identify management objectives, formulate a KPI requirements specification, and establish analytical questions.',
                'background_context' => "Welcome to Himalayan Retail Analytics! You have joined our commercial analytics practice as a Junior Data Analyst Intern. Our enterprise operates physical boutiques across Nepal (Kathmandu, Lalitpur, Pokhara, Biratnagar, Butwal) and a central e-commerce channel.\n\nSupervisor Guidance from Pooja Karki (Lead Analytics Director):\n'Welcome to the team! Before writing SQL or building dashboards, a great analyst must understand the business. Study our client project brief and data dictionary. Management needs to know why regional branches are lagging, whether discounts are destroying profit margins, and which products are at risk of stockouts. Your first deliverable is a formal Business Requirements & KPI Specification document that will guide our 8-week analytics roadmap.'",
                'instructions' => "### Objective
Read the client brief, identify commercial objectives, define critical retail KPIs, formulate 5 core analytical research questions, and compile a Business Requirements Document.

### Supervisor Guidance
*\"Never jump directly into Python or SQL without a plan. Talk the language of business: What decisions will the CEO, CFO, and VP of Operations make with your analysis? Translate vague leadership goals into concrete mathematical metrics.\"* — **Pooja Karki, Lead Analytics Director**

### Why This Work Matters
Data without business context leads to useless charts. Specifying KPIs and analytical questions upfront ensures every query and dashboard directly drives executive decisions.

### Step-by-Step Instructions
1. **Review the Fictional Project Brief & Data Dictionary**:
   - Download *Himalayan_Retail_Analytics_Project_Brief.pdf* and *Himalayan_Retail_Analytics_Data_Dictionary.pdf*.
   - Note the store footprint (Kathmandu Flagship, Pulchowk, Pokhara Lakeside, Biratnagar, Butwal, and E-Commerce).
2. **Identify Core Stakeholder Objectives**:
   - Detail the primary goals of the CEO (revenue growth), CFO (margin protection and discount discipline), and VP Operations (store productivity and inventory safety).
3. **Construct the KPI Requirements Specification Table**:
   - Define at least 6 core retail metrics: Gross Sales Revenue (NPR), Net Gross Profit (NPR), Average Order Value (AOV), Gross Margin %, Sales per Square Foot, and Return/Cancellation Rate.
   - For each metric, document the business definition, mathematical formula, stakeholder, and reporting frequency.
4. **Formulate 5 Actionable Analytical Research Questions**:
   - Frame 5 specific hypotheses (e.g., category margin variations, regional branch differences, discount cannibalization, digital wallet ticket sizes, inventory lead-time buffers).
5. **Compile Your Deliverables**:
   - Use the downloadable *Business_Requirements_and_KPI_Specification_Template.docx* or format your own professional document.

### Deliverables
- Business Requirements Document (`PDF` or `DOCX`).
- KPI Requirements Specification Table (embedded in document or spreadsheet).

### Acceptance Criteria
- Thorough comprehension of Himalayan Retail Analytics store network and business model.
- At least 6 clearly defined retail KPIs with exact mathematical calculation formulas.
- Minimum of 5 well-formulated, objective analytical research questions.
- Executive-ready formatting and professional business English.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Business Requirements Document in PDF or DOCX',
                    'KPI Requirements Specification Table with exact formulas and business definitions',
                    '5 formulated analytical research questions for Himalayan Retail Analytics',
                ],
                'rubric' => [
                    ['criterion' => 'Business Problem Understanding', 'title' => 'Business Problem Understanding', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehension of Himalayan Retail Analytics store network, retail bottlenecks, and executive dilemmas.'],
                    ['criterion' => 'KPI & Metric Definitions', 'title' => 'KPI & Metric Definitions', 'points' => 25, 'maxScore' => 25, 'description' => 'Precision and commercial relevance of the 6+ retail metrics, mathematical formulas, and units.'],
                    ['criterion' => 'Analytical Research Questions', 'title' => 'Analytical Research Questions', 'points' => 25, 'maxScore' => 25, 'description' => 'Analytical depth and actionability of the 5 formulated research hypotheses.'],
                    ['criterion' => 'Documentation & Professional Presentation', 'title' => 'Documentation & Professional Presentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Polished layout, clear tabular presentation, and professional business communication.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Business Understanding',
                    'team' => 'Data & Business Intelligence',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Himalayan_Retail_Analytics_Project_Brief.pdf', 'title' => 'Project Brief & Scenario Overview (PDF)', 'size' => '22 KB'],
                        ['filename' => 'Himalayan_Retail_Analytics_Data_Dictionary.pdf', 'title' => 'Relational Data Dictionary (PDF)', 'size' => '24 KB'],
                        ['filename' => 'Business_Requirements_and_KPI_Specification_Template.docx', 'title' => 'Business Requirements & KPI Template (DOCX)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Harvard Business Review: How to Formulate Meaningful Business Metrics', 'url' => 'https://hbr.org/2012/09/a-more-rational-approach-to-new-product-development', 'type' => 'Strategy Guide'],
                        ['title' => 'Corporate Finance Institute: Core Retail KPI Formulas & Definitions', 'url' => 'https://corporatefinanceinstitute.com/resources/management/kpi-key-performance-indicator/', 'type' => 'Retail Metrics Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 02 — Explore and Audit the Dataset
            // =========================================================================
            [
                'id' => 'task_data_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Explore and Audit the Dataset',
                'short_description' => 'Inspect the 5 supplied relational datasets, profile structural dimensions, and identify data quality defects (duplicates, missing values, date format anomalies, casing errors).',
                'background_context' => "Before analyzing trends, data analysts must conduct a rigorous data quality audit. In the real world, commercial data is rarely clean.\n\nSupervisor Guidance from Pooja Karki:\n'We have provided our 5 core operational datasets for Himalayan Retail Analytics: Sales Transactions (~726 rows), Product Catalogue (40 SKUs), Store Locations (6 branches), Customers (120 profiles), and Warehouse Inventory (40 records). Deliberate data quality issues have been discovered in these records. Your task is to profile each table, quantify missing values, detect duplicate orders, flag inconsistent date formats and text casing, and document your findings in a structured Dataset Audit Workbook.'",
                'instructions' => "### Objective
Inspect the supplied relational datasets, identify schema structures, audit missing and anomalous entries, detect duplicate records, and compile a Data Quality Audit Report.

### Supervisor Guidance
*\"A data audit is like a financial audit: be methodical. Don't just say 'some dates are wrong'. Tell me: exactly how many rows use DD/MM/YYYY vs YYYY-MM-DD? Which order IDs are duplicated? How many transactions have blank customer IDs? Quantify every finding.\"* — **Pooja Karki, Lead Analytics Director**

### Step-by-Step Instructions
1. **Download the 5 Raw Datasets**:
   - `himalayan_retail_sales_transactions.csv` (or `.xlsx`)
   - `himalayan_retail_product_catalogue.csv`
   - `himalayan_retail_stores.csv`
   - `himalayan_retail_customers.csv`
   - `himalayan_retail_inventory.csv`
2. **Profile Dataset Dimensions & Types**:
   - Record total rows, total columns, and native data types for each table.
3. **Conduct Anomaly & Quality Audits**:
   - **Duplicate Records**: Scan `sales_transactions` for duplicate `order_id` values.
   - **Missing Values**: Count nulls in `customer_id` and `payment_method`.
   - **Date Inconsistencies**: Identify mixed date formatting (`YYYY-MM-DD` vs `DD/MM/YYYY`).
   - **Text Casing Variations**: Examine `product_category` and `payment_method` for uppercase/lowercase inconsistencies.
   - **Numeric Outliers**: Identify anomalous values (e.g. Order ORD_01312 with an 85% discount).
4. **Compile the Audit Deliverables**:
   - Populate *Dataset_Audit_and_Data_Quality_Workbook.xlsx*.
   - Author a 2-3 page Data Quality Findings Summary Report (`PDF` or `DOCX`).

### Deliverables
- Dataset Audit Workbook in `XLSX` format with formula calculations and summary counts.
- Data Quality Findings Summary Report in `PDF` or `DOCX`.

### Acceptance Criteria
- Complete profiling across all 5 supplied relational datasets.
- Accurate identification and quantification of duplicate rows, nulls, date formats, and casing anomalies.
- Clear assessment of analytical risks if data were analyzed without cleaning.
- Structured spreadsheet layout with professional formatting.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Dataset Audit Workbook in XLSX with quantitative quality metrics',
                    'Data Quality Findings Summary Report in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Profiling & Structural Inspection', 'title' => 'Profiling & Structural Inspection', 'points' => 25, 'maxScore' => 25, 'description' => 'Completeness of structural profiling (row counts, column types, primary keys) across all 5 tables.'],
                    ['criterion' => 'Identification of Data Anomalies & Duplicates', 'title' => 'Identification of Data Anomalies & Duplicates', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in isolating duplicate order IDs, casing inconsistencies, and discount outliers.'],
                    ['criterion' => 'Missing Value & Outlier Assessment', 'title' => 'Missing Value & Outlier Assessment', 'points' => 25, 'maxScore' => 25, 'description' => 'Accurate count of null customer keys, unrecorded payment channels, and impact evaluation.'],
                    ['criterion' => 'Audit Documentation & Reporting', 'title' => 'Audit Documentation & Reporting', 'points' => 20, 'maxScore' => 20, 'description' => 'Clarity, professional formatting, and executive summary of data hygiene risks.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Data Profiling & Quality Audit',
                    'team' => 'Data & Business Intelligence',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.xlsx', '.xls', '.pdf', '.docx'],
                    'accepted_link_types' => ['sheets', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'himalayan_retail_sales_transactions.xlsx', 'title' => 'Sales Transactions Dataset (XLSX)', 'size' => '38 KB'],
                        ['filename' => 'himalayan_retail_product_catalogue.xlsx', 'title' => 'Product Catalogue Dataset (XLSX)', 'size' => '16 KB'],
                        ['filename' => 'himalayan_retail_stores.xlsx', 'title' => 'Store Locations Dataset (XLSX)', 'size' => '14 KB'],
                        ['filename' => 'himalayan_retail_customers.xlsx', 'title' => 'Customer Profiles Dataset (XLSX)', 'size' => '20 KB'],
                        ['filename' => 'himalayan_retail_inventory.xlsx', 'title' => 'Warehouse Inventory Dataset (XLSX)', 'size' => '16 KB'],
                        ['filename' => 'Dataset_Audit_and_Data_Quality_Workbook.xlsx', 'title' => 'Dataset Audit Workbook Template (XLSX)', 'size' => '15 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'DataCamp: Framework for Data Quality Auditing and Profiling', 'url' => 'https://www.datacamp.com/blog/data-profiling-guide', 'type' => 'Data Quality Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 03 — Clean and Prepare Business Data
            // =========================================================================
            [
                'id' => 'task_data_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Clean and Prepare Business Data',
                'short_description' => 'Execute systematic data transformation and hygiene using Excel or Python, deduplicate records, standardize dates and text casing, and maintain a Data Cleaning Decision Log.',
                'background_context' => "Data cleaning is where good analysts prove their value. However, enterprise data teams never clean data silently; every transformation decision must be documented for auditability and reproducibility.\n\nSupervisor Guidance from Pooja Karki:\n'Use Excel, Google Sheets, or Python (Pandas) to clean our transactional dataset. Remove the duplicate rows, standardize all dates to ISO YYYY-MM-DD, impute missing customer keys as \"CUST_GUEST\", normalize product category text to proper title casing, and resolve payment method inconsistencies. Record every action in your Data Cleaning Decision Log so any auditor can reproduce your steps.'",
                'instructions' => "### Objective
Execute systematic data cleaning and transformation, produce a validated clean dataset, and document all cleaning decisions in a reproducible log.

### Supervisor Guidance
*\"Reproducibility is paramount. If another analyst takes your raw dataset and reads your cleaning log, they must be able to reproduce your exact cleaned output row for row.\"* — **Pooja Karki, Lead Analytics Director**

### Step-by-Step Instructions
1. **Deduplicate Records**:
   - Identify and remove the 6 exact duplicate order rows from `sales_transactions`, reducing the record count to unique transactions.
2. **Standardize Date Formats**:
   - Convert all date strings to standard ISO `YYYY-MM-DD` format. Verify that month and day values were not inadvertently swapped during parsing.
3. **Handle Missing Values & Imputation**:
   - For walk-in retail transactions with blank `customer_id`, impute with the synthetic foreign key `'CUST_GUEST'`.
   - For in-store cash transactions with missing `payment_method`, impute with `'Cash'`.
4. **Standardize Text Casing & Strings**:
   - Apply proper title casing to `product_category` (e.g. 'ORGANIC TEA' -> 'Organic Teas & Herbs').
   - Standardize payment method strings to a clean taxonomy (e.g. 'Fonepay QR', 'Cash', 'Khalti', 'E-Sewa', 'Credit/Debit Card').
5. **Verify Data Integrity**:
   - Recalculate revenue: `(quantity * unit_price) * (1 - discount_percent/100)`.
   - Recalculate gross profit: `revenue - (quantity * unit_cost)`.
6. **Maintain the Data Cleaning Decision Log**:
   - Document Step ID, target table, affected column, issue description, action taken, tool used, and verification check.

### Deliverables
- Cleaned Sales Transactions Dataset in `CSV` or `XLSX` format.
- Completed Data Cleaning Decision Log in `XLSX` or `PDF`.
- Optional Python data cleaning script (`.py` or `.ipynb`).

### Acceptance Criteria
- Cleaned dataset free of duplicate records, invalid date formats, and casing anomalies.
- Preservation of original row counts aside from verified duplicates.
- Complete, transparent Data Cleaning Decision Log documenting every transformation.
- Mathematical integrity of revenue and gross profit columns.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Cleaned Sales Transactions dataset in CSV or XLSX format',
                    'Completed Data Cleaning Decision Log in XLSX or PDF',
                    'Optional Python cleaning script (.py / .ipynb) or Excel formulas',
                ],
                'rubric' => [
                    ['criterion' => 'Data Hygiene & Deduplication', 'title' => 'Data Hygiene & Deduplication', 'points' => 30, 'maxScore' => 30, 'description' => 'Successful removal of duplicate rows and preservation of valid underlying transactional records.'],
                    ['criterion' => 'Standardization & Type Transformation', 'title' => 'Standardization & Type Transformation', 'points' => 25, 'maxScore' => 25, 'description' => 'Uniform conversion of dates to ISO YYYY-MM-DD and standardized text casing across categories.'],
                    ['criterion' => 'Missing Value Treatment & Imputation Logic', 'title' => 'Missing Value Treatment & Imputation Logic', 'points' => 25, 'maxScore' => 25, 'description' => 'Sound business logic applied to impute walk-in customer keys and payment methods without data loss.'],
                    ['criterion' => 'Data Cleaning Log & Reproducibility', 'title' => 'Data Cleaning Log & Reproducibility', 'points' => 20, 'maxScore' => 20, 'description' => 'Completeness, auditability, and clarity of the Data Cleaning Decision Log.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — Data Cleaning & Transformation',
                    'team' => 'Data & Business Intelligence',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.xlsx', '.xls', '.csv', '.pdf', '.zip'],
                    'accepted_link_types' => ['github', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Data_Cleaning_Decision_Log_Template.xlsx', 'title' => 'Data Cleaning Decision Log Template (XLSX)', 'size' => '14 KB'],
                        ['filename' => 'himalayan_retail_sales_transactions.csv', 'title' => 'Raw Sales Transactions (CSV)', 'size' => '36 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Pandas Official Documentation: Working with Missing Data', 'url' => 'https://pandas.pydata.org/docs/user_guide/missing_data.html', 'type' => 'Technical Documentation'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 04 — Build a Relational Database and Write SQL Queries
            // =========================================================================
            [
                'id' => 'task_data_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Build a Relational Database and Write SQL Queries',
                'short_description' => 'Design normalized relational schema tables, establish foreign key constraints, import data into MySQL or PostgreSQL/SQLite, and author analytical SQL queries.',
                'background_context' => "SQL is the universal language of business data retrieval. Modern data analysts must know how to model relational tables, enforce primary and foreign key constraints, and write performant queries joining multiple dimensions.\n\nSupervisor Guidance from Pooja Karki:\n'Create a relational database structure for Himalayan Retail Analytics. Define your DDL for stores, products, customers, and sales_transactions. Then write SQL queries to answer critical management questions: total revenue and AOV by store, product profitability margins by department, monthly sales trends, and high-value customer segmentation. Submit your .sql file alongside query execution results.'",
                'instructions' => "### Objective
Create relational DDL tables with primary and foreign key constraints, import the cleaned datasets, author analytical SQL queries, and document query execution results.

### Supervisor Guidance
*\"Show me your SQL craftsmanship. Use clear uppercase SQL keywords, meaningful column aliases, sensible table aliases, and proper indentation. Avoid SELECT *; specify only the columns required for the business question.\"* — **Pooja Karki, Lead Analytics Director**

### Step-by-Step Instructions
1. **Design Relational Database Schema**:
   - Create tables: `stores` (PK: `store_id`), `products` (PK: `product_id`), `customers` (PK: `customer_id`), and `sales_transactions` (PK: `order_id`).
   - Define appropriate data types and foreign key relationships.
2. **Import Cleaned Data**:
   - Import the cleaned CSV records into MySQL, PostgreSQL, or SQLite.
3. **Author Core Business SQL Queries**:
   - **Query 1 (Store Performance)**: Calculate total orders, gross revenue, AOV, and revenue per square foot for each store using a multi-table `JOIN`.
   - **Query 2 (Category Profitability)**: Aggregate units sold, revenue, gross profit, and calculate gross margin percentage by product category.
   - **Query 3 (Monthly Trend)**: Group completed sales by month (`YYYY-MM`) and track revenue trajectory over 12 months.
   - **Query 4 (Customer Tiers & Loyalty)**: Analyze average spend and order frequency across loyalty tiers (Bronze, Silver, Gold, Platinum).
   - **Query 5 (Conditional Logic / CASE)**: Use `CASE WHEN discount_percent > 10 THEN 'High Discount' ELSE 'Standard'` to evaluate discount volume vs margin.
4. **Compile Deliverables**:
   - Save your complete SQL script (`.sql`).
   - Export query output tables to `CSV` or compile screenshots and query explanations into a `PDF`.

### Deliverables
- SQL script file containing DDL schema and analytical queries (`.sql` or `.txt`).
- Query execution results document in `PDF` or `CSV` format.

### Acceptance Criteria
- Valid SQL DDL defining primary keys, foreign keys, and appropriate data types.
- Minimum of 5 analytical queries utilizing multi-table JOINs, aggregates, GROUP BY, and CASE logic.
- Verifiable query output results matching underlying cleaned data.
- Well-commented SQL code adhering to professional indentation and styling standards.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'code',
                'deliverables' => [
                    'SQL script file with DDL schema and business queries (.sql or text)',
                    'Query execution results and output verification in PDF or CSV format',
                ],
                'rubric' => [
                    ['criterion' => 'Relational Schema Design & DDL', 'title' => 'Relational Schema Design & DDL', 'points' => 25, 'maxScore' => 25, 'description' => 'Quality of table definitions, primary/foreign key constraints, and normalized architecture.'],
                    ['criterion' => 'Complex Multi-Table SQL Joins', 'title' => 'Complex Multi-Table SQL Joins', 'points' => 25, 'maxScore' => 25, 'description' => 'Correct implementation of INNER and LEFT JOINs connecting fact and dimension tables.'],
                    ['criterion' => 'Aggregation, Grouping & CASE Logic', 'title' => 'Aggregation, Grouping & CASE Logic', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate use of SUM, COUNT, AVG, GROUP BY, HAVING, and CASE conditional statements.'],
                    ['criterion' => 'Query Efficiency & Execution Results', 'title' => 'Query Efficiency & Execution Results', 'points' => 20, 'maxScore' => 20, 'description' => 'Clean execution results, meaningful column aliases, and professional SQL formatting.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Relational SQL Modeling',
                    'team' => 'Data & Business Intelligence',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.sql', '.txt', '.pdf', '.zip'],
                    'accepted_link_types' => ['github', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Himalayan_Retail_Relational_Schema_and_Queries_Starter.sql', 'title' => 'SQL Schema & Starter Queries (.sql)', 'size' => '16 KB'],
                        ['filename' => 'Himalayan_Retail_Analytics_Data_Dictionary.pdf', 'title' => 'Relational Data Dictionary (PDF)', 'size' => '24 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'MySQL Official Reference Manual: SELECT & Aggregate Syntax', 'url' => 'https://dev.mysql.com/doc/refman/8.0/en/select.html', 'type' => 'Technical Documentation'],
                        ['title' => 'Mode Analytics: Advanced SQL Joins & Window Functions Tutorial', 'url' => 'https://mode.com/sql-tutorial/sql-joins/', 'type' => 'SQL Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 05 — Perform Exploratory Data Analysis
            // =========================================================================
            [
                'id' => 'task_data_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Perform Exploratory Data Analysis',
                'short_description' => 'Conduct Exploratory Data Analysis (EDA) across sales, categories, regional stores, and customer demographics, compute descriptive statistics, and build at least 4 visualizations.',
                'background_context' => "Exploratory Data Analysis (EDA) enables analysts to understand the shape, distribution, and central tendencies of business data before building final reports.\n\nSupervisor Guidance from Pooja Karki:\n'Use Excel, Google Sheets, or Python (Matplotlib / Seaborn) to explore the cleaned data. Calculate summary statistics (mean, median, standard deviation, interquartile range) for revenue and order quantities. Build at least 4 meaningful visualizations: sales trends over time, category revenue distributions, regional store performance, and payment method adoption. Write an analytical report summarizing your visual discoveries.'",
                'instructions' => "### Objective
Execute exploratory data analysis, compute descriptive statistics, produce at least 4 clean charts with proper labeling, and author an analytical findings report.

### Supervisor Guidance
*\"A chart without axis labels, units, and callouts is incomplete. When presenting revenue in Nepalese Rupees, state 'Revenue (NPR in Thousands)' clearly. Highlight the key takeaway on the chart itself so an executive understands the story in five seconds.\"* — **Pooja Karki, Lead Analytics Director**

### Step-by-Step Instructions
1. **Compute Descriptive Statistics**:
   - Calculate mean, median, standard deviation, min, max, and percentiles (25th, 75th) for `revenue_npr`, `gross_profit_npr`, and `quantity`.
   - Contrast mean vs median revenue to assess skewness caused by high-ticket cashmere and handicraft sales.
2. **Generate At Least 4 Meaningful Visualizations**:
   - **Chart 1 (Time Trend)**: Monthly sales and gross profit trajectory across 2023.
   - **Chart 2 (Category Breakdown)**: Clustered column or bar chart comparing revenue vs gross profit across the 5 departments.
   - **Chart 3 (Store Comparison)**: Horizontal bar chart showing revenue contributions by store branch.
   - **Chart 4 (Customer Distribution)**: Box plot or distribution histogram of transaction spend across customer age groups or loyalty tiers.
3. **Interpret Key Business Patterns**:
   - Which month showed the steepest growth spike? (Examine Dashain / Tihar festival season).
   - Which category exhibits high volume but narrow profit margins?
4. **Compile the EDA Report**:
   - Write a 3-4 page Exploratory Data Analysis Report (`PDF`) incorporating embedded charts and analytical interpretations.

### Deliverables
- Exploratory Data Analysis Report in `PDF` format (incorporating 4+ charts and statistical tables).
- Analysis Workbook (`XLSX`) or Python Jupyter Notebook (`.ipynb` / `.py`).

### Acceptance Criteria
- Comprehensive calculation of descriptive statistics (mean, median, standard deviation, IQR).
- Minimum of 4 clean, properly formatted charts with labeled axes, titles, and legends.
- Insightful narrative connecting statistical distributions to retail business reality.
- Professional document presentation.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Exploratory Data Analysis Report in PDF format with 4+ charts and narrative',
                    'Analysis workbook in XLSX or Python Jupyter Notebook (.ipynb / .py)',
                ],
                'rubric' => [
                    ['criterion' => 'Descriptive Statistics & Distribution Analysis', 'title' => 'Descriptive Statistics & Distribution Analysis', 'points' => 25, 'maxScore' => 25, 'description' => 'Accurate computation of central tendency, variance, and skewness across commercial variables.'],
                    ['criterion' => 'Data Visualization Quality (4+ Charts)', 'title' => 'Data Visualization Quality (4+ Charts)', 'points' => 30, 'maxScore' => 30, 'description' => 'Visual clarity, color palette, labeled axes, and appropriateness of the 4+ generated charts.'],
                    ['criterion' => 'Pattern & Correlation Identification', 'title' => 'Pattern & Correlation Identification', 'points' => 25, 'maxScore' => 25, 'description' => 'Depth of insight regarding seasonal spikes, category margin gaps, and store differences.'],
                    ['criterion' => 'Analytical Narrative & Presentation', 'title' => 'Analytical Narrative & Presentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Executive readability, structured headings, and professional analytical writing.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 5 — Exploratory Data Analysis (EDA)',
                    'team' => 'Data & Business Intelligence',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.xlsx', '.xls', '.zip'],
                    'accepted_link_types' => ['github', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Exploratory_Data_Analysis_Template.ipynb', 'title' => 'Python EDA Jupyter Notebook Starter (.ipynb)', 'size' => '15 KB'],
                        ['filename' => 'himalayan_retail_sales_transactions.csv', 'title' => 'Cleaned Sales Dataset (CSV)', 'size' => '36 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Matplotlib User Guide: Building Clean Visualizations', 'url' => 'https://matplotlib.org/stable/tutorials/index.html', 'type' => 'Technical Documentation'],
                        ['title' => 'Seaborn Tutorial: Statistical Data Visualization in Python', 'url' => 'https://seaborn.pydata.org/tutorial.html', 'type' => 'Data Visualization Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 06 — Analyze Business KPIs
            // =========================================================================
            [
                'id' => 'task_data_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Analyze Business KPIs',
                'short_description' => 'Compute and evaluate core retail performance indicators (Gross Revenue, Net Gross Profit, AOV, Gross Margin %, Sales per Square Foot, Return Rate), and draft an Executive KPI Report.',
                'background_context' => "Key Performance Indicators (KPIs) provide leadership with an ongoing scorecard of commercial health. Analysts must not only calculate metrics correctly, but also interpret what variances mean for profitability.\n\nSupervisor Guidance from Pooja Karki:\n'Compute our enterprise retail KPI suite using our cleaned sales and store datasets. Build a calculation model in Excel or Python. Calculate overall enterprise numbers and segment them by store branch and product category. For each metric, document the exact formula used, evaluate whether it meets management benchmarks, and write a concise Executive KPI Interpretation Report.'",
                'instructions' => "### Objective
Calculate core retail business metrics, analyze variances across store branches and product categories, document formulas, and author an Executive KPI Interpretation Report.

### Supervisor Guidance
*\"Don't just report numbers; explain the commercial reality behind them. If Gross Margin is 46% against a 48% target, why? Was it caused by 20% discounts on apparel, or higher raw tea procurement costs? Give management actionable explanations.\"* — **Pooja Karki, Lead Analytics Director**

### Step-by-Step Instructions
1. **Compute Enterprise Financial KPIs**:
   - Total Gross Revenue (NPR)
   - Net Gross Profit (NPR)
   - Overall Gross Margin %
2. **Compute Store Operational & Efficiency KPIs**:
   - Average Order Value (AOV) by store branch
   - Total completed transactions vs returned/cancelled orders
   - Sales per Square Foot for all 5 physical stores: `Store Revenue / Square Footage`
3. **Compute Merchandising & Marketing KPIs**:
   - Category gross margin percentage comparison
   - Return / Cancellation rate percentage by channel (In-Store vs Online Portal)
4. **Build the KPI Calculation Model**:
   - Populate *Retail_KPI_Calculation_Model.xlsx* with automated formulas.
5. **Author Executive KPI Interpretation Report**:
   - Draft a 2-3 page executive memorandum (`PDF` or `DOCX`) explaining performance highlights, underperforming metrics, and strategic takeaways.

### Deliverables
- KPI Calculation Workbook in `XLSX` format with transparent formulas.
- Executive KPI Interpretation Report in `PDF` or `DOCX`.

### Acceptance Criteria
- Exact mathematical calculation of all 6 core retail KPIs.
- Segmented breakdown across physical stores, online portal, and departments.
- Clear documentation of formulas, data sources, and underlying assumptions.
- Actionable executive interpretation grounded in commercial retail logic.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'KPI Calculation Workbook in XLSX format with automated formulas',
                    'Executive KPI Interpretation Report in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Calculation Accuracy & Mathematical Rigor', 'title' => 'Calculation Accuracy & Mathematical Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision of KPI formulas, sums, averages, percentages, and store productivity ratios.'],
                    ['criterion' => 'Completeness of Retail KPI Suite', 'title' => 'Completeness of Retail KPI Suite', 'points' => 25, 'maxScore' => 25, 'description' => 'Coverage of revenue, gross profit, margin %, AOV, sales/sq.ft, and return rates.'],
                    ['criterion' => 'Formula Transparency & Documentation', 'title' => 'Formula Transparency & Documentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear mathematical notation, cell references, and definition of metrics.'],
                    ['criterion' => 'Commercial Interpretation & Insights', 'title' => 'Commercial Interpretation & Insights', 'points' => 25, 'maxScore' => 25, 'description' => 'Quality of business commentary explaining variances and strategic implications for management.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 6 — KPI Modeling & Performance Analytics',
                    'team' => 'Data & Business Intelligence',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.xlsx', '.xls', '.pdf', '.docx'],
                    'accepted_link_types' => ['sheets', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Retail_KPI_Calculation_Model.xlsx', 'title' => 'Retail KPI Calculation Model (XLSX)', 'size' => '16 KB'],
                        ['filename' => 'himalayan_retail_sales_transactions.xlsx', 'title' => 'Cleaned Sales Transactions (XLSX)', 'size' => '38 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Corporate Finance Institute: Retail Sales per Square Foot Guide', 'url' => 'https://corporatefinanceinstitute.com/resources/commercial-lending/sales-per-square-foot/', 'type' => 'Retail Metrics Reference'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 07 — Build an Interactive Business Dashboard
            // =========================================================================
            [
                'id' => 'task_data_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Build an Interactive Business Dashboard',
                'short_description' => 'Create a dynamic executive management dashboard in Power BI Desktop, Looker Studio, or Excel Dashboards, incorporating KPI scorecards, visual charts, and interactive slicers.',
                'background_context' => "Modern executives do not read static rows of numbers; they rely on interactive business intelligence dashboards to monitor organizational performance.\n\nSupervisor Guidance from Pooja Karki:\n'Build an interactive dashboard using Microsoft Power BI Desktop, Google Looker Studio, or advanced Excel Dashboard techniques. Include top-level KPI scorecards, a 12-month sales trend chart, a category profitability matrix, and regional store rankings. Provide interactive slicers for date ranges, store branches, and product categories so leadership can filter metrics in real time. Accompany your dashboard with a short User Guide.'",
                'instructions' => "### Objective
Design an intuitive, interactive management dashboard using free BI tools, configure dynamic cross-filtering slicers, capture visual screenshots, and compile a Dashboard User Guide.

### Supervisor Guidance
*\"Design with executive empathy. Keep clutter to a minimum. Use consistent margins and a professional color scheme. Slicers should be placed logically on the top or left. When an executive clicks 'Pokhara Lakeside', the entire dashboard should respond immediately.\"* — **Pooja Karki, Lead Analytics Director**

### Step-by-Step Instructions
1. **Select Your Dashboard Platform**:
   - Option A: Microsoft Power BI Desktop (Free Windows tool).
   - Option B: Google Looker Studio (Free browser-based BI tool).
   - Option C: Microsoft Excel Interactive Dashboard (PivotTables, Slicers, and Charts).
2. **Design the Executive Layout**:
   - **Header & KPI Scorecards**: Total Gross Revenue (NPR), Gross Profit (NPR), Total Orders, AOV (NPR), and Gross Margin %.
   - **Visual 1**: 12-Month Sales & Gross Profit Line/Column Chart.
   - **Visual 2**: Category Revenue & Profitability Clustered Bar Chart.
   - **Visual 3**: Regional Store Revenue Rankings (Horizontal Bar or Map).
   - **Visual 4**: Payment Channel & Customer Tier Breakdown.
3. **Configure Interactive Slicers**:
   - Date range selector / Quarterly slider.
   - Store Location dropdown filter.
   - Product Category multi-select slicer.
   - Ensure all charts update dynamically upon filter selection.
4. **Compile the User Guide & Deliverables**:
   - Export dashboard screenshots showing default and filtered states.
   - Draft a 2-page Dashboard User Guide (`PDF` or `DOCX`) explaining layout, visual definitions, and filter interactions.
   - Submit your dashboard file (`.pbix` / `.xlsx`) or provide an active public Looker Studio / Web link.

### Deliverables
- Dashboard file (`.pbix` or `.xlsx`) OR accessible public dashboard link (Looker Studio / Web).
- Dashboard User Guide and Screenshot Document in `PDF` format.

### Acceptance Criteria
- Functional interactive dashboard displaying all 5 required KPI scorecards and 4 analytical visuals.
- Working dynamic slicers (Date, Store, Category) that cross-filter underlying charts.
- Polished, professional UI styling following cohesive corporate color guidelines.
- Clear user guide explaining interactive filtering and visual interpretations.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Dashboard file (.pbix / .xlsx) or accessible public dashboard sharing link',
                    'Dashboard User Guide and visual screenshot document in PDF format',
                ],
                'rubric' => [
                    ['criterion' => 'Information Architecture & UI Layout', 'title' => 'Information Architecture & UI Layout', 'points' => 25, 'maxScore' => 25, 'description' => 'Visual hierarchy, scorecard placement, cleanliness, and executive-level aesthetic design.'],
                    ['criterion' => 'Interactivity, Filters & Dynamic Slicers', 'title' => 'Interactivity, Filters & Dynamic Slicers', 'points' => 25, 'maxScore' => 25, 'description' => 'Functionality of interactive slicers (date, store, category) and seamless cross-filtering.'],
                    ['criterion' => 'Visual Storytelling & Chart Selection', 'title' => 'Visual Storytelling & Chart Selection', 'points' => 25, 'maxScore' => 25, 'description' => 'Appropriateness of chart types chosen to communicate trends, comparisons, and shares.'],
                    ['criterion' => 'Usability & Executive User Guide', 'title' => 'Usability & Executive User Guide', 'points' => 25, 'maxScore' => 25, 'description' => 'Clarity of documentation, user navigation instructions, and visual explanation.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 6 — Business Intelligence Dashboards',
                    'team' => 'Data & Business Intelligence',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.pbix', '.xlsx', '.zip', '.docx'],
                    'accepted_link_types' => ['looker', 'powerbi', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Dashboard_User_Guide_and_Mockup_Template.docx', 'title' => 'Dashboard User Guide & Layout Template (DOCX)', 'size' => '14 KB'],
                        ['filename' => 'himalayan_retail_sales_transactions.csv', 'title' => 'Cleaned Sales Transactions (CSV)', 'size' => '36 KB'],
                        ['filename' => 'himalayan_retail_stores.csv', 'title' => 'Store Locations Dimension (CSV)', 'size' => '12 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Microsoft Power BI Documentation: Get Started with Power BI Desktop', 'url' => 'https://learn.microsoft.com/en-us/power-bi/fundamentals/desktop-getting-started', 'type' => 'BI Documentation'],
                        ['title' => 'Google Looker Studio Help Center: Quick Start Guide', 'url' => 'https://support.google.com/looker-studio/answer/6283323', 'type' => 'BI Documentation'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 08 — Investigate Business Problems
            // =========================================================================
            [
                'id' => 'task_data_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Investigate Business Problems',
                'short_description' => 'Conduct root-cause quantitative investigations into 4 critical operational dilemmas: product margin erosion, regional store gaps, discount cannibalization, and inventory stockout risks.',
                'background_context' => "A junior analyst becomes indispensable when they can dig beneath top-line numbers and uncover the root causes of business failure.\n\nSupervisor Guidance from Pooja Karki:\n'Leadership has presented us with 4 specific operational headaches: (1) Why are textile margins compressing despite strong sales volume? (2) Why are Butwal and Biratnagar lagging far behind Kathmandu and Pokhara? (3) Are 20% discounts expanding profit or just giving away margin? (4) Which fast-selling teas are in danger of stockout? Conduct quantitative investigations, substantiate every claim with data tables, and author a Root-Cause Investigation Memorandum.'",
                'instructions' => "### Objective
Execute deep-dive root-cause analysis on 4 management dilemmas, substantiate findings with empirical evidence, and author a strategic recommendations memorandum.

### Supervisor Guidance
*\"Don't just point out problems; provide actionable solutions. If Butwal is underperforming because local customers don't buy expensive religious Thangkas, recommend what products they DO buy. Support every recommendation with numbers.\"* — **Pooja Karki, Lead Analytics Director**

### Step-by-Step Instructions
1. **Investigate Dilemma 1 — Product Margin Compression**:
   - Compare gross margins between Handcrafted Textiles (36%) and Organic Teas (58%).
   - Identify cost increases in wool and cashmere supplies that were not passed on to retail prices.
2. **Investigate Dilemma 2 — Regional Underperformance (Butwal & Biratnagar)**:
   - Compare sales per square foot and product mix across branches.
   - Show that Butwal suffered from dead stock in high-end handicrafts, whereas Kathmandu and Pokhara benefited from tourist footfall and corporate gift hampers.
3. **Investigate Dilemma 3 — Promotional Discount Cannibalization**:
   - Compare gross profit dollars generated on transactions with 0% vs 10% vs 20% discounts.
   - Prove whether 20% discounts generated sufficient incremental volume to compensate for lost profit.
4. **Investigate Dilemma 4 — Supply Chain & Stockout Risks**:
   - Join `inventory` with average daily sales rates.
   - Identify top 5 SKUs where current inventory will run out before supplier lead time.
5. **Compile the Investigation Memorandum**:
   - Populate *Business_Problem_Investigation_Memo_Template.docx*.
   - Include supporting calculation tables and charts in an accompanying spreadsheet or Python notebook.

### Deliverables
- Root-Cause Findings & Strategic Recommendations Memorandum in `PDF` or `DOCX`.
- Business Investigation Workbook (`XLSX`) or Python notebook (`.ipynb` / `.py`).

### Acceptance Criteria
- Thorough quantitative investigation covering all 4 specified business dilemmas.
- Empirical proof (tables, calculations, formulas) supporting every diagnostic conclusion.
- Feasible, practical operational recommendations tailored to Nepal retail conditions.
- Executive memo structure with professional business English.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Root-Cause Findings & Recommendations Memorandum in PDF or DOCX',
                    'Business Investigation Workbook in XLSX or Python Notebook (.ipynb / .py)',
                ],
                'rubric' => [
                    ['criterion' => 'Root-Cause Methodological Rigor', 'title' => 'Root-Cause Methodological Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Depth of diagnostic analysis isolating true drivers of margin loss, regional gaps, and stockouts.'],
                    ['criterion' => 'Quantitative Evidence & Proof', 'title' => 'Quantitative Evidence & Proof', 'points' => 25, 'maxScore' => 25, 'description' => 'Use of verified calculation tables, cross-tabulations, and data comparisons to support findings.'],
                    ['criterion' => 'Feasibility of Recommended Solutions', 'title' => 'Feasibility of Recommended Solutions', 'points' => 25, 'maxScore' => 25, 'description' => 'Actionability, commercial practicality, and financial realism of proposed interventions.'],
                    ['criterion' => 'Executive Report Presentation', 'title' => 'Executive Report Presentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Professional memorandum structure, concise executive summaries, and clear headings.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 7 — Diagnostic Analytics & Root-Cause Analysis',
                    'team' => 'Data & Business Intelligence',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.xlsx', '.xls', '.zip'],
                    'accepted_link_types' => ['github', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Business_Problem_Investigation_Memo_Template.docx', 'title' => 'Investigation Memorandum Template (DOCX)', 'size' => '14 KB'],
                        ['filename' => 'himalayan_retail_inventory.xlsx', 'title' => 'Warehouse Inventory Status Dataset (XLSX)', 'size' => '16 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'MindTools: Root Cause Analysis & The 5 Whys Technique', 'url' => 'https://www.mindtools.com/pages/article/newTMC_80.htm', 'type' => 'Problem Solving Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 09 — Prepare an Executive Analytics Presentation
            // =========================================================================
            [
                'id' => 'task_data_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'Prepare an Executive Analytics Presentation',
                'short_description' => 'Synthesize analytical findings, visual evidence, and operational roadmaps into a compelling 10–14 slide presentation deck for the CEO, CFO, and leadership board.',
                'background_context' => "The final hurdle of any analytics project is executive communication. Senior decision-makers do not have time to read 50-page technical documents; they make decisions based on clear, visual slide presentations.\n\nSupervisor Guidance from Pooja Karki:\n'Transform your research into an executive slide deck. Cover the business background, data methodology, 2023 sales & margin performance, store benchmarking, diagnostic problem discoveries, dashboard showcase, and your 90-day action plan. Keep slides clean, visual, and concise. Your goal is to convince leadership to implement your recommendations.'",
                'instructions' => "### Objective
Design a formal 10-14 slide executive presentation deck translating analytical findings into clear business storytelling, visual proof, and strategic action plans.

### Supervisor Guidance
*\"Follow the 10-20-30 presentation rule. Don't crowd slides with walls of text. Use prominent KPI callout cards, clean chart graphics, and bold bullet points highlighting what management needs to do tomorrow morning.\"* — **Pooja Karki, Lead Analytics Director**

### Step-by-Step Instructions
1. **Structure Your 12-Slide Deck**:
   - Slide 1: Title Slide & Engagement Context.
   - Slide 2: Executive Summary & Performance Scorecard (NPR 2.48M Revenue, 46% Margin).
   - Slide 3: Store Network Benchmarking (Kathmandu/Pokhara vs Regional Outlets).
   - Slide 4: Department & Category Profitability Matrix (Teas vs Textiles vs Handicrafts).
   - Slide 5: Root-Cause: The Butwal & Biratnagar Store Dilemma.
   - Slide 6: The Discount Dilemma: Does 20% Off Actually Expand Net Margin?
   - Slide 7: Supply Chain Vulnerabilities & Inventory Lead-Time Bottlenecks.
   - Slide 8: Customer Lifetime Value & Digital Payment Adoption (Fonepay/Khalti).
   - Slide 9: Interactive BI Dashboard Showcase & Executive KPI Monitor.
   - Slide 10: Strategic Recommendations: 4 High-Impact Interventions.
   - Slide 11: 90-Day Implementation Roadmap & Projected Margin Gains.
   - Slide 12: Appendix & Data Governance Disclosures.
2. **Apply Executive Design Standards**:
   - Use high-contrast corporate typography, consistent color branding, and prominent numbers.
   - Embed actual visual charts produced in previous assignments.
3. **Compile Your Submission**:
   - Save in PowerPoint (`PPTX`) or export to `PDF`.
   - Optionally provide an accessible link to Google Slides or presentation drive.

### Deliverables
- Executive Presentation Slide Deck in `PPTX` or `PDF` format (10-14 slides).
- Optional presentation link (Google Slides / Drive).

### Acceptance Criteria
- Complete 10-14 slide presentation covering the entire analytics consulting lifecycle.
- Cohesive narrative flow moving from problem definition to data findings and recommendations.
- Professional slide aesthetics with clean chart graphics and minimal text clutter.
- Actionable 90-day implementation roadmap.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Executive Presentation Deck in PPTX or PDF format (10-14 slides)',
                    'Optional presentation link (Google Slides / Drive)',
                ],
                'rubric' => [
                    ['criterion' => 'Executive Storytelling & Narrative Structure', 'title' => 'Executive Storytelling & Narrative Structure', 'points' => 30, 'maxScore' => 30, 'description' => 'Logical coherence, executive summary punch, and compelling business problem narrative.'],
                    ['criterion' => 'Visual Evidence & Chart Clarity', 'title' => 'Visual Evidence & Chart Clarity', 'points' => 25, 'maxScore' => 25, 'description' => 'Integration of clean charts, KPI callouts, and visual summaries of complex numbers.'],
                    ['criterion' => 'Strategic Actionability of Recommendations', 'title' => 'Strategic Actionability of Recommendations', 'points' => 25, 'maxScore' => 25, 'description' => 'Clarity, feasibility, and financial impact of the 4 proposed operational interventions.'],
                    ['criterion' => 'Professional Slide Design & Delivery', 'title' => 'Professional Slide Design & Delivery', 'points' => 20, 'maxScore' => 20, 'description' => 'Executive-level aesthetics, consistent typography, clean alignment, and minimal clutter.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 7 — Executive Analytics Storytelling',
                    'team' => 'Data & Business Intelligence',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pptx', '.pdf', '.zip'],
                    'accepted_link_types' => ['slides', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Executive_Analytics_Presentation_Template.pptx', 'title' => 'Executive Presentation Slide Template (PPTX)', 'size' => '16 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Harvard Business Review: How to Design Executive Slide Decks', 'url' => 'https://hbr.org/2013/06/how-to-give-a-killer-presentation', 'type' => 'Executive Presentation Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 10 — Final Business Intelligence Project
            // =========================================================================
            [
                'id' => 'task_data_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'Final Business Intelligence Project',
                'short_description' => 'Synthesize all 8 weeks of work into a comprehensive, boardroom-ready 13-section Business Intelligence Consulting Report, master dataset, SQL repository, and final presentation package.',
                'background_context' => "The capstone project of your internship! You will synthesize the entire 8-week consulting workflow—from initial requirements to data cleaning, SQL modeling, exploratory analysis, KPI architecture, dashboard design, root-cause investigations, and executive presentation—into a master portfolio deliverable.\n\nSupervisor Guidance from Pooja Karki:\n'This final consulting deliverable represents your signature portfolio asset. Management and potential employers will review this report to evaluate your end-to-end data capabilities. Ensure all 13 required sections are covered, embed your data charts, cite your SQL scripts and dashboard, and deliver a polished, boardroom-ready report.'",
                'instructions' => "### Objective
Assemble and deliver a master 13-section Business Intelligence Consulting Report, final cleaned relational datasets, SQL repository, dashboard file/link, and executive slide deck.

### Supervisor Guidance
*\"Connect every analytical insight into a unified consulting narrative. Your executive summary should provide a complete 1-page overview of the business case. Every chart, query, and formula from earlier milestones must fit logically into this capstone report.\"* — **Pooja Karki, Lead Analytics Director**

### Required Report Structure (13 Mandatory Sections)
1. **Executive Summary** (1-page overview of retail performance, findings, and recommendations)
2. **Business Problem & Strategic Objectives** (Company context, branch footprint, and leadership dilemmas)
3. **Dataset Architecture & Data Dictionary** (Schema description of all 5 relational tables)
4. **Data Quality Audit & Hygiene Findings** (Analysis of duplicates, missing keys, dates, and casing)
5. **Data Cleaning & Transformation Methodology** (Decision log and standardization protocols)
6. **Relational Schema Architecture & SQL Analysis** (DDL tables, constraints, and 5 analytical queries)
7. **Exploratory Data Analysis & Descriptive Statistics** (Statistical distributions and 4+ charts)
8. **Retail KPI Suite & Performance Analysis** (Formulas, gross margin %, AOV, sales/sq.ft, and returns)
9. **Interactive Business Intelligence Dashboard** (Dashboard architecture, slicers, and user guide)
10. **Deep-Dive Business Problem Investigations** (Root causes of margin compression, regional gaps, discounts, and inventory)
11. **Actionable Strategic Recommendations & 90-Day Roadmap** (Merchandising mix, pricing, and replenishment buffers)
12. **Analytical Limitations, Assumptions & Risks** (Data gaps, walk-in customer limitations, and assumptions)
13. **References & Supporting Resources** (Citations of SQL scripts, workbooks, and documentation)

### Deliverables
- Final Business Intelligence Project Report in `PDF` format (15-25 pages).
- Final Cleaned Relational Dataset in `XLSX` or `CSV` format.
- Master SQL Scripts (`.sql`).
- Dashboard file (`.pbix` / `.xlsx`) or active public Looker Studio / Web link.
- Executive Presentation Slide Deck (`PPTX` or `PDF`).

### Acceptance Criteria
- Complete coverage of all 13 mandatory sections with rigorous analytical depth.
- Inclusion of real charts, SQL code snippets, KPI formulas, and dashboard screenshots.
- Coherent, evidence-based business recommendations for Himalayan Retail Analytics.
- Impeccable executive formatting, clean typography, and citation of technical resources.
- Passing score: 60 / 100 marks.",
                'estimated_hours' => '10-14 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Comprehensive Final Business Intelligence Project Report in PDF (13 mandatory sections)',
                    'Master SQL script file (.sql) containing schema and analytical queries',
                    'Final cleaned relational dataset in XLSX or CSV format',
                    'Dashboard file (.pbix / .xlsx) or public dashboard sharing link',
                    'Executive Presentation Deck in PPTX or PDF format',
                ],
                'rubric' => [
                    ['criterion' => 'End-to-End Analytical Completeness', 'title' => 'End-to-End Analytical Completeness', 'points' => 20, 'maxScore' => 20, 'description' => 'Thorough coverage of all 13 required sections from executive summary to references.'],
                    ['criterion' => 'Technical Execution (Data, SQL, Analysis)', 'title' => 'Technical Execution (Data, SQL, Analysis)', 'points' => 20, 'maxScore' => 20, 'description' => 'Quality of data cleaning, relational SQL schema, queries, and statistical calculations.'],
                    ['criterion' => 'KPI & Business Intelligence Depth', 'title' => 'KPI & Business Intelligence Depth', 'points' => 20, 'maxScore' => 20, 'description' => 'Sophistication of retail metric models, dashboard usability, and interactive slicers.'],
                    ['criterion' => 'Strategic Recommendations & Action Plan', 'title' => 'Strategic Recommendations & Action Plan', 'points' => 20, 'maxScore' => 20, 'description' => 'Commercial viability, financial impact, and clarity of the 90-day implementation roadmap.'],
                    ['criterion' => 'Professional Presentation & Documentation', 'title' => 'Professional Presentation & Documentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Executive-level formatting, clean typography, reproducible scripts, and formal citations.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 8 — Capstone Business Intelligence Delivery',
                    'team' => 'Data & Business Intelligence',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.xlsx', '.zip', '.pptx', '.sql'],
                    'accepted_link_types' => ['looker', 'powerbi', 'github', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Final_Business_Intelligence_Report_Template.docx', 'title' => 'Final BI Project Report Template (DOCX)', 'size' => '16 KB'],
                        ['filename' => 'Himalayan_Retail_Relational_Schema_and_Queries_Starter.sql', 'title' => 'Master SQL Schema & Queries (.sql)', 'size' => '16 KB'],
                        ['filename' => 'Himalayan_Retail_Analytics_Project_Brief.pdf', 'title' => 'Project Brief & Scenario Overview (PDF)', 'size' => '22 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'UNC Writing Center: Writing Professional Executive Business Reports', 'url' => 'https://writingcenter.unc.edu/tips-and-tools/business-reports/', 'type' => 'Professional Writing'],
                    ],
                ],
            ],
        ];
    }
}
