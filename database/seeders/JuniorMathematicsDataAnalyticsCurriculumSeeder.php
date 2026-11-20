<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JuniorMathematicsDataAnalyticsCurriculumSeeder extends Seeder
{
    /**
     * Seed the InternProven Junior Mathematics & Data Analytics Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Create or update Program 02
            $internship = Internship::updateOrCreate(
                ['id' => 'int_jr_math_02'],
                [
                    'slug' => 'mathematics-data-analytics',
                    'title' => 'Mathematics & Data Analytics',
                    'discipline' => 'Science',
                    'academic_tier' => 'junior',
                    'status' => 'draft', // Initial draft status per prompt section 8
                    'level' => 'Beginner',
                    'total_tasks' => 10,
                    'estimated_duration' => '4 weeks',
                    'weekly_effort' => '3-5 hrs/week',
                    'enrollment_fee' => 0.00,
                    'currency' => 'NPR',
                    'target_audience' => '+2 Science (Grade 11 & Grade 12) Students (Mathematics preferred)',
                    'final_project_title' => 'Real-world Data Analysis Report',
                    'description' => 'A structured, hands-on mathematical modeling and data analytics internship designed specifically for +2 students in Nepal. Working as a Junior Data Analyst at Apex Analytics Lab, you will apply Grade 11/12 algebra, statistics, matrices, and probability to real-world datasets. You will clean messy data, calculate descriptive parameters, build dynamic spreadsheet models, uncover trends with scatter plots and trendlines, and deliver an executive-level analytical report and interactive dashboard.',
                    'short_description' => 'Hands-on data analytics simulation for +2 students: master spreadsheet modeling, descriptive statistics, trendline forecasting, and executive dashboard design.',
                    'learning_outcomes' => [
                        'Master spreadsheet fundamentals (formulas, cell references, logical and lookup functions in Google Sheets/Excel)',
                        'Calculate and interpret measures of central tendency (mean, median, mode) and dispersion (range, IQR, variance, standard deviation)',
                        'Clean and audit raw tabular datasets by identifying anomalies, duplicate entries, and missing values',
                        'Construct grouped frequency distributions, contingency tables, and dynamic Pivot Tables',
                        'Generate appropriate statistical charts (histograms, box plots, scatter plots) following publication standards',
                        'Model bivariate linear relationships (\$y = mx + c$), evaluate correlation coefficients, and simulate probabilistic scenarios',
                        'Synthesize findings into an interactive KPI dashboard and an executive analytical capstone report',
                    ],
                    'prerequisites' => [
                        'Currently enrolled in or completed Grade 11 or 12 (+2 Science, Management with Business Math, or equivalent)',
                        'Familiarity with basic algebraic equations, percentages, ratios, and Cartesian coordinates',
                        'Access to a computer or tablet with internet access and free spreadsheet software (Google Sheets or Microsoft Excel)',
                        'Curiosity to explore numbers, find patterns, and turn data into clear visual stories',
                    ],
                    'curriculum_connections' => [
                        'Statistics' => 'Mean, median, mode, standard deviation, variance, coefficient of variation, quartiles, and IQR',
                        'Algebra & Functions' => 'Linear equations (\$y = mx + c$), rate of change, slope, intercept, scatter plots, and curve fitting',
                        'Matrices & Tables' => 'Data arrays, rows and columns, conditional transformations, multi-attribute tables',
                        'Probability' => 'Relative frequency, empirical probability, sample space, compound events, and outcome simulations',
                    ],
                    'instructor_name' => 'Dr. Ramesh Adhikari',
                    'instructor_title' => 'Chief Quantitative Analyst & Mathematics Educator',
                    'instructor_organization' => 'Apex Analytics Lab & InternProven Junior',
                    'featured' => false,
                    'is_featured' => true,
                    'recommended' => true,
                    'next_task_title' => 'Task 1: The Data Analyst Mindset & Spreadsheet Foundations',
                    'next_task_id' => 'task_jr_math_01',
                ]
            );

            // 2. Insert all 10 tasks
            $tasks = $this->getTasks($internship->id);

            foreach ($tasks as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // Synchronize task count
            $actualCount = Task::where('internship_id', $internship->id)->count();
            $internship->update(['total_tasks' => $actualCount]);
        });
    }

    private function getTasks(string $internshipId): array
    {
        return [
            // =========================================================================
            // WEEK 1 — Foundations of Numerical Analysis & Spreadsheet Fluency
            // =========================================================================
            [
                'id' => 'task_jr_math_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Task 1: The Data Analyst Mindset & Spreadsheet Foundations',
                'short_description' => 'Set up your analytics workspace, navigate tabular matrices, format raw data, and implement fundamental arithmetic formulas and relative vs. absolute cell referencing.',
                'background_context' => "Welcome to Apex Analytics Lab! Modern science and industry rely heavily on data-informed decisions. As a Junior Data Analyst, your primary tool is the spreadsheet—a matrix of rows and columns that serves as the universal workbench for mathematical modeling. In this first assignment, you will transform unorganized raw records of a regional educational bookstore into a pristine, structured spreadsheet with dynamic arithmetic formulas.",
                'instructions' => "### 1. Introduction & Overview
Data analysts never perform manual calculations when software can automate them with absolute precision. In this task, you will build foundational spreadsheet fluency by working with Google Sheets or Microsoft Excel.

### 2. Learning Objectives (+2 Mathematics Curriculum)
- Understand tabular matrix structure: rows (observations), columns (variables), and cell coordinate systems (e.g., cell C4).
- Distinguish between relative referencing (`A1`), absolute referencing (`\$A\$1`), and mixed referencing (`\$A1` or `A\$1`).
- Implement basic algebraic operations: addition (`SUM`), subtraction, multiplication (`PRODUCT`), division, and percentage proportion calculations.

### 3. Background Mathematical Concepts
- **Matrix Representation of Data:** An \$m \times n$ table where \$m$ represents records and \$n$ represents measured attributes.
- **Percentage Change Formula:**
  $$\\text{Percentage Change} = \\frac{\\text{New Value} - \\text{Old Value}}{\\text{Old Value}} \\times 100$$
- **Absolute Referencing in Modeling:** When applying a fixed parameter (such as a 13% VAT tax rate or exchange rate stored in cell `F1`), using `\$F\$1` ensures formulas dragged down columns continue pointing to that exact scalar value.

### 4. Workplace Simulation & Scenario
Apex Analytics Lab has been contracted by *Himalayan Educational Stationery*, a supplier serving secondary schools across Bagmati Province. The store manager provided an unformatted sales ledger with missing totals, uncalculated discounts, and manual errors. Your supervisor, Dr. Ramesh Adhikari, wants you to convert this raw ledger into a professional, audit-ready financial matrix.

### 5. Step-by-Step Instructions
1. **Download Starter Dataset:** Download `stationery_sales_raw.csv` from the resources panel (or create a new Google Sheet / Excel workbook).
2. **Setup Sheet Structure:**
   - Create columns: `Transaction_ID`, `Item_Category`, `Unit_Cost_NPR`, `Quantity_Sold`, `Gross_Revenue`, `Discount_Rate`, `Discount_Amount`, `Net_Revenue`, `Tax_VAT_13%`, `Final_Total_NPR`.
3. **Write Dynamic Formulas:**
   - Gross Revenue: `= Unit_Cost * Quantity_Sold`
   - Discount Amount: `= Gross_Revenue * Discount_Rate`
   - Net Revenue: `= Gross_Revenue - Discount_Amount`
   - Put the VAT rate (`13%` or `0.13`) in a separate parameter cell (e.g., `M1`). Calculate `Tax_VAT_13%` using absolute referencing: `= Net_Revenue * \$M\$1`.
   - Final Total: `= Net_Revenue + Tax_VAT_13%`.
4. **Summary Statistics Row:**
   - Compute `SUM`, `AVERAGE`, `MIN`, and `MAX` at the bottom of numerical columns.
5. **Format Professionally:** Apply currency formatting (NPR), bold headers with a subtle navy background, alternating row shading (zebra lines), and border grids.

### 6. Concrete Worked Example
If a school purchases 45 units of *Class 11 Chemistry Lab Manuals* at NPR 320 each with an agreed 10% educational discount:
- Gross Revenue = $45 \\times 320 = \\text{NPR } 14,400$
- Discount Amount = $14,400 \\times 0.10 = \\text{NPR } 1,440$
- Net Revenue = $14,400 - 1,440 = \\text{NPR } 12,960$
- VAT (13% on Net) = $12,960 \\times 0.13 = \\text{NPR } 1,684.80$
- Final Total = $12,960 + 1,684.80 = \\text{NPR } 14,644.80$

### 7. Learning Resources & Recommended Reading
- Google Sheets Formula Quick Reference Guide (Sheets Help Center).
- +2 Grade 11 Mathematics Textbook: Chapter on Matrices and Tabular Computations.
- *Khan Academy:* Introduction to Spreadsheets and Cell Referencing.

### 8. Free & Accessible Tools
- Google Sheets (web-based, free with Google Account) or Microsoft Excel / LibreOffice Calc.
- Google Docs or MS Word to write your short commentary.

### 9. Submission Checklist
- [ ] Completed spreadsheet file (`.xlsx` or shared public Google Sheet view link).
- [ ] Correct implementation of relative vs. absolute cell referencing (`\$M\$1`).
- [ ] Summary row with `SUM`, `AVERAGE`, `MIN`, and `MAX` formulas.
- [ ] A 150-word written reflection explaining why hardcoding values in formulas is dangerous compared to cell referencing.

### 10. Marking Rubric (Total: 100 Points)
- **Formula Accuracy & Logic (40 pts):** All mathematical calculations use dynamic formulas with proper relative/absolute referencing; zero manual hardcoding.
- **Spreadsheet Structure & Formatting (25 pts):** Clear column headers, professional formatting, currency formatting, and legible layout.
- **Summary Row Metrics (20 pts):** Correct execution of aggregate functions (SUM, AVERAGE, MIN, MAX).
- **Reflection Memo (15 pts):** Clear explanation of the business risk of manual calculation versus algorithmic spreadsheet references.

### 11. Common Mistakes & Pro-Tips
- *Common Mistake:* Typing numbers directly like `=C2 * 0.13` instead of referencing a central VAT parameter cell `\$M\$1`. If tax law changes to 14%, a referenced cell requires 1 update; hardcoded values require editing every row!
- *Pro-Tip:* Double check cell references by pressing `Ctrl + ~` (tilde) in Excel/Sheets to display all formula syntax at once.

### 12. Academic Integrity & Safety Notice
All dataset figures provided are simulated educational records. Never enter real personal bank account numbers or confidential family financial records into practice spreadsheets.",
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Clean, audit-ready spreadsheet (.xlsx or Google Sheets link) with formulas', 'description' => 'Clean, audit-ready spreadsheet (.xlsx or Google Sheets link) with formulas', 'required' => true],
                    ['id' => 'd2', 'title' => '150-word reflection memo on dynamic cell referencing best practices', 'description' => '150-word reflection memo on dynamic cell referencing best practices', 'required' => true],
                ],
                'rubric' => [
                    ['criteria' => 'Formula Accuracy & Absolute Referencing', 'weight' => '40%', 'description' => 'Correct use of SUM, PRODUCT, and absolute parameter referencing'],
                    ['criteria' => 'Formatting & Structure', 'weight' => '25%', 'description' => 'Professional gridlines, currency signs, and header design'],
                    ['criteria' => 'Aggregate Row Computations', 'weight' => '20%', 'description' => 'Accurate aggregate calculations for totals, averages, min and max'],
                    ['criteria' => 'Reflection Memo', 'weight' => '15%', 'description' => 'Concise, coherent explanation of spreadsheet integrity'],
                ],
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
            ],

            [
                'id' => 'task_jr_math_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Task 2: Descriptive Statistics: Measures of Central Tendency',
                'short_description' => 'Compute the mean, median, and mode for continuous examination datasets and evaluate how outliers skew statistical interpretations.',
                'background_context' => "In statistics, summarizing large datasets into meaningful single indicators is essential. However, relying on the wrong metric can lead to misleading conclusions. In this assignment, you will explore real educational performance data from a cohort of 120 +2 Science students across multiple subjects (Physics, Chemistry, Biology, and Mathematics). You will compute the mean, median, and mode, and evaluate why the mean can be deceptively skewed by extreme outliers.",
                'instructions' => "### 1. Introduction & Overview
You have been handed raw examination score sheets. You must compute fundamental measures of central tendency and explain to school administrators which measure provides the most honest reflection of student performance.

### 2. Learning Objectives (+2 Mathematics Curriculum)
- Understand and calculate Arithmetic Mean: $\\bar{x} = \\frac{\\sum x_i}{N}$.
- Determine the Median (the 50th percentile) and Mode (most frequent score) for both raw and grouped scores.
- Analyze the impact of positive (right) and negative (left) skewness caused by extreme scores (outliers).

### 3. Background Mathematical Concepts
- **Arithmetic Mean:** Highly sensitive to extreme values. One student scoring 100 or 0 can shift the entire class average.
- **Median:** Resilient to outliers because it depends solely on rank order:
  $$\\text{Position of Median} = \\frac{N+1}{2}$$
- **Mode:** The value with maximum frequency; essential for identifying the most common student grade bracket.
- **Skewness:** When $\\text{Mean} > \\text{Median}$, data is right-skewed (skewed by high performers). When $\\text{Mean} < \\text{Median}$, data is left-skewed (skewed by very low scores).

### 4. Workplace Simulation & Scenario
The Academic Council at Apex High School noticed that while the 'average' (+2 Science Physics mark) was reported as 68%, half the class complained that the exam was abnormally difficult. The Principal suspects that a small cluster of top-scoring Olympiad students pulled the mean upwards. As the Junior Data Analyst, your role is to run an impartial statistical audit.

### 5. Step-by-Step Instructions
1. **Load Examination Dataset:** Use the provided `student_marks_cohort.csv` containing scores for 120 students across Physics, Chemistry, and Mathematics.
2. **Calculate Measures:**
   - In your spreadsheet, compute for each subject: `=AVERAGE(range)`, `=MEDIAN(range)`, and `=MODE.MULT(range)`.
3. **Detect Outliers:**
   - Sort data to find the lowest 5 and highest 5 scores.
   - Recompute the mean after temporarily removing the top 3 extreme scores to quantify the 'Outlier Impact'.
4. **Draft Statistical Analysis Report (300 words):**
   - Present a comparison table of Mean vs. Median for each subject.
   - Explain whether each distribution is symmetric, right-skewed, or left-skewed.
   - Advise the Principal on whether teacher performance bonuses should be based on Mean or Median marks, providing clear mathematical justification.

### 6. Concrete Worked Example
Consider 7 student scores in a quiz: `[42, 45, 48, 50, 52, 54, 98]`.
- Mean $\\bar{x} = \\frac{42+45+48+50+52+54+98}{7} = \\frac{389}{7} = 55.57$
- Median = 4th value = $50$
- Notice: 6 out of 7 students scored below the 'average' (55.57)! The single outlier of 98 inflated the mean by over 5.5 marks. Here, the Median (50) is the superior measure of typical performance.

### 7. Learning Resources & Recommended Reading
- +2 Grade 11 Mathematics: Chapter on Statistics (Central Tendency).
- *OpenStax Introductory Statistics:* Chapter 2: Describing Data.

### 8. Free & Accessible Tools
- Google Sheets / Excel functions: `AVERAGE`, `MEDIAN`, `MODE.SNGL`, `TRIMMEAN`.

### 9. Submission Checklist
- [ ] Spreadsheet showing formulas for Mean, Median, and Mode across all subjects.
- [ ] Comparison table highlighting the difference between Mean and Median.
- [ ] 300-word written analysis with recommendations for school leadership.

### 10. Marking Rubric (Total: 100 Points)
- **Mathematical Accuracy (40 pts):** Correct computation of mean, median, and mode for all columns.
- **Skewness & Outlier Analysis (30 pts):** Correctly identifies distribution skewness and quantifies the distortion caused by extreme scores.
- **Executive Communication (20 pts):** Written recommendations are clear, logical, and appropriate for non-mathematician administrators.
- **Formatting & Layout (10 pts):** Clean table styling and well-organized data presentation.

### 11. Common Mistakes & Pro-Tips
- *Common Mistake:* Treating zero scores (`0`) as blank cells. In Excel, `AVERAGE` skips blanks but counts `0`, which radically changes results!
- *Pro-Tip:* When reporting stats, always present both the Mean and the Median side-by-side to immediately reveal skewness.

### 12. Academic Integrity & Safety Notice
Student names in this dataset are pseudonyms and generated for training purposes. Maintain academic confidentiality and treat all personal data with respect.",
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Spreadsheet audit with central tendency calculations across 3 subject cohorts', 'description' => 'Spreadsheet audit with central tendency calculations across 3 subject cohorts', 'required' => true],
                    ['id' => 'd2', 'title' => '300-word advisory memo explaining Mean vs. Median skewness to the school principal', 'description' => '300-word advisory memo explaining Mean vs. Median skewness to the school principal', 'required' => true],
                ],
                'rubric' => [
                    ['criteria' => 'Statistical Calculations', 'weight' => '40%', 'description' => 'Accurate formulas for mean, median, and mode'],
                    ['criteria' => 'Skewness & Outlier Evaluation', 'weight' => '30%', 'description' => 'Clear evaluation of how extreme values skew the distribution'],
                    ['criteria' => 'Leadership Advisory Memo', 'weight' => '20%', 'description' => 'Actionable and sound advice grounded in mathematical principles'],
                    ['criteria' => 'Presentation Quality', 'weight' => '10%', 'description' => 'Clean tabular design and clear labeling'],
                ],
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
            ],

            [
                'id' => 'task_jr_math_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Task 3: Measures of Dispersion: Spread, Variance, and Standard Deviation',
                'short_description' => 'Quantify consistency and variability in scientific experimental trials by calculating range, interquartile range (IQR), variance, and standard deviation.',
                'background_context' => "Central tendency tells only half the story. Two classes or two medical drugs can have the exact same mean score, yet one may be steady and reliable while the other is wildly erratic. To understand reliability, scientists measure dispersion. In this task, you will analyze laboratory battery discharge rates across two competing cell formulations to determine which battery provides more consistent voltage output.",
                'instructions' => "### 1. Introduction & Overview
As a data analyst, you must quantify how much individual data points vary around their center. High variance means unpredictable outcomes; low variance signifies consistency.

### 2. Learning Objectives (+2 Mathematics Curriculum)
- Understand and calculate the **Range**: $\\text{Max} - \\text{Min}$.
- Calculate the **Interquartile Range (IQR)**: \$Q_3 - Q_1$.
- Calculate Sample Variance (\$s^2$) and Sample Standard Deviation (\$s$):
  $\$s = \\sqrt{\\frac{\\sum (x_i - \\bar{x})^2}{n - 1}}$$
- Calculate the **Coefficient of Variation (CV)** to compare variability between different units:
  $$\\text{CV} = \\frac{s}{\\bar{x}} \\times 100\\%$$

### 3. Background Mathematical Concepts
- **Degrees of Freedom (\$n-1$):** Used for sample standard deviation (`STDEV.S`) to prevent underestimation of population variance.
- **Normal Distribution Empirical Rule:** For bell-shaped data, roughly 68% of values fall within $\\bar{x} \\pm 1s$, and 95% fall within $\\bar{x} \\pm 2s$.
- **IQR & Outlier Thresholds:** Values falling below \$Q_1 - 1.5 \\times \\text{IQR}$ or above \$Q_3 + 1.5 \\times \\text{IQR}$ are mathematically flagged as outliers.

### 4. Workplace Simulation & Scenario
Apex Analytics Lab is testing renewable solar storage batteries for rural microgrid installations in Solukhumbu. Engineering provided test logs of 50 charge-discharge cycle durations for two battery prototypes: Model Alpha and Model Beta. Both models average 12.0 hours per discharge. Your task is to prove which model is more reliable using standard deviation and CV.

### 5. Step-by-Step Instructions
1. **Load Test Dataset:** Download `battery_discharge_trials.csv`.
2. **Compute Dispersion Metrics in Spreadsheet:**
   - Range: `=MAX(range) - MIN(range)`
   - First Quartile (\$Q_1$): `=QUARTILE.INC(range, 1)`
   - Third Quartile (\$Q_3$): `=QUARTILE.INC(range, 3)`
   - Interquartile Range (IQR): `=Q3 - Q1`
   - Sample Standard Deviation: `=STDEV.S(range)`
   - Coefficient of Variation (CV): `=(STDEV.S / AVERAGE) * 100`
3. **Comparative Analysis:** Compare Model Alpha vs. Model Beta in a clean comparison table.
4. **Draft Engineering Recommendation Memo (250-350 words):**
   - Interpret the standard deviation in physical terms (hours of variation).
   - Explain why the model with lower variance is preferred for critical hospital equipment, even if both have identical average runtime.

### 6. Concrete Worked Example
Suppose Model Alpha cycle times have \$s = 0.4$ hours and Model Beta has \$s = 2.8$ hours with $\\bar{x} = 12.0$ hours:
- For Model Alpha, 95% of battery runs last between $12.0 \\pm 2(0.4) = 11.2$ to $12.8$ hours. It is dependable.
- For Model Beta, 95% of runs fall between $12.0 \\pm 2(2.8) = 6.4$ to $17.6$ hours. It risks sudden premature shutoff!
- Alpha\'s $\\text{CV} = \\frac{0.4}{12.0} \\times 100 = 3.33\\%$; Beta\'s $\\text{CV} = \\frac{2.8}{12.0} \\times 100 = 23.33\\%$. Model Alpha is far superior.

### 7. Learning Resources & Recommended Reading
- +2 Grade 11 Mathematics: Chapter on Measures of Dispersion (Standard Deviation and CV).
- Khan Academy: Variance and Standard Deviation of a Sample.

### 8. Free & Accessible Tools
- Google Sheets / MS Excel (`STDEV.S`, `VAR.S`, `QUARTILE.INC`).

### 9. Submission Checklist
- [ ] Spreadsheet workbook with formulas calculating Range, \$Q_1$, \$Q_3$, IQR, Variance, Standard Deviation, and CV.
- [ ] Summary comparison table between Model Alpha and Model Beta.
- [ ] 250-350 word written technical memo detailing the engineering recommendation.

### 10. Marking Rubric (Total: 100 Points)
- **Dispersion Formulas (40 pts):** Accurate implementation of \$s$, IQR, and CV without calculation errors.
- **Physical Interpretation (30 pts):** Thorough conceptual explanation of how standard deviation translates into physical risk and reliability.
- **Executive Comparison Table (20 pts):** Cleanly labeled comparative summary.
- **Clarity & Technical Tone (10 pts):** Professional writing adhering to engineering standards.

### 11. Common Mistakes & Pro-Tips
- *Common Mistake:* Using `STDEV.P` (population) instead of `STDEV.S` (sample). Since we are testing a sample batch of 50 runs, \$n-1$ sample formula must be used.
- *Pro-Tip:* Express CV as a percentage with 2 decimal places to make comparisons intuitive across any unit of measure.

### 12. Academic Integrity & Safety Notice
Engineering data is simulated. No physical electrical equipment or high voltage experiments are to be conducted at home.",
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Spreadsheet with dispersion calculations and CV comparison table', 'description' => 'Spreadsheet with dispersion calculations and CV comparison table', 'required' => true],
                    ['id' => 'd2', 'title' => '250-350 word reliability engineering advisory memo', 'description' => '250-350 word reliability engineering advisory memo', 'required' => true],
                ],
                'rubric' => [
                    ['criteria' => 'Formula Accuracy', 'weight' => '40%', 'description' => 'Correct use of STDEV.S, QUARTILE, and variance formulas'],
                    ['criteria' => 'Technical Interpretation', 'weight' => '30%', 'description' => 'Correct conceptual translation of standard deviation into operational consistency'],
                    ['criteria' => 'Comparative Table', 'weight' => '20%', 'description' => 'Clear side-by-side presentation of statistical metrics'],
                    ['criteria' => 'Documentation & Tone', 'weight' => '10%', 'description' => 'Professional scientific writing without informal jargon'],
                ],
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
            ],

            // =========================================================================
            // WEEK 2 — Data Cleaning, Organization & Categorical Analysis
            // =========================================================================
            [
                'id' => 'task_jr_math_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Task 4: Data Cleaning & Quality Control',
                'short_description' => 'Audit, clean, and standardize a noisy real-world raw dataset by handling null values, eliminating duplicates, fixing data types, and setting validation rules.',
                'background_context' => "In real life, data is never clean. It is messy, contains typos ('KTM', 'Kathmandu', 'kathmandu '), invalid negative ages, blank rows, and formatting errors. Data scientists spend over 60% of their time cleaning data because flawed data leads to disastrous statistical conclusions ('Garbage In, Garbage Out'). In this task, you will receive an uncleaned customer survey dataset and transform it into an analysis-ready dataset.",
                'instructions' => "### 1. Introduction & Overview
Before you run algorithms or create charts, you must audit the dataset for integrity. In this task, you will systematically locate anomalies and document your cleaning protocol.

### 2. Learning Objectives (+2 Mathematics Curriculum)
- Understand data types: Nominal/Categorical (strings), Ordinal (ranked), Discrete numerical (integers), and Continuous (reals).
- Apply logic gates and conditional formulas (`IF`, `AND`, `OR`, `ISBLANK`, `TRIM`, `PROPER`).
- Formulate data validation boundaries and filter rules to enforce referential integrity.

### 3. Background Mathematical Concepts
- **Data Integrity Matrix:** Every variable column must conform to strict domain constraints:
  $$\\text{Domain: } x \\in [x_{\\min}, x_{\\max}]$$
  For example, a customer satisfaction rating must satisfy $1 \\le \\text{Rating} \\le 5$. A rating of `99` is an input error.
- **Handling Missingness:** Imputation with median/mean vs. row deletion based on sample significance.

### 4. Workplace Simulation & Scenario
Apex Analytics Lab received 200 public transport survey responses from commuters in Pokhara and Kathmandu. The raw CSV is riddled with casing inconsistencies, trailing whitespaces, impossible travel times (e.g., `-15` minutes or `999` hours), and duplicate survey submissions. You must clean this dataset and submit a Data Audit Trail log.

### 5. Step-by-Step Instructions
1. **Load Raw Data:** Open `commuter_survey_raw.csv`. Duplicate the tab to keep the original raw data untouched as a baseline.
2. **Text Cleaning:**
   - Use `=TRIM(cell)` to remove rogue leading and trailing spaces.
   - Use `=PROPER(cell)` to standardize city names (e.g., converting 'kAtHmanDu' to 'Kathmandu').
3. **Deduplication:**
   - Use spreadsheet 'Remove Duplicates' or create a unique composite key `=CONCAT(Name, Phone_Hash)` to eliminate duplicate respondent entries.
4. **Range & Logic Auditing:**
   - Check numerical bounds: Flag negative ages or commuting minutes using conditional formatting (highlight red).
   - Correct or filter invalid entries according to standard cleaning rules (replace impossible outliers with column median or remove corrupt rows).
5. **Set Data Validation:**
   - Create a dropdown validation rule on the `Transport_Mode` column restricted to: `Bus`, `Microbus`, `Motorbike`, `Bicycle`, `Walking`.
6. **Compile Data Audit Log:**
   - Fill out a 1-page table summarizing: Number of raw rows, number of duplicates removed, number of typos fixed, number of invalid numbers corrected, and final clean row count.

### 6. Concrete Worked Example
A commuter row contains: `Name: 'Aayush Shrestha '`, `City: 'pokhara'`, `Commute_Minutes: -45`.
- After applying `=TRIM(A2)`, trailing space is removed.
- After applying `=PROPER(B2)`, 'pokhara' becomes 'Pokhara'.
- The negative commute `-45` violates physical possibility \$t > 0$. Flagged via conditional rule `=C2 < 0`. The analyst investigates: if it was a sign entry typo, correct to `45`; if unverifiable, replace with median commute time (32 mins) and log the action in the Audit Trail.

### 7. Learning Resources & Recommended Reading
- Google Sheets: Data Validation and Conditional Formatting Documentation.
- *Data Literacy Project:* Principles of Data Cleansing and Hygiene.

### 8. Free & Accessible Tools
- Google Sheets / Excel functions: `TRIM`, `PROPER`, `UPPER`, `IF`, `COUNTBLANK`, Data Validation tool.

### 9. Submission Checklist
- [ ] Cleaned spreadsheet with two tabs: `Raw_Untouched` and `Cleaned_Validated`.
- [ ] Active data validation rule on categorical columns.
- [ ] Documented Data Audit Trail table detailing all corrections made.

### 10. Marking Rubric (Total: 100 Points)
- **Cleaning Thoroughness (40 pts):** All typos, spaces, duplicates, and impossible bounds successfully resolved.
- **Validation Implementation (25 pts):** Correct dropdowns and conditional formatting rules applied.
- **Audit Trail Documentation (25 pts):** Complete, step-by-step record of transformations and justifications.
- **Organization (10 pts):** Clear sheet tabs and professional presentation.

### 11. Common Mistakes & Pro-Tips
- *Common Mistake:* Overwriting raw data directly without saving an untouched original copy. Always preserve the raw source.
- *Pro-Tip:* Use conditional formatting to visually highlight errors before removing or editing them.

### 12. Academic Integrity & Safety Notice
The commuter survey dataset is synthetic. Do not paste real private phone numbers or personal identifiers into online tools.",
                'deliverables' => [
                    'Multi-tab spreadsheet with untouched raw data, clean data, and validation rules',
                    '1-page Data Audit Trail table summarizing all anomalies detected and rectified',
                ],
                'rubric' => [
                    ['criteria' => 'Data Cleansing Execution', 'weight' => '40%', 'description' => 'Zero remaining anomalies, duplicates, or erratic formatting in cleaned tab'],
                    ['criteria' => 'Validation Rules & Logic', 'weight' => '25%', 'description' => 'Proper application of data validation and conditional formatting'],
                    ['criteria' => 'Audit Trail Completeness', 'weight' => '25%', 'description' => 'Detailed log of modifications and decision logic'],
                    ['criteria' => 'Workbook Structure', 'weight' => '10%', 'description' => 'Well-organized tabs and clear naming conventions'],
                ],
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
            ],

            [
                'id' => 'task_jr_math_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Task 5: Frequency Distributions & Dynamic Pivot Tables',
                'short_description' => 'Aggregate raw transactional data into grouped frequency distributions, calculate relative and cumulative frequencies, and build dynamic Pivot Tables.',
                'background_context' => "When dealing with hundreds or thousands of transactions, looking at individual rows is impossible. Mathematicians group data into frequency tables and cross-tabulations. In modern data systems, the most powerful tool for multi-dimensional aggregation is the Pivot Table. In this assignment, you will aggregate regional retail sales data across five provincial hubs in Nepal to uncover categorical patterns.",
                'instructions' => "### 1. Introduction & Overview
A frequency distribution condenses raw data into ordered intervals (classes), revealing where values concentrate. Pivot Tables allow you to cross-tabulate categories instantly without writing hundreds of manual counting formulas.

### 2. Learning Objectives (+2 Mathematics Curriculum)
- Construct grouped frequency distributions: determine Class Intervals (\$i$), Class Boundaries, and Mid-points (\$x$).
- Calculate Relative Frequency (\$f_i / N$) and Cumulative Frequency (\$cf$, 'less than' and 'more than' types).
- Master cross-tabulation: generate 2-way contingency tables comparing two categorical variables using Pivot Tables.

### 3. Background Mathematical Concepts
- **Sturges\' Rule for Class Intervals:**
  $\$k = 1 + 3.322 \\log_{10}(N)$$
  where \$k$ is the recommended number of class intervals and \$N$ is total sample size.
- **Class Width (\$h$):**
  $\$h = \\frac{\\text{Range}}{k} = \\frac{x_{\\max} - x_{\\min}}{k}$$
- **Cumulative Frequency (\$cf$):** Running total of frequencies used to determine quartiles and medians graphically (ogive curves).

### 4. Workplace Simulation & Scenario
Himalayan Retail Mart operates outlets in Kathmandu, Pokhara, Biratnagar, Butwal, and Nepalgunj. Management has provided a dataset of 500 sales transactions across four product categories: Groceries, Electronics, Apparel, and Health. The Regional Director wants a summary report showing total revenue and average transaction value broken down by city and product type.

### 5. Step-by-Step Instructions
1. **Load Cleaned Dataset:** Open `retail_sales_500.csv`.
2. **Construct Grouped Frequency Table (Manual Formula):**
   - In a new sheet tab, define class intervals for transaction amounts: `0 - 500`, `501 - 1000`, `1001 - 2500`, `2501 - 5000`, `5001 - 10000`.
   - Use `=COUNTIFS()` to compute frequency for each interval.
   - Compute columns for Relative Frequency (%) and Cumulative Frequency (\$cf$).
3. **Build Pivot Table:**
   - Select the dataset and insert a Pivot Table.
   - Set `City` as Rows.
   - Set `Product_Category` as Columns.
   - Set `Transaction_Amount` as Values (calculate both `SUM` for total revenue and `AVERAGE` for mean basket size).
4. **Interpret Findings (250-300 words):**
   - Which city generated the highest gross revenue?
   - Which category has the highest average ticket value?
   - How does the grouped frequency distribution help determine cash register float policies?

### 6. Concrete Worked Example
If a transaction bracket `NPR 1,001 - 2,500` contains 180 out of 500 transactions:
- Frequency \$f = 180$
- Relative Frequency = $\\frac{180}{500} = 0.36 = 36\\%$
- If the previous cumulative frequency was 140, new Cumulative Frequency \$cf = 140 + 180 = 320$.
- Meaning: $64\\%$ ($320/500$) of all store customers spend NPR 2,500 or less per visit.

### 7. Learning Resources & Recommended Reading
- +2 Grade 11 Mathematics: Chapter on Frequency Distributions and Ogives.
- Google Sheets: Pivot Tables Step-by-Step Guide.

### 8. Free & Accessible Tools
- Google Sheets / Excel Pivot Table Builder.

### 9. Submission Checklist
- [ ] Grouped frequency distribution table with Class Intervals, Frequencies, Relative Frequencies, and Cumulative Frequencies.
- [ ] Working interactive Pivot Table cross-tabulating City against Product Category.
- [ ] 250-300 word executive summary interpreting the findings.

### 10. Marking Rubric (Total: 100 Points)
- **Grouped Frequency Mathematics (35 pts):** Correct interval setup, frequencies, relative percentages, and cumulative sums.
- **Pivot Table Construction (35 pts):** Fully functional Pivot Table summarizing both SUM and AVERAGE metrics correctly.
- **Analytical Insights (20 pts):** Clear deductions identifying top-performing categories and regional patterns.
- **Presentation (10 pts):** Clean table styling and formatting.

### 11. Common Mistakes & Pro-Tips
- *Common Mistake:* Confusing SUM (total money made) with COUNT (number of transactions). Always double check the Pivot Table aggregation field setting.
- *Pro-Tip:* Add Pivot Table slicers to filter dynamically by date or category with a single click.

### 12. Academic Integrity & Safety Notice
Dataset is synthetic. Keep calculations rigorous and verified.",
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Spreadsheet tab with mathematical grouped frequency distribution table', 'description' => 'Spreadsheet tab with mathematical grouped frequency distribution table', 'required' => true],
                    ['id' => 'd2', 'title' => 'Interactive Pivot Table cross-tabulation', 'description' => 'Interactive Pivot Table cross-tabulation', 'required' => true],
                    ['id' => 'd3', 'title' => '250-300 word analytical commentary on revenue drivers', 'description' => '250-300 word analytical commentary on revenue drivers', 'required' => true],
                ],
                'rubric' => [
                    ['criteria' => 'Frequency Table Formulation', 'weight' => '35%', 'description' => 'Correct frequency, relative frequency, and cumulative totals'],
                    ['criteria' => 'Pivot Table Mastery', 'weight' => '35%', 'description' => 'Accurate cross-tabulation with appropriate aggregation metrics'],
                    ['criteria' => 'Commercial Insights', 'weight' => '20%', 'description' => 'Astute interpretation of commercial drivers across cities and categories'],
                    ['criteria' => 'Clarity & Layout', 'weight' => '10%', 'description' => 'Clean presentation conforming to statistical standards'],
                ],
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
            ],

            // =========================================================================
            // WEEK 3 — Visual Analytics & Correlation Modeling
            // =========================================================================
            [
                'id' => 'task_jr_math_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Task 6: Visual Analytics: Choosing the Right Chart',
                'short_description' => 'Select, design, and format publication-standard statistical charts (Histograms, Box Plots, Bar Charts, and Time Series) to tell accurate visual stories.',
                'background_context' => "A chart is worth a thousand numbers, but a poorly chosen chart misleads audiences. Showing continuous distributions with a pie chart or unordered bar charts creates cognitive chaos. In this assignment, you will take clean datasets and produce a four-panel visual chart gallery conforming to strict academic and corporate visualization standards.",
                'instructions' => "### 1. Introduction & Overview
Data visualization is the graphical representation of mathematical information. In this task, you will learn the exact decision matrix for selecting the right chart for the right variable type.

### 2. Learning Objectives (+2 Mathematics Curriculum)
- Master chart taxonomy:
  - **Histograms:** continuous variable distribution and skewness.
  - **Box-and-Whisker Plots:** five-number summary (\$Min, Q_1, Median, Q_3, Max$) and visual outlier identification.
  - **Bar / Column Charts:** discrete categorical comparisons.
  - **Line Charts:** continuous time-series trends.
- Avoid chart junk: 3D effects, deceptive truncated axes, and unreadable color palettes.

### 3. Background Mathematical Concepts
- **Five-Number Summary:** The five values that divide ordered continuous data into quartiles.
- **Histogram Binning:** Equal interval bins where the area of each bar is proportional to frequency.
- **Aspect Ratio & Axis Scaling:** Truncating the vertical axis (e.g., starting at 80 instead of 0 on a bar chart) falsely exaggerates minor differences.

### 4. Workplace Simulation & Scenario
Apex Analytics Lab is assembling the quarterly infographic briefing for the National Science & Technology Foundation. You must produce four distinct, publication-quality charts illustrating student demographics, score distributions, and attendance patterns over time.

### 5. Step-by-Step Instructions
1. **Dataset:** Use the provided multi-variable dataset `student_demographics_performance.csv`.
2. **Generate Chart 1 (Histogram):** Plot the distribution of Mathematics exam scores with 10-point bin widths. Label the X-axis 'Score Range (%)' and Y-axis 'Student Frequency'.
3. **Generate Chart 2 (Box-and-Whisker Plot):** Plot the score distributions across three subjects (Physics, Chemistry, Biology) side-by-side to visually compare medians, IQRs, and outliers.
4. **Generate Chart 3 (Clustered Bar Chart):** Compare pass rates (%) by school district. Ensure the Y-axis starts strictly at 0 to avoid distortion.
5. **Generate Chart 4 (Line Chart):** Show weekly student study portal login hours over a 16-week academic term.
6. **Formatting Standards:**
   - Every chart must have a clear, descriptive title.
   - All axes must have units of measurement (e.g., 'Hours/Week', 'NPR', '%').
   - High-contrast color scheme; no unnecessary 3D shadows.
7. **Write Chart Annotation Memo (200 words):** Provide a 1-paragraph interpretation explaining what each chart proves.

### 6. Concrete Worked Example
When comparing three subjects on a Box Plot:
- If Physics has a compact box with median 72 and Biology has a tall box spanning 40 to 85 with median 58:
- The chart instantly shows that Physics grades are tightly clustered around a high mark, whereas Biology scores have high dispersion (large variance) with widespread student struggle.

### 7. Learning Resources & Recommended Reading
- *Claus O. Wilke:* Fundamentals of Data Visualization (O'Reilly Open Book).
- FlowingData: Chart Choosing Guide.

### 8. Free & Accessible Tools
- Google Sheets / Excel Chart Editor.

### 9. Submission Checklist
- [ ] Four properly formatted charts (Histogram, Box Plot, Bar Chart, Line Chart) embedded in spreadsheet or PDF report.
- [ ] Zero deceptive visual artifacts (e.g., non-zero bar chart baseline).
- [ ] 200-word written annotation interpreting the key takeaway from each graphic.

### 10. Marking Rubric (Total: 100 Points)
- **Chart Selection & Accuracy (40 pts):** Appropriate chart type selected for each mathematical variable type.
- **Design & Labeling Standards (30 pts):** All axes labeled with units, informative titles, proper zero baselines, clean typography.
- **Analytical Annotation (20 pts):** Sharp, mathematically sound commentary explaining the trends.
- **Aesthetic Polish (10 pts):** Clean color palette, professional gridlines, and publication quality.

### 11. Common Mistakes & Pro-Tips
- *Common Mistake:* Using a Pie Chart with more than 5 slices. Never use pie charts for complex data; use horizontal bar charts ordered from highest to lowest instead.
- *Pro-Tip:* Give charts action-oriented titles (e.g., 'Physics Scores Show High Consistency Compared to Biology' instead of 'Chart 1: Scores').

### 12. Academic Integrity & Safety Notice
Ensure axes represent true mathematical ratios. Never crop axes to exaggerate small effects.",
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Spreadsheet or document containing 4 publication-quality statistical charts', 'description' => 'Spreadsheet or document containing 4 publication-quality statistical charts', 'required' => true],
                    ['id' => 'd2', 'title' => '200-word explanatory caption and interpretation for each chart', 'description' => '200-word explanatory caption and interpretation for each chart', 'required' => true],
                ],
                'rubric' => [
                    ['criteria' => 'Chart Appropriateness', 'weight' => '40%', 'description' => 'Correct chart types matching continuous and categorical variables'],
                    ['criteria' => 'Visual Integrity & Labeling', 'weight' => '30%', 'description' => 'Proper axes, zero baselines, clear units, and descriptive titles'],
                    ['criteria' => 'Interpretive Insight', 'weight' => '20%', 'description' => 'Accurate narrative extraction of findings from charts'],
                    ['criteria' => 'Visual Cleanliness', 'weight' => '10%', 'description' => 'High contrast, no 3D distortion, clean modern appearance'],
                ],
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
            ],

            [
                'id' => 'task_jr_math_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Task 7: Bivariate Data, Scatter Plots, and Linear Trendline Modeling',
                'short_description' => 'Plot paired numerical variables on Cartesian scatter plots, calculate Pearson correlation coefficient r, and derive linear regression equations (y = mx + c).',
                'background_context' => "Science and economics progress by discovering how one variable changes in response to another. Does studying more hours increase test scores? Does fertilizer application increase crop yield? By plotting bivariate data $(x_i, y_i)$, mathematicians fit linear trendlines and calculate correlation coefficients. In this task, you will model the mathematical relationship between study hours and exam performance.",
                'instructions' => "### 1. Introduction & Overview
Linear regression is one of the foundational algorithms in machine learning and data science. In this assignment, you will model bivariate data using Cartesian scatter plots and linear functions (\$y = mx + c$).

### 2. Learning Objectives (+2 Mathematics Curriculum)
- Understand independent (\$x$) and dependent (\$y$) variables.
- Construct Scatter Plots on a Cartesian coordinate grid.
- Calculate and interpret Pearson\'s Correlation Coefficient (\$r$):
  $\$r = \\frac{\\sum (x - \\bar{x})(y - \\bar{y})}{\\sqrt{\\sum (x - \\bar{x})^2 \\sum (y - \\bar{y})^2}}$$
- Derive the Linear Regression Trendline: $\\hat{y} = mx + c$, determining the slope \$m$ (rate of change) and y-intercept \$c$.
- Evaluate the Coefficient of Determination (\$R^2$).

### 3. Background Mathematical Concepts
- **Interpretation of \$r$:**
  - \$r = +1$: Perfect positive linear correlation.
  - \$r = 0$: No linear correlation.
  - \$r = -1$: Perfect negative linear correlation.
  - $0.7 < |r| < 1.0$: Strong relationship.
- **Slope (\$m$):** The expected change in \$y$ for each unit increase in \$x$:
  $\$m = \\frac{\\Delta y}{\\Delta x}$$
- **Correlation vs. Causation:** Just because two variables correlate does not mean one causes the other (spurious correlation).

### 4. Workplace Simulation & Scenario
The Department of Education has logged weekly self-study hours (\$x$) and final mathematics percentage scores (\$y$) for 60 Grade 12 students. Apex Analytics Lab has been tasked with answering two questions:
1. Is there a statistically strong linear relationship between study hours and final grades?
2. If a student studies 14 hours per week, what is their predicted exam score according to the model?

### 5. Step-by-Step Instructions
1. **Load Bivariate Dataset:** Download `study_hours_vs_grades.csv`.
2. **Create Scatter Plot:**
   - Plot `Study_Hours_Weekly` on the horizontal X-axis (independent).
   - Plot `Exam_Score_Percentage` on the vertical Y-axis (dependent).
3. **Calculate Pearson Correlation Coefficient (\$r$):**
   - Use the formula `=CORREL(x_range, y_range)`.
4. **Fit Linear Trendline:**
   - In the chart settings, enable 'Trendline', select 'Linear', check 'Show Equation', and check 'Show R-squared (\$R^2$)'.
   - Verify slope \$m$ using formula `=SLOPE(y_range, x_range)` and intercept \$c$ using `=INTERCEPT(y_range, x_range)`.
5. **Predictive Modeling Calculation:**
   - Write down the resulting mathematical equation: $\\hat{y} = mx + c$.
   - Calculate predicted scores for \$x = 5$ hours, \$x = 10$ hours, and \$x = 14$ hours.
   - Identify any limitations of the model (e.g., does studying 40 hours predict score $> 100\\%$?).
6. **Compile Technical Modeling Memo (300 words):** Present the scatter plot, explain slope \$m$, interpret \$R^2$, and discuss model limits.

### 6. Concrete Worked Example
Suppose regression yields $\\hat{y} = 3.25x + 38.50$ with \$R^2 = 0.74$ (\$r = 0.86$):
- Slope \$m = 3.25$: For every 1 additional hour spent studying per week, a student\'s exam mark is predicted to rise by 3.25 percentage points.
- Intercept \$c = 38.50$: A student who studies 0 hours per week is predicted to score 38.50%.
- For \$x = 12$ hours: $\\hat{y} = 3.25(12) + 38.50 = 39.0 + 38.50 = 77.5\\%$.
- \$R^2 = 0.74$: $74\\%$ of the variation in exam scores can be explained by weekly study hours.

### 7. Learning Resources & Recommended Reading
- +2 Grade 12 Mathematics: Chapter on Correlation and Regression.
- Khan Academy: Bivariate Numerical Data and Scatter Plots.

### 8. Free & Accessible Tools
- Google Sheets / Excel functions: `CORREL`, `SLOPE`, `INTERCEPT`, `RSQ`, Scatter Plot chart.

### 9. Submission Checklist
- [ ] Scatter plot with fitted linear trendline, displayed equation, and \$R^2$ value.
- [ ] Verified spreadsheet formulas for `CORREL`, `SLOPE`, and `INTERCEPT`.
- [ ] Linear prediction calculations for specified study hours.
- [ ] 300-word technical memo addressing slope interpretation and extrapolation limits.

### 10. Marking Rubric (Total: 100 Points)
- **Scatter Plot & Trendline Fitting (35 pts):** Correct axes assignment, properly fitted linear trendline showing equation and \$R^2$.
- **Mathematical Formula Verification (30 pts):** Accurate calculation of \$r$, \$m$, \$c$, and \$R^2$ via spreadsheet functions.
- **Predictive Scenarios & Model Limits (25 pts):** Correct algebraic predictions and thoughtful evaluation of model bounds (extrapolation).
- **Communication & Formatting (10 pts):** Well-structured technical memo with clear mathematical typography.

### 11. Common Mistakes & Pro-Tips
- *Common Mistake:* In Excel\'s `=SLOPE()` and `=INTERCEPT()`, the syntax requires `(known_y's, known_x's)`. Reversing them (\$x, y$) produces the reciprocal slope!
- *Pro-Tip:* Always warn users about extrapolation beyond observed data bounds (\$x > x_{\\max}$).

### 12. Academic Integrity & Safety Notice
Ensure all data points are plotted honestly without cherry-picking points to force a desired slope.",
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Spreadsheet tab with scatter plot, trendline equation, R-squared, and formula checks', 'description' => 'Spreadsheet tab with scatter plot, trendline equation, R-squared, and formula checks', 'required' => true],
                    ['id' => 'd2', 'title' => '300-word regression modeling report with predictions and boundary analysis', 'description' => '300-word regression modeling report with predictions and boundary analysis', 'required' => true],
                ],
                'rubric' => [
                    ['criteria' => 'Regression Plotting & Fitting', 'weight' => '35%', 'description' => 'Correct scatter plot and linear equation derivation'],
                    ['criteria' => 'Formulaic Verification', 'weight' => '30%', 'description' => 'Correct use of CORREL, SLOPE, INTERCEPT functions'],
                    ['criteria' => 'Prediction & Boundary Analysis', 'weight' => '25%', 'description' => 'Sound mathematical predictions and realistic recognition of model limits'],
                    ['criteria' => 'Clarity & Layout', 'weight' => '10%', 'description' => 'Clear memo presentation and proper equation formatting'],
                ],
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
            ],

            [
                'id' => 'task_jr_math_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Task 8: Empirical Probability Models & Sensitivity Simulation',
                'short_description' => 'Model real-world uncertainty using empirical probability, construct two-way probability contingency matrices, and run sensitivity what-if simulations.',
                'background_context' => "Real-world decisions always involve risk and uncertainty. Probability provides the mathematical machinery to measure chance. While classical probability deals with idealized coins and dice (\$P = 1/6$), data analysts work with empirical (experimental) probability derived from observational frequency logs. In this task, you will model weather-related flight delays at Tribhuvan International Airport (TIA) to calculate conditional probabilities and run sensitivity simulations.",
                'instructions' => "### 1. Introduction & Overview
In this task, you will connect the theoretical probability concepts taught in +2 Mathematics to real-world operational risk analysis.

### 2. Learning Objectives (+2 Mathematics Curriculum)
- Calculate Empirical (Relative Frequency) Probability:
  $\$P(A) = \\frac{n(A)}{N}$$
- Construct Two-Way Probability Matrices (Joint, Marginal, and Conditional probabilities).
- Apply the Conditional Probability Formula:
  $\$P(A \\mid B) = \\frac{P(A \\cap B)}{P(B)}$$
- Build a Dynamic 'What-If' Sensitivity Model using spreadsheet sliders/input parameter cells.

### 3. Background Mathematical Concepts
- **Marginal Probability:** The probability of a single event occurring irrespective of other variables (e.g., \$P(\\text{Fog}) = 0.25$).
- **Joint Probability:** The probability of two events occurring simultaneously: \$P(\\text{Fog} \\cap \\text{Delay})$.
- **Conditional Probability:** The updated probability of an event given that another event has already occurred (\$P(\\text{Delay} \\mid \\text{Fog})$).
- **Independent Events:** Events \$A$ and \$B$ are statistically independent if and only if \$P(A \\cap B) = P(A) \\times P(B)$, or equivalently \$P(A \\mid B) = P(A)$.

### 4. Workplace Simulation & Scenario
Himalaya Air Logistics operates domestic cargo flights between Kathmandu, Lukla, and Pokhara. Flight dispatchers need a probability model based on 365 days of historical weather and flight status logs. Apex Analytics Lab has been asked to determine:
1. What is the probability of a flight delay given heavy morning fog?
2. Are delays independent of weather conditions, or is there a strong conditional dependency?
3. If an upgraded runway radar improves low-visibility landing reliability by 30%, how does the overall on-time arrival rate improve?

### 5. Step-by-Step Instructions
1. **Load Flight History Dataset:** Download `flight_weather_log_365.csv`.
2. **Build a 2x2 Contingency Matrix:**
   - Rows: `Heavy Fog / Storm` vs. `Clear Weather`.
   - Columns: `Flight Delayed (>1 hr)` vs. `On-Time Arrival`.
   - Populate cell counts using `=COUNTIFS()`.
3. **Compute Probability Matrix:**
   - Convert counts into probabilities by dividing by total sample size \$N = 365$.
   - Calculate Marginal Probabilities: \$P(\\text{Weather})$, \$P(\\text{Delay})$.
   - Calculate Joint Probabilities: \$P(\\text{Fog} \\cap \\text{Delay})$.
   - Calculate Conditional Probability: \$P(\\text{Delay} \\mid \\text{Fog})$.
4. **Mathematical Independence Test:**
   - Check if \$P(\\text{Delay} \\mid \\text{Fog}) = P(\\text{Delay})$. If not equal, state the mathematical proof of dependency.
5. **Build Sensitivity 'What-If' Parameter:**
   - Create an input cell labeled `Radar_Assistance_Factor (%)` set initially to `0%`.
   - Formulaically link delayed fog flights to convert a percentage of them to on-time when radar assistance is active ($10\\%, 20\\%, 30\\%$).
6. **Summary Risk Report (250-300 words):** Present the probability matrix and explain the operational value of conditional probability in risk mitigation.

### 6. Concrete Worked Example
Out of 365 days:
- Fog occurs on 80 days (\$P(\\text{Fog}) = 80/365 = 0.219$).
- Delays occur on 100 days total (\$P(\\text{Delay}) = 100/365 = 0.274$).
- Delays during Fog occur on 60 days (\$P(\\text{Fog} \\cap \\text{Delay}) = 60/365 = 0.164$).
- Conditional Probability:
  $\$P(\\text{Delay} \\mid \\text{Fog}) = \\frac{60/365}{80/365} = \\frac{60}{80} = 0.75 \\; (75\\%)$$
- Conclusion: While overall chance of delay is 27.4%, once heavy fog occurs, the delay probability surges to 75%! The events are strongly dependent.

### 7. Learning Resources & Recommended Reading
- +2 Grade 12 Mathematics: Chapter on Probability (Conditional Probability and Bayes Theorem).
- *Harvard Stat110:* Introduction to Probability Concepts.

### 8. Free & Accessible Tools
- Google Sheets / Excel formulas: `COUNTIFS`, cell division, conditional formulas.

### 9. Submission Checklist
- [ ] 2x2 Contingency table of counts and corresponding Probability Matrix.
- [ ] Correctly calculated marginal, joint, and conditional probabilities.
- [ ] Written mathematical test proving dependency between weather and delay.
- [ ] Interactive what-if sensitivity scenario model.
- [ ] 250-300 word executive operational risk memo.

### 10. Marking Rubric (Total: 100 Points)
- **Probability Matrix Calculations (40 pts):** Flawless calculation of joint, marginal, and conditional probabilities.
- **Statistical Independence Proof (25 pts):** Clear, rigorous demonstration of event dependency using mathematical formulas.
- **Sensitivity Model Construction (20 pts):** Functional parameter cell altering outcome probabilities dynamically.
- **Executive Risk Memo (15 pts):** Coherent, business-focused explanation of conditional risk.

### 11. Common Mistakes & Pro-Tips
- *Common Mistake:* Confusing \$P(A \\mid B)$ with \$P(B \\mid A)$. \$P(\\text{Delay} \\mid \\text{Fog})$ is not the same as \$P(\\text{Fog} \\mid \\text{Delay})$. Order matters!
- *Pro-Tip:* Verify that all probabilities in the contingency matrix sum to exactly 1.00 ($100\\%$).

### 12. Academic Integrity & Safety Notice
Dataset is simulated for training purposes. Real aviation dispatching requires certified meteorological instruments.",
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Spreadsheet with 2x2 contingency matrix and full probability calculations', 'description' => 'Spreadsheet with 2x2 contingency matrix and full probability calculations', 'required' => true],
                    ['id' => 'd2', 'title' => 'Dynamic sensitivity simulation model with variable radar intervention', 'description' => 'Dynamic sensitivity simulation model with variable radar intervention', 'required' => true],
                    ['id' => 'd3', 'title' => '250-300 word operational risk advisory memo', 'description' => '250-300 word operational risk advisory memo', 'required' => true],
                ],
                'rubric' => [
                    ['criteria' => 'Probability Computations', 'weight' => '40%', 'description' => 'Correct joint, marginal, and conditional probability calculations'],
                    ['criteria' => 'Mathematical Dependency Proof', 'weight' => '25%', 'description' => 'Rigorous verification of non-independence using formal probability axioms'],
                    ['criteria' => 'Sensitivity Simulation', 'weight' => '20%', 'description' => 'Dynamic spreadsheet modeling reflecting parameter changes'],
                    ['criteria' => 'Operational Risk Memo', 'weight' => '15%', 'description' => 'Clear executive advice on risk management'],
                ],
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
            ],

            // =========================================================================
            // WEEK 4 — Business Dashboard & Capstone Report
            // =========================================================================
            [
                'id' => 'task_jr_math_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'Task 9: Interactive Executive Mini-Dashboard Design',
                'short_description' => 'Design a clean, single-screen interactive spreadsheet dashboard featuring Key Performance Indicator (KPI) cards, dynamic summary charts, and interactive slicers.',
                'background_context' => "Corporate executives and decision-makers rarely have time to inspect raw spreadsheets. They rely on executive dashboards: single-screen visual cockpits that summarize key metrics, highlight anomalies, and allow interactive filtering. In this assignment, you will bring together all your data cleaning, statistics, and visualization skills to build a professional, interactive dashboard for a youth education NGO in Nepal.",
                'instructions' => "### 1. Introduction & Overview
A dashboard transforms a multi-tab workbook into an intuitive, visually stunning decision portal. You will design a dashboard that fits comfortably on a single computer display without requiring chaotic scrolling.

### 2. Learning Objectives (+2 Mathematics Curriculum)
- Synthesize multidimensional business metrics into High-Level KPIs (Total Revenue, Average Performance, Conversion Rate).
- Implement interactive UI elements in spreadsheets: Slicers, Dropdown selectors (`FILTER` / `QUERY` functions), and Sparklines.
- Apply principles of visual hierarchy, alignment, whitespace, and color psychology.

### 3. Background Mathematical & UI Concepts
- **KPI Card Design:** A high-impact display featuring a single prominent number (e.g., NPR 1.2M), a descriptive sub-label, and a small trend indicator (e.g., $+12\\%$ vs. last month).
- **Sparklines:** Micro-charts embedded within a single cell: `=SPARKLINE(range)` providing instant visual trend context.
- **Dynamic Slicing:** A visual filter linked to Pivot Tables allowing non-technical users to slice data by Region, Subject, or Date.

### 4. Workplace Simulation & Scenario
*Shiksha Nepal*, a non-profit foundation providing STEM learning kits to government secondary schools, needs an interactive dashboard. The Executive Director wants to see total schools reached, kits delivered, student test improvement averages, and expenditure breakdown across Nepal\'s 7 provinces at a glance.

### 5. Step-by-Step Instructions
1. **Prepare Underlying Aggregations:** Use `shiksha_nepal_program_data.csv`. Set up Pivot Tables on a dedicated hidden or backend tab named `Backend_Calculations`.
2. **Dashboard Layout Architecture:**
   - Create a new tab named `Executive_Dashboard`.
   - Turn off gridlines (`View` -> `Show` -> Uncheck `Gridlines`) for a polished app-like aesthetic.
   - Header Banner: Project title ('Shiksha Nepal STEM Initiative: Executive Performance Cockpit'), date stamp, and logo/badge placeholder.
3. **Build Top-Row KPI Cards (3 to 4 cards):**
   - KPI 1: Total Schools Reached (`=COUNTUNIQUE()`)
   - KPI 2: Total STEM Kits Distributed (`=SUM()`)
   - KPI 3: Average Science Score Improvement (`=AVERAGE()`)
   - KPI 4: Total Program Investment (NPR)
   - Style cards with light grey border, bold large numbers, and subtle colored top accent bar.
4. **Insert Visual Analytics (2 to 3 charts):**
   - Chart A: Clustered Bar Chart showing kit distribution by Province.
   - Chart B: Donut chart showing budget expenditure by Category (Admin, Kits, Teacher Training).
   - Chart C: Line chart showing monthly student enrollment trends.
5. **Add Interactive Slicer:**
   - Add a Slicer linked to Province so the director can click 'Gandaki' and watch all KPI cards and charts dynamically update!
6. **Usability Testing:** Test all interactive controls to ensure zero broken formula errors (`#REF!`, `#DIV/0!`).

### 6. Concrete Worked Example
A student clicks the slicer button for 'Karnali Province':
- KPI 1 dynamically updates from '180 Schools' to '24 Schools'.
- KPI 2 updates from '3,600 Kits' to '480 Kits'.
- The budget expenditure donut chart redraws automatically.
- No manual formula rewriting is required—the entire dashboard is driven by linked dynamic references.

### 7. Learning Resources & Recommended Reading
- Google Sheets: How to Add Slicers to a Chart or Pivot Table.
- Dashboard Design Principles: 10 Rules for Executive Cockpits (Stephen Few).

### 8. Free & Accessible Tools
- Google Sheets / Microsoft Excel.

### 9. Submission Checklist
- [ ] Single-screen spreadsheet dashboard tab with gridlines disabled.
- [ ] 3 to 4 distinct KPI summary cards.
- [ ] 2 to 3 properly formatted charts linked to dynamic summary tables.
- [ ] At least 1 working interactive Slicer or dropdown filter.
- [ ] Backend calculations cleanly isolated on a separate sheet tab.

### 10. Marking Rubric (Total: 100 Points)
- **Interactive Architecture (35 pts):** Slicers and dynamic formulas update cards and charts seamlessly without errors.
- **Visual Design & Hierarchy (30 pts):** Clean card layouts, balanced spacing, no clutter, cohesive corporate palette.
- **Mathematical Accuracy (25 pts):** All KPI aggregates and percentages represent true data sums.
- **Documentation & User Guidance (10 pts):** Short 1-paragraph user guide explaining how to use the slicer.

### 11. Common Mistakes & Pro-Tips
- *Common Mistake:* Leaving messy formula helper cells scattered around the dashboard screen. Keep all messy calculations on a separate `Backend` tab!
- *Pro-Tip:* Use muted colors (slate navy, soft grey) for 90% of the screen, and reserve bright colors (emerald green, amber) solely for key highlights and alerts.

### 12. Academic Integrity & Safety Notice
Dashboard figures are simulated educational records.",
                'deliverables' => [
                    'Interactive spreadsheet workbook containing the single-page Executive Dashboard',
                    'Short user guide explaining how to filter and read the dashboard metrics',
                ],
                'rubric' => [
                    ['criteria' => 'Interactive Slicing & Linkage', 'weight' => '35%', 'description' => 'Flawless dynamic reactivity across all dashboard cards and charts'],
                    ['criteria' => 'Visual Hierarchy & Polish', 'weight' => '30%', 'description' => 'App-like visual design, border cards, and zero visible formula clutter'],
                    ['criteria' => 'Quantitative Accuracy', 'weight' => '25%', 'description' => 'Correct underlying mathematical aggregations'],
                    ['criteria' => 'User Instructions', 'weight' => '10%', 'description' => 'Clear operational guide for interactive filters'],
                ],
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 3,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
            ],

            [
                'id' => 'task_jr_math_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'Task 10: Capstone Project: Real-World Data Analysis Report',
                'short_description' => 'Synthesize all 9 previous competencies into a comprehensive, 8-12 page professional analytical report and deliver an executive presentation summarizing your quantitative findings.',
                'background_context' => "Congratulations on reaching your Capstone Project at Apex Analytics Lab! You have mastered spreadsheet architecture, descriptive statistics, dispersion metrics, data hygiene, pivot cross-tabulations, visual charting, linear regression modeling, probability simulation, and executive dashboards. Now you will synthesize everything into a definitive consulting deliverable: The Real-World Data Analysis Report.",
                'instructions' => "### 1. Introduction & Overview
In industry and academia, data analysts do not merely hand over spreadsheets; they author comprehensive analytical reports that guide executive decisions. Your final capstone project requires you to take a complete real-world scenario, conduct full statistical analysis, and author a formal consulting report.

### 2. Learning Objectives (+2 Mathematics Curriculum)
- Synthesize all high school mathematics and statistical methods into an end-to-end investigative framework.
- Practice professional technical writing: Executive Summary, Methodology, Descriptive Analysis, Inferential/Predictive Modeling, Strategic Recommendations, and Mathematical Limitations.
- Build an academic and career portfolio piece demonstrating demonstrable quantitative competence.

### 3. Capstone Structure & Sections (8-12 Pages)
Your Capstone Report must follow this formal structure:
1. **Title Page:** Project title, Junior Data Analyst name, academic institution, InternProven Junior credential ID, submission date.
2. **Executive Summary (350 words):** High-level summary of the business problem, key findings, and top 3 data-driven recommendations.
3. **Problem Statement & Dataset Overview:** Description of the organization, variables collected (\$N$, data types, sampling methodology).
4. **Data Hygiene & Preprocessing:** Summary of audit trail, missing value treatment, and cleaning protocols applied.
5. **Exploratory Data Analysis (EDA):**
   - Central tendency (Mean, Median, Mode) and dispersion (Range, IQR, Standard Deviation, CV).
   - Frequency distribution tables and Pivot Table cross-tabulations.
6. **Visual Analytics Gallery:**
   - 4 publication-standard charts with analytical narratives.
7. **Predictive Modeling & Correlation Analysis:**
   - Scatter plot, Pearson \$r$, linear regression equation $\\hat{y} = mx + c$, and \$R^2$ evaluation.
   - Predictions and boundary analysis.
8. **Interactive Dashboard Overview:**
   - High-resolution screenshot of the executive dashboard with annotated UI features.
9. **Strategic Recommendations:**
   - 3 actionable, evidence-based recommendations for stakeholders.
10. **Limitations & Ethical Considerations:**
    - Sample constraints, potential lurking variables, and ethical data privacy notes.
11. **Appendix & Formula Index:** Mathematical equations used throughout the analysis.

### 4. Workplace Simulation & Scenario
The Board of Trustees of the *National Youth Skills Alliance* is deciding how to allocate NPR 15,000,000 across vocational training programs in Nepal. They have provided you with a comprehensive multi-year historical dataset covering training enrollment, completion rates, post-training starting salaries, and regional employment outcomes. As Apex Analytics Lab\'s lead Junior Data Analyst, you will conduct the definitive analytical evaluation and present your report to the Board.

### 5. Step-by-Step Instructions
1. **Select Capstone Dataset:** Download the master capstone dataset `national_skills_training_master.csv`.
2. **Execute Full Quantitative Workflow:**
   - Clean data and verify integrity.
   - Calculate summary statistics for all numerical columns.
   - Construct frequency tables and cross-tabulate completion rates across training disciplines.
   - Run linear regression between training duration (weeks) and graduate starting salary (NPR).
   - Build a mini-dashboard summarizing program outcomes.
3. **Author the Formal Report:**
   - Use Google Docs, MS Word, or LaTeX.
   - Ensure clean typography, numbered section headings, and professional chart placement.
4. **Peer Review & Self-Audit:**
   - Review your report against the rubric checklist to ensure every section meets standards.
5. **Submit:** Export your report as a PDF alongside your final clean multi-tab spreadsheet workbook.

### 6. Concrete Worked Example
In Section 9 (Strategic Recommendations), an exemplary entry reads:
- *Finding:* 'Data reveals that while IT & Software certification courses require 25% higher initial equipment investment than general hospitality courses, IT graduates achieve an average starting salary of NPR 38,500 (\$s = 4,200$) compared to NPR 18,200 (\$s = 6,800$), representing a 111% wage premium with lower income variance (CV of 10.9% vs. 37.4%).'
- *Recommendation:* 'The Board should allocate 45% of the capital expenditure fund to expand IT labs across Gandaki and Lumbini provinces, yielding the highest quantifiable return on student investment.'

### 7. Learning Resources & Recommended Reading
- How to Write a Formal Quantitative Business Report (Purdue OWL).
- Harvard Business Review: Communicating Data with Executives.

### 8. Free & Accessible Tools
- Google Docs / Microsoft Word / LibreOffice Writer (for the written report).
- Google Sheets / Excel (for the analysis workbook).

### 9. Submission Checklist
- [ ] Complete 8-12 page formal Capstone Report in PDF format.
- [ ] Accompanying multi-tab Excel/Sheets workbook with all raw calculations, formulas, and dashboard.
- [ ] Executive Summary synthesizing all findings in 350 words.
- [ ] Inclusion of all 11 required structural sections.
- [ ] Zero placeholder text or unverified assertions.

### 10. Marking Rubric (Total: 100 Points)
- **Quantitative Rigor & Analysis (30 pts):** Accurate mathematical computations across descriptive statistics, regressions, and aggregations.
- **Strategic Recommendations (25 pts):** Recommendations are logically grounded in quantitative evidence rather than vague opinion.
- **Visual Analytics & Dashboard (20 pts):** Clean, informative charts and well-integrated dashboard screenshot.
- **Report Structure & Professional Polish (15 pts):** Strict adherence to the 11-part structural framework, flawless formatting, and academic tone.
- **Methodology & Limitations (10 pts):** Honest, mature discussion of data constraints and model boundaries.

### 11. Common Mistakes & Pro-Tips
- *Common Mistake:* Treating the report as just a collection of charts without connecting narrative prose. Charts must be introduced, explained, and linked to strategic conclusions!
- *Pro-Tip:* Write the Executive Summary last, after all calculations and sections have been finalized.

### 12. Academic Integrity & Safety Notice
Your Capstone Report will become part of your permanent InternProven Skill Passport. Ensure all mathematical derivations and writing represent your own authentic intellectual work.",
                'deliverables' => [
                    ['id' => 'd1', 'title' => 'Comprehensive 8-12 page Capstone Report (PDF)', 'description' => 'Comprehensive 8-12 page Capstone Report (PDF)', 'required' => true],
                    ['id' => 'd2', 'title' => 'Complete multi-tab analytical spreadsheet workbook (.xlsx or Google Sheets link)', 'description' => 'Complete multi-tab analytical spreadsheet workbook (.xlsx or Google Sheets link)', 'required' => true],
                ],
                'rubric' => [
                    ['criteria' => 'Quantitative Rigor & Analytical Depth', 'weight' => '30%', 'description' => 'Flawless execution of descriptive, bivariate, and probabilistic math'],
                    ['criteria' => 'Evidence-Based Recommendations', 'weight' => '25%', 'description' => 'Recommendations directly substantiated by calculated figures'],
                    ['criteria' => 'Visualizations & Dashboard', 'weight' => '20%', 'description' => 'Professional charts and dashboard showcasing the key metrics'],
                    ['criteria' => 'Structure & Professional Polish', 'weight' => '15%', 'description' => 'Adherence to formal 11-section consulting report structure'],
                    ['criteria' => 'Methodology & Critical Limitations', 'weight' => '10%', 'description' => 'Honest, scientifically mature evaluation of study constraints'],
                ],
                'estimated_hours' => '3-4 hours',
                'due_in_days' => 5,
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'type' => 'file_upload',
                    'acceptedFormats' => ['.pdf', '.xlsx', '.csv', '.docx', '.png', '.jpg'],
                    'maxFileSizeMb' => 25,
                ],
            ],
        ];
    }
}
