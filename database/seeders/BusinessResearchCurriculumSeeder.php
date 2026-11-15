<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessResearchCurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds to install the complete 24-task Business & Market Research Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Locate and update the Business & Market Research Internship
            $internship = Internship::where('id', 'int_biz_03')
                ->orWhere('slug', 'business-market-research')
                ->firstOrFail();

            $internship->update([
                'title' => 'Business & Market Research Internship',
                'level' => 'Intermediate',
                'estimated_duration' => '8 weeks',
                'weekly_effort' => '8-10 hrs/week',
                'total_tasks' => 24,
                'description' => 'An intensive 8-week virtual consulting simulation where you join InsightEdge Consulting as a Junior Market Research Analyst. Guided by research supervisors, you will conduct primary and secondary market research, analyze consumer behavior, benchmark competitors, evaluate TAM/SAM/SOM market sizing, perform data hygiene and Excel analytics, build interactive KPI dashboards, and deliver executive market entry recommendations for startup client FreshBite Foods.',
                'learning_outcomes' => [
                    'Formulate structured research problem statements, objectives, and research questions',
                    'Design unbiased customer survey instruments and execute primary and secondary data collection',
                    'Conduct competitor profiling, perceptual positioning mapping, and strategic SWOT analyses',
                    'Estimate Total Addressable Market (TAM), SAM, and SOM using top-down and bottom-up models',
                    'Execute data cleaning, pivot table analysis, price sensitivity modeling, and dashboard creation in Excel',
                    'Synthesize market findings into executive go-to-market strategies and formal boardroom presentations',
                ],
                'prerequisites' => [
                    'Basic numeracy and familiarity with spreadsheet software (Microsoft Excel or Google Sheets)',
                    'Interest in consumer psychology, business strategy, and evidence-based decision making',
                    'A personal computer capable of writing reports, analyzing tabular datasets, and viewing presentation decks',
                ],
                'instructor_name' => 'Research Advisory Board',
                'instructor_title' => 'Senior Research Director',
                'instructor_organization' => 'InsightEdge Consulting & Pathway',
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
     * Complete curriculum data for all 24 tasks across 8 weeks for InsightEdge Consulting & FreshBite Foods.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // WEEK 1 — Research Onboarding and Business Fundamentals
            // =========================================================================
            [
                'id' => 'task_br_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'BR-01: Welcome to the Research Team',
                'short_description' => 'Understand junior market research analyst responsibilities, review the FreshBite Foods client project brief, and complete the research onboarding questionnaire.',
                'background_context' => "Welcome to InsightEdge Consulting! You have joined our consumer market intelligence practice as a Junior Market Research Analyst. InsightEdge is a strategic advisory firm providing quantitative market research, competitive intelligence, and market entry roadmaps to high-growth enterprises.\n\nYour supervisor, Marcus Vance (Lead Research Director), has onboarded you to our primary client engagement: FreshBite Foods. FreshBite is an innovative healthy food startup planning to launch a premium ready-to-eat meal concept targeting busy urban professionals. Before beginning fieldwork, you must understand research analyst standards, our 8-week consulting workflow, and the principles of evidence-based decision-making.",
                'instructions' => "### Objective\nUnderstand your duties as a Junior Market Research Analyst at InsightEdge Consulting, review the FreshBite Foods engagement brief, and complete the research onboarding questionnaire.\n\n### Workplace Context\nIn management consulting, client executives make multi-million dollar investments based on research findings. Analysts must maintain rigorous objectivity, verify source credibility, avoid confirmation bias, and separate empirical facts from subjective assumptions.\n\n### Step-by-Step Instructions\n1. **Review Junior Analyst Core Responsibilities**:\n   - Identifying target customer segments and purchasing triggers\n   - Synthesizing primary survey data and secondary industry publications\n   - Benchmarking direct and indirect competitors\n   - Translating raw quantitative data into actionable business strategy\n2. **Study the FreshBite Foods Client Scenario**:\n   - FreshBite is designing chef-crafted, preservative-free ready-to-eat meal bowls in sustainable, compostable packaging.\n   - Key business dilemma: Who are the most profitable initial customers, what are their dietary preferences, what price point optimizes volume and margin, and how should FreshBite position itself against fast-casual salad chains and grocery meal kits?\n3. **Complete the Research Onboarding Questionnaire**:\n   - Prompt 1: What is the primary difference between exploratory, descriptive, and causal market research?\n   - Prompt 2: Why is evidence-based research superior to managerial intuition when evaluating a new food product launch?\n   - Prompt 3: How does confirmation bias distort research findings, and what protocols prevent it?\n   - Prompt 4: Explain the difference between primary research and secondary research with an example of each for FreshBite.\n4. **Personal Introduction & Internship Goals**:\n   - Write a 150-250 word professional statement detailing your background, analytical interests, and specific 8-week goals.\n\n### Deliverables\n- Completed Research Onboarding Questionnaire responses\n- Personal Analyst Profile & 8-Week Professional Goals Statement\n\n### Acceptance Criteria\n- All 4 technical prompts answered thoroughly with accurate market research terminology\n- Clear comprehension of the FreshBite Foods client scenario\n- Professional writing style suitable for an enterprise consulting firm",
                'estimated_hours' => '4-5 hours',
                'submission_type' => 'written_answer',
                'deliverables' => [
                    'Completed Research Onboarding Questionnaire responses',
                    'Personal Analyst Profile & 8-Week Goals statement',
                ],
                'rubric' => [
                    ['criterion' => 'Research Methodology & Role Understanding', 'title' => 'Research Methodology & Role Understanding', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate comprehension of market research analyst duties, research types, and evidence-based standards.'],
                    ['criterion' => 'Client Scenario Application', 'title' => 'Client Scenario Application', 'points' => 25, 'maxScore' => 25, 'description' => 'Applies research principles specifically to FreshBite Foods healthy ready-to-eat business model.'],
                    ['criterion' => 'Critical Thinking & Bias Prevention', 'title' => 'Critical Thinking & Bias Prevention', 'points' => 20, 'maxScore' => 20, 'description' => 'Demonstrates deep understanding of research objectivity and mitigation of confirmation bias.'],
                    ['criterion' => 'Goal Setting & Professional Readiness', 'title' => 'Goal Setting & Professional Readiness', 'points' => 15, 'maxScore' => 15, 'description' => 'Articulates clear, realistic 8-week learning milestones aligned with business analytics.'],
                    ['criterion' => 'Formatting & Professional Presentation', 'title' => 'Formatting & Professional Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Adheres to formal corporate communication standards with polished formatting.'],
                ],
            ],
            [
                'id' => 'task_br_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'BR-02: Understanding Business Models and Markets',
                'short_description' => 'Analyze the FreshBite Foods business model using the Business Model Canvas framework and illustrate value creation, customer segments, and revenue mechanics.',
                'background_context' => "Before designing customer surveys, research analysts must dissect how the client's business operates. Marcus Vance has asked you to examine FreshBite Foods using the 9-component Business Model Canvas (BMC). You will identify FreshBite's proposed value proposition, target customer segments, distribution channels, cost structure, and revenue streams, compiling your findings into a structured analysis worksheet and visual model diagram.",
                'instructions' => "### Objective\nConstruct a comprehensive Business Model Canvas analysis for FreshBite Foods and explain how the startup captures economic value in the competitive ready-to-eat food sector.\n\n### FreshBite Foods Business Overview\n- **Core Product**: Chef-prepared, vacuum-sealed ready-to-eat lunch and dinner bowls made with 100% organic, locally sourced produce and lean proteins. 7-day fresh shelf life.\n- **Packaging**: 100% plant-based compostable fiber containers with QR-code nutritional transparency.\n- **Proposed Distribution**: Omnichannel approach including automated smart chillers located in Class-A corporate office towers, direct-to-consumer online subscriptions, and curated boutique health grocers.\n- **Pricing Model**: Target retail price of \$12.50 to \$14.50 per meal.\n- **Cost Drivers**: Organic ingredients, certified commercial commissary kitchen prep, biodegradable packaging, cold-chain refrigerated logistics, and IoT smart chiller hardware leasing.\n\n### Step-by-Step Instructions\n1. **Complete the 9 Business Model Canvas Blocks**:\n   - (1) Value Propositions: Convenience, clean eating, restaurant quality, sustainable packaging.\n   - (2) Customer Segments: Time-starved urban corporate professionals, fitness enthusiasts, eco-conscious consumers.\n   - (3) Channels: Smart office kiosks, mobile app order-ahead, third-party eco-delivery.\n   - (4) Customer Relationships: Automated self-service, loyalty rewards program, digital community.\n   - (5) Revenue Streams: Per-unit grab-and-go meal sales, recurring weekly lunch subscriptions, corporate catering packages.\n   - (6) Key Resources: Proprietary recipes, central commissary kitchen, cold-chain distribution network, IoT inventory software.\n   - (7) Key Activities: Recipe R&D, food production & safety compliance, daily chiller restocking, customer support.\n   - (8) Key Partnerships: Organic regional farm suppliers, corporate building management companies, delivery logistics partners.\n   - (9) Cost Structure: Direct food ingredients, labor, kitchen rent, eco-packaging, platform development, sales & marketing.\n2. **Develop a Business Model Diagram**:\n   - Create a clean visual diagram or table mapping how value flows from suppliers through FreshBite to end customers.\n3. **Author an Executive Business Model Evaluation (2-3 pages)**:\n   - Explain how FreshBite creates an economic moat and identify the 3 highest-risk assumptions in this business model.\n\n### Deliverables\n- Business Model Analysis Worksheet & Canvas (`PDF` or `DOCX`)\n- Business Model Architecture Flowchart / Diagram (embedded or standalone `PDF` / image)\n\n### Acceptance Criteria\n- Thoroughly addresses all 9 blocks of the Business Model Canvas with specific details for FreshBite\n- Clearly articulates unit economics, revenue mechanics, and primary cost drivers\n- Identifies critical unverified business assumptions that require empirical research validation",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Foods_Business_Model_Canvas_Analysis.pdf',
                    'FreshBite_Business_Model_Flowchart.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Business Model Canvas Completeness', 'title' => 'Business Model Canvas Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'All 9 canvas components thoroughly populated with realistic, tailored operational details.'],
                    ['criterion' => 'Value Proposition & Customer Fit', 'title' => 'Value Proposition & Customer Fit', 'points' => 25, 'maxScore' => 25, 'description' => 'Logically bridges consumer pain points with FreshBites ready-to-eat product attributes.'],
                    ['criterion' => 'Economic Mechanics & Cost Analysis', 'title' => 'Economic Mechanics & Cost Analysis', 'points' => 20, 'maxScore' => 20, 'description' => 'Accurately explains revenue streams, unit economics, and operational cost drivers.'],
                    ['criterion' => 'Critical Assumption Identification', 'title' => 'Critical Assumption Identification', 'points' => 15, 'maxScore' => 15, 'description' => 'Perceptively identifies the 3 highest-risk hypotheses requiring research validation.'],
                    ['criterion' => 'Diagram Quality & Professional Formatting', 'title' => 'Diagram Quality & Professional Formatting', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean visual layout, legible flowchart graphics, and executive report polish.'],
                ],
            ],
            [
                'id' => 'task_br_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'BR-03: Define a Business Research Problem',
                'short_description' => 'Deconstruct FreshBite Foods business dilemma into a formal Research Problem Statement, SMART research objectives, and structured research questions.',
                'background_context' => "FreshBite Foods' founders are eager to launch their product line, but they currently suffer from critical blind spots. They do not know whether corporate employees will pay \$13+ for a packaged meal, which meal flavors are most popular, or whether office workers prefer automated kiosks over mobile delivery. Marcus Vance has instructed you to translate FreshBite's business dilemma into a formal Research Problem Statement, establish SMART research objectives, and formulate prioritized research questions.",
                'instructions' => "### Objective\nDefine FreshBite Foods' central business research problem, draft 4 SMART research objectives, formulate primary and secondary research questions, and map existing information gaps.\n\n### The Client Dilemma\nFreshBite has allocated \$250,000 for initial commercial launch in the downtown metropolitan corridor. If they misjudge customer preferences, set prices too high, or place kiosks in low-traffic buildings, they risk running out of capital within 6 months. Management needs empirical evidence before signing commercial kitchen leases and ordering inventory.\n\n### Step-by-Step Instructions\n1. **Draft the Formal Research Problem Statement**:\n   - Structure using the standard consulting model: (1) Ideal condition, (2) Current reality/gap, (3) Business consequence of inaction, (4) Proposed research focus.\n2. **Establish 4 SMART Research Objectives**:\n   - *Objective 1 (Target Profile)*: Quantify demographic and behavioral attributes of potential weekly buyers.\n   - *Objective 2 (Willingness-to-Pay)*: Determine price elasticity and optimal price threshold for ready-to-eat organic meals.\n   - *Objective 3 (Product Features)*: Rank the top 5 dietary preferences (e.g. high-protein, plant-based, gluten-free) and flavor profiles.\n   - *Objective 4 (Channel Optimization)*: Assess consumer willingness to purchase from office smart chillers vs delivery apps.\n3. **Formulate Hierarchical Research Questions**:\n   - Primary Central Question: What product attributes, price points, and purchasing channels maximize adoption among urban office workers?\n   - Secondary Sub-Questions: Detail at least 2 specific sub-questions per SMART objective.\n4. **Construct an Information Gap Matrix**:\n   - Table columns: `Decision Area`, `What We Know Today`, `Information Gap / Unknown`, `Required Research Method (Primary/Secondary)`.\n\n### Deliverables\n- Formal Research Problem Statement & Objectives Document (`PDF` or `DOCX`)\n- Information Gap Matrix (`PDF` or embedded table)\n\n### Acceptance Criteria\n- Problem statement clearly separates the business symptom from the underlying research problem\n- All 4 research objectives conform strictly to SMART criteria (Specific, Measurable, Actionable, Relevant, Time-bound)\n- Research questions are actionable, non-biased, and directly support commercial decision-making",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Research_Problem_Statement_and_Objectives.pdf',
                    'FreshBite_Information_Gap_Matrix.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Problem Statement Rigor & Clarity', 'title' => 'Problem Statement Rigor & Clarity', 'points' => 30, 'maxScore' => 30, 'description' => 'Unambiguously defines the client business problem, consequences of inaction, and scope of inquiry.'],
                    ['criterion' => 'SMART Research Objectives', 'title' => 'SMART Research Objectives', 'points' => 25, 'maxScore' => 25, 'description' => 'Objectives are specific, measurable, achievable, relevant, and time-bound.'],
                    ['criterion' => 'Research Question Hierarchy & Quality', 'title' => 'Research Question Hierarchy & Quality', 'points' => 20, 'maxScore' => 20, 'description' => 'Primary and secondary questions are logically nested and avoid leading assumptions.'],
                    ['criterion' => 'Information Gap Identification', 'title' => 'Information Gap Identification', 'points' => 15, 'maxScore' => 15, 'description' => 'Accurately categorizes known data vs unknown empirical gaps across customer, price, and channel.'],
                    ['criterion' => 'Professional Report Formatting', 'title' => 'Professional Report Formatting', 'points' => 10, 'maxScore' => 10, 'description' => 'Adheres to formal executive styling with clear section headings and numbered lists.'],
                ],
            ],

            // =========================================================================
            // WEEK 2 — Market Research Methods and Research Planning
            // =========================================================================
            [
                'id' => 'task_br_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'BR-04: Identify the Target Market',
                'short_description' => 'Segment the metropolitan food consumer market across geographic, demographic, psychographic, and behavioral variables, and select FreshBites primary target segment.',
                'background_context' => "A ready-to-eat food brand cannot be everything to everyone. Trying to target students, families, retirees, and corporate executives simultaneously dilutes messaging and inflates marketing costs. Marcus Vance has instructed you to perform a structured market segmentation analysis for FreshBite Foods, evaluate 4 distinct customer segments, select the single most viable Primary Target Segment, and justify your selection with strategic evaluation criteria.",
                'instructions' => "### Objective\nSegment the urban consumer market using the 4 classic segmentation bases (Geographic, Demographic, Psychographic, Behavioral), evaluate candidate segments, and justify FreshBite's primary beachhead market.\n\n### 4 Candidate Customer Segments to Evaluate\n1. **Segment A: Corporate Desk-Bound Professionals** (Ages 25–45, urban downtown office towers, high income \$75k+, hybrid/in-office, time-starved, willing to pay for healthy convenience).\n2. **Segment B: Fitness & Gym Enthusiasts** (Ages 20–35, active gym members, macro-trackers, high protein demand, price-conscious on recurring purchases).\n3. **Segment C: Busy Suburban Parents** (Ages 30–50, dual-income households, shopping for multiple family members, prefer bulk purchases, suburban grocery focused).\n4. **Segment D: University Students** (Ages 18–25, campus apartments, highly tech-savvy, very price-sensitive, motivated by cheap volume and late-night availability).\n\n### Step-by-Step Instructions\n1. **Complete Segmentation Matrix**:\n   - Build a comparison table detailing: Segment Name, Geographic Scope, Demographic Profile (Age, Income, Occupation), Psychographic Profile (Values, Lifestyle, Attitudes toward food), and Behavioral Factors (Purchase Frequency, Readiness to Adopt, Channel Habits).\n2. **Apply Segment Attractiveness Evaluation Criteria**:\n   - Score each of the 4 segments across 5 criteria (1–5 scale): (1) Segment Size & Growth, (2) Purchasing Power & Willingness to Pay, (3) Accessibility through Channels, (4) Fit with FreshBite Value Proposition, (5) Competitive Intensity.\n   - Compute weighted attractiveness scores.\n3. **Select Primary Beachhead Market**:\n   - Formally select the #1 target segment (Segment A: Corporate Desk-Bound Professionals).\n   - Identify a secondary supporting segment (Segment B: Fitness Enthusiasts).\n4. **Write Target Audience Strategic Brief (2 pages)**:\n   - Detail why the selected segment offers the fastest path to profitability, lower customer acquisition costs, and recurring daily volume.\n\n### Deliverables\n- Target Market Segmentation Matrix Workbook / Table (`.xlsx` or embedded `PDF`)\n- Target Audience Selection & Strategic Justification Report (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Complete segmentation breakdown across all 4 classic bases for all 4 segments\n- Objective quantitative scoring matrix justifying segment selection\n- Persuasive business rationale demonstrating why the primary segment maximizes launch success",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Target_Market_Segmentation_Matrix.xlsx',
                    'Target_Audience_Strategic_Selection_Report.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Segmentation Depth & Multi-Variable Rigor', 'title' => 'Segmentation Depth & Multi-Variable Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehensive multi-variable segmentation across geographic, demographic, psychographic, and behavioral criteria.'],
                    ['criterion' => 'Segment Attractiveness Evaluation Matrix', 'title' => 'Segment Attractiveness Evaluation Matrix', 'points' => 25, 'maxScore' => 25, 'description' => 'Applies structured quantitative scoring to compare size, purchasing power, accessibility, and competition.'],
                    ['criterion' => 'Primary Beachhead Market Justification', 'title' => 'Primary Beachhead Market Justification', 'points' => 20, 'maxScore' => 20, 'description' => 'Presents compelling strategic justification for selecting corporate desk-bound professionals.'],
                    ['criterion' => 'Customer Behavior & Pain Point Insight', 'title' => 'Customer Behavior & Pain Point Insight', 'points' => 15, 'maxScore' => 15, 'description' => 'Demonstrates realistic empathy with urban lunch routines, commute friction, and nutritional priorities.'],
                    ['criterion' => 'Spreadsheet & Document Polish', 'title' => 'Spreadsheet & Document Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean layout, transparent scoring formulas, and executive presentation formatting.'],
                ],
            ],
            [
                'id' => 'task_br_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'BR-05: Develop a Market Research Plan',
                'short_description' => 'Architect an operational Market Research Plan for FreshBite Foods detailing primary and secondary methodologies, sample design, research timeline, and risk management.',
                'background_context' => "Research projects without a structured operational plan suffer from budget overruns, delayed timelines, and unrepresentative data. Marcus Vance has tasked you with authoring the formal Market Research Plan for FreshBite Foods. This plan outlines the primary and secondary research tools our consulting team will deploy over the next 6 weeks, defines our target sample size, establishes a Gantt timeline, and outlines ethical safeguards.",
                'instructions' => "### Objective\nDraft an end-to-end Market Research Plan detailing secondary research sources, quantitative survey methodology, sampling parameters, operational timeline, and research governance.\n\n### Research Plan Scope Specifications\n- **Project Name**: Project FreshBite Consumer Intelligence Study\n- **Client**: FreshBite Foods Management Team\n- **Target Geographic Focus**: Downtown Metropolitan Business District\n- **Target Respondent Universe**: Corporate employees aged 22–50 who buy lunch at least 2x weekly\n- **Target Sample Size**: N = 60 validated survey responses\n- **Budget & Resource Limit**: \$0 paid databases (public domain and simulated datasets only)\n\n### Step-by-Step Instructions\n1. **Define Mixed Methodology Architecture**:\n   - Secondary Research: Government census databases, consumer food industry reports, public financial disclosures of competitors.\n   - Primary Research: Structured digital quantitative survey questionnaire measuring meal routines, dietary restrictions, and willingness to pay.\n2. **Design Sampling Plan**:\n   - Define target population, sampling frame, sampling method (purposive / convenience sampling within corporate office hubs), and sample size rationale (N = 60).\n   - Detail screening criteria to eliminate unqualified respondents.\n3. **Construct Research Project Timeline (Gantt Schedule)**:\n   - Week 1: Problem Definition & Business Modeling\n   - Week 2: Research Planning & Survey Instrument Design\n   - Week 3: Secondary Intelligence & Data Capture\n   - Week 4: Customer Personas & Competitor Benchmarking\n   - Week 5: TAM/SAM/SOM Sizing & Trend Synthesis\n   - Week 6: Quantitative Data Hygiene & Excel Analytics\n   - Week 7: Positioning & Go-To-Market Formulation\n   - Week 8: Final Executive Report & Board Presentation\n4. **Identify Research Risks & Mitigation Strategies**:\n   - Risk of low response rate, risk of non-response bias, risk of respondent dishonesty in stated willingness to pay vs actual buying behavior.\n\n### Deliverables\n- Comprehensive Market Research Plan Document (`PDF` or `DOCX`, 4–6 pages)\n- Operational Research Gantt Timeline (embedded table or standalone `.xlsx` / graphic)\n\n### Acceptance Criteria\n- Complete operational coverage: methodology, sampling parameters, sample size rationale, and screening rules\n- Realistic 8-week timeline mapping dependencies between secondary and primary phases\n- Actionable mitigation strategies for common research biases and sampling errors",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Comprehensive_Market_Research_Plan.pdf',
                    'FreshBite_Research_Timeline_Gantt.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Methodology Integration & Scope Definition', 'title' => 'Methodology Integration & Scope Definition', 'points' => 30, 'maxScore' => 30, 'description' => 'Cleanly integrates primary quantitative survey and secondary industry intelligence into unified scope.'],
                    ['criterion' => 'Sampling Plan & Screening Criteria', 'title' => 'Sampling Plan & Screening Criteria', 'points' => 25, 'maxScore' => 25, 'description' => 'Defines target universe, sample size rationale, and unambiguous inclusion/exclusion screening rules.'],
                    ['criterion' => 'Operational Timeline & Milestones', 'title' => 'Operational Timeline & Milestones', 'points' => 20, 'maxScore' => 20, 'description' => 'Realistic Gantt-style schedule mapping dependencies across all 8 consulting weeks.'],
                    ['criterion' => 'Risk Assessment & Bias Mitigation', 'title' => 'Risk Assessment & Bias Mitigation', 'points' => 15, 'maxScore' => 15, 'description' => 'Identifies real-world survey biases and proposes practical control mechanisms.'],
                    ['criterion' => 'Professional Structure & Clarity', 'title' => 'Professional Structure & Clarity', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-organized consulting report structure with executive summaries and professional headings.'],
                ],
            ],
            [
                'id' => 'task_br_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'BR-06: Design a Customer Research Questionnaire',
                'short_description' => 'Design an unbiased, professional 14-question customer survey instrument for FreshBite Foods with screener, behavioral, price sensitivity, and demographic sections.',
                'background_context' => "The quality of survey data is entirely determined by the quality of the survey questions. Poorly worded or leading questions yield skewed data that leads clients to make catastrophic product decisions. Marcus Vance has instructed you to design the official 14-question Customer Research Questionnaire for FreshBite Foods. The instrument must utilize diverse question formats (Likert scales, multiple choice, semantic differentials), maintain strict neutrality, and capture essential customer behavior data.",
                'instructions' => "### Objective\nAuthor a production-ready 14-question quantitative customer survey instrument for FreshBite Foods, eliminate bias, and document question rationale.\n\n### Questionnaire Structure Specifications\nOrganize the survey into 4 structured logical sections:\n- **Section 1: Screening & Qualifying (Questions 1–2)**: Filter out respondents who do not work in urban areas or never purchase ready-to-eat meals.\n- **Section 2: Current Lunch Habits & Pain Points (Questions 3–6)**: Measure weekday lunch frequency, current spend, preparation time, and top frustrations with available lunch options.\n- **Section 3: FreshBite Product Concept & Price Sensitivity (Questions 7–11)**: Test the organic ready-to-eat concept, rate importance of biodegradable packaging, evaluate preferred flavor categories, test automated office chiller adoption, and measure price sensitivity (Van Westendorp style or price ranges).\n- **Section 4: Demographics & Work Lifestyle (Questions 12–14)**: Age bracket, work model (in-office vs hybrid), and individual annual income.\n\n### Step-by-Step Instructions\n1. **Draft 14 Professional Questions**:\n   - Provide question text, response options (e.g., 5-point Likert scale: 1=Not at all important to 5=Extremely important), and whether single or multi-select.\n   - Eliminate leading phrasing (e.g., instead of *'Don't you love fresh organic food?'*, use *'When selecting a workday lunch, how important is certified organic produce to you?'*).\n2. **Provide Question Rationale Matrix**:\n   - For every question, write a 1-sentence analytical rationale explaining which research objective it fulfills.\n3. **Design Survey Flow & Skip Logic**:\n   - Specify termination rules for respondents who fail screener questions.\n4. **Optional Free Google Forms / Survey Template**:\n   - Build or format the questionnaire in Google Forms or a formatted DOCX/PDF mock-up.\n\n### Deliverables\n- Complete Customer Research Questionnaire Document (`PDF` or `DOCX`)\n- Question Rationale & Survey Architecture Matrix (`PDF` or embedded table)\n\n### Acceptance Criteria\n- Contains exactly 14 structured questions organized across the 4 required sections\n- Employs appropriate response scales (Likert, multiple choice, numerical ranges)\n- Completely free of leading, double-barreled, or ambiguous questions\n- Clear screening logic to eliminate invalid respondents",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Customer_Research_Questionnaire.pdf',
                    'Questionnaire_Design_Rationale_Matrix.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Question Clarity, Neutrality & Bias Elimination', 'title' => 'Question Clarity, Neutrality & Bias Elimination', 'points' => 30, 'maxScore' => 30, 'description' => 'Zero leading or loaded questions; phrasing is objective, unambiguous, and professional.'],
                    ['criterion' => 'Survey Architecture & Logical Flow', 'title' => 'Survey Architecture & Logical Flow', 'points' => 25, 'maxScore' => 25, 'description' => 'Flawless flow from screener through habits, concept testing, pricing, and demographics.'],
                    ['criterion' => 'Measurement Scales & Response Options', 'title' => 'Measurement Scales & Response Options', 'points' => 20, 'maxScore' => 20, 'description' => 'Appropriate use of mutually exclusive categories, balanced 5-point Likert scales, and brackets.'],
                    ['criterion' => 'Analytical Alignment & Question Rationale', 'title' => 'Analytical Alignment & Question Rationale', 'points' => 15, 'maxScore' => 15, 'description' => 'Every question clearly maps to a core research objective and business decision.'],
                    ['criterion' => 'Presentation & Visual Polish', 'title' => 'Presentation & Visual Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean typography, clear respondent instructions, and executive layout.'],
                ],
            ],

            // =========================================================================
            // WEEK 3 — Data Collection and Secondary Research
            // =========================================================================
            [
                'id' => 'task_br_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'BR-07: Conduct Secondary Market Research',
                'short_description' => 'Gather and evaluate public secondary research on urban ready-to-eat food trends, build a credible Source Register, and synthesize empirical industry findings.',
                'background_context' => "Before gathering primary data, seasoned consultants review existing public research to understand macro industry benchmarks. Marcus Vance has asked you to conduct secondary market research on the commercial ready-to-eat and healthy convenience food sector. You will compile evidence from public statistical bureaus, trade publications, and industry market overviews, build a structured Source Register, and author a Secondary Research Synthesis Report.",
                'instructions' => "### Objective\nIdentify credible secondary data sources, extract relevant industry metrics regarding the healthy fast-casual and ready-to-eat sector, compile a Source Register, and write an industry synthesis report.\n\n### Core Secondary Research Focus Areas\n1. **Macro Industry Growth**: Growth rates (CAGR) of the organic food and ready-to-eat meal category.\n2. **Consumer Dietary Trends**: Adoption rates of plant-forward, high-protein, and clean-label diets among urban millennials and Gen Z.\n3. **Packaging & ESG Preferences**: Consumer willingness to pay a premium for certified compostable or zero-plastic packaging.\n4. **Workplace Eating Patterns**: Return-to-office trends and corporate lunch expenditure patterns post-pandemic.\n\n### Step-by-Step Instructions\n1. **Identify 5 Credible Secondary Sources**:\n   - Review public government statistics (e.g. Bureau of Labor Statistics consumer expenditure data, Statistics Canada, USDA ERS), credible business reports, and academic food studies.\n2. **Construct the Source Register**:\n   - Table columns: `Source ID`, `Author / Publishing Entity`, `Publication Title`, `Date Published`, `Source Type (Gov/Industry/Academic)`, `URL / Access Link`, `Key Finding / Data Metric Extracted`, `Credibility Rating (High/Medium)`.\n3. **Separate Empirical Facts from Author Assumptions**:\n   - For each finding, distinguish verified statistical data from speculative market opinions.\n4. **Draft the Secondary Research Synthesis Report (3–4 pages)**:\n   - Executive summary of the ready-to-eat landscape.\n   - Quantitative market growth drivers.\n   - Key opportunities and risk factors facing FreshBite Foods.\n\n### Deliverables\n- Formal Secondary Research Synthesis Report (`PDF` or `DOCX`)\n- Structured Source Register (`.xlsx` or embedded table)\n\n### Acceptance Criteria\n- Minimum 5 credible public sources documented with full citation details and URLs\n- Clear distinction between empirical facts and speculative editorial opinions\n- Synthesizes actionable market benchmarks directly relevant to FreshBite Foods",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Secondary_Market_Research_Report.pdf',
                    'Secondary_Research_Source_Register.xlsx',
                ],
                'rubric' => [
                    ['criterion' => 'Source Credibility & Research Breadth', 'title' => 'Source Credibility & Research Breadth', 'points' => 30, 'maxScore' => 30, 'description' => 'Gathers authoritative data from government, academic, or respected industry research bodies.'],
                    ['criterion' => 'Synthesis & Industry Insights', 'title' => 'Synthesis & Industry Insights', 'points' => 25, 'maxScore' => 25, 'description' => 'Distills macro growth metrics and consumer trends into clear takeaways for FreshBite.'],
                    ['criterion' => 'Source Register Rigor & Citations', 'title' => 'Source Register Rigor & Citations', 'points' => 20, 'maxScore' => 20, 'description' => 'Complete documentation of publishing entities, publication dates, metrics, and live URLs.'],
                    ['criterion' => 'Fact vs Assumption Discrimination', 'title' => 'Fact vs Assumption Discrimination', 'points' => 15, 'maxScore' => 15, 'description' => 'Explicitly differentiates verifiable empirical figures from industry marketing claims.'],
                    ['criterion' => 'Report Organization & Polish', 'title' => 'Report Organization & Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Polished executive writing style with professional headings, charts, and clean citations.'],
                ],
            ],
            [
                'id' => 'task_br_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'BR-08: Collect and Organize Market Data',
                'short_description' => 'Ingest a supplied 50-respondent customer survey dataset for FreshBite Foods into Excel, structure tabular variables, and build preliminary pivot summaries.',
                'background_context' => "Fieldwork for the FreshBite Foods consumer survey has concluded, yielding a raw dataset of 50 urban working professionals. Marcus Vance has provided this educational dataset and tasked you with ingesting it into a standardized Excel workbook. You must inspect variable types, apply sorting and filtering controls, build initial frequency distributions, and draft a Dataset Architecture Documentation memo.",
                'instructions' => "### Objective\nOrganize and validate a 50-record customer research dataset in Excel, define codebook variable dictionaries, construct preliminary pivot table summaries, and document dataset structure.\n\n### 50-Respondent Educational Dataset Parameters\n- **Sample ID Range**: RESP-1001 through RESP-1050\n- **Variables Recorded**:\n  1. `Respondent_ID`: Unique alphanumeric string (RESP-1001 to RESP-1050)\n  2. `Age`: Integer (21 to 54 years old)\n  3. `Gender`: Categorical (Female, Male, Non-Binary)\n  4. `Occupation_Sector`: Categorical (Tech, Finance, Legal, Healthcare, Creative, Other)\n  5. `Work_Model`: Categorical (In-Office 5 days, Hybrid 3-4 days, Hybrid 1-2 days, Fully Remote)\n  6. `Weekly_Lunch_Purchases`: Integer (1 to 5 meals per week purchased outside the home)\n  7. `Avg_Lunch_Spend`: Currency (\$9.50 to \$18.50)\n  8. `Dietary_Preference`: Categorical (Standard/Omnivore, High-Protein/Keto, Plant-Based/Vegan, Gluten-Free)\n  9. `Eco_Packaging_Importance`: Likert 1–5 scale (1=Not Important to 5=Critical)\n  10. `Office_Smart_Chiller_Interest`: Likert 1–5 scale (1=No Interest to 5=Extremely Interested)\n  11. `Max_Willingness_To_Pay`: Currency (\$11.00 to \$17.00)\n\n### Step-by-Step Instructions\n1. **Build the Master Data Worksheet**:\n   - Populate the 50 customer survey records with proper column headers and appropriate data formatting (Currency, Integer, Text).\n   - Freeze header rows and apply auto-filtering.\n2. **Construct a Variable Codebook Tab**:\n   - Columns: `Variable Name`, `Data Type (Numeric/Categorical/Ordinal)`, `Measurement Scale`, `Valid Range / Allowed Values`, `Description`.\n3. **Build 3 Preliminary Pivot Table Summaries**:\n   - Summary 1: Average lunch spend and max willingness to pay broken down by `Occupation_Sector`.\n   - Summary 2: Distribution of `Dietary_Preference` across `Age` cohorts (21-30, 31-40, 41-55).\n   - Summary 3: `Office_Smart_Chiller_Interest` grouped by `Work_Model`.\n4. **Write Dataset Architecture Memorandum**:\n   - Summarize sample composition and identify initial high-level observations.\n\n### Deliverables\n- Organized Customer Research Dataset Workbook (`.xlsx`)\n- Dataset Architecture & Preliminary Findings Memorandum (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Master dataset contains all 50 complete records with proper cell formatting\n- Codebook tab defines all 11 variables with clear data types and descriptions\n- All 3 pivot tables calculate accurate summary aggregates with dynamic ranges\n- Executive memorandum clearly explains dataset composition and structure",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_50_Respondent_Organized_Dataset.xlsx',
                    'Dataset_Architecture_and_Preliminary_Summary.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Dataset Organization & Formatting', 'title' => 'Dataset Organization & Formatting', 'points' => 30, 'maxScore' => 30, 'description' => 'Flawless tabular layout with proper column naming, frozen headers, and correct cell formatting.'],
                    ['criterion' => 'Codebook & Variable Documentation', 'title' => 'Codebook & Variable Documentation', 'points' => 25, 'maxScore' => 25, 'description' => 'Complete variable dictionary explaining data types, measurement scales, and valid values.'],
                    ['criterion' => 'Pivot Table Construction & Accuracy', 'title' => 'Pivot Table Construction & Accuracy', 'points' => 20, 'maxScore' => 20, 'description' => 'Accurately calculates averages, counts, and crosstabs across occupation, diet, and work model.'],
                    ['criterion' => 'Initial Analytical Observations', 'title' => 'Initial Analytical Observations', 'points' => 15, 'maxScore' => 15, 'description' => 'Extracts meaningful preliminary patterns regarding office worker spending and diet trends.'],
                    ['criterion' => 'Spreadsheet Usability & Polish', 'title' => 'Spreadsheet Usability & Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean typography, proper table styling, and professional corporate workbook design.'],
                ],
            ],
            [
                'id' => 'task_br_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'BR-09: Evaluate Research Sources and Data Reliability',
                'short_description' => 'Apply the CRAAP test to evaluate the credibility, reliability, and bias of 6 market research sources and establish data suitability standards for FreshBite.',
                'background_context' => "Making commercial investments based on unverified blog posts or biased trade associations can sink a startup. Marcus Vance requires every research analyst to conduct formal source verification using the CRAAP Test framework (Currency, Relevance, Authority, Accuracy, Purpose). You will evaluate 6 potential information sources, identify corporate and methodological biases, and formulate an enterprise Data Reliability Protocol.",
                'instructions' => "### Objective\nAudit 6 diverse research sources using the CRAAP evaluation framework, score source trustworthiness, detect commercial bias, and draft an authoritative research reliability report.\n\n### 6 Research Sources to Evaluate\n1. **Source 1: National Bureau of Labor Statistics** (Annual Consumer Expenditure Survey on food away from home).\n2. **Source 2: Plant-Based Food Producers Trade Association** (Whitepaper claiming 80% of urban consumers plan to switch entirely to plant-based diets within 2 years; funded by vegan snack brands).\n3. **Source 3: Global Investment Bank Equity Research Report** (Comprehensive analyst briefing on fast-casual dining, unit economics, and consumer foot-traffic trends).\n4. **Source 4: Lifestyle Food Influencer Blog Post** (Review comparing ready-to-eat bowls; sponsored affiliate links included).\n5. **Source 5: Peer-Reviewed Journal of Food Science & Nutrition** (Empirical clinical study on shelf-life preservation of organic vegetables under modified atmosphere packaging).\n6. **Source 6: Anonymous Online Forum Discussion** (Reddit thread discussing favorite downtown office lunch spots).\n\n### Step-by-Step Instructions\n1. **Construct the CRAAP Evaluation Matrix**:\n   - Score each source (1–5 scale) across all 5 dimensions: Currency, Relevance, Authority, Accuracy, and Purpose.\n   - Calculate a composite Trustworthiness Score (out of 25 points).\n2. **Analyze Bias & Methodological Limitations**:\n   - Detail the commercial motivation behind Source 2 and Source 4.\n   - Explain why Source 6, despite high authenticity, lacks statistical generalizability.\n3. **Classify Suitability for Decision-Making**:\n   - Categorize each source into: `Tier 1: Definitive (Approved for Board Investment Decisions)`, `Tier 2: Supplemental (Context Only)`, or `Tier 3: Unreliable (Excluded from Decision Models)`.\n4. **Draft the Research Reliability & Governance Report (2–3 pages)**:\n   - Formulate recommendations for FreshBite on how to maintain data integrity when evaluating competitive claims.\n\n### Deliverables\n- CRAAP Source Evaluation Matrix Workbook (`.xlsx`)\n- Research Reliability & Data Governance Report (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Thorough evaluation of all 6 sources across all 5 CRAAP dimensions with detailed scoring rationale\n- Explicit identification of commercial, financial, and sampling biases\n- Clear 3-tier classification protocol governing how sources may be used in executive decision-making",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_CRAAP_Source_Evaluation_Matrix.xlsx',
                    'Research_Reliability_and_Governance_Report.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'CRAAP Framework Evaluation Rigor', 'title' => 'CRAAP Framework Evaluation Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Systematic, critical evaluation of currency, relevance, authority, accuracy, and purpose for all 6 sources.'],
                    ['criterion' => 'Bias Detection & Critical Reasoning', 'title' => 'Bias Detection & Critical Reasoning', 'points' => 25, 'maxScore' => 25, 'description' => 'Perceptively identifies sponsored affiliate conflicts, advocacy bias, and lack of peer review.'],
                    ['criterion' => 'Source Tiering & Decision Suitability', 'title' => 'Source Tiering & Decision Suitability', 'points' => 20, 'maxScore' => 20, 'description' => 'Logically groups sources into Tier 1 (Definitive), Tier 2 (Supplemental), and Tier 3 (Unreliable).'],
                    ['criterion' => 'Governance Recommendations for Leadership', 'title' => 'Governance Recommendations for Leadership', 'points' => 15, 'maxScore' => 15, 'description' => 'Actionable guidelines to ensure client management relies only on vetted evidence.'],
                    ['criterion' => 'Report Structure & Presentation Quality', 'title' => 'Report Structure & Presentation Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Professional evaluation layout, clear scoring tables, and executive consulting tone.'],
                ],
            ],

            // =========================================================================
            // WEEK 4 — Customer and Competitor Analysis
            // =========================================================================
            [
                'id' => 'task_br_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'BR-10: Create a Customer Persona',
                'short_description' => 'Synthesize primary and secondary findings into an empathetic, evidence-based Customer Persona for FreshBites primary target customer.',
                'background_context' => "Raw statistics alone do not inspire product designers or brand marketers. To bring our quantitative data to life, Marcus Vance has instructed you to construct a comprehensive Customer Persona representing FreshBite Foods' core target consumer. Grounded in our 50-respondent dataset and demographic research, you will build the profile of 'Corporate Professional Maya', outlining her daily routine, nutritional motivations, purchasing friction, and how FreshBite solves her workday lunch dilemma.",
                'instructions' => "### Objective\nSynthesize quantitative survey findings into an evidence-based Customer Persona profile, map a day-in-the-life journey, and document product-solution alignment.\n\n### Persona Core Specifications: 'Corporate Professional Maya'\n- **Demographics**: 31 years old, Senior Financial Analyst at a downtown fintech firm, earns \$88,000/year, works hybrid (3 days downtown office, 2 days home).\n- **Psychographics**: Highly career-oriented, values physical wellness and gym workouts, passionate about environmental sustainability, active reader of nutrition labels.\n- **Daily Routine & Friction**: Wakes at 6:30 AM, gym or commute by 7:45 AM, back-to-back client meetings until 1:00 PM. Needs lunch in under 15 minutes. Dislikes spending \$18+ on oily takeout; hates meal prep on Sunday evenings.\n- **Budget & Willingness to Pay**: Averages \$13–\$15 per workday lunch; buys lunch outside 3–4 times weekly.\n- **Technology Habits**: Heavy mobile app user, uses contactless tap, relies on Slack and Google Calendar.\n\n### Step-by-Step Instructions\n1. **Build the Customer Persona Profile**:\n   - Structure sections: Demographic Snapshot, Career & Lifestyle, Core Goals, Primary Frustrations / Pain Points, Food Purchasing Triggers, Technology & Channel Preferences, and a Defining Persona Quote.\n2. **Construct Day-in-the-Life Workday Journey Map**:\n   - Map Maya's journey across 5 stages: (1) 8:00 AM Morning Rush, (2) 12:30 PM Lunch Decision, (3) 12:45 PM Food Acquisition, (4) 1:00 PM Eating Experience, (5) 1:30 PM Afternoon Energy Level.\n   - Contrast her current state (eating soggy salad or greasy delivery) against her ideal state with FreshBite Foods.\n3. **Formulate Product-Persona Fit Matrix**:\n   - Map each of Maya's 4 primary pain points to a specific FreshBite feature.\n\n### Deliverables\n- Comprehensive Customer Persona Profile Document (`PDF` or `DOCX`)\n- Day-in-the-Life Workday Journey Map (`PDF` or visual diagram)\n\n### Acceptance Criteria\n- Persona attributes are directly grounded in our empirical survey data\n- Day-in-the-life journey highlights clear emotional and operational friction points\n- Explicitly maps customer pain points to FreshBite product features and benefits",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Customer_Persona_Profile_Maya.pdf',
                    'FreshBite_Customer_Journey_Map.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Empirical Grounding & Data Alignment', 'title' => 'Empirical Grounding & Data Alignment', 'points' => 30, 'maxScore' => 30, 'description' => 'Persona characteristics tie directly to survey demographics, spend patterns, and diet trends.'],
                    ['criterion' => 'Psychographic Depth & Realism', 'title' => 'Psychographic Depth & Realism', 'points' => 25, 'maxScore' => 25, 'description' => 'Rich, nuanced portrayal of professional motivations, nutritional values, and time pressures.'],
                    ['criterion' => 'Workday Journey Mapping', 'title' => 'Workday Journey Mapping', 'points' => 20, 'maxScore' => 20, 'description' => 'Contrasts current lunch frustration with ideal FreshBite experience across daily timeline.'],
                    ['criterion' => 'Pain Point to Solution Alignment', 'title' => 'Pain Point to Solution Alignment', 'points' => 15, 'maxScore' => 15, 'description' => 'Clearly maps specific product attributes to the personas functional and emotional pain points.'],
                    ['criterion' => 'Visual Polish & Design Quality', 'title' => 'Visual Polish & Design Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Attractive persona card layout with clear typography, callout boxes, and executive formatting.'],
                ],
            ],
            [
                'id' => 'task_br_11',
                'internship_id' => $internshipId,
                'task_number' => 11,
                'title' => 'BR-11: Conduct Competitor Analysis',
                'short_description' => 'Benchmark FreshBite Foods against 3 primary competitors across product lines, pricing, distribution, and marketing, and construct a Perceptual Positioning Map.',
                'background_context' => "FreshBite Foods does not operate in a vacuum. Urban professionals already spend money on alternatives. Marcus Vance has instructed you to perform an in-depth Competitor Benchmarking study evaluating 3 primary competitive alternatives: QuickGreen Bowls, DailyFresh Meals, and GrabHealthy To-Go. You will construct a multi-dimensional Competitor Comparison Matrix, plot a Perceptual Positioning Map, and identify FreshBite's competitive opening.",
                'instructions' => "### Objective\nBenchmark 3 key competitors against FreshBite Foods across product, price, place, and promotion, map market positioning, and author a competitive strategy briefing.\n\n### 3 Key Competitor Profiles\n1. **Competitor 1: QuickGreen Bowls** (Direct Competitor — Fast-Casual Salad Chain)\n   - Concept: Walk-in counter salad and warm grain bowls made to order.\n   - Pricing: High (\$16.00 – \$19.50 per bowl).\n   - Strengths: Strong urban brand equity, high customization, perceived freshness.\n   - Weaknesses: Long lunch-hour wait times (15–20 minutes), premium pricing, single-use plastic packaging.\n2. **Competitor 2: DailyFresh Meals** (Indirect Competitor — Subscription Meal Prep)\n   - Concept: Direct-to-home weekly subscription box of refrigerated meal prep.\n   - Pricing: Moderate (\$13.00 – \$15.00 per meal).\n   - Strengths: Automatic home delivery, macro-nutrition tracking, predictable cost.\n   - Weaknesses: Rigid subscription lock-in, requires advance planning, significant shipping packaging waste.\n3. **Competitor 3: GrabHealthy To-Go** (Substitute Competitor — Grocery Grab-and-Go Kiosk)\n   - Concept: Supermarket and convenience store refrigerated sandwiches and wraps.\n   - Pricing: Budget (\$8.50 – \$11.00 per item).\n   - Strengths: Ubiquitous retail locations, low price, instant grab-and-go.\n   - Weaknesses: Highly processed preservatives, poor taste and texture, low nutritional value.\n\n### Step-by-Step Instructions\n1. **Build the Competitor Comparison Matrix**:\n   - Columns: `Attribute`, `FreshBite Foods`, `QuickGreen Bowls`, `DailyFresh Meals`, `GrabHealthy To-Go`.\n   - Rows: Core Product Offering, Average Price Point, Meal Preparation Time for Customer, Ingredient Quality & Shelf-Life, Packaging Sustainability, Distribution Channels, Target Market.\n2. **Plot the Perceptual Positioning Map**:\n   - Axis X: Convenience / Speed of Access (Low to High).\n   - Axis Y: Nutritional Quality / Health Integrity (Low to High).\n   - Plot all 4 brands and identify the vacant 'High Nutrition + Instant Convenience' quadrant occupied by FreshBite.\n3. **Identify Competitor Vulnerabilities & FreshBite Competitive Advantage**:\n   - Highlight how FreshBite undercuts QuickGreen's price while matching its nutrition, and eliminates DailyFresh's subscription rigidity.\n\n### Deliverables\n- Multi-Dimensional Competitor Comparison Matrix (`.xlsx`)\n- Perceptual Positioning Map & Competitive Intelligence Briefing (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Thorough evaluation of all 3 competitors across pricing, product quality, channels, and sustainability\n- Clearly structured 2-axis Perceptual Positioning Map identifying market differentiation\n- Actionable strategic analysis explaining how FreshBite captures market share from existing players",
                'estimated_hours' => '5-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Competitor_Benchmarking_Matrix.xlsx',
                    'Competitor_Analysis_and_Positioning_Briefing.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Competitor Profiling & Analysis Depth', 'title' => 'Competitor Profiling & Analysis Depth', 'points' => 30, 'maxScore' => 30, 'description' => 'Detailed, objective analysis of direct, indirect, and substitute competitors across all 4Ps.'],
                    ['criterion' => 'Perceptual Positioning Map Execution', 'title' => 'Perceptual Positioning Map Execution', 'points' => 25, 'maxScore' => 25, 'description' => 'Logically selects meaningful axes and positions brands accurately to highlight the market white space.'],
                    ['criterion' => 'Competitive Vulnerability Identification', 'title' => 'Competitive Vulnerability Identification', 'points' => 20, 'maxScore' => 20, 'description' => 'Pinpoints concrete competitor weaknesses (pricing, wait times, preservatives, subscription lock-in).'],
                    ['criterion' => 'Strategic Differentiation Rationale', 'title' => 'Strategic Differentiation Rationale', 'points' => 15, 'maxScore' => 15, 'description' => 'Articulates sustainable competitive advantages for FreshBite in convenience and nutritional integrity.'],
                    ['criterion' => 'Visual Layout & Charting Polish', 'title' => 'Visual Layout & Charting Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Professional matrix table formatting, clean 2D quadrant chart, and executive document styling.'],
                ],
            ],
            [
                'id' => 'task_br_12',
                'internship_id' => $internshipId,
                'task_number' => 12,
                'title' => 'BR-12: Prepare a SWOT Analysis',
                'short_description' => 'Construct a comprehensive 4-quadrant SWOT matrix for FreshBite Foods, perform cross-impact TOWS analysis, and develop actionable strategic responses.',
                'background_context' => "A SWOT analysis is only valuable if it leads to actionable strategy. Simply listing bullet points without strategic synthesis is a common beginner mistake. Marcus Vance has tasked you with developing an executive-level SWOT Matrix for FreshBite Foods that synthesizes all research conducted to date. Furthermore, you will execute a cross-impact TOWS Analysis matching internal Strengths/Weaknesses with external Opportunities/Threats to formulate concrete growth initiatives.",
                'instructions' => "### Objective\nSynthesize customer, competitor, and market findings into a rigorous SWOT Matrix for FreshBite Foods, perform a TOWS cross-matrix analysis, and recommend 4 strategic initiatives.\n\n### FreshBite Strategic Factors to Evaluate\n- **Internal Strengths**: Proprietary chef-crafted recipes, 7-day shelf-life technology, 100% compostable packaging, lower retail price than fast-casual salad chains (\$13 vs \$18), automated smart chiller retail hardware.\n- **Internal Weaknesses**: Zero existing brand awareness, unproven operational supply chain, limited initial marketing budget (\$250k), dependency on third-party commissary kitchen, single geographic market.\n- **External Opportunities**: Growing consumer focus on clean eating, corporate employers seeking wellness perks for office workers, corporate return-to-office mandates increasing downtown foot traffic, vacant lunch white-space between fast-food and expensive restaurants.\n- **External Threats**: Fast-casual incumbents launching their own grab-and-go kiosks, grocery stores improving organic offerings, food ingredient inflation reducing gross margins, potential technical malfunction of smart chiller hardware.\n\n### Step-by-Step Instructions\n1. **Build the 4-Quadrant SWOT Matrix**:\n   - Detail at least 4 specific, evidence-backed factors in each of the 4 quadrants (Strengths, Weaknesses, Opportunities, Threats).\n2. **Execute Cross-Impact TOWS Strategic Formulation**:\n   - **SO Strategies (Maxi-Maxi)**: Use Strengths to seize Opportunities (e.g., pitch smart chillers directly to corporate HR directors as an employee wellness perk).\n   - **WO Strategies (Mini-Maxi)**: Overcome Weaknesses by exploiting Opportunities (e.g., partner with corporate office building managers to gain subsidized chiller placement and overcome low brand recognition).\n   - **ST Strategies (Maxi-Mini)**: Use Strengths to neutralize Threats (e.g., leverage compostable packaging and clean ingredients to differentiate from grocery store preservative-heavy substitutes).\n   - **WT Strategies (Mini-Mini)**: Minimize Weaknesses and avoid Threats (e.g., launch with lean batch production to limit food waste risk during initial brand ramp).\n3. **Author the Strategic SWOT & TOWS Executive Briefing (3 pages)**:\n   - Present the matrix and explain the prioritized strategic roadmap.\n\n### Deliverables\n- Comprehensive SWOT & TOWS Analysis Workbook / Matrix (`.xlsx` or embedded `PDF`)\n- Strategic Initiatives Executive Briefing Document (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Matrix contains minimum 4 detailed, evidence-supported factors per quadrant\n- TOWS analysis formulates specific, actionable strategies across all 4 cross-impact combinations\n- Directly links internal capabilities to empirical market research findings",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_SWOT_and_TOWS_Analysis_Matrix.xlsx',
                    'FreshBite_Strategic_SWOT_Executive_Briefing.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'SWOT Factor Depth & Evidence Alignment', 'title' => 'SWOT Factor Depth & Evidence Alignment', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehensive identification of internal capabilities and external forces grounded in prior research.'],
                    ['criterion' => 'TOWS Cross-Impact Strategic Synthesis', 'title' => 'TOWS Cross-Impact Strategic Synthesis', 'points' => 25, 'maxScore' => 25, 'description' => 'Masterfully combines Strengths/Weaknesses with Opportunities/Threats into SO, WO, ST, WT tactics.'],
                    ['criterion' => 'Strategic Feasibility & Prioritization', 'title' => 'Strategic Feasibility & Prioritization', 'points' => 20, 'maxScore' => 20, 'description' => 'Recommendations are practical, actionable, and aligned with FreshBites initial $250k capital base.'],
                    ['criterion' => 'Risk Mitigation & Downside Protection', 'title' => 'Risk Mitigation & Downside Protection', 'points' => 15, 'maxScore' => 15, 'description' => 'Provides realistic safeguards against food spoilage, hardware downtime, and incumbent reactions.'],
                    ['criterion' => 'Visual Matrix Layout & Professional Polish', 'title' => 'Visual Matrix Layout & Professional Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean 4-quadrant visual layout, structured tables, and executive presentation formatting.'],
                ],
            ],

            // =========================================================================
            // WEEK 5 — Market Sizing and Industry Analysis
            // =========================================================================
            [
                'id' => 'task_br_13',
                'internship_id' => $internshipId,
                'task_number' => 13,
                'title' => 'BR-13: Analyze Market Trends',
                'short_description' => 'Investigate 4 mega-trends transforming the commercial food industry, evaluate consumer adoption dynamics, and model business impacts for FreshBite.',
                'background_context' => "Consumer food preferences are undergoing seismic shifts driven by health consciousness, sustainability, and hybrid work routines. Marcus Vance has instructed you to perform an in-depth Market Trends Analysis for FreshBite Foods. You will evaluate 4 major industry trends (Clean-Label & Functional Nutrition, Plant-Forward Diets, Eco-Packaging Regulations, and Contactless Smart Retail), assess their velocity and longevity, and model their strategic impact on FreshBite's product roadmap.",
                'instructions' => "### Objective\nAnalyze 4 consumer and commercial food industry trends, evaluate trend velocity vs fad risk, model strategic business implications, and build an Industry Trends Dashboard.\n\n### 4 Industry Trends to Evaluate\n1. **Trend 1: Clean-Label & Functional Nutrition**: Consumers demand recognizable pantry ingredients, high protein (>25g/meal), healthy fats, and zero synthetic preservatives.\n2. **Trend 2: Sustainable & Zero-Waste Packaging**: Municipal single-use plastic bans and consumer carbon awareness driving demand for certified compostable biopolymer containers.\n3. **Trend 3: Hybrid Workplace Food Dynamics**: Tuesday-through-Thursday peak downtown office attendance creating concentrated lunch demand and requiring flexible batch restocking.\n4. **Trend 4: Automated Unattended Retail (Smart Coolers)**: Growth of RFID and computer-vision grab-and-go kiosks reducing retail labor costs and eliminating lunch checkout lines.\n\n### Step-by-Step Instructions\n1. **Build the Trend Evaluation Matrix**:\n   - Columns: `Trend Name`, `Trend Driver (Technological/Demographic/Regulatory/Social)`, `Velocity (Accelerating/Plateauing)`, `Horizon (Fad <2 yrs / Megatrend 5-10 yrs)`, `Consumer Adoption Evidence`, `Impact on FreshBite (Positive/Negative)`.\n2. **Assess Macro Regulatory & Economic Factors (PESTEL Snippet)**:\n   - Review municipal single-use plastic legislation and commercial kitchen food safety standards.\n3. **Draft the Market Trends Synthesis Report (3–4 pages)**:\n   - Detail how FreshBite can capitalize on each trend while avoiding expensive technological overreach.\n\n### Deliverables\n- Industry Trends Evaluation Matrix (`.xlsx`)\n- Consumer & Market Trends Strategic Impact Report (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- In-depth evaluation of all 4 industry trends supported by documented market observations\n- Clear discrimination between short-term novelty fads and enduring commercial megatrends\n- Actionable product development and channel recommendations tailored for FreshBite Foods",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Industry_Trends_Matrix.xlsx',
                    'Market_Trends_Strategic_Impact_Report.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Trend Identification & Market Evidence', 'title' => 'Trend Identification & Market Evidence', 'points' => 30, 'maxScore' => 30, 'description' => 'Thorough analysis of nutrition, sustainability, workplace, and automated retail trends with empirical evidence.'],
                    ['criterion' => 'Fad vs Megatrend Discrimination', 'title' => 'Fad vs Megatrend Discrimination', 'points' => 25, 'maxScore' => 25, 'description' => 'Perceptively evaluates underlying structural drivers ensuring longevity over ephemeral novelty.'],
                    ['criterion' => 'Strategic Business Model Impact', 'title' => 'Strategic Business Model Impact', 'points' => 20, 'maxScore' => 20, 'description' => 'Translates broad macro trends into concrete menu, packaging, and kiosk operational requirements.'],
                    ['criterion' => 'Regulatory & Macro Environmental Awareness', 'title' => 'Regulatory & Macro Environmental Awareness', 'points' => 15, 'maxScore' => 15, 'description' => 'Considers municipal environmental bylaws and food handling regulations.'],
                    ['criterion' => 'Document & Matrix Quality', 'title' => 'Document & Matrix Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean layout, transparent categorization, and professional report polish.'],
                ],
            ],
            [
                'id' => 'task_br_14',
                'internship_id' => $internshipId,
                'task_number' => 14,
                'title' => 'BR-14: Estimate Market Size Using TAM, SAM and SOM',
                'short_description' => 'Calculate Total Addressable Market (TAM), Serviceable Addressable Market (SAM), and Serviceable Obtainable Market (SOM) for FreshBite Foods using supplied educational parameters.',
                'background_context' => "Investors and commercial lenders will not fund a business without a rigorous, transparent market size estimate. Overestimating the market makes a startup look naive; underestimating makes it unviable. Marcus Vance has instructed you to construct a comprehensive Market Sizing Model for FreshBite Foods using both top-down demographic and bottom-up unit-demand methodologies. Using supplied educational parameters, you will calculate TAM, SAM, and SOM, document all assumptions, and perform sensitivity analysis.",
                'instructions' => "### Objective\nConstruct a dynamic Market Sizing Excel model calculating TAM, SAM, and SOM for FreshBite Foods, perform sensitivity scenario testing, and write an assumption transparency memo.\n\n### Market Sizing Educational Dataset & Assumptions\n- **Geographic Universe**: Metropolitan Downtown Urban Hub\n- **Total Metropolitan Population**: 2,800,000 residents\n- **Target Working-Age Population (Ages 22–50)**: 1,120,000 individuals (40% of population)\n- **Downtown Office Workers Universe**: 420,000 corporate desk-workers\n- **Average Lunches Purchased per Year**: 150 workday lunches/year\n- **Average Ready-to-Eat Lunch Spend**: \$13.50 per meal\n- **TAM (Total Addressable Market — National Healthy RTE Market)**:\n  - National ready-to-eat healthy convenience food market spend: \$4.20 Billion annually.\n- **SAM (Serviceable Addressable Market — Metropolitan Office Lunch Market)**:\n  - `420,000 downtown workers * 50% target demographic fit * 120 lunches/year * $13.50 = $340.2 Million annually`.\n- **SOM (Serviceable Obtainable Market — Year 1–2 Realistic Capture)**:\n  - Target: Capture 1.5% of the local SAM within 24 months via 25 smart office kiosks and delivery.\n  - Baseline SOM = \$5,103,000 annually (~378,000 meals/year = ~1,500 meals/workday across 25 locations = 60 meals/kiosk/day).\n\n### Step-by-Step Instructions\n1. **Build the Dynamic TAM/SAM/SOM Model**:\n   - Structure clear assumption inputs: Target Population, Working Days, Meals/Year, Unit Price, Market Share %.\n   - Calculate TAM, SAM, and SOM with dynamic spreadsheet formulas.\n2. **Model 3 SOM Scenarios (Sensitivity Analysis)**:\n   - Conservative Scenario (0.75% SAM capture = 750 meals/day = \$2.55M)\n   - Moderate / Base Scenario (1.50% SAM capture = 1,500 meals/day = \$5.10M)\n   - Aggressive Scenario (2.50% SAM capture = 2,500 meals/day = \$8.50M)\n3. **Assess Feasibility & Operational Realism**:\n   - Verify whether a central commissary kitchen can produce 1,500 meals daily.\n4. **Write Market Sizing Rationale Report (2–3 pages)**:\n   - Explain the calculation logic, data limitations, and investor presentation takeaways.\n\n### Deliverables\n- Dynamic TAM / SAM / SOM Market Sizing Model Workbook (`.xlsx`)\n- Market Sizing Methodology & Assumption Transparency Report (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Dynamic spreadsheet linking all calculations to explicit parameter cells (zero hardcoded formulas)\n- Mathematical accuracy across TAM, SAM, and all 3 SOM scenarios\n- Realistic operational cross-check tying daily meal volumes to kiosk capacity\n- Comprehensive explanation of methodology, assumptions, and forecasting risks",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_TAM_SAM_SOM_Market_Sizing_Model.xlsx',
                    'Market_Sizing_Methodology_and_Assumptions_Report.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Market Sizing Architecture & Mathematical Precision', 'title' => 'Market Sizing Architecture & Mathematical Precision', 'points' => 30, 'maxScore' => 30, 'description' => 'Flawless top-down and bottom-up model architecture with dynamic Excel formula linkages.'],
                    ['criterion' => 'Assumption Transparency & Justification', 'title' => 'Assumption Transparency & Justification', 'points' => 25, 'maxScore' => 25, 'description' => 'Every parameter (population, lunch frequency, price, penetration rate) clearly documented and justified.'],
                    ['criterion' => 'Sensitivity & Scenario Modeling', 'title' => 'Sensitivity & Scenario Modeling', 'points' => 20, 'maxScore' => 20, 'description' => 'Builds realistic Conservative, Base, and Aggressive SOM scenarios with clear variance outputs.'],
                    ['criterion' => 'Operational Reality Cross-Check', 'title' => 'Operational Reality Cross-Check', 'points' => 15, 'maxScore' => 15, 'description' => 'Grounds financial revenue totals into physical unit throughput (meals/kiosk/day and kitchen capacity).'],
                    ['criterion' => 'Spreadsheet Usability & Executive Polish', 'title' => 'Spreadsheet Usability & Executive Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean layout, professional financial formatting, and executive summary tables.'],
                ],
            ],
            [
                'id' => 'task_br_15',
                'internship_id' => $internshipId,
                'task_number' => 15,
                'title' => 'BR-15: Identify Market Opportunities and Challenges',
                'short_description' => 'Synthesize market trends, competitive intelligence, and customer demand into a prioritized Opportunity and Challenge Matrix, and outline market-entry barriers.',
                'background_context' => "Before finalizing our go-to-market strategy, FreshBite leadership needs a clear-eyed assessment of commercial opportunities vs market-entry barriers. Promising opportunities can be derailed by hidden obstacles such as high commercial lease deposits, cold-chain logistics failures, or landlord exclusivity contracts with existing food service providers. Marcus Vance has asked you to construct a Prioritized Opportunity and Challenge Matrix and author an executive market entry risk assessment.",
                'instructions' => "### Objective\nSynthesize cumulative findings into a prioritized Opportunity and Challenge Matrix for FreshBite Foods, evaluate market-entry barriers, and propose risk mitigation strategies.\n\n### Strategic Factors to Evaluate\n- **Commercial Opportunities**:\n  1. Office Building Chiller Placement: Exclusive smart kiosk placement in corporate lobbies lacking cafeterias.\n  2. Corporate Lunch Subsidies: Partnering with employers who provide \$10 daily meal credits to workers.\n  3. Late-Afternoon Snacking & Dinner Take-Home: Capturing dinner sales from workers taking meals home at 5 PM.\n  4. Health Club & Gym Co-Branding: Supplying fresh meals to premium fitness centers.\n- **Market-Entry Barriers & Challenges**:\n  1. Landlord Exclusivity Agreements: Existing contracts favoring traditional vending or corporate cafeterias.\n  2. Cold-Chain Logistics Perishability: 7-day shelf-life requiring strict inventory forecasting to avoid write-offs.\n  3. Chiller Hardware Maintenance: IoT sensor failures, temperature fluctuations, and payment terminal errors.\n  4. Customer Switching Inertia: Habitual loyalty to nearby restaurants and established fast-casual chains.\n\n### Step-by-Step Instructions\n1. **Build Opportunity & Challenge Evaluation Matrix**:\n   - Score each Opportunity on: Market Potential (1-5), Ease of Execution (1-5), and Strategic Fit (1-5).\n   - Score each Challenge on: Threat Severity (1-5), Probability (1-5), and Impact on Cash Flow (1-5).\n2. **Prioritize Top 2 Opportunities & Top 2 Risks**:\n   - Isolate high-impact initiatives and propose concrete action steps.\n3. **Draft Market Entry Barrier & Risk Mitigation Report (3 pages)**:\n   - Provide actionable recommendations for navigating landlord negotiations and controlling food waste.",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Opportunity_and_Challenge_Matrix.xlsx',
                    'Market_Entry_Barriers_and_Risk_Mitigation_Report.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Opportunity & Challenge Identification', 'title' => 'Opportunity & Challenge Identification', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehensive identification of commercial openings and structural barriers grounded in earlier research.'],
                    ['criterion' => 'Quantitative Prioritization Scoring', 'title' => 'Quantitative Prioritization Scoring', 'points' => 25, 'maxScore' => 25, 'description' => 'Applies objective scoring criteria across impact, probability, and feasibility to rank priorities.'],
                    ['criterion' => 'Actionable Risk Mitigation Strategies', 'title' => 'Actionable Risk Mitigation Strategies', 'points' => 20, 'maxScore' => 20, 'description' => 'Proposes realistic, cost-effective solutions for cold-chain spoilage and landlord negotiations.'],
                    ['criterion' => 'Strategic Alignment with Business Model', 'title' => 'Strategic Alignment with Business Model', 'points' => 15, 'maxScore' => 15, 'description' => 'Ensures proposed opportunities leverage FreshBites automated kiosk and clean-label advantages.'],
                    ['criterion' => 'Report Polish & Presentation Standards', 'title' => 'Report Polish & Presentation Standards', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean layout, transparent matrix formulas, and professional consulting presentation.'],
                ],
            ],

            // =========================================================================
            // WEEK 6 — Data Analysis and Business Insights
            // =========================================================================
            [
                'id' => 'task_br_16',
                'internship_id' => $internshipId,
                'task_number' => 16,
                'title' => 'BR-16: Clean and Organize Research Data',
                'short_description' => 'Perform professional data hygiene on a supplied 60-respondent messy survey dataset, resolve missing values, standardize categories, and document a Data Cleaning Log.',
                'background_context' => "Real-world research data is messy. Fieldwork often captures missing responses, duplicate submissions, inconsistent categorical text (e.g., 'Vegan', 'vegan', 'plant based', 'VG'), and out-of-range numerical typos. Feeding uncleaned data into analysis models leads to invalid business conclusions. Marcus Vance has supplied a 60-row messy survey dataset and instructed you to perform professional data cleaning, create an audit-trail Data Cleaning Log, and produce a pristine analysis-ready dataset.",
                'instructions' => "### Objective\nExecute professional data hygiene on a 60-record customer survey dataset in Excel, resolve 5 specific categories of data anomalies, document a Data Cleaning Log, and deliver the cleaned dataset.\n\n### 60-Row Messy Dataset Anomalies to Resolve\n1. **Duplicate Records**: Identify and remove 2 duplicate respondent submissions based on matching IP addresses and identical responses.\n2. **Missing / Null Values**: Resolve 3 records with missing values in `Avg_Lunch_Spend` and `Willingness_To_Pay` using documented imputation rules (e.g., sector median replacement) or listwise deletion where justified.\n3. **Categorical Text Standardization**: Standardize inconsistent text entries in `Dietary_Preference` (e.g. reconcile 'Vegan', 'vegan', 'Plant-based', 'VG' into a unified category 'Plant-Based').\n4. **Out-of-Range Typos / Outliers**: Detect and correct an obvious data entry typo where a respondent's age was entered as '240' instead of '24', and lunch spend was entered as '\$135.00' instead of '\$13.50'.\n5. **Standardized Variable Coding**: Convert Likert scale qualitative text ('Very Interested') to standardized numeric codes (1–5 scale).\n\n### Step-by-Step Instructions\n1. **Preserve Raw Data Tab**: Keep the original unedited dataset in a protected tab `Raw_Data`.\n2. **Clean Dataset Tab**: Perform all transformations in a new tab `Cleaned_Data`.\n3. **Maintain Data Cleaning Log Tab**:\n   - Columns: `Record ID`, `Variable Affected`, `Original Value`, `Cleaned / Imputed Value`, `Transformation Rule Applied`, `Justification / Reason`.\n4. **Verify Final Data Hygiene**:\n   - Confirm exactly 58 valid, clean records remain after removing duplicates.\n   - Ensure zero nulls, zero out-of-range outliers, and consistent categorical casing.\n\n### Deliverables\n- Multi-Tab Data Hygiene Excel Workbook (`.xlsx` containing Raw_Data, Cleaned_Data, and Data_Cleaning_Log)\n- Data Cleaning Audit & Methodological Integrity Report (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Raw dataset preserved untouched; all transformations execute cleanly in the Cleaned tab\n- All duplicates, typos, text inconsistencies, and missing values resolved accurately\n- Data Cleaning Log accounts for every single record modification with clear audit justification",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_60_Row_Data_Cleaning_Workbook.xlsx',
                    'Data_Cleaning_Audit_and_Integrity_Report.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Data Cleaning Completeness & Accuracy', 'title' => 'Data Cleaning Completeness & Accuracy', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurately resolves duplicates, out-of-range typos, text variations, and missing values without residual errors.'],
                    ['criterion' => 'Audit Trail & Cleaning Log Rigor', 'title' => 'Audit Trail & Cleaning Log Rigor', 'points' => 25, 'maxScore' => 25, 'description' => 'Every single transformation logged with record ID, original value, modified value, and explicit rationale.'],
                    ['criterion' => 'Methodological Imputation Logic', 'title' => 'Methodological Imputation Logic', 'points' => 20, 'maxScore' => 20, 'description' => 'Sound statistical justification for missing data handling (median imputation vs deletion).'],
                    ['criterion' => 'Categorical Standardization & Recoding', 'title' => 'Categorical Standardization & Recoding', 'points' => 15, 'maxScore' => 15, 'description' => 'Flawless standardization of text categories and Likert numeric scale conversion.'],
                    ['criterion' => 'Spreadsheet Architecture & Professionalism', 'title' => 'Spreadsheet Architecture & Professionalism', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean multi-tab structure (Raw vs Cleaned vs Log), frozen headers, and professional formatting.'],
                ],
            ],
            [
                'id' => 'task_br_17',
                'internship_id' => $internshipId,
                'task_number' => 17,
                'title' => 'BR-17: Analyze Customer and Market Data',
                'short_description' => 'Perform descriptive statistical analysis, cross-tabulations, and price sensitivity modeling in Excel, and extract core commercial insights for FreshBite.',
                'background_context' => "With clean data established, quantitative analysis transforms numbers into strategic insights. Marcus Vance has tasked you with executing statistical analysis on our validated 58-respondent customer dataset. You will calculate central tendencies, build cross-tabulations comparing dietary preferences across age brackets and work models, evaluate customer willingness to pay, and author an evidence-backed Analytical Insights Report.",
                'instructions' => "### Objective\nConduct descriptive statistical analysis, cross-tabulations, and correlation analysis in Excel, extract actionable consumer behavioral patterns, and draft an analytical findings report.\n\n### Analytical Computations to Execute\n1. **Descriptive Statistics Summary**:\n   - Calculate Mean, Median, Mode, Standard Deviation, Min, and Max for: `Age`, `Weekly_Lunch_Purchases`, `Avg_Lunch_Spend`, and `Max_Willingness_To_Pay`.\n2. **Cross-Tabulation Analyses (Pivot Tables)**:\n   - Cross-Tab 1: `Dietary_Preference` vs `Age_Group` (Identify which age cohort drives plant-based vs high-protein demand).\n   - Cross-Tab 2: `Work_Model` vs `Office_Smart_Chiller_Interest` (Determine if 3-4 day hybrid workers have higher kiosk interest than 5-day in-office workers).\n   - Cross-Tab 3: `Occupation_Sector` vs `Max_Willingness_To_Pay` (Compare price elasticity between tech/finance and creative/healthcare sectors).\n3. **Price Sensitivity Analysis**:\n   - Build a cumulative price demand curve modeling customer drop-off at \$11, \$12, \$13, \$14, \$15, and \$16.\n   - Determine the revenue-maximizing price point.\n4. **Author Customer Insights Report (3–4 pages)**:\n   - Present findings with clear business interpretations and menu recommendations.\n\n### Deliverables\n- Comprehensive Statistical Analysis Workbook (`.xlsx`)\n- Quantitative Customer Insights Report (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Descriptive statistics computed accurately using Excel formulas (AVERAGE, MEDIAN, STDEV.S)\n- All 3 cross-tabulations correctly executed with percentage distributions\n- Price sensitivity curve accurately identifies consumer drop-off thresholds and optimal price point\n- Executive report translates statistical outputs into actionable commercial insights",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Quantitative_Statistical_Analysis.xlsx',
                    'Customer_Data_Analytical_Insights_Report.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Statistical Computation Rigor', 'title' => 'Statistical Computation Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurately computes mean, median, standard deviation, and frequency distributions without errors.'],
                    ['criterion' => 'Cross-Tabulation & Segment Differentiation', 'title' => 'Cross-Tabulation & Segment Differentiation', 'points' => 25, 'maxScore' => 25, 'description' => 'Meaningful cross-tab analysis revealing behavioral differences across age, occupation, and work model.'],
                    ['criterion' => 'Price Sensitivity & Demand Modeling', 'title' => 'Price Sensitivity & Demand Modeling', 'points' => 20, 'maxScore' => 20, 'description' => 'Constructs clear price resistance curve and identifies the revenue-optimizing price sweet spot.'],
                    ['criterion' => 'Business Translation & Strategic Value', 'title' => 'Business Translation & Strategic Value', 'points' => 15, 'maxScore' => 15, 'description' => 'Translates abstract statistical metrics into practical product, pricing, and channel guidance.'],
                    ['criterion' => 'Spreadsheet Layout & Reporting Polish', 'title' => 'Spreadsheet Layout & Reporting Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Executive-grade presentation with clear summary callouts, formatted tables, and clean charts.'],
                ],
            ],
            [
                'id' => 'task_br_18',
                'internship_id' => $internshipId,
                'task_number' => 18,
                'title' => 'BR-18: Create a Market Research Dashboard',
                'short_description' => 'Build an interactive Excel Market Research KPI Dashboard featuring dynamic charts, slicers, and summary metrics visualizing FreshBite customer survey findings.',
                'background_context' => "Client executives rarely have time to sift through hundreds of spreadsheet rows. They rely on executive dashboards that summarize critical KPIs at a glance. Marcus Vance has asked you to construct a dynamic, visually polished Market Research Dashboard in Excel visualizing our FreshBite customer intelligence. The dashboard must feature interactive slicers, KPI summary cards, clear chart visualizations, and an executive briefing note.",
                'instructions' => "### Objective\nConstruct a dynamic, executive-ready Market Research KPI Dashboard in Excel visualizing customer preferences, willingness to pay, and channel demand for FreshBite Foods.\n\n### Dashboard Visual & Analytical Components\n1. **Executive KPI Summary Cards (Top Row)**:\n   - Total Survey Sample Size (N = 58)\n   - Average Weekly Lunch Purchase Frequency (e.g. 3.4 meals/week)\n   - Average Willingness to Pay (\$13.85)\n   - High-Interest Chiller Adoption Rate (% rating 4 or 5 on interest scale = 71%)\n2. **Visual Chart Components**:\n   - Chart 1 (Donut Chart): Dietary Preference Breakdown (High-Protein vs Plant-Based vs Standard vs Gluten-Free)\n   - Chart 2 (Horizontal Bar Chart): Top Workday Lunch Pain Points (Time Friction vs Price vs Lack of Healthy Options vs Taste)\n   - Chart 3 (Column Chart): Willingness to Pay Distribution by Occupation Sector\n   - Chart 4 (Line Chart): Price Elasticity Demand Curve\n3. **Interactive Slicer Controls**:\n   - Embed Excel Slicers for `Work_Model` (In-Office vs Hybrid) and `Age_Cohort` to allow dynamic interactive filtering of all charts.\n4. **Executive Dashboard User Guide (1–2 pages)**:\n   - Provide screenshots and explain how management should interpret the indicators.\n\n### Deliverables\n- Interactive Market Research Dashboard Workbook (`.xlsx`)\n- Executive Dashboard Screenshots & Interpretation Guide (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Dashboard fits cleanly on a single executive viewing screen without excessive scrolling\n- Interactive slicers dynamically update pivot charts and KPI cards without formula breakage\n- Professional color palette, clear chart titles, proper axis labels, and data labels\n- Accompanying documentation explains key metrics and decision-making takeaways",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Interactive_Market_Research_Dashboard.xlsx',
                    'Dashboard_User_Guide_and_Executive_Summary.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Dashboard Visual Design & Layout', 'title' => 'Dashboard Visual Design & Layout', 'points' => 30, 'maxScore' => 30, 'description' => 'Professional UI layout with clean visual hierarchy, coordinated color palette, and zero cluttered borders.'],
                    ['criterion' => 'Interactive Slicers & Dynamic Linking', 'title' => 'Interactive Slicers & Dynamic Linking', 'points' => 25, 'maxScore' => 25, 'description' => 'Slicers for work model and age dynamically filter all connected pivot tables and charts.'],
                    ['criterion' => 'Chart Selection & Visual Precision', 'title' => 'Chart Selection & Visual Precision', 'points' => 20, 'maxScore' => 20, 'description' => 'Appropriate chart types (donut, bar, line) with clear titles, formatted currency/percent axes, and data labels.'],
                    ['criterion' => 'KPI Synthesis & Strategic Utility', 'title' => 'KPI Synthesis & Strategic Utility', 'points' => 15, 'maxScore' => 15, 'description' => 'Top-row KPI metric cards synthesize the most critical commercial indicators for leadership.'],
                    ['criterion' => 'Documentation & Executive Usability', 'title' => 'Documentation & Executive Usability', 'points' => 10, 'maxScore' => 10, 'description' => 'Clear user guide explaining how management can navigate and interpret the visual model.'],
                ],
            ],

            // =========================================================================
            // WEEK 7 — Strategy and Business Recommendations
            // =========================================================================
            [
                'id' => 'task_br_19',
                'internship_id' => $internshipId,
                'task_number' => 19,
                'title' => 'BR-19: Develop a Market Positioning Strategy',
                'short_description' => 'Formulate FreshBite Foods formal Market Positioning Strategy, craft a compelling Positioning Statement, and map competitive differentiation.',
                'background_context' => "Positioning is not what you do to a product; it is what you do to the mind of the prospect. To stand out among established food players, FreshBite Foods must own a unique, defensible space in the consumer's mind. Marcus Vance has instructed you to develop FreshBite's Market Positioning Strategy, write a formal Positioning Statement using the classic Geoffrey Moore framework, define the Core Value Proposition, and articulate competitive differentiation points.",
                'instructions' => "### Objective\nDevelop a comprehensive Market Positioning Strategy for FreshBite Foods, craft a standard Positioning Statement, articulate 3 unique value propositions, and document competitive differentiation.\n\n### Classic Positioning Statement Framework\n`For [Target Customer], Who [Statement of Need or Opportunity], FreshBite Foods is a [Product Category] That [Statement of Key Benefit / Value]. Unlike [Primary Competitive Alternative], FreshBite [Statement of Primary Differentiation].`\n\n### Step-by-Step Instructions\n1. **Craft the Formal Positioning Statement**:\n   - Complete the framework specifically for Corporate Desk-Bound Professionals.\n2. **Define the 3 Core Value Propositions (Value Pillars)**:\n   - Pillar 1 (Chef-Crafted Clean Eating): Restaurant-grade nutrition without artificial additives or excessive sodium.\n   - Pillar 2 (Zero-Wait Frictionless Convenience): Grab-and-go from office chillers in under 60 seconds.\n   - Pillar 3 (Radical Sustainability): 100% compostable packaging and verifiable local farm sourcing.\n3. **Map Competitive Positioning Matrix**:\n   - Compare FreshBite against QuickGreen Bowls, DailyFresh Meals, and GrabHealthy across Value Proposition, Messaging Tagline, Price Perception, and Customer Emotional Payoff.\n4. **Author Positioning Strategy Report (3 pages)**:\n   - Explain how this positioning protects FreshBite from pricing wars with grocery stores and service delays with salad bars.\n\n### Deliverables\n- Market Positioning Strategy Document (`PDF` or `DOCX`)\n- Competitive Differentiation & Tagline Matrix (`PDF` or embedded table)\n\n### Acceptance Criteria\n- Flawlessly structured Positioning Statement following the Geoffrey Moore formula\n- Clear definition of 3 distinct, defensible value pillars aligned with research findings\n- Thorough competitive differentiation analysis explaining how positioning insulates FreshBite",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Market_Positioning_Strategy.pdf',
                    'FreshBite_Value_Pillars_and_Differentiation_Matrix.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Positioning Statement Formulation', 'title' => 'Positioning Statement Formulation', 'points' => 30, 'maxScore' => 30, 'description' => 'Masterfully executes the positioning framework with precise target, category, benefit, and contrast.'],
                    ['criterion' => 'Value Proposition Pillar Definition', 'title' => 'Value Proposition Pillar Definition', 'points' => 25, 'maxScore' => 25, 'description' => 'Defines 3 robust, mutually reinforcing value pillars grounded in empirical survey insights.'],
                    ['criterion' => 'Competitive Differentiation & Defense', 'title' => 'Competitive Differentiation & Defense', 'points' => 20, 'maxScore' => 20, 'description' => 'Explains how positioning differentiates from salad counters, meal kits, and grocery kiosks.'],
                    ['criterion' => 'Brand Tone & Messaging Cohesion', 'title' => 'Brand Tone & Messaging Cohesion', 'points' => 15, 'maxScore' => 15, 'description' => 'Crafts resonant messaging taglines and value statements appealing to urban professionals.'],
                    ['criterion' => 'Document Formatting & Executive Tone', 'title' => 'Document Formatting & Executive Tone', 'points' => 10, 'maxScore' => 10, 'description' => 'Polished consulting document layout with executive callout cards and structured typography.'],
                ],
            ],
            [
                'id' => 'task_br_20',
                'internship_id' => $internshipId,
                'task_number' => 20,
                'title' => 'BR-20: Prepare a Product or Service Launch Strategy',
                'short_description' => 'Design an integrated Go-To-Market (GTM) Product Launch Strategy for FreshBite Foods, including channel roll-out, promotional tactics, and a 90-day launch roadmap.',
                'background_context' => "Even the best product will fail if the launch execution is disorganized. FreshBite Foods has allocated \$250,000 for its commercial debut. Marcus Vance has tasked you with developing an actionable Go-To-Market (GTM) Product Launch Strategy. You will design a phased 3-stage rollout (Alpha Office Pilot, Corporate District Expansion, General Commercial Availability), detail launch promotion tactics, establish introductory pricing mechanics, and build a 90-day operational launch timeline.",
                'instructions' => "### Objective\nArchitect an integrated 90-day Go-To-Market Launch Strategy for FreshBite Foods covering distribution channels, pricing promotions, marketing tactics, and a phased rollout timeline.\n\n### Launch Budget & Parameter Constraints\n- **Total Launch Capital**: \$250,000\n- **Target Launch Window**: 90-Day phased commercial introduction\n- **Initial Hardware Deployment**: 10 IoT Smart Chillers placed in Class-A commercial office buildings\n- **Launch Retail Pricing**: \$12.99 introductory pricing (regular \$13.99)\n- **Direct Channels**: Smart office kiosks + mobile app order-ahead\n\n### Step-by-Step Instructions\n1. **Structure Phased 3-Stage Rollout Plan**:\n   - Phase 1 (Days 1–30): Closed Pilot across 3 partner corporate office buildings (250 trial users; free sampling vouchers; feedback loops).\n   - Phase 2 (Days 31–60): Commercial Rollout across 10 downtown office towers (kiosk launch events, building lobby pop-ups, mobile app onboarding promos).\n   - Phase 3 (Days 61–90): Corporate Wellness Program Integration (employer lunch subsidies, catering packages, B2B account partnerships).\n2. **Detail Marketing & Promotional Tactics**:\n   - Digital: Hyper-targeted LinkedIn and Instagram ads geo-fenced to downtown office towers.\n   - Physical: First-meal-free QR codes distributed in building lobbies; complimentary sampling events with building property managers.\n   - B2B Partnerships: Corporate HR wellness partnerships offering corporate bulk billing.\n3. **Build the 90-Day Launch Gantt Schedule**:\n   - Map operational tasks: Chiller installation, kitchen commissary ramp-up, staff training, marketing campaigns, feedback reviews.\n4. **Define Launch KPIs & Success Milestones**:\n   - Active weekly users, daily meals sold per chiller (target: 50 meals/chiller/day), customer repeat purchase rate (>45%), food spoilage rate (<8%).\n\n### Deliverables\n- Integrated Go-To-Market Launch Strategy Document (`PDF` or `DOCX`, 4–6 pages)\n- 90-Day Operational Launch Timeline & KPI Schedule (`.xlsx` or embedded `PDF`)\n\n### Acceptance Criteria\n- Complete coverage of phased rollout, promotional channels, pricing promotions, and KPIs\n- Budget allocations fit realistically within the \$250,000 capital constraint\n- 90-day timeline maps logical dependencies between kitchen prep, kiosk deployment, and marketing",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_GoToMarket_Launch_Strategy.pdf',
                    'FreshBite_90Day_Launch_Gantt_and_KPI_Plan.xlsx',
                ],
                'rubric' => [
                    ['criterion' => 'GTM Strategy Completeness & Phased Design', 'title' => 'GTM Strategy Completeness & Phased Design', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehensive 3-phase rollout detailing pilot testing, commercial expansion, and B2B corporate wellness.'],
                    ['criterion' => 'Promotional Tactics & Channel Viability', 'title' => 'Promotional Tactics & Channel Viability', 'points' => 25, 'maxScore' => 25, 'description' => 'Realistic marketing mix utilizing lobby pop-ups, geo-fenced social ads, and QR trial incentives.'],
                    ['criterion' => 'Budget Realism & Capital Allocation', 'title' => 'Budget Realism & Capital Allocation', 'points' => 20, 'maxScore' => 20, 'description' => 'Logically allocates $250k launch budget across hardware, commissary inventory, and marketing.'],
                    ['criterion' => 'KPI Framework & Success Metrics', 'title' => 'KPI Framework & Success Metrics', 'points' => 15, 'maxScore' => 15, 'description' => 'Establishes clear operational thresholds for meals/day, repeat rates, and spoilage control.'],
                    ['criterion' => 'Spreadsheet & Document Polish', 'title' => 'Spreadsheet & Document Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean Gantt-style visual timeline, formatted tables, and executive consulting layout.'],
                ],
            ],
            [
                'id' => 'task_br_21',
                'internship_id' => $internshipId,
                'task_number' => 21,
                'title' => 'BR-21: Create a Business Recommendation Report',
                'short_description' => 'Synthesize cumulative research into an executive Business Recommendation Report for FreshBite leadership, providing prioritized, evidence-backed strategic actions.',
                'background_context' => "Research without clear recommendations is useless to an executive team. FreshBite Foods' CEO and Board of Directors require a definitive, evidence-backed Business Recommendation Report summarizing the primary conclusions of our market study. Marcus Vance has tasked you with synthesizing our customer data, competitor benchmarks, market sizing, and launch plans into a concise, persuasive management advisory report.",
                'instructions' => "### Objective\nAuthor an executive-level Business Recommendation Report synthesizing cumulative market research into 4 prioritized strategic recommendations for FreshBite Foods leadership.\n\n### Report Structure & Key Content Requirements\n1. **Executive Summary (1 Page)**: High-level overview of market opportunity, target customer, optimal price point, and 24-month revenue potential.\n2. **Key Research Findings Synthesis**:\n   - Customer Demand: 73% prioritizing clean high-protein nutrition; 68% frustrated by lunch prep time.\n   - Pricing Optimization: \$12.99–\$13.99 maximizes gross revenue while avoiding competitor price wars.\n   - Channel Validation: Smart office chillers preferred over food delivery apps due to zero wait time and no delivery fees.\n3. **4 Prioritized Strategic Recommendations**:\n   - *Recommendation 1 (Product & Menu)*: Launch with 4 core high-protein/plant-based bowls in certified compostable fiber packaging.\n   - *Recommendation 2 (Pricing Architecture)*: Set retail price at \$13.49 with a 10% discount for weekly subscription bundles.\n   - *Recommendation 3 (Channel Strategy)*: Focus initial 10 kiosks exclusively in Class-A downtown office towers with 500+ employees.\n   - *Recommendation 4 (Risk Mitigation)*: Establish dynamic daily inventory forecasting to cap food waste below 8%.\n4. **Financial Impact & Implementation Roadmap**:\n   - High-level 12-month projected unit economics and milestone review dates.\n\n### Deliverables\n- Formal Business Recommendation Report (`PDF` or `DOCX`, 4–6 pages)\n- Executive Recommendation Summary Slide / Visual (`PDF` or standalone graphic)\n\n### Acceptance Criteria\n- Every recommendation is supported by specific empirical research evidence from earlier tasks\n- Recommendations are prioritized logically by financial return and implementation feasibility\n- Polished, authoritative executive consulting writing style tailored for a startup board of directors",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Executive_Business_Recommendation_Report.pdf',
                    'Strategic_Recommendations_Summary_Infographic.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Evidence-Based Strategic Recommendations', 'title' => 'Evidence-Based Strategic Recommendations', 'points' => 30, 'maxScore' => 30, 'description' => 'All 4 strategic recommendations directly substantiated by empirical survey, competitor, or sizing data.'],
                    ['criterion' => 'Synthesis of Research Findings', 'title' => 'Synthesis of Research Findings', 'points' => 25, 'maxScore' => 25, 'description' => 'Masterfully distills 7 weeks of complex multi-method data into clear, actionable executive insights.'],
                    ['criterion' => 'Commercial Feasibility & Prioritization', 'title' => 'Commercial Feasibility & Prioritization', 'points' => 20, 'maxScore' => 20, 'description' => 'Recommendations are prioritized logically by ROI, capital requirements, and operational feasibility.'],
                    ['criterion' => 'Risk Mitigation & Financial Impact', 'title' => 'Risk Mitigation & Financial Impact', 'points' => 15, 'maxScore' => 15, 'description' => 'Provides clear financial projections and practical operational risk mitigation protocols.'],
                    ['criterion' => 'Executive Presentation Quality', 'title' => 'Executive Presentation Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Authoritative C-suite tone, immaculate formatting, callout summary boxes, and polished visual aids.'],
                ],
            ],

            // =========================================================================
            // WEEK 8 — Final Research Project and Handover
            // =========================================================================
            [
                'id' => 'task_br_22',
                'internship_id' => $internshipId,
                'task_number' => 22,
                'title' => 'BR-22: Conduct the Final Market Research Study',
                'short_description' => 'Consolidate all primary data, secondary intelligence, competitor profiles, and sizing models into a unified master research repository and audit trail.',
                'background_context' => "In professional management consulting, client handovers require an exhaustive, transparent research archive. External auditors, client investors, and internal teams must be able to trace every strategic recommendation back to underlying survey data, statistical calculations, and primary citations. Marcus Vance has instructed you to assemble the Master Market Research Study Repository for FreshBite Foods, consolidating all 8 weeks of analytical models into a standardized consulting dossier.",
                'instructions' => "### Objective\nConsolidate and cross-reference all primary datasets, secondary citations, competitive benchmarks, and financial calculations into a unified Master Research Repository and audit trail.\n\n### Repository Consolidation Requirements\n1. **Master Excel Research Repository**:\n   - Tab 1: Project Overview & Codebook\n   - Tab 2: Cleaned Customer Survey Data (N = 58 records)\n   - Tab 3: Statistical Analysis & Cross-Tabs\n   - Tab 4: Interactive KPI Dashboard\n   - Tab 5: Competitor Benchmarking Matrix\n   - Tab 6: TAM / SAM / SOM Market Sizing Model\n   - Tab 7: 90-Day Launch Gantt Schedule\n2. **Master Research Findings Synthesis Memo (3–4 pages)**:\n   - Overview of research objectives vs achieved outcomes.\n   - Cross-validation of secondary benchmarks against primary survey results.\n   - Assessment of research limitations and remaining business uncertainties.\n\n### Step-by-Step Instructions\n1. Cross-reference all workbook tabs to ensure formulas calculate without circular references or `#REF!` errors.\n2. Ensure all data tables have consistent styling, uniform currency formatting, and standard headers.\n3. Complete the research findings synthesis memo and audit verification checklist.\n\n### Deliverables\n- Master Market Research Study Consolidated Workbook (`.xlsx`)\n- Research Synthesis & Audit Verification Memorandum (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Consolidated master workbook integrates all 7 required functional tabs seamlessly\n- All spreadsheet formulas function dynamically with zero broken links or corrupted references\n- Findings synthesis memo cross-validates primary and secondary data and candidly identifies limitations",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Master_Market_Research_Repository.xlsx',
                    'Master_Research_Study_Synthesis_Memo.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Repository Integration & Completeness', 'title' => 'Repository Integration & Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Seamlessly consolidates all survey data, stats, dashboard, competitor, and sizing tabs into one workbook.'],
                    ['criterion' => 'Mathematical Continuity & Formula Integrity', 'title' => 'Mathematical Continuity & Formula Integrity', 'points' => 25, 'maxScore' => 25, 'description' => 'Zero formula errors, dynamic inter-sheet linkages, and standardized cell formatting throughout.'],
                    ['criterion' => 'Cross-Validation of Data Sources', 'title' => 'Cross-Validation of Data Sources', 'points' => 20, 'maxScore' => 20, 'description' => 'Rigorous synthesis cross-referencing secondary industry benchmarks against primary survey metrics.'],
                    ['criterion' => 'Methodological Transparency & Limitations', 'title' => 'Methodological Transparency & Limitations', 'points' => 15, 'maxScore' => 15, 'description' => 'Candid, mature evaluation of sampling constraints, geographic scope, and forecasting assumptions.'],
                    ['criterion' => 'Dossier Formatting & Professional Polish', 'title' => 'Dossier Formatting & Professional Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Impeccable consulting dossier layout with structured table of contents and standardized styling.'],
                ],
            ],
            [
                'id' => 'task_br_23',
                'internship_id' => $internshipId,
                'task_number' => 23,
                'title' => 'BR-23: Prepare the Professional Market Research Report',
                'short_description' => 'Author the definitive 8-12 page formal Market Research Report for FreshBite Foods, including Executive Summary, Methodology, Findings, Recommendations, and References.',
                'background_context' => "This is the flagship written deliverable of your engagement at InsightEdge Consulting. FreshBite Foods' executive committee will distribute this report to angel investors, prospective commercial landlords, and their advisory board. Marcus Vance has tasked you with authoring the comprehensive, formal Market Research Report. It must combine executive prose, professional charts, statistical data tables, and strategic recommendations into a unified publication-grade document.",
                'instructions' => "### Objective\nAuthor the definitive 8–12 page formal Market Research Report for FreshBite Foods adhering to international management consulting standards.\n\n### Report Sectional Requirements\n1. **Title Page & Table of Contents**: Client Name, Agency Name, Author Title, Date, Formal Document Index.\n2. **1.0 Executive Summary (1.5 pages)**: High-level synthesis of client business dilemma, methodology, key findings, and core recommendations.\n3. **2.0 Project Background & Research Objectives (1 page)**: FreshBite company background, problem statement, and 4 SMART objectives.\n4. **3.0 Research Methodology & Limitations (1.5 pages)**: Primary survey design (N = 58), secondary sources, sampling frame, and methodological constraints.\n5. **4.0 Market & Consumer Findings (3 pages)**: Demographic analysis, dietary preferences, lunch purchasing behavior, price elasticity curve, and interactive dashboard takeaways.\n6. **5.0 Competitive Landscape & Market Sizing (2 pages)**: Competitor benchmarking matrix, perceptual map, and TAM/SAM/SOM market sizing models.\n7. **6.0 Strategic Recommendations & GTM Roadmap (2 pages)**: 4 prioritized initiatives, 90-day rollout timeline, risk mitigation protocols.\n8. **7.0 References & Appendices (1 page)**: Complete citation register and data codebook.\n\n### Step-by-Step Instructions\n1. Author all 7 core sections in polished, objective consulting prose.\n2. Embed clear visual charts, competitor tables, and market sizing summary figures.\n3. Format with executive typography, headers/footers, and automated page numbering.\n\n### Deliverables\n- Definitive Formal Market Research Report (`PDF` or `DOCX`, 8–12 pages)\n- Executive Summary Standalone Document (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Complete coverage of all 7 required report sections with rigorous depth and data evidence\n- Contains professional embedded charts, competitor tables, and financial sizing summaries\n- Flawless document styling, grammar, and formal management consulting tone",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Comprehensive_Market_Research_Report.pdf',
                    'FreshBite_Executive_Summary_Briefing.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Report Architecture & Completeness', 'title' => 'Report Architecture & Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehensive 8-12 page report covering all 7 mandatory consulting sections in rigorous depth.'],
                    ['criterion' => 'Analytical Depth & Evidence Synthesis', 'title' => 'Analytical Depth & Evidence Synthesis', 'points' => 25, 'maxScore' => 25, 'description' => 'Masterful synthesis of primary quantitative data, competitor benchmarks, and TAM/SAM/SOM models.'],
                    ['criterion' => 'Strategic Value of Recommendations', 'title' => 'Strategic Value of Recommendations', 'points' => 20, 'maxScore' => 20, 'description' => 'Actionable, prioritized go-to-market guidance that directly resolves client business dilemma.'],
                    ['criterion' => 'Visual Integration & Data Presentation', 'title' => 'Visual Integration & Data Presentation', 'points' => 15, 'maxScore' => 15, 'description' => 'High quality embedded charts, tables, callouts, and clean formatting throughout.'],
                    ['criterion' => 'Publication Polish & Editorial Standard', 'title' => 'Publication Polish & Editorial Standard', 'points' => 10, 'maxScore' => 10, 'description' => 'Flawless grammar, consistent citations, professional typography, and board-ready presentation.'],
                ],
            ],
            [
                'id' => 'task_br_24',
                'internship_id' => $internshipId,
                'task_number' => 24,
                'title' => 'BR-24: Present Findings to the Research Supervisor',
                'short_description' => 'Deliver the capstone executive presentation to the InsightEdge research committee, present a 12-slide board deck, and author a professional internship self-reflection.',
                'background_context' => "Congratulations on reaching the capstone milestone of your Business & Market Research Internship! Throughout the past 8 weeks, you have analyzed business models, designed questionnaires, cleansed quantitative datasets, evaluated competitors, sized markets, and developed positioning roadmaps.\n\nNow, Marcus Vance and the InsightEdge Consulting leadership committee have invited you to present the definitive Executive Research Briefing on FreshBite Foods. You will deliver a polished 12-slide executive slide deck, present an oral briefing summary, and complete a reflective self-assessment on your growth as a market research analyst.",
                'instructions' => "### Objective\nSynthesize your cumulative findings across all 8 weeks into an executive slide presentation for FreshBite leadership, deliver an oral presentation briefing script, and complete your professional internship reflection.\n\n### Capstone Presentation Structure (12-Slide Deck)\n- **Slide 1**: Title Slide (Project FreshBite Consumer Intelligence Study)\n- **Slide 2**: Executive Summary & High-Level Market Opportunity\n- **Slide 3**: The Client Business Problem & Research Methodology\n- **Slide 4**: Target Customer Persona ('Corporate Maya' & Workday Lunch Habits)\n- **Slide 5**: Quantitative Survey Findings (Dietary Preferences & Pain Points)\n- **Slide 6**: Price Sensitivity Analysis & Optimal Pricing Thresholds\n- **Slide 7**: Competitor Benchmarking & Perceptual Positioning Map\n- **Slide 8**: Market Sizing Synthesis (TAM, SAM, SOM Base & Aggressive Scenarios)\n- **Slide 9**: Market Positioning Strategy & Core Value Pillars\n- **Slide 10**: 90-Day Go-To-Market Launch Roadmap & Phased Rollout\n- **Slide 11**: Risk Assessment & Financial Safeguards\n- **Slide 12**: Summary Conclusion & Strategic Recommendations\n\n### Step-by-Step Instructions\n1. **Build the 12-Slide Executive Slide Deck**:\n   - Format in PPTX or PDF with clean, modern slide design, bold takeaways, and data charts.\n2. **Author the Oral Briefing Script / Executive Summary (2 pages)**:\n   - Provide speaker notes or talking points summarizing each slide in executive spoken tone.\n3. **Complete the Professional Internship Self-Reflection (300–500 words)**:\n   - Evaluate technical competencies developed across survey design, data hygiene, statistical modeling, and consulting storytelling.\n   - Explain how this real-world simulation shaped your understanding of evidence-based business decision-making.\n\n### Deliverables\n- Executive Board Presentation Deck (`PDF` or `PPTX`, 12 polished slides)\n- Oral Presentation Briefing Script & Speaker Notes (`PDF` or `DOCX`)\n- Junior Market Research Analyst Internship Reflection Document (`PDF` or `DOCX`)\n\n### Acceptance Criteria\n- Slide deck thoroughly covers all 12 key project areas with clean executive visual design\n- All presentation metrics reconcile with supporting analytical models across all 8 weeks\n- Speaker notes provide clear, confident verbal talking points for an executive audience\n- Written reflection demonstrates genuine analytical growth, technical mastery, and career readiness",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'FreshBite_Executive_Board_Presentation_Deck.pdf',
                    'Oral_Presentation_Briefing_Script.pdf',
                    'Junior_Market_Research_Analyst_Reflection.pdf',
                ],
                'rubric' => [
                    ['criterion' => 'Executive Slide Deck Quality & Synthesis', 'title' => 'Executive Slide Deck Quality & Synthesis', 'points' => 30, 'maxScore' => 30, 'description' => 'Distills 8 weeks of research into a compelling, visually polished 12-slide board-level presentation.'],
                    ['criterion' => 'Data Integrity & Model Continuity', 'title' => 'Data Integrity & Model Continuity', 'points' => 25, 'maxScore' => 25, 'description' => 'All slide figures tie accurately to supporting models across all 8 weeks without inconsistencies.'],
                    ['criterion' => 'Strategic Persuasiveness & Recommendations', 'title' => 'Strategic Persuasiveness & Recommendations', 'points' => 20, 'maxScore' => 20, 'description' => 'Recommendations are financially grounded, prioritized, and actionable for senior management.'],
                    ['criterion' => 'Oral Script & Communication Clarity', 'title' => 'Oral Script & Communication Clarity', 'points' => 15, 'maxScore' => 15, 'description' => 'Speaker notes demonstrate articulate, confident executive communication suitable for leadership.'],
                    ['criterion' => 'Professional Reflection & Growth', 'title' => 'Professional Reflection & Growth', 'points' => 10, 'maxScore' => 10, 'description' => 'Insightful self-assessment reflecting on analytical mastery, critical thinking, and career goals.'],
                ],
            ],
        ];
    }
}
