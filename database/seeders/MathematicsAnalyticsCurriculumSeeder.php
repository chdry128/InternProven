<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MathematicsAnalyticsCurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds to install the complete 8-assignment Mathematics & Applied Data Analytics curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Locate and update the Mathematics & Applied Data Analytics Internship
            $internship = Internship::where('id', 'int_jr_math_02')
                ->orWhere('slug', 'mathematics-data-analytics')
                ->first();

            if (!$internship) {
                $internship = new Internship();
                $internship->id = 'int_jr_math_02';
            }

            $internship->fill([
                'title' => 'Mathematics & Applied Data Analytics',
                'slug' => 'mathematics-data-analytics',
                'discipline' => 'Mathematics & Data Analytics',
                'level' => 'Beginner',
                'academic_tier' => 'junior',
                'target_audience' => 'Grade 11–12 (+2) students, especially Science students, and beginner analysts',
                'estimated_duration' => '4 weeks',
                'weekly_effort' => '5–7 hours per week',
                'total_tasks' => 8,
                'status' => 'published',
                'featured' => true,
                'recommended' => true,
                'instructor_name' => 'Er. Ritesh Sharma',
                'instructor_title' => 'Lead Educational Data Scientist & Analytics Practice Lead',
                'instructor_organization' => 'Himalayan Insights Analytics (HIA)',
                'short_description' => 'A practical 4-week applied mathematics and data analytics virtual internship analyzing student learning and performance trends at Himalayan Insights Analytics.',
                'description' => "Welcome to the Mathematics & Applied Data Analytics Virtual Internship at the fictional Himalayan Insights Analytics (HIA). Designed specifically for Nepal's Grade 11–12 (+2) students (especially Science stream) and beginner quantitative analysts, this practical 4-week program bridges secondary school mathematics (probability, statistics, functions) with authentic educational data analytics.\n\nUnder the guidance of Lead Educational Data Scientist Er. Ritesh Sharma, you will act as a Junior Mathematics & Data Analytics Assistant investigating an 80-student cohort dataset to uncover academic performance trends, attendance patterns, and study habits. Using accessible spreadsheet tools (such as Excel or Google Sheets) without requiring coding or prior advanced statistics, you will formulate measurable analytical questions, apply mathematical foundations, compute descriptive statistics (mean, median, IQR), design publication-grade visualizations, model empirical probabilities, and analyze linear correlations.\n\nThe internship culminates in an end-to-end Applied Mathematics & Data Analytics Capstone Project, where you will synthesize your empirical findings into an executive-ready analytics report and presentation deck delivering data-backed recommendations to academic leadership.",
                'learning_outcomes' => [
                    'Formulate measurable analytical questions and classify continuous, discrete, nominal, and ordinal variables',
                    'Apply core mathematical foundations (fractions, ratios, percentages, score gains, and rates) to raw datasets',
                    'Calculate measures of central tendency (mean, median, mode) and dispersion (range, quartiles, IQR, standard deviation)',
                    'Construct publication-grade educational charts (histograms, bar charts, scatter plots) avoiding visual distortion',
                    'Model simple and conditional event probabilities, understanding sample representation and uncertainty',
                    'Perform bivariate correlation analysis (r and r-squared), interpreting relationship strength while respecting that correlation does not prove causation',
                    'Formulate evidence-based institutional recommendations with measurable evaluation indicators and resource estimates',
                    'Synthesize findings into an academic applied data analytics report and conference-style poster presentation',
                ],
                'prerequisites' => [
                    'Secondary school / +2 mathematics foundation (Grade 11 or 12 mathematics, statistics, or general science enthusiasm)',
                    'Interest in quantitative problem-solving, data literacy, and practical educational applications',
                    'Access to a computer with basic spreadsheet software (Microsoft Excel, Google Sheets, or LibreOffice Calc). Programming is NOT required.',
                ],
            ]);
            $internship->save();

            // 2. Define the exact 8 curriculum milestones
            $curriculum = $this->getCurriculumData($internship->id);
            $newCurriculumIds = array_column($curriculum, 'id');

            foreach ($curriculum as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // Clean up obsolete tasks (e.g. task_jr_math_01 .. task_jr_math_10) with no submissions
            $obsoleteTasks = Task::where('internship_id', $internship->id)
                ->whereNotIn('id', $newCurriculumIds)
                ->get();

            foreach ($obsoleteTasks as $oldTask) {
                Submission::where('task_id', $oldTask->id)->delete();
                $oldTask->delete();
            }

            // 3. Re-synchronize total_tasks count on internship
            $actualCount = Task::where('internship_id', $internship->id)->count();
            $internship->update(['total_tasks' => $actualCount]);

            // 4. Ensure test student (User 1 - Abhay Sharma) is enrolled
            $testStudent = User::where('email', 'abhay@example.com')->first();
            if ($testStudent) {
                Enrollment::firstOrCreate(
                    [
                        'user_id' => $testStudent->id,
                        'internship_id' => $internship->id,
                    ],
                    [
                        'status' => 'in_progress',
                        'enrolled_at' => now(),
                        'completed_tasks' => 0,
                        'progress_percent' => 0.0,
                    ]
                );
            }

            // 5. Update progress calculations for enrolled students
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
     * Complete 8-assignment curriculum data for Himalayan Insights Analytics.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // ASSIGNMENT 01 — Understanding Analytical Problems and Defining Questions
            // =========================================================================
            [
                'id' => 'task_math_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Understanding Analytical Problems and Defining Questions',
                'short_description' => 'Explore the academic analytics project brief, differentiate question vs. variable vs. metric, formulate three measurable analytical questions, and classify numerical and categorical variables.',
                'background_context' => "Welcome to Himalayan Insights Analytics (HIA)! You are joining our educational analytics practice in Kathmandu as a Junior Mathematics & Data Analytics Assistant Intern.\n\nSupervisor Guidance from Er. Ritesh Sharma (Lead Educational Data Scientist):\n'Welcome to the analytics group! In applied mathematics, solving real-world problems begins with framing sharp, measurable questions. Himalayan Model Academy has commissioned us to analyze an 80-student cohort to understand why performance varies across Mathematics, Science, English, and Social Studies. Your first task is to examine our project brief, differentiate between questions, variables, metrics, and hypotheses, formulate three measurable analytical questions, and build a variable classification schema.'",
                'instructions' => "### Objective
Understand how mathematics and data analytics support institutional decision-making, distinguish problem vs. question vs. variable vs. metric vs. hypothesis, identify measurable analytical questions, classify numerical and categorical variables, and define analysis objectives.

### Supervisor Guidance
*\"A vague question like 'Are students doing well?' cannot be answered with mathematics. A measurable question like 'What is the difference in median final scores between students studying >=12 hours per week versus those studying <8 hours per week?' can be computed, visualized, and verified. Always ground inquiries in measurable variables.\"* — **Er. Ritesh Sharma, Lead Educational Data Scientist**

### Why This Work Matters
Data without clear analytical questions leads to aimless number-crunching. Defining variables and measurable metrics upfront ensures your analysis produces actionable, defensible evidence that helps educators support struggling students.

### Step-by-Step Instructions
1. **Download Project Resources**:
   - Download *HIA_Analytics_Project_Dossier_and_README.pdf*, *HIA_Analytical_Problem_and_Question_Worksheet.docx*, and *HIA_Variable_Identification_and_Classification_Table.xlsx*.
2. **Review the Institutional Context**:
   - Examine the challenge: 80 students across Grade 11 and 12, four core subjects, variations in attendance (70%–98%) and weekly study hours (4–25 hrs).
3. **Differentiate Core Analytical Concepts**:
   - Explicitly define and illustrate: Research Question, Independent Variable, Dependent Variable, Performance Metric, and Testable Hypothesis.
4. **Formulate Three Measurable Analytical Questions**:
   - Question 1 (Comparative Central Tendency): Compare subject distributions across cohorts.
   - Question 2 (Bivariate Relationship): Study hours vs. final examination marks.
   - Question 3 (Risk / Probability): Low attendance impact on course passing probability.
5. **Classify Dataset Variables**:
   - Populate the Variable Classification Table categorizing all 14 dataset attributes into: Measurement Scale (Nominal, Ordinal, Interval, Ratio) and Analytical Role (Independent, Dependent, Control).
6. **Author the Problem Definition Brief & Analysis Plan**:
   - Write a 2-3 page document detailing the organizational challenge, the three questions, variable definitions, and your 4-week analytical roadmap.

### Deliverables
- Completed Analytical Problem & Question Worksheet (`DOCX`).
- Three Measurable Analytical Questions & Objectives (`DOCX`).
- Variable Identification & Classification Table (`XLSX`).
- Short Analysis Plan Document (`PDF` or `DOCX`).

### Acceptance Criteria
- Three clearly articulated, mathematically measurable analytical questions.
- Accurate classification of all dataset variables by scale and role.
- Rigorous distinction between questions, variables, metrics, and hypotheses.
- Professional analytical plan outlining methods and objectives.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Analytical Problem & Question Worksheet in DOCX',
                    'Variable Identification & Classification Table in XLSX',
                    'Analysis Plan & Problem Brief in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Problem Definition & Contextual Rigor', 'title' => 'Problem Definition & Contextual Rigor', 'points' => 25, 'maxScore' => 25, 'description' => 'Precision in defining the institutional performance problem and analytical context.'],
                    ['criterion' => 'Measurable Analytical Questions Formulation', 'title' => 'Measurable Analytical Questions Formulation', 'points' => 30, 'maxScore' => 30, 'description' => 'Three focused, investigable questions grounded in measurable quantitative variables.'],
                    ['criterion' => 'Variable Classification & Schema Accuracy', 'title' => 'Variable Classification & Schema Accuracy', 'points' => 25, 'maxScore' => 25, 'description' => 'Accurate categorization of continuous, discrete, nominal, and ordinal scales and roles.'],
                    ['criterion' => 'Analysis Plan & Document Structure', 'title' => 'Analysis Plan & Document Structure', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear layout, logical 4-week roadmap, and professional mathematical terminology.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Problem Definition',
                    'team' => 'Mathematics & Data Analytics',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.docx', '.pdf', '.xlsx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HIA_Analytics_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & README (PDF)', 'size' => '8 KB'],
                        ['filename' => 'HIA_Analytical_Problem_and_Question_Worksheet.docx', 'title' => 'Problem & Question Worksheet (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'HIA_Variable_Identification_and_Classification_Table.xlsx', 'title' => 'Variable Classification Table (XLSX)', 'size' => '2 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Khan Academy: Statistical Questions and Variable Types', 'url' => 'https://www.khanacademy.org/math/statistics-probability/displaying-describing-data', 'type' => 'Tutorial'],
                        ['title' => 'OpenStax Introductory Statistics: Sampling and Data', 'url' => 'https://openstax.org/details/books/introductory-statistics', 'type' => 'Textbook Chapter'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 02 — Data Organization and Mathematical Foundations
            // =========================================================================
            [
                'id' => 'task_math_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Data Organization and Mathematical Foundations',
                'short_description' => 'Audit the raw 80-record student dataset for 6 data anomalies, prepare a cleaned dataset, apply core mathematical foundations (fractions, ratios, percentages, score gains, rates), and document formulas with worked examples.',
                'background_context' => "Before calculating complex statistics, analysts must clean their data and verify foundational arithmetic relationships.\n\nSupervisor Guidance from Er. Sneha Bhattarai & Er. Ritesh Sharma:\n'Never overwrite your raw data file! Retain the original dataset untouched, create a cleaned working copy, identify the six intentional data defects (missing study hours, missing letter grade, duplicate student row, slash date format, lowercase gender, and subject typo), and compute foundational mathematical metrics: total marks, cohort averages, pass percentages, score gains from midterm, and ratios.'",
                'instructions' => "### Objective
Audit and prepare the raw student performance dataset, resolve data quality anomalies while logging assumptions, apply foundational mathematical operations (fractions, percentages, ratios, score differences, rates) in spreadsheets, and explain calculations with clear worked examples.

### Supervisor Guidance
*\"Mathematics in data analytics is applied logic. When you calculate that the cohort pass rate is 68 / 79 = 86.08%, or that a student gained +4.2 marks between midterm and final, document the formula and the unit. Precision in basic arithmetic builds trust in complex findings.\"* — **Er. Ritesh Sharma, Lead Educational Data Scientist**

### Step-by-Step Instructions
1. **Preserve Raw Dataset**:
   - Retain untouched original: `HIA_Student_Performance_and_Learning_Trends_Dataset.csv` / `.xlsx`.
   - Create working copy: `HIA_Student_Performance_Cleaned_[YourName].xlsx`.
2. **Download Calculations Template**:
   - Download *HIA_Mathematical_Calculations_and_Foundations_Worksheet.xlsx*.
3. **Audit and Remediate Six Intentional Defects**:
   - REC-014: Impute missing `weekly_study_hours` based on cohort average (~12.5 hrs).
   - REC-028: Assign missing `letter_grade` based on final score (e.g. final = 74.0 $\rightarrow$ Grade 'B').
   - REC-039: Identify and delete exact duplicate copy of REC-038.
   - REC-047: Standardize slash term format `2026/Term1` to `2026-Term1`.
   - REC-056: Standardize lowercase gender `female` to `Female`.
   - REC-068: Correct typo `Mathemantics` to `Mathematics`.
4. **Apply Mathematical Foundations**:
   - Calculate Total Marks Sum using `=SUM()`.
   - Calculate Cohort Mean using `=AVERAGE()`.
   - Compute Overall Pass Percentage using `=COUNTIF(..., " >= 60, ") / COUNT(...) * 100`.
   - Calculate Score Gain/Loss between Midterm and Final (`=final - midterm`).
   - Calculate Attendance-to-Score Ratios and Gender Proportions as fractions and percentages.
5. **Author Mathematical Foundations Memo**:
   - Write a 2-page document explaining data preparation decisions, formula expressions, and worked arithmetic examples.

### Deliverables
- Original Untouched Dataset (`CSV` or `XLSX`).
- Cleaned and Audited Dataset (`CSV` or `XLSX`).
- Completed Mathematical Calculations Worksheet (`XLSX`).
- Data Structure & Mathematical Foundations Memo (`PDF` or `DOCX`).

### Accepted Formats
XLSX, CSV, PDF, DOCX.

### Acceptance Criteria
- Original raw dataset preserved completely unaltered.
- Identification and reasoned resolution of all 6 intentional data defects.
- Accurate mathematical calculations of totals, percentages, ratios, and score gains.
- Clear documentation of spreadsheet formula syntax and worked arithmetic steps.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Original Dataset in CSV or XLSX',
                    'Cleaned Dataset in CSV or XLSX',
                    'Mathematical Calculations Worksheet in XLSX',
                    'Mathematical Foundations Memo in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Data Auditing & Quality Preparation', 'title' => 'Data Auditing & Quality Preparation', 'points' => 30, 'maxScore' => 30, 'description' => 'Systematic detection and logical remediation of all 6 data anomalies while preserving raw files.'],
                    ['criterion' => 'Mathematical Calculations & Metric Accuracy', 'title' => 'Mathematical Calculations & Metric Accuracy', 'points' => 30, 'maxScore' => 30, 'description' => 'Precise computation of totals, averages, percentages, ratios, and score differences.'],
                    ['criterion' => 'Formula Documentation & Verification', 'title' => 'Formula Documentation & Verification', 'points' => 20, 'maxScore' => 20, 'description' => 'Transparent documentation of spreadsheet formulas with verified worked arithmetic examples.'],
                    ['criterion' => 'Clear Analytical Communication', 'title' => 'Clear Analytical Communication', 'points' => 20, 'maxScore' => 20, 'description' => 'Professional structure, appropriate units, and coherent explanatory narrative.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Data Hygiene & Foundations',
                    'team' => 'Mathematics & Data Analytics',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HIA_Student_Performance_and_Learning_Trends_Dataset.csv', 'title' => 'Student Performance Dataset (CSV)', 'size' => '8 KB'],
                        ['filename' => 'HIA_Student_Performance_and_Learning_Trends_Dataset.xlsx', 'title' => 'Student Performance Dataset (XLSX)', 'size' => '8 KB'],
                        ['filename' => 'HIA_Mathematical_Calculations_and_Foundations_Worksheet.xlsx', 'title' => 'Mathematical Foundations Worksheet (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HIA_Analytics_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & README (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Microsoft Support: Basic Excel Formulas and Arithmetic Operations', 'url' => 'https://support.microsoft.com', 'type' => 'Software Reference'],
                        ['title' => 'Khan Academy: Ratios, Rates, and Percentages', 'url' => 'https://www.khanacademy.org/math/pre-algebra/pre-algebra-ratios-rates', 'type' => 'Course'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 03 — Descriptive Statistics and Data Summarization
            // =========================================================================
            [
                'id' => 'task_math_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Descriptive Statistics and Data Summarization',
                'short_description' => 'Compute measures of central tendency (mean, median, mode) and dispersion (range, quartiles, IQR, standard deviation) across academic subjects, build frequency distributions, and evaluate when each metric is appropriate.',
                'background_context' => "Descriptive statistics allow analysts to summarize large datasets into understandable metrics representing typical values and data spread.\n\nSupervisor Guidance from Er. Ritesh Sharma:\n'In school exams, reporting only the average score can be deceptive if a few extreme marks skew the mean. Your task is to calculate both central tendency (mean, median, mode) and dispersion (minimum, maximum, range, Q1, Q3, Interquartile Range, and standard deviation) for Mathematics, Science, English, and Social Studies. Compare the subjects: which course exhibits the greatest score consistency, and which has the widest dispersion?'",
                'instructions' => "### Objective
Summarize the cleaned student performance dataset using fundamental descriptive statistics, compute central tendency and dispersion metrics across subjects, construct frequency distributions, and explain the analytical utility of different statistical measures.

### Supervisor Guidance
*\"When a distribution is skewed by outliers, the median is a more robust indicator of typical performance than the mean. The Interquartile Range (IQR = Q3 - Q1) captures the middle 50% of students without being distorted by extreme values. Use both mean and median in your comparative analysis.\"* — **Er. Ritesh Sharma, Lead Educational Data Scientist**

### Step-by-Step Instructions
1. **Download Descriptive Statistics Workbook**:
   - Download *HIA_Descriptive_Statistics_and_Subject_Comparison_Workbook.xlsx*.
2. **Compute Measures of Central Tendency**:
   - Calculate Mean (`=AVERAGE()`), Median (`=MEDIAN()`), and Mode (`=MODE.SNGL()`) for final scores across the entire cohort and segmented by subject (Mathematics, Science, English, Social Studies).
3. **Compute Measures of Dispersion and Spread**:
   - Calculate Minimum (`=MIN()`), Maximum (`=MAX()`), Range (`=MAX - MIN`).
   - Calculate First Quartile (`=QUARTILE.INC(..., 1)`), Third Quartile (`=QUARTILE.INC(..., 3)`), and Interquartile Range (`=Q3 - Q1`).
   - Calculate Sample Standard Deviation (`=STDEV.S()`).
4. **Compare Academic Subjects**:
   - Contrast performance: note that English exhibits the highest mean (75.6 marks) and lowest dispersion (IQR 14.2), whereas Mathematics records the lowest mean (68.4 marks) and widest spread (IQR 20.3).
5. **Construct Frequency Distributions**:
   - Group scores into 10-point bins (40–49, 50–59, 60–69, 70–79, 80–89, 90–100) using `=COUNTIFS()`.
6. **Author Descriptive Statistics Interpretation Document**:
   - Write a 2-3 page document detailing statistical formulas, subject comparisons, and a conceptual explanation of when the median is preferable to the mean.

### Deliverables
- Completed Statistical Calculation Workbook (`XLSX`).
- Summary Statistics & Subject Comparison Table (`XLSX` or `DOCX`).
- Descriptive Statistics Interpretation Document (`PDF` or `DOCX`).

### Accepted Formats
XLSX, CSV, PDF, DOCX.

### Acceptance Criteria
- Accurate mathematical calculations of all central tendency and dispersion metrics.
- Comprehensive subject-level comparative analysis across all four academic disciplines.
- Properly binned frequency distribution table.
- Clear conceptual explanation of the distinction between mean and median in skewed distributions.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Statistical Calculation Workbook in XLSX',
                    'Summary Statistics Table in XLSX or DOCX',
                    'Descriptive Statistics Interpretation Document in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Central Tendency Calculation Accuracy', 'title' => 'Central Tendency Calculation Accuracy', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in computing mean, median, and mode across cohort and individual subjects.'],
                    ['criterion' => 'Dispersion & Quartiles Precision', 'title' => 'Dispersion & Quartiles Precision', 'points' => 25, 'maxScore' => 25, 'description' => 'Accurate calculation of range, Q1, Q3, Interquartile Range (IQR), and standard deviation.'],
                    ['criterion' => 'Comparative Subject Analysis', 'title' => 'Comparative Subject Analysis', 'points' => 25, 'maxScore' => 25, 'description' => 'Insightful comparative evaluation of subject performance, spread, and consistency.'],
                    ['criterion' => 'Statistical Interpretation & Context', 'title' => 'Statistical Interpretation & Context', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear explanation of metric utility, sensitivity to outliers, and proper academic formatting.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Descriptive Statistics',
                    'team' => 'Mathematics & Data Analytics',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HIA_Descriptive_Statistics_and_Subject_Comparison_Workbook.xlsx', 'title' => 'Descriptive Statistics Workbook (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HIA_Analytics_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & README (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'OpenStax: Descriptive Statistics — Measures of Location and Spread', 'url' => 'https://openstax.org', 'type' => 'Textbook Chapter'],
                        ['title' => 'Khan Academy: Summarizing Quantitative Data', 'url' => 'https://www.khanacademy.org/math/statistics-probability/summarizing-quantitative-data', 'type' => 'Course'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 04 — Data Visualization and Analytical Communication
            // =========================================================================
            [
                'id' => 'task_math_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Data Visualization and Analytical Communication',
                'short_description' => 'Select appropriate chart types (bar, histogram, scatter plot), construct at least three publication-quality visualizations, add clear titles and units, identify deceptive charting practices, and write analytical explanations.',
                'background_context' => "Visual analytics bridges mathematics and human decision-making. Choosing the correct visual representation reveals patterns that tables of numbers conceal.\n\nSupervisor Guidance from Er. Ritesh Sharma:\n'A chart is an argument built on geometry. When comparing subject means, a bar chart is effective; when analyzing score frequency distributions, a histogram is necessary; and when examining whether study hours associate with final scores, a scatter plot is indispensable. Your assignment is to construct three publication-ready charts, ensure their axes start honestly, and explain what each figure communicates.'",
                'instructions' => "### Objective
Communicate numerical information using appropriate visualizations, select suitable chart types for specific analytical questions, construct at least three publication-quality figures, avoid deceptive charting practices, and author explanatory visual notes.

### Supervisor Guidance
*\"Never truncate your vertical axis on a bar chart to make an 8% difference look like a 500% surge. Label your axes with measurement units, use clean color palettes, and ensure your chart title states the empirical observation clearly.\"* — **Er. Ritesh Sharma, Lead Educational Data Scientist**

### Step-by-Step Instructions
1. **Download Visualization Resources**:
   - Download *HIA_Chart_Selection_and_Visualization_Guide.docx*.
2. **Review Visualization Taxonomy**:
   - Bar/Column: Comparing categorical groups.
   - Histogram: Continuous score frequency distributions.
   - Scatter Plot: Bivariate continuous relationships.
3. **Construct Three Mandatory Visualizations**:
   - **Visualization 1 (Grouped Bar Chart):** Mean and Median Final Score by Academic Subject (Mathematics, Science, English, Social Studies).
   - **Visualization 2 (Histogram):** Final Score Distribution across 10-point bins (40–100 marks).
   - **Visualization 3 (Scatter Plot with Trendline):** Weekly Study Hours (x-axis) versus Final Score (y-axis) with a linear regression trendline and R^2 annotation.
4. **Format Visualizations Professionally**:
   - Anchor bar chart baseline at 0; label all axes with units (Marks, Hours/week, Student Count); add legends and concise descriptive titles.
5. **Critique Deceptive Charting Practices**:
   - Document the dangers of truncated Y-axes, inconsistent binning intervals, and 3D optical distortions.
6. **Author Visual Interpretation Document**:
   - Write a 2-page document containing the exported charts and detailed analytical commentary for each figure.

### Deliverables
- Spreadsheet Workbook Containing Charts (`XLSX`).
- At least three Exported Visualizations (`PNG`, `PDF`, or embedded).
- Chart Selection & Visual Interpretation Document (`PDF` or `DOCX`).

### Accepted Formats
XLSX, PDF, PNG, JPG, DOCX.

### Acceptance Criteria
- At least three accurately constructed, properly categorized visualizations.
- Correct selection of chart types matching variable characteristics.
- Complete axis labeling, units, legends, and honest scaling without optical distortion.
- Insightful explanatory commentary for each visualization.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Spreadsheet Workbook Containing Charts in XLSX',
                    'At least three Visualizations in PNG, PDF, or embedded in XLSX',
                    'Chart Selection & Visual Interpretation Document in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Chart Type Selection Appropriateness', 'title' => 'Chart Type Selection Appropriateness', 'points' => 25, 'maxScore' => 25, 'description' => 'Flawless selection of bar, histogram, and scatter plot types matching variable scales.'],
                    ['criterion' => 'Technical Visualization Design & Clarity', 'title' => 'Technical Visualization Design & Clarity', 'points' => 30, 'maxScore' => 30, 'description' => 'Legible typography, clear axis labels, explicit units, data callouts, and clean layout.'],
                    ['criterion' => 'Avoidance of Deceptive Representations', 'title' => 'Avoidance of Deceptive Representations', 'points' => 25, 'maxScore' => 25, 'description' => 'Honest scaling (zero baseline on bar charts), uniform binning, and zero 3D distortion.'],
                    ['criterion' => 'Explanatory Narrative & Interpretation', 'title' => 'Explanatory Narrative & Interpretation', 'points' => 20, 'maxScore' => 20, 'description' => 'Coherent written synthesis explaining the biological/educational patterns revealed by charts.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Visualization & Communication',
                    'team' => 'Mathematics & Data Analytics',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.pdf', '.png', '.jpg', '.docx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HIA_Chart_Selection_and_Visualization_Guide.docx', 'title' => 'Chart Selection Guide (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'HIA_Analytics_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & README (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Desmos Classroom: Graphing Data and Trendlines', 'url' => 'https://www.desmos.com', 'type' => 'Interactive Tool'],
                        ['title' => 'Claus O. Wilke: Fundamentals of Data Visualization (Open Access)', 'url' => 'https://clauswilke.com/dataviz/', 'type' => 'Reference Book'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 05 — Probability and Basic Statistical Reasoning
            // =========================================================================
            [
                'id' => 'task_math_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Probability and Basic Statistical Reasoning',
                'short_description' => 'Calculate simple and conditional empirical probabilities from student performance data, distinguish sample statistics from population parameters, and explain sampling variability and uncertainty.',
                'background_context' => "Probability provides the mathematical framework for quantifying uncertainty and understanding risk in practical decision-making.\n\nSupervisor Guidance from Er. Ritesh Sharma:\n'In educational analytics, we often ask probabilistic questions: If a student's attendance falls below 80%, what is the empirical probability that they will score below 60 on the final exam? In our dataset, 8 out of 11 students with attendance <80% failed, giving a conditional probability of 72.7%. Your assignment is to compute key probabilities, distinguish relative frequency from theoretical probability, and explain why our 79-student sample has natural uncertainty.'",
                'instructions' => "### Objective
Apply basic probability principles to educational data, compute simple and conditional event probabilities, differentiate between sample statistics and population parameters, and articulate the concepts of sampling variability and uncertainty.

### Supervisor Guidance
*\"Remember that probability is bounded between 0 and 1 (or 0% to 100%). When calculating the probability of scoring grade A or A+, divide the count of qualifying students by the total cohort: P(Final >= 80) = 21 / 79 = 26.6%. Be rigorous with notation and explain what conditional probability means in practice.\"* — **Er. Ritesh Sharma, Lead Educational Data Scientist**

### Step-by-Step Instructions
1. **Download Probability Template**:
   - Download *HIA_Probability_Calculations_and_Reasoning_Worksheet.xlsx*.
2. **Compute Core Empirical Probabilities**:
   - Simple Event: Probability that a randomly selected student scores grade A or A+ (P(\text{Final} \ge 80) = 21/79 ≈ 26.58%).
   - Cohort Passing Probability: P(\text{Final} \ge 60) = 68/79 ≈ 86.08%.
   - Gender Probability: P(\text{Gender} = \text{Female}) = 40/79 ≈ 50.63%.
3. **Compute Conditional Probabilities**:
   - P(\text{Study} \ge 12 \mid \text{Final} \ge 80) = 18/21 ≈ 85.71%.
   - Risk Probability: P(\text{Attendance} < 80 \mid \text{Final} < 60) = 8/11 ≈ 72.73%.
4. **Distinguish Sample vs. Population**:
   - Clarify the distinction: our 79 student records represent a sample statistic (x_bar), not the entire population parameter (mu) of all +2 students in Nepal.
5. **Explain Sampling Uncertainty in Plain Terms**:
   - Discuss why another sample of 79 students from a different academy might yield slightly different probabilities (sampling variability and margin of error).
6. **Author Probability & Reasoning Document**:
   - Write a 2-page document presenting mathematical calculations, probability notation, and an accessible explanation of uncertainty.

### Deliverables
- Completed Probability Calculations Worksheet (`XLSX`).
- Practical Probability Scenarios & Solutions Document (`PDF` or `DOCX`).
- Sampling, Generalization & Uncertainty Brief (`PDF` or `DOCX`).

### Accepted Formats
PDF, DOCX, XLSX.

### Acceptance Criteria
- Accurate mathematical calculations of all specified simple and conditional probabilities.
- Correct mathematical notation and probability boundaries (0 <= P <= 1).
- Clear conceptual distinction between sample statistics and population parameters.
- Accessible explanation of sampling variability and uncertainty without advanced jargon.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Probability Calculations Worksheet in XLSX',
                    'Probability Scenarios & Solutions Document in PDF or DOCX',
                    'Sampling & Uncertainty Brief in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Probability Calculations Accuracy', 'title' => 'Probability Calculations Accuracy', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in computing simple and conditional event probabilities from dataset counts.'],
                    ['criterion' => 'Event Types & Relative Frequency Understanding', 'title' => 'Event Types & Relative Frequency Understanding', 'points' => 25, 'maxScore' => 25, 'description' => 'Correct distinction between independent events, conditional probabilities, and frequencies.'],
                    ['criterion' => 'Sample vs Population Distinction', 'title' => 'Sample vs Population Distinction', 'points' => 25, 'maxScore' => 25, 'description' => 'Rigorous explanation of sample statistics versus true population parameters.'],
                    ['criterion' => 'Conceptual Explanation of Uncertainty', 'title' => 'Conceptual Explanation of Uncertainty', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear, accessible communication of sampling variability and analytical confidence.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — Probability & Reasoning',
                    'team' => 'Mathematics & Data Analytics',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.docx', '.pdf', '.xlsx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HIA_Probability_Calculations_and_Reasoning_Worksheet.xlsx', 'title' => 'Probability Worksheet (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HIA_Analytics_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & README (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Khan Academy: Basic Probability and Conditional Probability', 'url' => 'https://www.khanacademy.org/math/statistics-probability/probability-library', 'type' => 'Course'],
                        ['title' => 'OpenStax: Introductory Statistics — Probability Topics', 'url' => 'https://openstax.org', 'type' => 'Textbook Chapter'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 06 — Relationships, Correlation and Analytical Interpretation
            // =========================================================================
            [
                'id' => 'task_math_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Relationships, Correlation and Analytical Interpretation',
                'short_description' => 'Investigate bivariate relationships using scatter plots and Pearson correlation (r), interpret direction and strength, demonstrate why correlation does not prove causation, and identify confounding factors.',
                'background_context' => "Understanding how variables interact is central to analytical modeling. However, claiming that one variable causes another without rigorous experimental control is one of the most common errors in data science.\n\nSupervisor Guidance from Er. Ritesh Sharma:\n'In our dataset, weekly study hours and final exam scores have a strong positive correlation (r = 0.742, r^2 = 55.1%). Does this mean that studying more hours automatically guarantees a higher grade? Not necessarily: student motivation, teacher quality, and prior subject preparation are confounding variables. Your task is to construct scatter plots, calculate correlation coefficients, interpret the association, and write an authoritative explanation of why correlation is not causation.'",
                'instructions' => "### Objective
Investigate bivariate numerical relationships, construct scatter plots with linear trendlines, compute and interpret Pearson correlation coefficients (r) and coefficients of determination (r^2), explain why correlation does not prove causation, and identify confounding variables.

### Supervisor Guidance
*\"A correlation coefficient r ranges from -1.0 to +1.0. A value of +0.742 indicates a strong positive linear relationship: as study hours increase, final scores generally rise. But an analyst must always add the caveat: correlation shows co-movement, not causal proof. Maintain scientific integrity.\"* — **Er. Ritesh Sharma, Lead Educational Data Scientist**

### Step-by-Step Instructions
1. **Download Correlation Template**:
   - Download *HIA_Correlation_and_Scatter_Plot_Analysis_Workbook.xlsx*.
2. **Construct Bivariate Scatter Plots**:
   - Plot Pair 1: Weekly Study Hours (x) vs. Final Exam Score (y).
   - Plot Pair 2: Attendance Rate % (x) vs. Final Exam Score (y).
   - Fit a linear trendline on each scatter plot; display the equation and R^2 value.
3. **Compute Pearson Correlation Coefficients (r)**:
   - Calculate `=CORREL(array1, array2)`:
     * Study Hours vs Final Score: r ≈ 0.742$ (Strong positive).
     * Attendance vs Final Score: r ≈ 0.628$ (Moderate-to-strong positive).
     * Homework % vs Midterm Score: r ≈ 0.584$ (Moderate positive).
4. **Calculate Coefficient of Determination (r^2)**:
   - Interpret r^2: Study hours share approximately 55.1% of variance with final score (0.742^2 ≈ 0.551).
5. **Articulate Correlation vs. Causation**:
   - Explain why higher study hours do not unilaterally cause higher marks (e.g., student self-efficacy, baseline aptitude, and revision quality).
6. **Identify Confounding Variables & Limitations**:
   - Detail third-variable influences (e.g. socio-economic background, parental support, prior grade preparation).
7. **Author Analytical Interpretation Memo**:
   - Write a 2-3 page memo synthesizing scatter plot trends, correlation metrics, and a dedicated limitations statement.

### Deliverables
- Scatter Plot Visualizations with Linear Trendlines (`PNG`/`PDF` or in workbook).
- Bivariate Relationship & Correlation Workbook (`XLSX`).
- Analytical Interpretation Memo (`PDF` or `DOCX`).
- Correlation vs. Causation & Confounding Factors Statement (`PDF` or `DOCX`).

### Accepted Formats
XLSX, CSV, PDF, DOCX, PNG.

### Acceptance Criteria
- Accurately constructed scatter plots with linear trendlines and R^2 annotations.
- Precise calculation and mathematical interpretation of Pearson r and r^2.
- Clear, rigorous explanation of why correlation does not establish causation.
- Thoughtful identification of confounding variables and dataset limitations.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Scatter Plots with Trendlines in PNG, PDF, or XLSX',
                    'Bivariate Correlation Workbook in XLSX',
                    'Analytical Interpretation Memo in PDF or DOCX',
                    'Correlation vs Causation Statement in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Scatter Plot Construction & Trendline Quality', 'title' => 'Scatter Plot Construction & Trendline Quality', 'points' => 25, 'maxScore' => 25, 'description' => 'Clean scatter plot layouts, properly scaled axes, linear trendlines, and R-squared display.'],
                    ['criterion' => 'Correlation Coefficient Interpretation (r and r^2)', 'title' => 'Correlation Coefficient Interpretation (r and r^2)', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate computation and mathematical interpretation of correlation strength and shared variance.'],
                    ['criterion' => 'Correlation vs Causation Rigor', 'title' => 'Correlation vs Causation Rigor', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear, uncompromising distinction between statistical association and causal mechanism.'],
                    ['criterion' => 'Confounding Factors & Bias Awareness', 'title' => 'Confounding Factors & Bias Awareness', 'points' => 20, 'maxScore' => 20, 'description' => 'Insightful identification of lurking variables (motivation, prior knowledge, tutoring).'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — Correlation & Relationships',
                    'team' => 'Mathematics & Data Analytics',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.xlsx', '.csv', '.pdf', '.docx', '.png'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HIA_Correlation_and_Scatter_Plot_Analysis_Workbook.xlsx', 'title' => 'Correlation Workbook (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'HIA_Analytics_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & README (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Khan Academy: Exploring Bivariate Numerical Data and Correlation', 'url' => 'https://www.khanacademy.org/math/statistics-probability/describing-relationships-quantitative-data', 'type' => 'Course'],
                        ['title' => 'OpenStax: Linear Regression and Correlation', 'url' => 'https://openstax.org', 'type' => 'Textbook Chapter'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 07 — Solving an Analytical Problem and Making Recommendations
            // =========================================================================
            [
                'id' => 'task_math_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Solving an Analytical Problem and Making Recommendations',
                'short_description' => 'Select a core analytical problem, synthesize mathematical evidence and visualizations, formulate practical institutional recommendations (peer clinics, attendance early-warning), and establish an evaluation framework.',
                'background_context' => "Data analysis fulfills its purpose when quantitative evidence informs practical policy and institutional improvement.\n\nSupervisor Guidance from Er. Ritesh Sharma:\n'You have discovered key patterns: Mathematics has the lowest mean and widest spread, attendance <80% concentrates in 72.7% of failing grades, and study hours strongly associate with success. Your task is to act as a senior consultant: select one core analytical problem, assemble your spreadsheet evidence, formulate three realistic institutional recommendations for Himalayan Model Academy, and establish an evaluation framework to track progress.'",
                'instructions' => "### Objective
Synthesize mathematical and visual evidence to solve a specific analytical problem, formulate practical, data-backed institutional recommendations, design an evaluation and monitoring framework, and identify analytical constraints.

### Supervisor Guidance
*\"A recommendation must be grounded in the numbers you calculated. If you recommend a peer-tutoring clinic for Mathematics, cite the empirical data: Mathematics mean is 68.4 with a standard deviation of 12.8, and tutored students scored 8.4 marks higher. Justify every recommendation with evidence.\"* — **Er. Ritesh Sharma, Lead Educational Data Scientist**

### Step-by-Step Instructions
1. **Download Recommendation Template**:
   - Download *HIA_Evidence_and_Recommendation_Matrix.docx*.
2. **Review Empirical Findings**:
   - Central Tendency: Cohort mean 71.95; Mathematics lowest (68.4) with widest spread (IQR 20.3).
   - Risk Probability: P(\text{Final} < 60 \mid \text{Attendance} < 80\%) = 72.73\%$.
   - Association: Study hours correlation r = 0.742 with final marks.
3. **Formulate Three Actionable Institutional Recommendations**:
   - **Recommendation 1: Mathematics Peer-Tutoring Problem Clinics** (targeted support to narrow the 20.3-point IQR spread).
   - **Recommendation 2: Early-Warning Attendance Alert System** (automated outreach when rolling attendance drops below 82%).
   - **Recommendation 3: Guided Study Skills & Formative Homework Loops** (shift to effort-based practice and structured walkthroughs).
4. **Establish an Evaluation & Monitoring Framework**:
   - Define baseline metrics, next-term targets, and verification sources (e.g. raise math mean to 73.0, reduce attendance <80% from 13.9% to <5.0%).
5. **Acknowledge Constraints and Alternative Explanations**:
   - Address sample size limitations (N=79), cross-sectional nature, and motivation self-selection bias.
6. **Author Analytical Findings & Recommendations Document**:
   - Write a 3-page document synthesizing the evidence, recommendations matrix, and evaluation framework.

### Deliverables
- Analytical Findings & Solutions Document (`PDF` or `DOCX`).
- Evidence and Recommendation Matrix (`XLSX` or `DOCX`).
- Recommendation Evaluation & Monitoring Framework (`PDF` or `DOCX`).
- Analytical Constraints & Limitations Statement (`PDF` or `DOCX`).

### Accepted Formats
PDF, DOCX, XLSX, PPTX.

### Acceptance Criteria
- Direct mathematical evidence supporting each proposed recommendation.
- Actionable, realistic institutional interventions tailored to secondary school operations.
- Clearly defined evaluation metrics with baseline and quantitative target thresholds.
- Objective discussion of analytical limitations and alternative explanations.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Analytical Findings & Solutions Document in PDF or DOCX',
                    'Evidence and Recommendation Matrix in XLSX or DOCX',
                    'Evaluation & Monitoring Framework in PDF or DOCX',
                    'Analytical Constraints Statement in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Evidence-Based Problem Solving', 'title' => 'Evidence-Based Problem Solving', 'points' => 30, 'maxScore' => 30, 'description' => 'Seamless alignment between mathematical calculations, charts, and institutional problem solving.'],
                    ['criterion' => 'Practicality of Institutional Recommendations', 'title' => 'Practicality of Institutional Recommendations', 'points' => 25, 'maxScore' => 25, 'description' => 'Actionable, cost-effective proposals (peer clinics, early alerts) feasible in secondary schools.'],
                    ['criterion' => 'Evaluation Framework & Measurable Indicators', 'title' => 'Evaluation Framework & Measurable Indicators', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear baseline-to-target pathways, quantifiable indicator metrics, and verification methods.'],
                    ['criterion' => 'Analytical Objectivity & Limitations Awareness', 'title' => 'Analytical Objectivity & Limitations Awareness', 'points' => 20, 'maxScore' => 20, 'description' => 'Mature awareness of cross-sectional constraints, self-selection bias, and non-causal caveats.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Problem Solving & Policy',
                    'team' => 'Mathematics & Data Analytics',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.docx', '.pdf', '.xlsx', '.pptx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HIA_Evidence_and_Recommendation_Matrix.docx', 'title' => 'Evidence & Recommendation Matrix (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'HIA_Analytics_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & README (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Harvard Business Review: A Step-by-Step Guide to Making Data-Driven Decisions', 'url' => 'https://hbr.org', 'type' => 'Professional Article'],
                        ['title' => 'What Works Clearinghouse: Educational Practice Guides and Recommendations', 'url' => 'https://ies.ed.gov/ncee/wwc/', 'type' => 'Evidence Standard'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 08 — Final Applied Mathematics and Data Analytics Project
            // =========================================================================
            [
                'id' => 'task_math_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Final Applied Mathematics and Data Analytics Project',
                'short_description' => 'Consolidate the entire analytical workflow into a formal academic Applied Data Analytics Report in PDF format and an Analytics Slide Deck or research poster.',
                'background_context' => "The final milestone of a quantitative analytics internship is synthesizing your end-to-end investigation into professional, boardroom-grade deliverables.\n\nSupervisor Guidance from Er. Ritesh Sharma:\n'Congratulations on completing your mathematical analysis! You have framed measurable questions, audited and cleaned raw data, computed descriptive statistics, designed clean visualizations, modeled empirical probabilities, and established correlation trendlines. Now, assemble all these components into a formal Final Applied Data Analytics Report and an executive slide presentation.'",
                'instructions' => "### Objective
Assemble and refine all outputs from Assignments 1 through 7 into a comprehensive, professional Applied Data Analytics Report (Executive Summary, Problem, Data Schema, Statistics, Visualizations, Probability/Correlation, Recommendations, Limitations) and create an executive slide deck or research poster.

### Supervisor Guidance
*\"A complete analytics report tells a cohesive quantitative narrative. Ensure your Executive Summary provides a 200-word overview of the problem, empirical findings, and actionable recommendations. Maintain rigorous mathematical notation, high-resolution figures, and an ethical declaration. This capstone portfolio project will showcase your data literacy proudly in your verified Skill Passport.\"* — **Er. Ritesh Sharma, Lead Educational Data Scientist**

### Step-by-Step Instructions
1. **Download Capstone Templates**:
   - Download *HIA_Final_Applied_Analytics_Report_Template.docx* and *HIA_Analytics_Presentation_and_Poster_Template.pptx*.
2. **Structure the Final Applied Data Analytics Report**:
   - Organize into standard professional sections:
     1. Executive Summary (150–200 words)
     2. Introduction & Institutional Background (from Task 1)
     3. Analytical Questions & Variable Schema (from Tasks 1 & 2)
     4. Data Quality Audit & Hygiene Summary (from Task 2)
     5. Descriptive Statistics & Subject Distribution Analysis (from Task 3)
     6. Visual Analytics & Figure Interpretations (from Task 4)
     7. Probability Models & Bivariate Correlation Analysis (from Tasks 5 & 6)
     8. Actionable Institutional Recommendations & Impact Matrix (from Task 7)
     9. Analytical Limitations, Uncertainty & Ethical Declaration (from Tasks 5, 6, & 7)
     10. Conclusion & Analytical Reflection
     11. Acknowledgments & APA References List
3. **Design the Analytics Slide Deck or Poster Presentation**:
   - Populate the 4-panel structure (Problem & Questions, Descriptive Stats & Charts, Correlation & Probability, Evidence-Based Recommendations).
4. **Compile Master Spreadsheet**:
   - Include your master calculation workbook featuring descriptive statistics, pivot tables, and correlation formulas.
5. **Write a Project Reflection**:
   - Write a 1-page personal reflection on how this internship strengthened your mathematical confidence, data literacy, and understanding of responsible analytics.

### Deliverables
- Final Applied Data Analytics Report in PDF (`PDF` required; `DOCX` optional companion).
- Analytical Slide Deck or Research Poster (`PPTX`, `PDF`, or `PNG`).
- Master Supporting Calculations & Chart Workbook (`XLSX`).
- Personal Mathematical & Analytical Reflection Memo (`PDF` or `DOCX`).

### Accepted Formats
PDF, DOCX, PPTX, PNG, JPG, CSV, XLSX, ZIP.

### Acceptance Criteria
- Complete, professionally structured analytical report adhering to formal reporting conventions.
- High-quality slide deck or poster communicating quantitative insights with clarity.
- Flawless mathematical calculations, formulas, and statistical notation throughout.
- Thoughtful personal reflection detailing growth in applied mathematics and data literacy.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Final Applied Data Analytics Report in PDF',
                    'Analytical Slide Deck or Poster in PPTX or PDF',
                    'Master Supporting Calculations & Chart Workbook in XLSX',
                    'Personal Mathematical & Analytical Reflection Memo in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Report Completeness & Professional Structure', 'title' => 'Report Completeness & Professional Structure', 'points' => 30, 'maxScore' => 30, 'description' => 'Exemplary report structure, concise executive summary, rigorous methodology, and complete sections.'],
                    ['criterion' => 'Visual Presentation & Dashboard Design', 'title' => 'Visual Presentation & Dashboard Design', 'points' => 25, 'maxScore' => 25, 'description' => 'Aesthetic slide/poster layout, legible typography, compelling charts, and concise narrative.'],
                    ['criterion' => 'Mathematical Rigor & Evidence Coherence', 'title' => 'Mathematical Rigor & Evidence Coherence', 'points' => 25, 'maxScore' => 25, 'description' => 'Seamless alignment between mathematical calculations, visualizations, and policy recommendations.'],
                    ['criterion' => 'Self-Reflection & Data Ethics Growth', 'title' => 'Self-Reflection & Data Ethics Growth', 'points' => 20, 'maxScore' => 20, 'description' => 'Mature personal reflection on data ethics, avoiding individual labeling, and quantitative growth.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Capstone Project & Presentation',
                    'team' => 'Mathematics & Data Analytics',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.pptx', '.png', '.jpg', '.csv', '.xlsx', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'HIA_Final_Applied_Analytics_Report_Template.docx', 'title' => 'Final Analytics Report Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'HIA_Analytics_Presentation_and_Poster_Template.pptx', 'title' => 'Analytics Presentation Template (PPTX)', 'size' => '2 KB'],
                        ['filename' => 'HIA_Analytics_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & README (PDF)', 'size' => '8 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Council of Science Editors: Style and Reporting Standards for Quantitative Research', 'url' => 'https://www.councilscienceeditors.org', 'type' => 'Publishing Standard'],
                        ['title' => 'Nature Education: How to Deliver an Effective Scientific Presentation', 'url' => 'https://www.nature.com/scitable', 'type' => 'Presentation Guide'],
                    ],
                ],
            ],
        ];
    }
}

