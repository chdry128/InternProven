# PATHWAY — DATA ANALYSIS INTERNSHIP CURRICULUM

## 1. Program Overview

- **Internship:** Data Analysis Internship
- **Program ID:** `int_data_06`
- **Slug:** `data-analysis-internship`
- **Duration:** 8 Weeks (24 Milestones, 3 Milestones per Week)
- **Level:** Intermediate (Beginner to Intermediate progression)
- **Weekly Commitment:** 8–10 hours / week
- **Delivery Model:** 100% Online Virtual Internship (Analytics Advisory Simulation)
- **Host Advisory Simulation:** DataBridge Analytics (Retail & Commercial Intelligence Practice)
- **Intern Role:** Junior Data Analyst
- **Direct Supervisor:** Dr. Aris Thorne, Lead Data Analytics Director
- **Continuous Client Simulation:** ShopEase Retail (Mid-sized multi-channel retailer operating e-commerce and 3 physical showrooms)
- **Primary Toolset:** Excel / Google Sheets, Python 3, Jupyter Notebook / VS Code / Google Colab, Pandas, NumPy, Matplotlib, Seaborn, MySQL, SQL, Power BI Desktop / Looker Studio, GitHub.

---

## 2. Workplace Context & Educational Datasets

### Fictional Enterprise Profile: ShopEase Retail
ShopEase Retail is a growing commercial retailer founded in 2021 with headquarters in Chicago and retail locations in Seattle and Portland, alongside an active national direct-to-consumer e-commerce platform.

### Standardized Transactional Dataset Schema
The core dataset (`shopease_raw_sales_2025.csv` and relational database tables) reflects 12 months of operations (January 1, 2025 to December 31, 2025):
- **Scale:** 1,250 order transactions across 25 product SKUs and 5 primary departments.
- **Departments:**
  1. `Electronics` (High unit price, lower quantity, low return rate, moderate margins)
  2. `Home & Kitchen` (Moderate price, consistent seasonal demand, steady margins)
  3. `Office Supplies` (Lower unit price, high transaction volume, B2B corporate purchasing)
  4. `Apparel` (High transaction volume, higher discount sensitivity, high return rates)
  5. `Health & Beauty` (High repeat purchase frequency, compact shipments, premium margins)
- **Relational Tables:**
  - `customers` (`customer_id`, `first_name`, `last_name`, `email`, `city`, `state`, `signup_date`, `customer_segment`)
  - `products` (`product_id`, `product_name`, `category_id`, `unit_cost`, `unit_price`, `stock_quantity`)
  - `categories` (`category_id`, `category_name`, `department_head`, `target_margin`)
  - `orders` (`order_id`, `order_date`, `customer_id`, `store_channel`, `payment_method`, `order_status`)
  - `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `unit_price_charged`, `discount_rate`)

---

## 3. Weekly Curriculum Structure & Detailed Specifications

### WEEK 1 — Data Analytics Onboarding and Fundamentals

#### DA-01: Welcome to the Analytics Team
- **ID:** `task_data_01` | **Task Number:** 1 | **Estimated Hours:** 4–5 hours
- **Submission Type:** `written_answer` (In-platform Executive Brief)
- **Workplace Scenario:** You have officially joined DataBridge Analytics as a Junior Data Analyst. Dr. Aris Thorne (Lead Data Analytics Director) welcomes you to the Retail Intelligence Practice and introduces our primary client engagement: ShopEase Retail. ShopEase needs data-driven guidance to optimize product margins, curb high return rates, and re-balance promotional discounting. Before writing queries or scripts, you must master the analytics lifecycle (Ask, Prepare, Process, Analyze, Share, Act), understand customer data privacy and PII protection, and formulate your 8-week professional goals.
- **Objectives:**
  - Understand junior data analyst responsibilities and consulting workflows.
  - Review the 6 stages of the Data Analytics Lifecycle.
  - Comprehend data ethics, confidentiality, and customer anonymization standards.
  - Formulate personal 8-week internship learning milestones.
- **Deliverables:**
  - Completed Analytics Onboarding Questionnaire responses.
  - Personal Analyst Profile & 8-Week Professional Goals Statement (150–250 words).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Analytics Lifecycle & Role Understanding* (30 pts): Accurate comprehension of data analyst duties, lifecycle phases, and evidence-based standards.
  - *Client Engagement Context* (25 pts): Applies analytics principles specifically to ShopEase Retail commercial business model.
  - *Data Ethics & Confidentiality* (20 pts): Demonstrates deep understanding of PII protection, data confidentiality, and objectivity.
  - *Goal Setting & Professional Readiness* (15 pts): Articulates clear, realistic 8-week learning milestones aligned with business analytics.
  - *Formatting & Professional Presentation* (10 pts): Adheres to formal corporate communication standards with polished formatting.

#### DA-02: Understanding Data and Business Metrics
- **ID:** `task_da_02` | **Task Number:** 2 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (Data Fundamentals Worksheet `.xlsx` + KPI Matrix `.pdf`)
- **Workplace Scenario:** Before analyzing raw transactions, a data analyst must master data typologies and translate commercial goals into mathematical metrics. Dr. Aris Thorne has asked you to audit ShopEase's data architecture, classify attributes into qualitative and quantitative types, and define the core Key Performance Indicators (KPIs) that leadership will track.
- **Core Retail Metrics Formulated:**
  - Gross Revenue: $\sum (\text{Quantity} \times \text{Unit Price})$
  - Net Revenue: $\sum [\text{Quantity} \times \text{Unit Price} \times (1 - \text{Discount Rate})]$
  - Gross Profit: $\text{Net Revenue} - \text{COGS}$
  - Gross Profit Margin (%): $(\text{Gross Profit} / \text{Net Revenue}) \times 100\%$
  - Average Order Value (AOV): $\text{Net Revenue} / \text{Total Orders}$
  - Units Per Transaction (UPT): $\text{Total Units Sold} / \text{Total Orders}$
- **Objectives:**
  - Distinguish structured, semi-structured, and unstructured data.
  - Classify 10 retail variables into Nominal, Ordinal, Interval, and Ratio tiers.
  - Construct an 8-KPI Specification Table specifying mathematical formulas, targets, and stakeholder owners.
- **Deliverables:**
  - Data Fundamentals & Variable Classification Worksheet (`.xlsx` or `.pdf`).
  - Retail KPI Specification & Business Metric Matrix (`.xlsx` or `.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Data Classification Rigor* (30 pts): Accurate distinction between structured/unstructured data and correct classification of nominal, ordinal, interval, and ratio variables.
  - *Mathematical Metric Formulation* (25 pts): Correct mathematical formulas and operational definitions for all retail business KPIs.
  - *Business Context & Trade-Off Analysis* (20 pts): Insightful commercial understanding of margin compression, discounting impacts, and unit economics.
  - *KPI Matrix Completeness* (15 pts): Thorough documentation of units, target directions, and stakeholder responsibilities for each metric.
  - *Documentation & Tabular Layout* (10 pts): Clean, professional spreadsheet design with consistent typography and formulas.

#### DA-03: Set Up the Data Analysis Environment
- **ID:** `task_da_03` | **Task Number:** 3 | **Estimated Hours:** 4–5 hours
- **Submission Type:** `file_upload` (Environment Verification Report `.pdf` + Test Notebook `.ipynb`)
- **Workplace Scenario:** A professional data analyst relies on a disciplined, reproducible computational environment. Dr. Aris Thorne has asked you to configure your local data analysis stack, verify package installations (Python 3, Pandas, NumPy, Matplotlib, Seaborn), establish a standardized project folder structure, initialize a Git repository on GitHub, and execute an environment validation test script.
- **Standard Folder Architecture:**
  - `data/raw/`, `data/processed/`, `notebooks/`, `scripts/`, `sql/`, `reports/figures/`, `.gitignore`, `README.md`.
- **Objectives:**
  - Install or verify Python 3.9+ and essential analytical libraries.
  - Create standardized folder hierarchy adhering to data engineering conventions.
  - Execute validation notebook verifying library versions and rendering a test visualization.
  - Initialize a version-controlled Git repository.
- **Deliverables:**
  - Environment Setup Verification Report (`.pdf`) with terminal outputs and test plots.
  - Environment Check Jupyter Notebook (`00_environment_check.ipynb` or `.py`).
  - GitHub Repository URL or project directory tree snapshot.
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Environment Configuration & Verification* (30 pts): Successful setup of Python 3, Jupyter/Colab, and verification of Pandas, NumPy, Matplotlib, and Seaborn.
  - *Project Folder Architecture* (25 pts): Strict adherence to standard professional directory structure (data/raw, data/processed, notebooks, reports).
  - *Code Execution & Reproducibility* (20 pts): Verification script executes smoothly, generating version outputs and sample data visualizations.
  - *Version Control & Git Setup* (15 pts): Proper repository initialization, thoughtful .gitignore configuration, and descriptive README documentation.
  - *Documentation & Report Presentation* (10 pts): Well-organized verification report with clear screenshots and technical annotations.

---

### WEEK 2 — Spreadsheet Analysis and Data Preparation

#### DA-04: Explore and Understand the Sales Dataset
- **ID:** `task_da_04` | **Task Number:** 4 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (Data Dictionary Workbook `.xlsx` + Audit Memo `.pdf`)
- **Workplace Scenario:** Dr. Aris Thorne has provided the raw transactional export from ShopEase Retail's point-of-sale system: `shopease_raw_sales_2025.csv` (1,250 transactions, 10 columns across calendar year 2025). Before running calculations, your task is to conduct an initial dataset inspection in Excel or Google Sheets, identify anomalies, catalog missing values, and build a formal Data Dictionary.
- **Objectives:**
  - Inspect structural schema, row/column counts, and data types across all 10 fields.
  - Identify data quality defects: nulls, negative quantities, inconsistent date formats, and casing variations.
  - Construct an enterprise Data Dictionary table documenting constraints and descriptions.
  - Author an executive data quality audit memo highlighting operational risks.
- **Deliverables:**
  - Dataset Exploration & Data Dictionary Workbook (`.xlsx`).
  - Raw Dataset Inspection & Quality Audit Memo (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Data Dictionary Completeness & Rigor* (30 pts): Exhaustive data dictionary documenting all 10 fields with precise data types, constraints, and descriptions.
  - *Anomaly & Defect Identification* (25 pts): Accurate discovery and cataloging of missing values, negative quantities, and date formatting inconsistencies.
  - *Business Context Interpretation* (20 pts): Clear explanation of how data defects distort revenue, tax, and inventory reporting.
  - *Spreadsheet Formatting & Hygiene* (15 pts): Clean tabular presentation, proper column auto-sizing, and frozen headers.
  - *Professional Audit Memo Quality* (10 pts): Well-structured executive memo with concise executive summary and risk assessment.

#### DA-05: Organize and Clean Data Using Spreadsheets
- **ID:** `task_da_05` | **Task Number:** 5 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (Cleaned Sales Workbook `.xlsx` + Transformation Log `.pdf`)
- **Workplace Scenario:** Raw transactional exports are rarely ready for analytical modeling. Dr. Aris Thorne has assigned you to clean the `shopease_raw_sales_2025` dataset in Excel or Google Sheets. You must remove duplicates, handle missing records, standardize category labels, convert inconsistent dates into ISO 8601 (`YYYY-MM-DD`), correct negative return quantities, and maintain an audit-proof Data Cleaning Transformation Log.
- **Objectives:**
  - Preserve unmodified raw source worksheet as a baseline audit control.
  - Eliminate duplicate transaction rows and record duplicate identifiers.
  - Impute missing customer IDs and segregate product returns into a dedicated worksheet.
  - Standardize text casing using `TRIM()` and `SWITCH()` / nested `IF()`.
  - Format all dates into ISO 8601 (`YYYY-MM-DD`) and currency into standard decimals.
- **Deliverables:**
  - Cleaned Sales Workbook (`shopease_cleaned_sales.xlsx`) containing raw, cleaned, and returns sheets.
  - Data Cleaning Audit & Transformation Log (`.pdf` or worksheet tab).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Cleaning Accuracy & Completeness* (30 pts): Flawless resolution of duplicates, trailing spaces, null values, and inconsistent category nomenclature.
  - *Date & Numerical Standardization* (25 pts): Consistent ISO 8601 date formatting and proper numerical/currency parsing across all 1,250 records.
  - *Transformation Traceability & Audit Log* (20 pts): Comprehensive cleaning log detailing issue, formula applied, and rows affected for complete reproducibility.
  - *Data Integrity & Anomaly Separation* (15 pts): Proper handling and separation of returns/refunds without corrupting base sales records.
  - *Spreadsheet Structure & Professional Polish* (10 pts): Organized workbook with clear tab names, color-coded headers, and frozen panes.

#### DA-06: Perform Basic Business Analysis Using Excel
- **ID:** `task_da_06` | **Task Number:** 6 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (Business Analysis Workbook `.xlsx` + Executive Report `.pdf`)
- **Workplace Scenario:** With the sales dataset cleaned and verified, Dr. Aris Thorne has requested a baseline financial and commercial performance analysis. You will use Excel formulas (`SUM`, `AVERAGE`, `COUNTIF`, `SUMIFS`, `XLOOKUP`) and Pivot Tables to calculate top-line business metrics, summarize revenue across product categories and sales channels, and visualize monthly trends.
- **Objectives:**
  - Calculate top-line metrics: Gross Revenue, Discounts, Net Revenue, Orders, Units, AOV, UPT.
  - Construct category performance table using `SUMIFS()` and `COUNTIFS()`.
  - Build Pivot Tables cross-tabulating channels vs categories by Net Revenue and Order Volume.
  - Generate a monthly revenue trajectory chart.
  - Author an executive summary interpreting revenue concentration and AOV variations.
- **Deliverables:**
  - Business Analysis Excel Workbook (`shopease_business_analysis.xlsx`).
  - Executive Commercial Performance Findings Report (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Formula Accuracy & Model Construction* (30 pts): Correct use of SUMIFS, COUNTIFS, AVERAGE, and dynamic formulas with zero calculation errors.
  - *Pivot Table Design & Cross-Tabulation* (25 pts): Well-structured Pivot Tables effectively segmenting revenue and order counts across channels and categories.
  - *Commercial Interpretation & Insights* (20 pts): Accurate, insightful commercial interpretation of AOV variations and department revenue concentration.
  - *Chart Quality & Visual Communication* (15 pts): Clear, uncluttered charts with legible axis titles, currency data labels, and clean legends.
  - *Executive Presentation & Polish* (10 pts): Professional report formatting suitable for C-level presentation.

---

### WEEK 3 — SQL and Database Analysis

#### DA-07: Understand Relational Databases and SQL
- **ID:** `task_da_07` | **Task Number:** 7 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (ERD Diagram `.pdf` + SQL Schema `.sql` + Architecture Worksheet `.pdf`)
- **Workplace Scenario:** Spreadsheets work well for isolated analyses, but scalable retail operations rely on relational databases (RDBMS) like MySQL or PostgreSQL. Dr. Aris Thorne has asked you to transition ShopEase's flat spreadsheet into a normalized relational schema. You will design a 3NF Entity-Relationship Diagram (ERD) defining tables, primary keys, foreign keys, and cardinalities.
- **Objectives:**
  - Explain normalization principles (1NF, 2NF, 3NF) and the elimination of update anomalies.
  - Create a 5-table Entity-Relationship Diagram (`customers`, `products`, `categories`, `orders`, `order_items`).
  - Author valid SQL Data Definition Language (DDL) scripts with primary and foreign key constraints.
  - Formulate an architecture worksheet detailing referential integrity and indexing benefits.
- **Deliverables:**
  - Entity-Relationship Diagram (ERD) (`.pdf` or `.png`).
  - SQL DDL Schema Definition Script (`shopease_schema.sql`).
  - Relational Database Architecture Worksheet (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Relational Schema Design & Normalization* (30 pts): Logical 3NF schema eliminating data redundancy while maintaining analytical integrity.
  - *ERD Diagramming & Cardinality Precision* (25 pts): Accurate ERD depicting primary keys, foreign keys, and 1:M relationships across all 5 tables.
  - *SQL DDL Syntax & Constraint Accuracy* (20 pts): Syntactically valid CREATE TABLE scripts with appropriate data types and referential constraints.
  - *Theoretical Database Understanding* (15 pts): Clear grasp of referential integrity, update anomalies, and indexing advantages.
  - *Documentation Polish & Presentation* (10 pts): Clean visual diagram layout and professional worksheet formatting.

#### DA-08: Retrieve and Filter Business Data Using SQL
- **ID:** `task_da_08` | **Task Number:** 8 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (SQL Retrieval Script `.sql` + Query Results Document `.pdf`)
- **Workplace Scenario:** ShopEase's relational database is now populated on DataBridge's MySQL server. Dr. Aris Thorne has assigned you a set of commercial retrieval tickets from marketing and inventory teams. You must write clean, optimized SQL queries using `SELECT`, `WHERE`, `ORDER BY`, `LIMIT`, `DISTINCT`, and filtering operators (`BETWEEN`, `IN`, `LIKE`) to answer specific retail questions.
- **Query Tickets Covered:**
  - High-value wholesale orders ($Qty \ge 5$ and $Price > \$100$).
  - Premium electronics price ranges (\$150.00 to \$600.00).
  - Pacific Northwest unique customer locations (`state IN ('WA', 'OR', 'ID')`).
  - Summer promotional transactions (`2025-06-01` to `2025-08-31`).
  - Product catalog keyword searches with `LIKE`.
  - Discounted order tracking (>15% discount).
- **Objectives:**
  - Write formatted SQL queries adhering to industry style guides.
  - Execute queries and capture execution evidence, row counts, and runtime metrics.
  - Document the commercial business utility of each query result set.
- **Deliverables:**
  - SQL Retrieval Script (`shopease_retrieval_queries.sql`).
  - Query Execution Results & Verification Document (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *SQL Syntax & Filtering Precision* (30 pts): Flawless execution of WHERE, ORDER BY, LIMIT, DISTINCT, BETWEEN, IN, and LIKE clauses.
  - *Query Correctness & Result Set Validity* (25 pts): All 6 query tickets return exact, verifiable data subsets matching business criteria.
  - *SQL Code Formatting & Documentation* (20 pts): Adherence to standard SQL style guides with uppercase keywords, indentation, and comments.
  - *Business Utility Interpretation* (15 pts): Clear explanation of how commercial stakeholders utilize each filtered query result.
  - *Execution Evidence & Output Presentation* (10 pts): Organized submission containing query script and clear result set screenshots.

#### DA-09: Perform Business Analysis Using SQL Queries
- **ID:** `task_da_09` | **Task Number:** 9 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Advanced SQL Script `.sql` + Analytical Report `.pdf`)
- **Workplace Scenario:** Advanced business intelligence requires connecting disparate tables and aggregating metrics. Dr. Aris Thorne has assigned you to analyze ShopEase's annual performance using multi-table SQL queries. You will utilize `INNER JOIN`, `LEFT JOIN`, `GROUP BY`, `HAVING`, and aggregate functions (`SUM`, `COUNT`, `AVG`, `MIN`, `MAX`) to calculate revenue by product category, determine average customer spend, and identify underperforming inventory.
- **Objectives:**
  - Author multi-table JOIN queries computing department revenues and net margins.
  - Aggregate customer expenditures and filter VIP accounts using `HAVING SUM(...) >= 1500.00`.
  - Identify top 10 bestselling products by unit volume and revenue.
  - Discover inactive customer registrations using `LEFT JOIN` and `IS NULL`.
  - Evaluate store channel commercial metrics and draft an analytical findings report.
- **Deliverables:**
  - Advanced SQL Analysis Script (`shopease_advanced_sql_analysis.sql`).
  - SQL Analysis Results & Business Insights Report (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Relational JOIN Implementation* (30 pts): Correct use of INNER JOIN, LEFT JOIN, and multi-table joins without orphaned or duplicate rows.
  - *Aggregate Functions & GROUP BY Logic* (25 pts): Mastery of SUM, AVG, COUNT, GROUP BY, and HAVING clauses to compute complex financial metrics.
  - *Commercial Analysis & Insights* (20 pts): Insightful interpretation of VIP customer concentration, channel dynamics, and inactive accounts.
  - *SQL Optimization & Style* (15 pts): Use of meaningful table aliases, explicit column projections, clean indentation, and comments.
  - *Report Quality & Verification Evidence* (10 pts): High-quality analytical report featuring structured result tables and professional layout.

---

### WEEK 4 — Python for Data Analysis

#### DA-10: Learn Python Fundamentals for Data Analysis
- **ID:** `task_da_10` | **Task Number:** 10 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (Python Source File `.py` / Notebook `.ipynb` + Output Report `.pdf`)
- **Workplace Scenario:** Python is the industry-standard programming language for data analytics, offering unmatched automation and statistical libraries. Dr. Aris Thorne has asked you to demonstrate proficiency in Python programming fundamentals before transitioning to heavy Pandas pipelines. You will write clean, documented Python scripts utilizing core data structures, control flow, functions, and basic CSV reading without external libraries.
- **Objectives:**
  - Construct and manipulate lists, dictionaries, and nested retail records.
  - Implement conditional statements and tiered discount calculation functions.
  - Write reusable functions with parameter validation, docstrings, and type hints.
  - Parse CSV data using Python's built-in `csv` module and context managers.
- **Deliverables:**
  - Python Source Code (`python_fundamentals.py` or `.ipynb`).
  - Execution Output & Code Explanation Report (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Python Syntax & Logic Correctness* (30 pts): Correct use of variables, data types, conditional statements, and iterative loops.
  - *Data Structures & Dictionary Mastery* (25 pts): Effective manipulation of lists, dictionaries, and nested data structures for retail records.
  - *Modular Function Design & Reusability* (20 pts): Well-architected functions with parameter passing, return values, docstrings, and type hints.
  - *File I/O & Standard Library Parsing* (15 pts): Proper reading of CSV records using standard library context managers (with open...).
  - *PEP 8 Style & Documentation* (10 pts): Adherence to PEP 8 guidelines, clean variable naming, and comprehensive explanation report.

#### DA-11: Analyze Datasets Using Pandas and NumPy
- **ID:** `task_da_11` | **Task Number:** 11 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (Pandas/NumPy Notebook `.ipynb` + Summary Report `.pdf`)
- **Workplace Scenario:** Pandas and NumPy form the computational backbone of modern data science. Dr. Aris Thorne has assigned you to ingest ShopEase's annual sales dataset into a Pandas DataFrame, perform multi-dimensional slicing, leverage NumPy vectorized operations, and generate descriptive summaries.
- **Objectives:**
  - Ingest CSV data into Pandas DataFrames and profile memory usage and column types.
  - Leverage NumPy vectorized calculations (`np.mean`, `np.std`, `np.percentile`) for performance comparison against standard loops.
  - Perform Boolean indexing and multi-criteria slicing using `.loc` and `.iloc`.
  - Group and aggregate department performance using `.groupby().agg()`.
- **Deliverables:**
  - Pandas & NumPy Analysis Notebook (`02_pandas_numpy_analysis.ipynb` or `.py`).
  - Analytical Output & Summary Statistics Report (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Pandas Ingestion & DataFrame Profiling* (30 pts): Correct data loading, accurate type inspection, and thorough profiling using df.info() and df.describe().
  - *NumPy Vectorization & Performance* (25 pts): Skillful use of NumPy arrays and statistical methods demonstrating vectorized calculation benefits.
  - *Boolean Filtering & Indexing Rigor* (20 pts): Accurate multi-condition filtering and precise selection using .loc and .iloc operators.
  - *Aggregation & GroupBy Execution* (15 pts): Proper aggregation pipelines calculating count, mean, median, and variance across categories.
  - *Notebook Structure & Documentation* (10 pts): Well-structured notebook with clean cell execution counts, Markdown notes, and exported PDF summary.

#### DA-12: Clean and Transform Data Using Python
- **ID:** `task_da_12` | **Task Number:** 12 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Python Cleaning Pipeline `.py` / `.ipynb` + Clean CSV + Verification Report `.pdf`)
- **Workplace Scenario:** While manual Excel cleaning works for one-off tasks, enterprise analytics demands automated, repeatable Python pipelines that can process daily transactional updates. Dr. Aris Thorne has asked you to write a production-ready Python cleaning pipeline for ShopEase Retail using Pandas to detect nulls, eliminate duplicates, parse dates, engineer commercial features, and export the cleaned dataset.
- **Objectives:**
  - Quantify missingness and impute null values systematically.
  - Eliminate duplicate transaction rows.
  - Standardize inconsistent string casing across categorical variables.
  - Parse dates into datetime objects and engineer temporal (`Month`, `Quarter`, `Day_of_Week`) and financial features (`Gross_Amount`, `Discount_Amount`, `Net_Amount`).
  - Export cleaned dataset to `shopease_cleaned_sales_2025.csv`.
- **Deliverables:**
  - Python Cleaning Pipeline Script or Notebook (`03_data_cleaning_pipeline.py` or `.ipynb`).
  - Cleaned Master Dataset (`shopease_cleaned_sales_2025.csv`).
  - Data Cleaning Pipeline Verification Report (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Pipeline Automation & Modularity* (30 pts): End-to-end automated script executing all cleaning and transformation steps reproducibly.
  - *Data Hygiene & Quality Validation* (25 pts): Zero remaining nulls, duplicates, or corrupted category values in the exported dataset.
  - *Feature Engineering Precision* (20 pts): Accurate derivation of financial (Gross, Discount, Net) and temporal (Month, Quarter, Day) attributes.
  - *Datetime Parsing & Type Casting* (15 pts): Robust datetime conversion handling inconsistent input formats without silent NaT errors.
  - *Code Quality & Documentation* (10 pts): Clean code structure, informative comments, and comprehensive verification report.

---

### WEEK 5 — Exploratory Data Analysis and Statistics

#### DA-13: Perform Exploratory Data Analysis
- **ID:** `task_da_13` | **Task Number:** 13 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (EDA Notebook `.ipynb` + Investigation Memo `.pdf`)
- **Workplace Scenario:** Exploratory Data Analysis (EDA) is where raw data begins telling its story. Dr. Aris Thorne has asked you to perform an exhaustive EDA on the cleaned ShopEase dataset. You will examine the shape and distribution of variables, identify statistical outliers using the Interquartile Range (IQR) method, examine correlation matrices between numerical variables, and formulate hypotheses regarding retail performance drivers.
- **Objectives:**
  - Conduct univariate distribution analysis using histograms and KDE curves.
  - Apply the 1.5 x IQR method to isolate statistical transaction outliers.
  - Compute correlation matrices and visualize heatmaps examining price elasticity.
  - Formulate 3 testable commercial hypotheses explaining retail dynamics.
- **Deliverables:**
  - Comprehensive EDA Jupyter Notebook (`04_exploratory_data_analysis.ipynb`).
  - EDA Findings & Outlier Investigation Memo (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *EDA Depth & Methodology* (30 pts): Thorough univariate, bivariate, and multivariate analysis examining all primary variables.
  - *Statistical Outlier Analysis (IQR)* (25 pts): Correct mathematical computation of quartiles, IQR bounds, and contextual investigation of anomalies.
  - *Correlation & Relationship Discovery* (20 pts): Accurate correlation matrix generation and insightful interpretation of price/discount relationships.
  - *Hypothesis Formulation Rigor* (15 pts): Formulation of testable, data-grounded commercial hypotheses explaining retail dynamics.
  - *Visual Quality & Documentation* (10 pts): Clean, readable visualization plots with clear labels and well-structured Markdown notes.

#### DA-14: Apply Descriptive Statistics to Business Data
- **ID:** `task_da_14` | **Task Number:** 14 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (Descriptive Statistics Workbook `.xlsx` / `.ipynb` + Interpretation Brief `.pdf`)
- **Workplace Scenario:** Relying solely on average values can severely mislead retail managers when order sizes are heavily skewed by a few enterprise purchases. Dr. Aris Thorne has asked you to compute a complete suite of descriptive statistics for ShopEase's financial metrics—including mean, median, mode, variance, standard deviation, and percentiles (p10, p25, p50, p75, p90, p99)—and interpret what these metrics reveal about customer purchasing behaviors.
- **Objectives:**
  - Calculate measures of central tendency ($\bar{x}$, $\tilde{x}$, mode) and explain right-skewness.
  - Compute measures of dispersion (variance, standard deviation, coefficient of variation).
  - Profile percentile distributions (p10, p25, p50, p75, p90, p99) to establish typical order windows.
  - Author a memo explaining why budgeting based on averages overestimates typical customer spend.
- **Deliverables:**
  - Descriptive Statistics Workbook or Notebook (`05_descriptive_statistics.ipynb` or `.xlsx`).
  - Stakeholder Statistical Interpretation Memo (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Statistical Computation Precision* (30 pts): Exact calculation of mean, median, mode, standard deviation, variance, and percentile cuts.
  - *Skewness & Distribution Interpretation* (25 pts): Deep mathematical understanding of right-skewness and why median is more robust than mean for retail sales.
  - *Dispersion & Volatility Analysis* (20 pts): Insightful application of standard deviation and coefficient of variation across categories.
  - *Percentile Benchmarking for Business* (15 pts): Practical translation of p25-p75 and p99 percentiles into commercial order brackets.
  - *Executive Communication & Polish* (10 pts): Clean, persuasive writing free of unnecessary jargon, suitable for C-level leadership.

#### DA-15: Identify Trends and Patterns in Sales Data
- **ID:** `task_da_15` | **Task Number:** 15 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Time-Series Notebook `.ipynb` + Sales Trends Report `.pdf`)
- **Workplace Scenario:** Retail demand fluctuates with seasonal changes, promotional events, and days of the week. Dr. Aris Thorne has assigned you to analyze time-series patterns in ShopEase's 2025 sales data. You will resample transactions into daily, weekly, and monthly intervals, analyze day-of-week demand surges, identify holiday shopping trends (e.g., Black Friday / Cyber Monday / Holiday Q4 spikes), and isolate seasonal momentum across product categories.
- **Objectives:**
  - Resample time series into monthly and weekly trajectories with 7-day and 30-day moving averages.
  - Evaluate day-of-week demand surges and compare weekend vs weekday order volumes.
  - Quantify holiday promotional revenue lift during Q4 Black Friday and Cyber Week.
  - Track category seasonality and recommend inventory replenishment timelines.
- **Deliverables:**
  - Time-Series Analysis Notebook (`06_sales_trend_analysis.ipynb`).
  - Sales Seasonality & Trend Findings Report (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Time-Series Resampling & Moving Averages* (30 pts): Correct temporal resampling, rolling window smoothing, and growth rate computations.
  - *Seasonality & Holiday Surge Detection* (25 pts): Precise identification and quantification of Q4 holiday surges and monthly sales momentum.
  - *Day-of-Week & Behavioral Analysis* (20 pts): Insightful segmentation of customer purchasing behavior by weekday vs weekend.
  - *Inventory & Operational Recommendations* (15 pts): Actionable operational guidance regarding inventory stocking schedules and staffing.
  - *Visual Charts & Report Quality* (10 pts): Polished time-series trend charts with annotated holiday callouts and executive report layout.

---

### WEEK 6 — Data Visualization and Dashboards

#### DA-16: Create Business Data Visualizations
- **ID:** `task_da_16` | **Task Number:** 16 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (Visualization Script `.py` / `.ipynb` + Chart Gallery Report `.pdf`)
- **Workplace Scenario:** Data visualizations must communicate insights instantly without misleading the audience. Dr. Aris Thorne has asked you to produce a publication-grade visual gallery of ShopEase's annual performance using Python (Matplotlib and Seaborn) or Excel/BI tools. You will select appropriate chart typologies, format titles and axes, apply professional color palettes, and avoid visual chart junk.
- **5 Core Visualizations Created:**
  - Chart 1: Department Net Revenue (Horizontal Bar Chart sorted descending with direct currency labels).
  - Chart 2: 12-Month Net Revenue Trend (Line Chart with shaded fill and annotated peak).
  - Chart 3: Order Value Spread by Sales Channel (Box Plot).
  - Chart 4: Price Elasticity (Scatter Plot of Price vs Volume with trendline).
  - Chart 5: Category Seasonality Performance (Monthly 2D Heatmap).
- **Objectives:**
  - Code publication-quality charts using Matplotlib and Seaborn.
  - Adhere to data-ink ratio principles, accessible color contrast, and direct labeling.
  - Export 300 DPI graphics and compile an annotated portfolio report.
- **Deliverables:**
  - Visualization Script or Notebook (`07_business_visualizations.ipynb` or `.py`).
  - Business Visualization Gallery Report (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Visual Typology & Encoding Suitability* (30 pts): Perfect selection of chart formats (bar, line, box, scatter, heatmap) aligned with underlying data relationships.
  - *Aesthetic Polish & Data-Ink Ratio* (25 pts): Clean, professional styling free of clutter, chart junk, or misleading visual distortions.
  - *Labeling, Typography & Context* (20 pts): Clear titles, contextual subtitles, explicit axis units, and direct data labels.
  - *Code Execution & Vectorized Plotting* (15 pts): Efficient, clean Python plotting code leveraging Seaborn and Matplotlib subplots.
  - *Report Layout & Graphic Presentation* (10 pts): High-resolution image rendering and polished executive gallery compilation.

#### DA-17: Build a Sales Performance Dashboard
- **ID:** `task_da_17` | **Task Number:** 17 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Dashboard File `.pbix` / `.xlsx` + Screenshots & User Guide `.pdf`)
- **Workplace Scenario:** Executive leadership requires real-time, interactive visibility into commercial operations without having to read raw code or static tables. Dr. Aris Thorne has assigned you to build an executive Sales Performance Dashboard for ShopEase Retail using Power BI Desktop, Looker Studio, or an interactive Excel Dashboard with slicers. Your dashboard must consolidate top-line KPIs, department breakdowns, channel performance, and interactive filters.
- **Objectives:**
  - Implement executive KPI scorecards (Net Revenue, Orders, AOV, Units, Return Rate).
  - Build visual panels for monthly seasonality, category margins, and channel breakdowns.
  - Implement functional slicers (channel, category, date slider) with cross-filtering.
  - Author a dashboard user guide explaining metric definitions and interactions.
- **Deliverables:**
  - Dashboard Project File (`shopease_sales_dashboard.pbix`, `.xlsx`, or Looker Studio link).
  - High-Resolution Dashboard Screenshots (`.pdf` or `.png`).
  - Executive Dashboard User Guide & KPI Documentation (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Dashboard Architecture & Layout Hierarchy* (30 pts): Logical layout following the F-pattern with prominent top-line KPI cards and organized visual panels.
  - *Interactivity & Filter Functionality* (25 pts): Seamless cross-filtering, functional slicers (channel, category, date), and dynamic card updates.
  - *Visual Polish & Usability* (20 pts): Sophisticated corporate palette, accessible contrast, readable typography, and zero chart clutter.
  - *Analytical Value & KPI Selection* (15 pts): Inclusion of high-value commercial metrics (Revenue, Orders, AOV, Top Products) answering business questions.
  - *User Guide & Documentation Quality* (10 pts): Clear documentation explaining KPI calculations, interactive usage, and navigation instructions.

#### DA-18: Communicate Insights Through Data Storytelling
- **ID:** `task_da_18` | **Task Number:** 18 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (Storytelling Slide Deck `.pptx` / `.pdf` + Strategy Memo `.pdf`)
- **Workplace Scenario:** Data without context is noise; numbers only influence leadership when framed as a compelling story. Dr. Aris Thorne has asked you to translate your analytical discoveries from Weeks 1-6 into an executive Data Storytelling narrative for ShopEase Retail's leadership team. You will utilize the classical narrative arc (Context/Situation, Complication/Friction, Analytical Climax/Discovery, Resolution/Actionable Strategy) supported by annotated charts.
- **Objectives:**
  - Structure a commercial narrative arc: Situation, Complication, Evidence, Resolution.
  - Integrate annotated data charts directly into slides.
  - Formulate strategic action steps for promotional discounts and omnichannel expansion.
  - Deliver a boardroom-ready presentation deck and companion narrative memo.
- **Deliverables:**
  - Executive Data Storytelling Presentation (`.pptx` or `.pdf`, 8–10 slides).
  - Data Narrative Strategy Companion Memo (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Narrative Structure & Story Arc* (30 pts): Mastery of narrative structure: clear context, friction points, data climax, and resolved strategy.
  - *Evidence-Based Visual Integration* (25 pts): Annotated charts and data callouts directly supporting each business assertion.
  - *Commercial Impact & Strategic Action* (20 pts): Concrete, feasible commercial recommendations linked to identified data bottlenecks.
  - *Audience Adaptation & Tone* (15 pts): Executive-level communication style translating complex statistical metrics into strategic language.
  - *Slide Design & Visual Polish* (10 pts): High-impact slide layouts, legible typography, strong contrast, and minimal text crowding.

---

### WEEK 7 — Business Intelligence and Decision-Making

#### DA-19: Analyze Customer and Product Performance
- **ID:** `task_da_19` | **Task Number:** 19 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (RFM Model Workbook `.xlsx` / `.ipynb` + Strategy Brief `.pdf`)
- **Workplace Scenario:** Sustainable retail profitability depends on retaining high-value customers and optimizing product mix. Dr. Aris Thorne has tasked you with executing an advanced customer and product performance evaluation. You will perform Recency, Frequency, Monetary (RFM) customer segmentation, calculate customer repeat purchase rates, and conduct a Pareto (80/20) analysis on product catalog profitability.
- **Objectives:**
  - Compute RFM metrics and segment customers into Champions, Loyal, At-Risk, and Bargain Hunters.
  - Calculate Repeat Purchase Rate across sales channels.
  - Plot cumulative Pareto curve to identify the top product SKUs driving 80% of revenue.
  - Draft merchandising and customer retention recommendations.
- **Deliverables:**
  - RFM Segmentation & Pareto Model Workbook (`08_customer_product_rfm.xlsx` or `.ipynb`).
  - Customer & Product Performance Strategy Brief (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *RFM Segmentation Rigor* (30 pts): Correct mathematical scoring of Recency, Frequency, and Monetary dimensions into distinct customer tiers.
  - *Pareto 80/20 Product Analysis* (25 pts): Precise ranking and cumulative percentage calculation identifying core profit-driving SKUs.
  - *Repeat Purchase & Loyalty Metrics* (20 pts): Accurate computation of customer retention rates and channel-specific loyalty dynamics.
  - *Merchandising & Retention Strategy* (15 pts): Pragmatic, targeted recommendations for win-back campaigns and SKU rationalization.
  - *Model Architecture & Report Polish* (10 pts): Clean workbook modeling, dynamic formulas, and executive brief presentation.

#### DA-20: Perform Comparative and Trend Analysis
- **ID:** `task_da_20` | **Task Number:** 20 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (Variance Analysis Workbook `.xlsx` / `.ipynb` + Benchmark Report `.pdf`)
- **Workplace Scenario:** Understanding momentum requires comparing performance across reporting intervals and retail units. Dr. Aris Thorne has assigned you to conduct a comparative variance analysis of ShopEase Retail. You will compute Month-over-Month (MoM) and Quarter-over-Quarter (QoQ) revenue and volume growth rates, benchmark performance across the 4 physical and digital storefronts, and document analytical caveats and data limitations.
- **Objectives:**
  - Compute absolute and percentage growth rates across all months and quarters.
  - Benchmark the 4 storefronts by AOV, revenue, discount depth, and return rates.
  - Isolate momentum shifts and declining department categories in H2 2025.
  - Formulate an analytical caveats section addressing missing variables and market factors.
- **Deliverables:**
  - Comparative Variance Analysis Workbook (`09_comparative_trend_analysis.xlsx` or `.ipynb`).
  - Store Benchmark & Variance Findings Report (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Variance & Growth Rate Calculation* (30 pts): Accurate computation of absolute differences and percentage changes across MoM and QoQ intervals.
  - *Channel & Store Benchmarking* (25 pts): Thorough comparative analysis of retail locations evaluating AOV, margins, and operational efficiency.
  - *Momentum Shift Identification* (20 pts): Insightful detection of inflection points and declining department trends in H2 2025.
  - *Data Limitations & Critical Thinking* (15 pts): Mature reflection on missing data variables, confounding factors, and model boundaries.
  - *Documentation & Tabular Layout* (10 pts): Clean comparative tables with conditional color formatting (+ green / - red) and professional report styling.

#### DA-21: Prepare Business Insights and Recommendations
- **ID:** `task_da_21` | **Task Number:** 21 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Strategic Recommendations Report `.pdf` + ROI Model `.xlsx`)
- **Workplace Scenario:** Data analysis creates value only when it drives commercial action. Dr. Aris Thorne has asked you to synthesize all discoveries from Weeks 1 through 7 into a comprehensive Strategic Insights and Recommendations Report for ShopEase Retail's Executive Committee. You will formulate 4 high-priority business recommendations backed by empirical data, calculate projected revenue/profit impact, and outline implementation roadmaps.
- **4 Strategic Initiatives Formulated:**
  - Recommendation 1: Promotional Discount Optimization (Cap discounts at 10%, \$75 minimum order threshold for free shipping $\to$ +4.2% margin recovery).
  - Recommendation 2: High-Value VIP Retention Program (Target top 18% profit drivers $\to$ +12% repeat purchase frequency).
  - Recommendation 3: Apparel Quality & Sizing Overhaul (Revamp sizing charts, discontinue top 3 return SKUs $\to$ \$22K annual savings).
  - Recommendation 4: Omnichannel Showroom Synergy (In-store QR incentives to drive first-time online conversions).
- **Objectives:**
  - Synthesize empirical findings into 4 prioritized initiatives.
  - Construct financial impact models projecting margin gains and cost reductions.
  - Construct Effort vs Impact priority matrix and define leading/lagging KPIs.
- **Deliverables:**
  - Executive Business Insights and Recommendations Report (`.pdf`).
  - Financial Impact Modeling Workbook (`.xlsx` or embedded in report).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Empirical Evidence & Analytical Synthesis* (30 pts): Recommendations rooted deeply in quantitative findings from exploratory, SQL, and statistical analysis.
  - *Financial Modeling & ROI Feasibility* (25 pts): Credible mathematical modeling of margin recovery, cost savings, and revenue projections.
  - *Strategic Feasibility & Prioritization* (20 pts): Practical Effort vs Impact prioritization of retail interventions with realistic timelines.
  - *Risk Assessment & Monitoring KPIs* (15 pts): Identification of implementation risks and definition of leading/lagging KPIs to monitor success.
  - *Executive Presentation & Structure* (10 pts): Polished C-level document layout with executive summary, callout metrics, and clean formatting.

---

### WEEK 8 — Final Analytics Project and Handover

#### DA-22: Conduct the Complete Retail Data Analysis
- **ID:** `task_da_22` | **Task Number:** 22 | **Estimated Hours:** 6–8 hours
- **Submission Type:** `file_upload` (Capstone Notebook `.ipynb` + Master CSV + SQL Script + Methodology Report `.pdf`)
- **Workplace Scenario:** The final two weeks represent your capstone project for DataBridge Analytics and ShopEase Retail. Dr. Aris Thorne has assigned you to execute the complete, end-to-end technical data analysis pipeline consolidating everything learned across the previous 7 weeks. You will integrate raw multi-table exports, run SQL transformations, execute your Python cleaning and feature engineering pipeline, conduct final statistical validation, and produce a Master Cleaned Dataset.
- **Objectives:**
  - Integrate raw relational tables using consolidated master SQL extraction script.
  - Run automated Python cleaning pipeline ensuring 0 nulls, correct datetimes, and engineered metrics.
  - Verify master dataset integrity (\$1,428,500 \pm \$500 Net Revenue, 1,250 records).
  - Author a 6–8 page Technical Methodology Report documenting full data lineage.
- **Deliverables:**
  - Master Capstone Analysis Notebook (`shopease_capstone_pipeline.ipynb` or `.py`).
  - Master Cleaned Retail Dataset (`shopease_master_analytics_2025.csv`).
  - Consolidated SQL Pipeline Script (`shopease_master_pipeline.sql`).
  - Technical Methodology & Data Lineage Report (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *End-to-End Pipeline Reproducibility* (30 pts): Unbroken execution of SQL queries and Python pipeline transforming raw inputs into clean output.
  - *Data Quality & Master Dataset Integrity* (25 pts): Flawless master CSV export verified with complete data hygiene and accurate calculations.
  - *Technical Methodology & Data Lineage* (20 pts): Thorough documentation of schema mappings, transformation steps, and validation checks.
  - *Code Architecture & Standards* (15 pts): Modular, well-commented code adhering to PEP 8 standards and SQL best practices.
  - *Report Structure & Documentation Polish* (10 pts): High-caliber technical document with clear diagrams, tables, and executive summary.

#### DA-23: Build the Final Analytics Dashboard and Report
- **ID:** `task_da_23` | **Task Number:** 23 | **Estimated Hours:** 6–8 hours
- **Submission Type:** `file_upload` (Capstone Report `.pdf` + Final Dashboard `.pbix`/`.xlsx` + Screenshot Appendix `.pdf`)
- **Workplace Scenario:** With the master dataset cleaned and verified, you will construct the final deliverables for ShopEase Retail. Dr. Aris Thorne has asked you to finalize the interactive executive dashboard and author the formal Comprehensive Retail Analytics Capstone Report (12–16 pages). This capstone deliverable serves as DataBridge's official consulting deliverable to ShopEase Retail's Board of Directors.
- **Report Outline (12–16 Pages):**
  - Title Page & Executive Summary
  - Engagement Background & Client Profile
  - Data Architecture & Hygiene Audit
  - Exploratory Analysis & Statistical Profiling
  - Department & Product Performance (Pareto Analysis)
  - Channel Dynamics & Omnichannel Friction
  - Customer Segmentation & Loyalty (RFM Cohorts)
  - Seasonality & Time-Series Trends
  - Interactive Dashboard Architecture & Navigation
  - Strategic Recommendations & Financial ROI
  - Technical Appendix & Code Lineage
- **Objectives:**
  - Build consolidated Power BI, Excel, or Looker Studio interactive dashboard.
  - Author 12–16 page formal capstone consulting report.
  - Verify 100% mathematical consistency across all report tables, charts, and dashboard scorecards.
- **Deliverables:**
  - Comprehensive Retail Analytics Capstone Report (`.pdf`, 12–16 pages).
  - Final Executive Sales Performance Dashboard (`.pbix`, `.xlsx`, or verified URL).
  - Dashboard High-Resolution Screenshot Appendix (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Capstone Report Depth & Completeness* (30 pts): Exhaustive 12-16 page formal report synthesizing technical, statistical, and business domains.
  - *Dashboard Interactivity & Analytics Power* (25 pts): Sophisticated, fully functional dashboard with dynamic slicers and accurate cross-filtering.
  - *Commercial Insights & Recommendations* (20 pts): Evidence-grounded strategic roadmap with realistic financial ROI projections for ShopEase.
  - *Data Integrity & Calculation Accuracy* (15 pts): 100% mathematical consistency across all report tables, charts, and dashboard cards.
  - *Executive Presentation & Visual Polish* (10 pts): Flawless corporate document design, professional typography, and boardroom-ready styling.

#### DA-24: Present Findings to the Analytics Supervisor
- **ID:** `task_da_24` | **Task Number:** 24 | **Estimated Hours:** 6–8 hours
- **Submission Type:** `file_upload` (Board Presentation Slides `.pptx` / `.pdf` + Career Portfolio & Reflection `.pdf`)
- **Workplace Scenario:** The final milestone of your internship is the executive presentation and project handover. Dr. Aris Thorne and the senior leadership team at DataBridge Analytics have invited you to present your completed ShopEase Retail analytics engagement. You will deliver a 12–15 slide executive slide deck, walk through the interactive dashboard, defend your commercial recommendations, discuss analytical challenges and lessons learned, and assemble your complete 8-week professional portfolio.
- **Objectives:**
  - Create a 12–15 slide executive presentation with speaker notes translating technical findings into business ROI.
  - Defend data pipeline methodology and explain technical edge cases resolved.
  - Compile an annotated portfolio indexing all 24 completed project milestones.
  - Author a 300–500 word career reflection detailing personal growth from spreadsheet fundamentals to advanced SQL, Python pipelines, and executive consulting.
- **Deliverables:**
  - Executive Boardroom Presentation Slides (`.pptx` or `.pdf`, 12–15 slides with speaker notes).
  - 8-Week Professional Internship Portfolio Index & Career Reflection Statement (`.pdf`).
- **100-Point Evaluation Rubric (5 Criteria):**
  - *Executive Presentation & Strategic Storytelling* (30 pts): Skillful translation of technical data discoveries into board-level strategic insights and ROI.
  - *Slide Quality, Visualization & Polish* (25 pts): Elegant, professional slide design with high-impact chart visuals, clear hierarchy, and zero clutter.
  - *Technical Defense & Problem-Solving Insight* (20 pts): Articulate explanation of technical challenges, edge case handling, and pipeline architecture.
  - *Portfolio Completeness & Career Reflection* (15 pts): Comprehensive portfolio indexing all 24 project milestones and thoughtful career growth reflection.
  - *Speaker Notes & Professional Delivery* (10 pts): Detailed, professional speaker notes demonstrating executive communication readiness.

---

## 4. Sequential Unlocking Progression

Pathway enforces pedagogical scaffolding through sequential milestone unlocking:
1. **Initial Access:** Only Milestone 1 (`task_data_01`, DA-01) is unlocked upon enrollment.
2. **Sequential Progression:**
   $$\text{DA-01} \longrightarrow \text{DA-02} \longrightarrow \text{DA-03} \longrightarrow \dots \longrightarrow \text{DA-24}$$
3. **Admin Review Queue:** Submissions are reviewed by administrators using the task-specific 100-point rubric. Approval immediately unlocks the subsequent milestone, dynamically updates student progress metrics, and triggers in-platform notifications.
4. **Certificate Issuance:** Approval of Milestone 24 (`task_da_24`, DA-24) triggers program graduation and issuance of an official, verifiable Pathway Certificate of Completion.

