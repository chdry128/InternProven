<?php

namespace App\Services;

use App\Models\Internship;
use App\Support\CanonicalUrl;

class ProgramContentService
{
    /**
     * Get enriched content for all 12 programs indexed by slug.
     */
    public static function getProgramData(): array
    {
        return [
            'accounting-financial-analysis' => [
                'tagline' => 'Master practical corporate bookkeeping, tax compliance, and financial reporting through a realistic Everest Traders business simulation.',
                'overview' => 'Step into the role of a Junior Financial Analyst at Everest Traders, a growing regional trading enterprise. Over 6 structured weeks, you will transition from raw source vouchers and sales invoices to building a fully functioning Chart of Accounts, balancing general ledgers, executing bank reconciliations, calculating VAT and withholding taxes, and modeling dynamic three-statement financial forecasts in spreadsheets.',
                'target_audience' => 'Undergraduate students in BBA, BBS, B.Com, MBA, or aspiring accounting professionals looking to bridge academic theory with real-world corporate financial operations.',
                'academic_tier_label' => 'Bachelor / Career Track',
                'prerequisites_summary' => 'Basic understanding of double-entry bookkeeping, debit/credit principles, and familiarity with Microsoft Excel or Google Sheets.',
                'simulated_scenario' => 'Everest Traders — a Kathmandu-based multi-category trading firm managing wholesale inventory, vendor credit, and multi-bank operations.',
                'practical_skills' => [
                    'Double-Entry General Ledger Accounting',
                    'Chart of Accounts Architecture',
                    'Bank Reconciliation & Discrepancy Auditing',
                    'VAT & Withholding Tax (TDS) Compliance',
                    'Adjusting & Closing Journal Entries',
                    'Financial Ratio & Profitability Analysis',
                    'Cash Flow Modeling & Working Capital Forecasting',
                    'Budget Variance Analysis & Executive Reporting',
                ],
                'weekly_breakdown' => [
                    ['week' => 'Week 1', 'focus' => 'Business Orientation & Chart of Accounts', 'tasks' => 'Milestones 1 & 2: Review business documents, vouchers, invoices, and construct an organized Chart of Accounts.'],
                    ['week' => 'Week 2', 'focus' => 'Transaction Recording & General Ledger', 'tasks' => 'Milestones 3 & 4: Post journal entries, maintain subsidiary ledgers, and extract an initial unadjusted trial balance.'],
                    ['week' => 'Week 3', 'focus' => 'Reconciliation & Tax Compliance', 'tasks' => 'Milestone 5: Audit monthly bank statements against cash registers and execute bank reconciliations.'],
                    ['week' => 'Week 4', 'focus' => 'Adjusting Entries & Financial Statements', 'tasks' => 'Milestones 6 & 7: Post accrued/prepaid adjustments and generate Profit & Loss statements and Balance Sheets with key ratio analysis.'],
                    ['week' => 'Week 5', 'focus' => 'Cash Flow & Budget Forecasting', 'tasks' => 'Milestones 8 & 9: Model dynamic operating cash flows and evaluate quarterly budget vs. actual variances.'],
                    ['week' => 'Week 6', 'focus' => 'Final Financial Reporting Capstone', 'tasks' => 'Milestone 10: Deliver an executive-ready annual financial reporting package with management commentary.'],
                ],
                'capstone_deliverable' => 'Everest Traders Annual Financial Reporting Package & Model',
                'assessment_method' => 'Every milestone is scored against a 100-point rubric assessing accuracy, formatting, auditability, and methodology. A score of 60 or higher unlocks the next milestone.',
            ],

            'business-market-research' => [
                'tagline' => 'Conduct end-to-end commercial feasibility studies, competitor benchmarking, and market-entry strategy for a consumer health brand.',
                'overview' => 'Join the Strategy & Advisory practice evaluating a new commercial launch for SwasthaBite Nepal, an emerging consumer packaged goods brand. You will formulate primary research objectives, map direct and indirect competitor landscapes across retail and digital channels, conduct structured price-sensitivity surveys, analyze quantitative and qualitative consumer feedback, and synthesize an executive-ready Go-to-Market playbook.',
                'target_audience' => 'Students and graduates in Business Administration (BBA/BBM), Economics, Marketing, or aspiring management consultants seeking hands-on strategic research experience.',
                'academic_tier_label' => 'Bachelor / Career Track',
                'prerequisites_summary' => 'Fundamental understanding of business models, basic analytical thinking, and familiarity with presentation and survey tools.',
                'simulated_scenario' => 'SwasthaBite Nepal — an innovative packaged health-food venture evaluating retail expansion and distribution in competitive urban markets.',
                'practical_skills' => [
                    'Market Opportunity Assessment',
                    'Competitor Benchmarking & Feature Matrices',
                    'Price-Point Elasticity & Value Proposition Modeling',
                    'Target Consumer Persona Development',
                    'Survey Questionnaire Design & Sampling Strategy',
                    'Quantitative Survey Analysis & Data Interpretation',
                    'Strategic SWOT & Risk Mitigation Frameworks',
                    'Commercial Go-to-Market Strategy Formulation',
                ],
                'weekly_breakdown' => [
                    ['week' => 'Week 1', 'focus' => 'Opportunity Scoping & Competitor Landscape', 'tasks' => 'Milestones 1 & 2: Define business opportunity parameters and build an in-depth competitor intelligence matrix.'],
                    ['week' => 'Week 2', 'focus' => 'Product Comparison & Pricing Analysis', 'tasks' => 'Milestone 3: Benchmark competitor pricing structures, packaging, and retail margins.'],
                    ['week' => 'Week 3', 'focus' => 'Consumer Personas & Primary Survey Design', 'tasks' => 'Milestones 4 & 5: Profile distinct consumer segments and draft a structured consumer survey.'],
                    ['week' => 'Week 4', 'focus' => 'Research Synthesis & Quantitative Analysis', 'tasks' => 'Milestone 6: Clean survey responses, calculate descriptive trends, and identify unmet customer needs.'],
                    ['week' => 'Week 5', 'focus' => 'SWOT & Strategic Positioning', 'tasks' => 'Milestones 7 & 8: Formulate an actionable SWOT matrix and prioritize high-potential market segments.'],
                    ['week' => 'Week 6', 'focus' => 'Market Entry Playbook Capstone', 'tasks' => 'Milestones 9 & 10: Deliver a comprehensive Go-to-Market playbook with distribution and financial recommendations.'],
                ],
                'capstone_deliverable' => 'SwasthaBite Comprehensive Market Entry Strategy & Playbook',
                'assessment_method' => 'Submissions undergo rigorous evaluation using a 100-point rubric measuring depth of research, structured logic, actionable insights, and business presentation. 60 points required to pass.',
            ],

            'cybersecurity-fundamentals' => [
                'tagline' => 'Protect mission-critical IT infrastructure through asset auditing, Linux system hardening, network traffic analysis, and vulnerability remediation.',
                'overview' => 'Operate as a Junior Security Analyst for Himalayan Digital Solutions (HDS), a financial technology services provider. You will catalog digital infrastructure assets, classify threat vectors using CVSS vulnerability metrics, configure defense-in-depth Linux permissions, inspect packet captures in Wireshark, audit common web application vulnerabilities (OWASP Top 10), and draft an organizational Cyber Incident Response Playbook.',
                'target_audience' => 'B.Sc. CSIT, BIT, BCA, Computer Engineering students, and aspiring SOC analysts or information security engineers.',
                'academic_tier_label' => 'Bachelor / Career Track',
                'prerequisites_summary' => 'Familiarity with computer networking concepts (IP, TCP/UDP, DNS), fundamental Linux terminal commands, and basic cybersecurity awareness.',
                'simulated_scenario' => 'Himalayan Digital Solutions (HDS) — a fintech infrastructure firm providing secure payment gateways and cloud services to regional institutions.',
                'practical_skills' => [
                    'IT Asset Discovery & Attack Surface Mapping',
                    'Vulnerability Scoring & CVSS Threat Modeling',
                    'Linux Server Hardening & SSH/Firewall Configuration',
                    'Network Packet Inspection (Wireshark / TCPDump)',
                    'Port Scanning & Security Auditing (Nmap)',
                    'OWASP Top 10 Web Application Security Analysis',
                    'Remediation Prioritization & Patch Management',
                    'Incident Response Planning (NIST / SANS Frameworks)',
                ],
                'weekly_breakdown' => [
                    ['week' => 'Week 1', 'focus' => 'Asset Inventory & Threat Scoping', 'tasks' => 'Milestone 1: Catalog servers, databases, endpoints, and identify critical exposure points.'],
                    ['week' => 'Week 2', 'focus' => 'Risk Assessment & CVSS Scoring', 'tasks' => 'Milestone 2: Evaluate identified risks against probability and impact matrices.'],
                    ['week' => 'Week 3', 'focus' => 'Linux System Hardening', 'tasks' => 'Milestone 3: Apply secure user permissions, enforce key-based SSH, and configure host firewall rules.'],
                    ['week' => 'Week 4', 'focus' => 'Network Protocols & Packet Analysis', 'tasks' => 'Milestone 4: Analyze Wireshark PCAPs to detect unencrypted credentials, scans, and protocol anomalies.'],
                    ['week' => 'Week 5', 'focus' => 'Vulnerability Assessment', 'tasks' => 'Milestone 5: Run authorized vulnerability scans and document open service vulnerabilities.'],
                    ['week' => 'Week 6', 'focus' => 'Web Application Security & OWASP Top 10', 'tasks' => 'Milestone 6: Identify injection flaws, broken access controls, and authentication vulnerabilities.'],
                    ['week' => 'Week 7', 'focus' => 'Remediation & Incident Response Simulation', 'tasks' => 'Milestones 7 & 8: Design remediation action items and execute a simulated malware containment workflow.'],
                    ['week' => 'Week 8', 'focus' => 'Security Audit & Final Defense Plan', 'tasks' => 'Milestones 9 & 10: Deliver a comprehensive Technical Security Audit Report and executive defense blueprint.'],
                ],
                'capstone_deliverable' => 'HDS Comprehensive Technical Cybersecurity Audit Report',
                'assessment_method' => 'Rubric-based grading on a 100-point scale evaluating technical accuracy, forensic reasoning, command-line evidence, and mitigation soundness. 60 points required to pass.',
            ],

            'data-analysis-internship' => [
                'tagline' => 'Transform messy transactional data into actionable business intelligence using SQL, statistical auditing, and interactive dashboards.',
                'overview' => 'Take on the role of a Junior Business Intelligence Analyst at Himalayan Retail Partners, a multi-store retail chain. Working with authentic multi-table datasets, you will audit data integrity, cleanse missing values, construct normalized SQL relational schemas, calculate key retail KPIs (customer retention, cohort LTV, basket size), and build an interactive business dashboard for C-suite decision-makers.',
                'target_audience' => 'Students in BCA, BIT, B.Sc. Data Science, BBA (Analytics), and professionals aiming to build a verifiable data portfolio.',
                'academic_tier_label' => 'Bachelor / Career Track',
                'prerequisites_summary' => 'Basic knowledge of spreadsheet calculations and curiosity for exploratory data analysis. Prior SQL exposure is beneficial but not required.',
                'simulated_scenario' => 'Himalayan Retail Partners — a departmental retail chain tracking thousands of daily transactions across Kathmandu and Pokhara branches.',
                'practical_skills' => [
                    'Data Quality Auditing & Anomaly Detection',
                    'Data Cleaning & Transformation (Spreadsheets / Pandas)',
                    'Relational Schema Design & Primary/Foreign Keys',
                    'Multi-Table SQL Queries (JOINs, Aggregations, Window Functions)',
                    'Exploratory Data Analysis (EDA) & Distribution Testing',
                    'Retail KPI Calculation (ARPU, Churn, Margin, Sell-Through)',
                    'Interactive Executive Dashboard Construction',
                    'Data Storytelling & Executive Presentations',
                ],
                'weekly_breakdown' => [
                    ['week' => 'Week 1', 'focus' => 'Business Brief & Data Auditing', 'tasks' => 'Milestones 1 & 2: Review business context, audit data completeness, and document anomalies.'],
                    ['week' => 'Week 2', 'focus' => 'Data Cleansing & Transformation', 'tasks' => 'Milestone 3: Standardize dates, handle nulls, eliminate duplicates, and prepare clean tables.'],
                    ['week' => 'Week 3', 'focus' => 'Relational Database & SQL Querying', 'tasks' => 'Milestone 4: Design database tables and write complex SQL queries to extract performance metrics.'],
                    ['week' => 'Week 4', 'focus' => 'Exploratory Data Analysis', 'tasks' => 'Milestone 5: Identify seasonal purchase trends, high-margin categories, and outlier behaviors.'],
                    ['week' => 'Week 5', 'focus' => 'KPI Benchmarking & Metric Modeling', 'tasks' => 'Milestone 6: Calculate customer repeat rates, average order values, and gross margin trends.'],
                    ['week' => 'Week 6', 'focus' => 'Interactive Dashboard Development', 'tasks' => 'Milestone 7: Build a clean, interactive BI dashboard featuring dynamic filters and charts.'],
                    ['week' => 'Week 7', 'focus' => 'Root-Cause Problem Investigation', 'tasks' => 'Milestone 8: Investigate a sudden decline in branch profitability and isolate underlying drivers.'],
                    ['week' => 'Week 8', 'focus' => 'Executive Presentation & Capstone Dossier', 'tasks' => 'Milestones 9 & 10: Present data insights to senior leadership in an executive-ready dossier.'],
                ],
                'capstone_deliverable' => 'Himalayan Retail Partners Executive Business Intelligence Dossier',
                'assessment_method' => 'Graded across a 100-point rubric covering query correctness, data cleanliness, visualization clarity, and analytical depth. 60 points required to pass each task.',
            ],

            'web-development-internship' => [
                'tagline' => 'Build a responsive, accessible commercial web application from client specification to production deployment.',
                'overview' => 'Work as a Frontend Web Developer for Himalayan Organic Teas, an artisanal tea exporter expanding to global e-commerce. You will translate client briefs into structured sitemaps and wireframes, author clean semantic HTML5 and modern CSS3, program interactive client-side JavaScript features (dynamic product filtering, cart drawer, modal dialogs), validate form inputs, ensure WCAG 2.1 accessibility, and deploy the completed website.',
                'target_audience' => 'Students in Computer Science, BCA, Information Technology, or self-taught web developers seeking real-world software engineering practice.',
                'academic_tier_label' => 'Bachelor / Career Track',
                'prerequisites_summary' => 'Fundamental understanding of HTML, CSS, and basic JavaScript. A GitHub account is required for project submissions.',
                'simulated_scenario' => 'Himalayan Organic Teas — a premium specialty tea exporter requiring an engaging digital catalog and international storefront.',
                'practical_skills' => [
                    'Client Requirements Translation & Scoping',
                    'Information Architecture & Sitemap Planning',
                    'Low-Fidelity Wireframing & Responsive Layout Design',
                    'Semantic HTML5 & Modern CSS3 (Flexbox, Grid, Custom Properties)',
                    'Vanilla JavaScript DOM Manipulation & Event Handling',
                    'Client-Side Form Validation & Error States',
                    'Mobile-First Responsive Design & Cross-Browser Testing',
                    'Git Version Control, GitHub Repositories & Cloud Deployment',
                ],
                'weekly_breakdown' => [
                    ['week' => 'Week 1', 'focus' => 'Client Scope & Site Architecture', 'tasks' => 'Milestones 1 & 2: Analyze business requirements and design a logical sitemap and user flow.'],
                    ['week' => 'Week 2', 'focus' => 'Wireframing & Visual Blueprinting', 'tasks' => 'Milestone 3: Construct responsive wireframes for desktop and mobile viewports.'],
                    ['week' => 'Week 3', 'focus' => 'Homepage Layout & Semantic Markup', 'tasks' => 'Milestone 4: Implement hero section, featured product cards, and header/footer components.'],
                    ['week' => 'Week 4', 'focus' => 'Secondary Catalog & Product Pages', 'tasks' => 'Milestone 5: Build dynamic catalog grids with category filtering and product detail views.'],
                    ['week' => 'Week 5', 'focus' => 'Interactive Features & Cart Logic', 'tasks' => 'Milestone 6: Code interactive cart state, modal dialogs, and validated inquiry forms.'],
                    ['week' => 'Week 6', 'focus' => 'Mobile-First Responsive Optimization', 'tasks' => 'Milestone 7: Test and refine layout across phones, tablets, and widescreen displays.'],
                    ['week' => 'Week 7', 'focus' => 'Cross-Browser Testing & Bug Fixing', 'tasks' => 'Milestones 8 & 9: Conduct rigorous browser testing, audit Lighthouse scores, and document bugs.'],
                    ['week' => 'Week 8', 'focus' => 'Production Deployment & Delivery', 'tasks' => 'Milestone 10: Deploy the live web project via GitHub Pages/Vercel with comprehensive documentation.'],
                ],
                'capstone_deliverable' => 'Himalayan Organic Teas Full-Stack E-Commerce Platform',
                'assessment_method' => 'Evaluated on a 100-point rubric assessing semantic markup, code quality, responsive fidelity, and interactive functionality. Passing score is 60.',
            ],

            'biology-life-science-research' => [
                'tagline' => 'Learn fundamental scientific research methodology, hypothesis testing, and academic literature synthesis in biological sciences.',
                'overview' => 'Designed specifically for high school and secondary education students (+2 Science / Grade 11-12), this foundational research program introduces students to real-world biological inquiry. Students formulate focused biological research questions, evaluate peer-reviewed scholarly literature, design controlled experimental protocols, record and visualize laboratory data, and author an academic mini-research paper.',
                'target_audience' => 'Secondary school students (+2 Science, Grade 11 & 12, CBSE/NEB), pre-medical aspirants, and curious young researchers in Nepal and India.',
                'academic_tier_label' => 'Junior / High School Track (+2 Science)',
                'prerequisites_summary' => 'Enrolled in or completed Grade 10 Science. An active interest in biology, curiosity about living systems, and willingness to read scientific texts.',
                'simulated_scenario' => 'Himalayan Biodiversity Research Initiative — an academic mentorship project investigating biological adaptations, flora ecology, and microbial dynamics.',
                'practical_skills' => [
                    'Formulating Testable Biological Hypotheses',
                    'Navigating Scholarly Literature (PubMed, Google Scholar)',
                    'Critical Evaluation of Scientific Sources & Peer Review',
                    'Controlled Experimental Design (Independent/Dependent Variables)',
                    'Laboratory Data Collection, Tables & Spreadsheets',
                    'Biological Graphing & Error Bar Interpretation',
                    'Academic Scientific Writing & Citation (APA Style)',
                    'Scientific Poster & Oral Research Presentation',
                ],
                'weekly_breakdown' => [
                    ['week' => 'Week 1', 'focus' => 'Scientific Method & Question Framing', 'tasks' => 'Milestones 1 & 2: Define a biological research question and conduct initial literature searches.'],
                    ['week' => 'Week 2', 'focus' => 'Experimental Design & Variable Controls', 'tasks' => 'Milestones 3 & 4: Design a controlled experiment protocol and construct rigorous data collection tables.'],
                    ['week' => 'Week 3', 'focus' => 'Data Visualization & Statistical Interpretation', 'tasks' => 'Milestones 5 & 6: Graph experimental outcomes, evaluate patterns, and assess biological significance.'],
                    ['week' => 'Week 4', 'focus' => 'Academic Paper & Presentation', 'tasks' => 'Milestones 7 & 8: Author an academic mini-paper (Abstract, Methods, Results, Discussion) and research presentation.'],
                ],
                'capstone_deliverable' => 'Final Mini Research Report & Scientific Research Presentation',
                'assessment_method' => 'Assessed across a 100-point educational rubric measuring scientific logic, experimental rigor, source attribution, and clarity of communication. Minimum 60 points to pass.',
            ],

            'environmental-science-sustainability-research' => [
                'tagline' => 'Investigate local environmental challenges, analyze ecological sustainability metrics, and draft actionable conservation solutions.',
                'overview' => 'A structured research program for high school and +2 science students investigating urgent ecological challenges in South Asia. Students evaluate urban air quality patterns, municipal solid waste management, water catchment degradation, and calculate local carbon footprints. The program culminates in a comprehensive Environmental Research Report proposing community-grounded sustainability solutions.',
                'target_audience' => 'Grade 11 & 12 students (+2 Science/Humanities with Environmental Science), environmental enthusiasts, and pre-college researchers.',
                'academic_tier_label' => 'Junior / High School Track (+2 Science/Social)',
                'prerequisites_summary' => 'Grade 10 general science knowledge. Familiarity with basic climate and ecological concepts.',
                'simulated_scenario' => 'Urban Sustainability Assessment Taskforce — a regional research initiative monitoring urban environmental indicators across South Asian cities.',
                'practical_skills' => [
                    'Environmental Problem Scoping & Indicator Selection',
                    'Environmental Literature Review & Policy Evaluation',
                    'Secondary Ecological Data Mining (Air/Water Quality Datasets)',
                    'Household & Institutional Carbon Footprint Calculation',
                    'Solid Waste Audit Methodologies',
                    'Urban Ecological Impact Modeling',
                    'Mitigation & Sustainability Strategy Formulation',
                    'Environmental Policy Brief & Public Presentation',
                ],
                'weekly_breakdown' => [
                    ['week' => 'Week 1', 'focus' => 'Environmental Problem Definition', 'tasks' => 'Milestones 1 & 2: Frame a specific environmental inquiry and critique published regional environmental reports.'],
                    ['week' => 'Week 2', 'focus' => 'Data Collection & Carbon Footprint Modeling', 'tasks' => 'Milestones 3 & 4: Gather municipal environmental data and calculate greenhouse gas emissions metrics.'],
                    ['week' => 'Week 3', 'focus' => 'Impact Analysis & Solution Design', 'tasks' => 'Milestones 5 & 6: Benchmark air/water quality metrics against WHO standards and design mitigation strategies.'],
                    ['week' => 'Week 4', 'focus' => 'Sustainability Report & Policy Brief', 'tasks' => 'Milestones 7 & 8: Synthesize findings into an Environmental Research Report and stakeholder presentation.'],
                ],
                'capstone_deliverable' => 'Final Environmental Research Report & Sustainability Presentation',
                'assessment_method' => 'Graded on a 100-point rubric focusing on methodology, environmental data accuracy, practical feasibility, and communicative clarity. 60 points required to pass.',
            ],

            'mathematics-data-analytics' => [
                'tagline' => 'Apply mathematical modeling, probability, and descriptive statistics to solve authentic real-world analytical problems.',
                'overview' => 'Bridge the gap between theoretical classroom mathematics and modern data analytics. Tailored for Grade 11-12 and early undergraduate learners, this program uses real datasets to teach data organization, measures of central tendency and dispersion, probability distributions, bivariate correlation, and linear regression models. Students produce a comprehensive Applied Mathematics and Data Analytics portfolio piece.',
                'target_audience' => '+2 Science & Management students (Grade 11-12), pre-engineering candidates, and early university students seeking applied mathematical competence.',
                'academic_tier_label' => 'Junior / Foundational Track (+2 / First-Year)',
                'prerequisites_summary' => 'Secondary school algebra, arithmetic, and basic spreadsheet operations.',
                'simulated_scenario' => 'Regional Applied Analytics Lab — an educational research unit investigating economic, demographic, and educational data patterns.',
                'practical_skills' => [
                    'Analytical Problem Definition & Variable Mapping',
                    'Data Organization, Tabulation & Cleaning',
                    'Descriptive Statistics (Mean, Median, Mode, Variance, IQR)',
                    'Frequency Distributions & Histogram Analysis',
                    'Visual Data Communication (Scatter Plots, Box Plots)',
                    'Probability Modeling & Empirical Distributions',
                    'Correlation Analysis & Simple Linear Regression',
                    'Mathematical Data Storytelling & Portfolio Documentation',
                ],
                'weekly_breakdown' => [
                    ['week' => 'Week 1', 'focus' => 'Problem Scoping & Data Tabulation', 'tasks' => 'Milestones 1 & 2: Formulate mathematical inquiries and organize raw observations into structured tables.'],
                    ['week' => 'Week 2', 'focus' => 'Descriptive Statistics & Visualization', 'tasks' => 'Milestones 3 & 4: Compute summary metrics and build accurate statistical visualizations.'],
                    ['week' => 'Week 3', 'focus' => 'Probability & Correlation Analysis', 'tasks' => 'Milestones 5 & 6: Calculate empirical probabilities and model bivariate relationships between variables.'],
                    ['week' => 'Week 4', 'focus' => 'Mathematical Synthesis & Portfolio Capstone', 'tasks' => 'Milestones 7 & 8: Formulate data-backed recommendations and deliver the final Applied Analytics project.'],
                ],
                'capstone_deliverable' => 'Final Applied Mathematics & Data Analytics Project',
                'assessment_method' => 'Rubric-based grading on a 100-point scale evaluating mathematical rigor, formulaic accuracy, visual presentation, and logical deductions. 60 points required to pass.',
            ],

            'digital-marketing-internship' => [
                'tagline' => 'Execute digital marketing campaigns, content calendars, SEO optimization, and performance analytics for an organic lifestyle brand.',
                'overview' => 'Step into the role of a Digital Marketing Associate for Pahadi Naturals, a regional organic wellness and lifestyle brand. You will conduct market and competitor research, map detailed buyer personas, develop a multi-channel content calendar, draft high-converting social media copy, optimize website content for organic search rankings, design growth campaigns, and evaluate marketing metrics using analytics frameworks.',
                'target_audience' => 'Students and graduates in Marketing, Business, Mass Communications, Journalism, or creative professionals looking to master digital growth strategies.',
                'academic_tier_label' => 'Bachelor / Career Track',
                'prerequisites_summary' => 'Interest in digital media, social platforms, and clear written English communication.',
                'simulated_scenario' => 'Pahadi Naturals — a sustainable skincare and herbal lifestyle brand scaling direct-to-consumer e-commerce across South Asia.',
                'practical_skills' => [
                    'Brand Positioning & Value Proposition Design',
                    'Digital Competitor Benchmarking & SEO Gap Analysis',
                    'Buyer Persona Development & Customer Journey Mapping',
                    'Multi-Channel Content Strategy & Editorial Calendars',
                    'Copywriting for Social Media & Engagement Campaigns',
                    'On-Page Search Engine Optimization (SEO) & Keyword Strategy',
                    'Community Growth & Micro-Influencer Outreach Strategy',
                    'Paid Ad Budgeting, Funnel Conversion & Analytics Reporting',
                ],
                'weekly_breakdown' => [
                    ['week' => 'Week 1', 'focus' => 'Brief Analysis & Market Intelligence', 'tasks' => 'Milestones 1 & 2: Review commercial brief, set KPIs, and conduct competitor digital audits.'],
                    ['week' => 'Week 2', 'focus' => 'Target Personas & Positioning', 'tasks' => 'Milestone 3: Construct detailed consumer personas and crystallize brand voice.'],
                    ['week' => 'Week 3', 'focus' => 'Content Strategy & Editorial Calendars', 'tasks' => 'Milestone 4: Build a multi-channel 30-day content calendar with theme pillars.'],
                    ['week' => 'Week 4', 'focus' => 'Copywriting & On-Page SEO', 'tasks' => 'Milestones 5 & 6: Create engaging social copy and optimize product page metadata and keywords.'],
                    ['week' => 'Week 5', 'focus' => 'Community Growth & Campaign Design', 'tasks' => 'Milestones 7 & 8: Design a low-cost virality/referral experiment and launch campaign.'],
                    ['week' => 'Week 6', 'focus' => 'Performance Analytics & Capstone Strategy', 'tasks' => 'Milestones 9 & 10: Analyze campaign ROAS/engagement data and deliver the final growth playbook.'],
                ],
                'capstone_deliverable' => 'Pahadi Naturals Comprehensive Digital Marketing & Growth Strategy',
                'assessment_method' => 'Graded against a 100-point rubric assessing creative copywriting, strategic alignment, analytical comprehension, and practical execution. 60 points required to pass.',
            ],

            'autonomous-robotics-embedded-systems' => [
                'tagline' => 'Engineer microcontroller circuits, firmware algorithms, sensor telemetry, and obstacle-avoidance logic for an autonomous rover.',
                'overview' => 'Join the engineering team developing an Autonomous Greenhouse Monitoring Robot. In this hands-on engineering simulation, you will analyze hardware specifications, design electronic schematics, write embedded C/C++ microcontroller firmware, interface temperature and ultrasonic distance sensors, implement PWM motor control with differential steering, build obstacle detection state machines, and log sensor telemetry.',
                'target_audience' => 'Students in Electronics & Communication Engineering, Computer Engineering, Electrical Engineering, Mechatronics, or BCA/CS students interested in hardware-software integration.',
                'academic_tier_label' => 'Bachelor / Career Track',
                'prerequisites_summary' => 'Basic knowledge of C/C++ programming and foundational concepts in electric circuits (voltage, current, resistance).',
                'simulated_scenario' => 'AgriTech Automation Labs — an engineering prototyping initiative designing smart robotics for high-altitude greenhouse farming.',
                'practical_skills' => [
                    'Robotic System Architecture & Power Budgeting',
                    'Schematic Design & Breadboard Circuit Prototyping',
                    'Embedded Microcontroller Programming (C/C++ / Arduino IDE)',
                    'Sensor Interfacing (Analog, Digital, I2C / SPI Sensors)',
                    'Motor Control (H-Bridge Drivers, PWM Speed & Direction Control)',
                    'Obstacle Avoidance & Collision Prevention Algorithms',
                    'Finite State Machine (FSM) Navigation Architecture',
                    'Sensor Telemetry Logging & Technical Engineering Documentation',
                ],
                'weekly_breakdown' => [
                    ['week' => 'Week 1', 'focus' => 'System Requirements & Architecture', 'tasks' => 'Milestone 1: Analyze project brief, define hardware BOM, and construct power budgets.'],
                    ['week' => 'Week 2', 'focus' => 'Circuit Schematics & Electronics', 'tasks' => 'Milestone 2: Design power regulation and sensor interface circuits in schematic software.'],
                    ['week' => 'Week 3', 'focus' => 'Microcontroller Programming Foundations', 'tasks' => 'Milestone 3: Write modular C/C++ code handling GPIO, timers, and serial debugging.'],
                    ['week' => 'Week 4', 'focus' => 'Environmental Sensor Integration', 'tasks' => 'Milestone 4: Interface DHT temperature/humidity sensors and calibrate raw analog readings.'],
                    ['week' => 'Week 5', 'focus' => 'Actuators & Motor Driver Control', 'tasks' => 'Milestone 5: Implement PWM speed control and directional logic with an L298N driver.'],
                    ['week' => 'Week 6', 'focus' => 'Navigation Logic & Obstacle Detection', 'tasks' => 'Milestones 6 & 7: Program ultrasonic distance sweeps and reactive avoidance state machines.'],
                    ['week' => 'Week 7', 'focus' => 'Telemetry & System Diagnostics', 'tasks' => 'Milestones 8 & 9: Log telemetry to spreadsheets and troubleshoot hardware-software timing bugs.'],
                    ['week' => 'Week 8', 'focus' => 'System Verification & Engineering Dossier', 'tasks' => 'Milestone 10: Deliver complete engineering documentation, schematics, and clean source code.'],
                ],
                'capstone_deliverable' => 'Autonomous Greenhouse Monitoring Robot — Complete Engineering Documentation & Codebase',
                'assessment_method' => 'Graded on a 100-point rubric assessing circuit correctness, firmware efficiency, algorithmic robustness, and engineering documentation clarity. 60 points required to pass.',
            ],

            'ai-business-workflow-automation' => [
                'tagline' => 'Architect automated business operations, integrate AI prompt pipelines, and connect webhooks and APIs to eliminate manual work.',
                'overview' => 'Work as an Automation Engineer for Himalayan Operations Solutions (HOS), an enterprise productivity consultancy. You will map repetitive enterprise workflows, write deterministic AI prompts that output structured JSON, build automated spreadsheet pipelines, orchestrate multi-step workflows using modern no-code automation platforms (n8n / Make), configure secure REST API webhooks, and institute human-in-the-loop validation safeguards.',
                'target_audience' => 'Students and professionals in Computer Science, Information Systems, Business Technology, Operations Management, or aspiring AI automation consultants.',
                'academic_tier_label' => 'Bachelor / Career Track',
                'prerequisites_summary' => 'Comfort with modern software tools, basic logical reasoning, and curiosity for AI prompts and automation workflows.',
                'simulated_scenario' => 'Himalayan Operations Solutions (HOS) — a digital transformation consulting group automating operations for regional businesses.',
                'practical_skills' => [
                    'Business Process Discovery & Automation Opportunity Scoring',
                    'Workflow Mapping & Functional Requirements Documentation',
                    'Prompt Engineering with Structured JSON Schema Outputs',
                    'Automated Spreadsheet Processing & Data Extraction',
                    'No-Code Workflow Orchestration (n8n / Make / Zapier)',
                    'REST API Integration, Webhooks & Payload Transformation',
                    'Human-in-the-Loop AI Governance & Exception Handling',
                    'Workflow Testing, Logging & Executive ROI Presentations',
                ],
                'weekly_breakdown' => [
                    ['week' => 'Week 1', 'focus' => 'Process Discovery & Scoping', 'tasks' => 'Milestones 1 & 2: Audit manual business tasks and map end-to-end workflow diagrams.'],
                    ['week' => 'Week 2', 'focus' => 'Structured AI Prompt Engineering', 'tasks' => 'Milestone 3: Engineer reliable system prompts enforcing JSON outputs for data extraction.'],
                    ['week' => 'Week 3', 'focus' => 'Data Pipelines & Spreadsheet Automation', 'tasks' => 'Milestone 4: Automate data ingest, validation rules, and automated summary reports.'],
                    ['week' => 'Week 4', 'focus' => 'Workflow Orchestration (n8n / Make)', 'tasks' => 'Milestone 5: Build multi-step automation triggers, router branches, and action nodes.'],
                    ['week' => 'Week 5', 'focus' => 'APIs, Webhooks & System Integration', 'tasks' => 'Milestone 6: Configure incoming webhooks and POST requests to external services.'],
                    ['week' => 'Week 6', 'focus' => 'Governance, Testing & Capstone Handover', 'tasks' => 'Milestones 7, 8, 9 & 10: Implement review gates, test edge cases, and present final automation architecture.'],
                ],
                'capstone_deliverable' => 'HOS Intelligent End-to-End Workflow Automation Pipeline & Executive ROI Presentation',
                'assessment_method' => 'Assessed across a 100-point rubric measuring workflow efficiency, schema reliability, error resilience, and business ROI clarity. 60 points required to pass.',
            ],

            'ui-ux-digital-product-design' => [
                'tagline' => 'Design user-centered digital products through user interviews, design systems, Figma interactive prototypes, and usability testing.',
                'overview' => 'Serve as a Junior Product Designer tasked with designing Sahayak, a mobile invoicing and accounting app tailored for South Asian small and medium enterprises (SMEs). You will conduct user research interviews, synthesize empathy maps and user personas, build information architectures and wireflows, establish a complete design system in Figma (colors, typography, component variants), build responsive high-fidelity screens, craft interactive prototypes, and conduct usability testing.',
                'target_audience' => 'Students in Design, Computer Science, Human-Computer Interaction (HCI), Multimedia, or aspiring UX/UI product designers.',
                'academic_tier_label' => 'Bachelor / Career Track',
                'prerequisites_summary' => 'Curiosity for visual design and problem solving. A free Figma account is required for design deliverables.',
                'simulated_scenario' => 'Sahayak SME App — a fintech mobile product helping local merchants manage daily ledger records, invoices, and credit collections.',
                'practical_skills' => [
                    'Design Thinking & Problem Framing',
                    'User Research Interviews & Qualitative Synthesis',
                    'User Persona & Journey Map Creation',
                    'Information Architecture, Site Mapping & User Flows',
                    'Low-Fidelity Paper & Digital Wireframing',
                    'Figma Design System Architecture (Tokens, Auto Layout, Components)',
                    'High-Fidelity Mobile UI Design (iOS/Android Guidelines)',
                    'Interactive Prototyping & Usability Testing Protocols',
                ],
                'weekly_breakdown' => [
                    ['week' => 'Week 1', 'focus' => 'Discovery & Qualitative User Research', 'tasks' => 'Milestones 1 & 2: Understand business problem, interview small merchants, and synthesize insights.'],
                    ['week' => 'Week 2', 'focus' => 'Personas & User Flows', 'tasks' => 'Milestones 3 & 4: Create merchant personas, journey maps, and primary user transaction flows.'],
                    ['week' => 'Week 3', 'focus' => 'Low-Fidelity Wireframing', 'tasks' => 'Milestone 5: Sketch and wireframe core screens (Dashboard, Invoice Creation, Ledger).'],
                    ['week' => 'Week 4', 'focus' => 'Visual Design & Design System', 'tasks' => 'Milestones 6 & 7: Build design tokens, UI components, and high-fidelity mobile screens in Figma.'],
                    ['week' => 'Week 5', 'focus' => 'Interactive Prototyping & Usability Testing', 'tasks' => 'Milestones 8 & 9: Link interactive transitions, conduct usability tests, and iterate on friction points.'],
                    ['week' => 'Week 6', 'focus' => 'Developer Handoff & Design Portfolio', 'tasks' => 'Milestone 10: Deliver complete developer handoff specs, design guidelines, and presentation case study.'],
                ],
                'capstone_deliverable' => 'Sahayak SME Invoicing & Accounting Mobile App Design System, Prototype & Case Study',
                'assessment_method' => 'Graded on a 100-point rubric assessing design thinking, usability heuristics, component system consistency, and visual polish. 60 points required to pass.',
            ],
        ];
    }

    /**
     * Get enriched data for a specific program slug.
     */
    public static function getForSlug(string $slug): ?array
    {
        $all = self::getProgramData();
        return $all[$slug] ?? null;
    }

    /**
     * Enrich an Internship model with detailed educational content and SEO properties.
     */
    public static function enrich(Internship $internship): array
    {
        $extra = self::getForSlug($internship->slug) ?? [];

        return [
            'id' => $internship->id,
            'slug' => $internship->slug,
            'title' => $internship->title,
            'discipline' => $internship->discipline,
            'level' => $internship->level,
            'academicTier' => $internship->academic_tier ?? ($extra['academic_tier_label'] ?? 'Bachelor'),
            'academic_tier' => $internship->academic_tier ?? ($extra['academic_tier_label'] ?? 'Bachelor'),
            'academicTierLabel' => $extra['academic_tier_label'] ?? ($internship->academic_tier === 'junior' ? 'Junior Track (+2 / High School)' : 'Bachelor / Career Track'),
            'tagline' => $extra['tagline'] ?? $internship->short_description ?? 'Practical skills and portfolio development.',
            'overview' => $extra['overview'] ?? $internship->description ?? '',
            'simulatedScenario' => $extra['simulated_scenario'] ?? 'Practical Industry Simulation',
            'simulated_scenario' => $extra['simulated_scenario'] ?? 'Practical Industry Simulation',
            'practicalSkills' => $extra['practical_skills'] ?? ($internship->learning_outcomes ?? []),
            'practical_skills' => $extra['practical_skills'] ?? ($internship->learning_outcomes ?? []),
            'weeklyBreakdown' => $extra['weekly_breakdown'] ?? [],
            'weekly_breakdown' => $extra['weekly_breakdown'] ?? [],
            'targetAudience' => $extra['target_audience'] ?? $internship->target_audience ?? 'Students and aspiring professionals.',
            'target_audience' => $extra['target_audience'] ?? $internship->target_audience ?? 'Students and aspiring professionals.',
            'prerequisitesSummary' => $extra['prerequisites_summary'] ?? 'Fundamental interest in the field and commitment to weekly milestones.',
            'prerequisites_summary' => $extra['prerequisites_summary'] ?? 'Fundamental interest in the field and commitment to weekly milestones.',
            'finalProjectTitle' => $extra['capstone_deliverable'] ?? $internship->final_project_title ?? 'Final Capstone Project',
            'final_project_title' => $extra['capstone_deliverable'] ?? $internship->final_project_title ?? 'Final Capstone Project',
            'assessmentMethod' => $extra['assessment_method'] ?? '100-point rubric per milestone. 60 points required to pass and unlock the next milestone.',
            'assessment_method' => $extra['assessment_method'] ?? '100-point rubric per milestone. 60 points required to pass and unlock the next milestone.',
            'duration' => $internship->estimated_duration ?: ($internship->duration_weeks ? "{$internship->duration_weeks} weeks" : '6-8 weeks'),
            'weeklyEffort' => $internship->weekly_effort ?: '6–8 hours per week',
            'tasksCount' => $internship->tasks()->count(),
            'passingScore' => 60,
            'maxScore' => 100,
            'credential' => 'Platform Completion Certificate & Verified Skill Passport',
            'isAccredited' => false,
            'accreditationDisclaimer' => 'InternProven programs provide independent practical skill-building and simulated industry projects. They do not confer accredited academic university degrees or guarantee employment.',
        ];
    }

    /**
     * Generate Schema.org Course JSON-LD for a program.
     */
    public static function generateCourseSchema(Internship $internship): array
    {
        $enriched = self::enrich($internship);
        $url = CanonicalUrl::forPath('/internships/' . $internship->slug);
        $homeUrl = CanonicalUrl::forPath('/');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => $internship->title,
            'description' => $enriched['tagline'],
            'url' => $url,
            'provider' => [
                '@type' => 'Organization',
                'name' => 'InternProven',
                'sameAs' => $homeUrl,
                'logo' => CanonicalUrl::forPath('/og-image.png'),
            ],
            'educationalCredentialAwarded' => 'InternProven Certificate of Completion',
            'hasCourseInstance' => [
                '@type' => 'CourseInstance',
                'courseMode' => 'Online',
                'courseWorkload' => $enriched['weeklyEffort'],
            ],
            'inLanguage' => 'en',
            'isAccessibleForFree' => (float) ($internship->enrollment_fee ?? 0) <= 0,
        ];
    }
}
