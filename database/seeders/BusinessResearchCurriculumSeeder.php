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
     * Run the database seeds to install the complete 10-assignment Business & Market Research Curriculum.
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
                'slug' => 'business-market-research',
                'discipline' => 'Business Strategy & Market Research',
                'level' => 'Intermediate',
                'estimated_duration' => '6 weeks',
                'weekly_effort' => '6–8 hours per week',
                'total_tasks' => 10,
                'featured' => true,
                'recommended' => true,
                'instructor_name' => 'Aayush Rijal',
                'instructor_title' => 'Lead Business Strategist',
                'instructor_organization' => 'Pathway Business Advisory',
                'description' => 'An intensive 6-week virtual consulting simulation where you join Pathway Business Advisory as a Junior Research Associate. Guided by senior strategists, you will evaluate a new business opportunity for fictional Kathmandu startup SwasthaBite Nepal, research direct and indirect competitors, compare products and pricing, develop customer personas, design and analyze a primary survey, perform a SWOT analysis, prioritize market opportunities, and produce an executive-ready Market Research Report.',
                'learning_outcomes' => [
                    'Formulate structured business problem statements, research questions, and market hypotheses',
                    'Conduct ethical competitor profiling, pricing benchmarking, and value chain comparisons in Nepal',
                    'Develop evidence-based customer personas and quantify audience motivations',
                    'Design neutral survey instruments and analyze quantitative market data using spreadsheets and charts',
                    'Execute strategic SWOT analysis and evaluate feasibility using weighted decision matrices',
                    'Synthesize complex market findings into an executive Go-to-Market strategy and boardroom report',
                ],
                'prerequisites' => [
                    'Basic numeracy and familiarity with spreadsheets (Microsoft Excel or Google Sheets)',
                    'Curiosity about business models, consumer behavior, and market strategy',
                    'A computer with word processing and internet access for market exploration',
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

            // Remove obsolete placeholder tasks (e.g. task_br_11 .. task_br_24) with no submissions
            $tasksToDelete = Task::where('internship_id', $internship->id)
                ->whereNotIn('id', $newCurriculumIds)
                ->get();

            foreach ($tasksToDelete as $oldTask) {
                $hasSubs = Submission::where('task_id', $oldTask->id)->exists();
                if (!$hasSubs) {
                    $oldTask->delete();
                }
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
     * Complete curriculum data for all 10 assignments for SwasthaBite Nepal.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // ASSIGNMENT 01 — Understand the Business Opportunity
            // =========================================================================
            [
                'id' => 'task_br_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Understand the Business Opportunity',
                'short_description' => 'Review the SwasthaBite Nepal client brief, identify core market drivers and assumptions, define the target audience, and prepare a structured Research Brief.',
                'background_context' => "Welcome to the Business Strategy & Market Research practice at Pathway Business Advisory! You have joined our team as a Junior Research Associate. Our firm provides evidence-based market feasibility studies, competitor intelligence, and Go-to-Market strategies for growing enterprises across South Asia.\n\nYour supervisor, Aayush Rijal (Lead Business Strategist), has onboarded you to our primary engagement: SwasthaBite Nepal Pvt. Ltd. SwasthaBite is a fictional Kathmandu startup founded by two young Nepali entrepreneurs planning to launch a daily healthy lunch subscription and delivery service for office workers in Kathmandu Valley. Before conducting field research or launching surveys, you must dissect the business opportunity, examine the founders' assumptions, and draft an analytical Research Brief.",
                'instructions' => "### Objective
Analyze the SwasthaBite Nepal client brief, identify core market drivers and assumptions, define the target audience, and draft a structured 2-3 page Research Brief.

### Supervisor Guidance
*\"Welcome to the business strategy team! Before jumping into surveys or competitor calls, great analysts dissect the business context. Take time to read our client brief on SwasthaBite Nepal. Pinpoint who the customer is, what pain point we are solving, and articulate 4-6 sharp research questions that will guide our entire 6-week investigation.\"* — **Aayush Rijal, Lead Business Strategist**

### Why This Work Matters
A business without a clear research problem wastes time gathering irrelevant data. Defining the business opportunity and research scope early prevents costly strategic missteps.

### Step-by-Step Instructions
1. **Review the Fictional Client Brief**:
   - Download and thoroughly read *SwasthaBite_Nepal_Business_Brief.pdf* from the Reference Templates section.
   - Note the proposed lunch tiers (Active Healthy Thali at NPR 280, High-Protein Fitness Bowl at NPR 350, Executive Salad Box at NPR 320) and the reusable stainless steel tiffin container exchange model.
2. **Identify the Core Business Problem & Opportunity**:
   - Explain why existing lunch alternatives (heavy oily office canteens, expensive on-demand food delivery apps with NPR 50-120 delivery fees) fail Kathmandu working professionals.
3. **Define Target Customer Segments**:
   - Identify primary corporate office clusters (New Baneshwor, Kupondole, Pulchowk, Sanepa, Durbar Marg).
   - Characterize employee demographics, work routines, and lunch frustrations.
4. **Formulate 5 Critical Research Questions**:
   - Frame 5 specific, measurable questions (e.g., pricing tolerance, subscription willingness, delivery window sensitivity, hygiene triggers).
5. **Document 3 Key Unverified Assumptions**:
   - List the critical hypotheses that the founders are currently guessing about and must test empirically.
6. **Compile Your Research Brief**:
   - Use the downloadable *Business_Opportunity_Research_Brief_Template.docx* or format your own professional document.

### Deliverables
- Completed Research Brief in `PDF` or `DOCX` format.

### Acceptance Criteria
- Clear, objective framing of SwasthaBite Nepal's business opportunity.
- Identification of at least 2 distinct target customer segments in Kathmandu Valley.
- Minimum of 5 well-formulated, actionable research questions.
- Clear distinction between verified facts and unproven assumptions.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Completed Research Brief specification document (PDF or DOCX)',
                    'Definition of target customer segments in Kathmandu Valley',
                    '5 formulated research questions and 3 core assumptions',
                ],
                'rubric' => [
                    ['criterion' => 'Understanding of the business opportunity', 'title' => 'Understanding of the business opportunity', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehension of SwasthaBite Nepal business concept, market gap, and value proposition.'],
                    ['criterion' => 'Research questions', 'title' => 'Research questions', 'points' => 25, 'maxScore' => 25, 'description' => 'Quality, relevance, and analytical depth of the 5 formulated research questions.'],
                    ['criterion' => 'Target market identification', 'title' => 'Target market identification', 'points' => 20, 'maxScore' => 20, 'description' => 'Accuracy and specificity in segmenting Kathmandu corporate, tech, and banking employees.'],
                    ['criterion' => 'Clarity and presentation', 'title' => 'Clarity and presentation', 'points' => 25, 'maxScore' => 25, 'description' => 'Professional formatting, structured headings, and clear business communication.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Problem Definition',
                    'team' => 'Business Strategy & Market Research',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'SwasthaBite_Nepal_Business_Brief.pdf', 'title' => 'SwasthaBite Client Business Brief (PDF)', 'size' => '18 KB'],
                        ['filename' => 'Business_Opportunity_Research_Brief_Template.docx', 'title' => 'Research Brief Specification Template (DOCX)', 'size' => '12 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'HBR: How to Frame a Business Problem', 'url' => 'https://hbr.org/2012/09/a-more-rational-approach-to-new-product-development', 'type' => 'Strategy Guide'],
                        ['title' => 'Nepal Consumer & Business Trends Overview', 'url' => 'https://investnepal.gov.np/', 'type' => 'Market Reference'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 02 — Identify and Research Competitors
            // =========================================================================
            [
                'id' => 'task_br_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Identify and Research Competitors',
                'short_description' => 'Identify and profile at least 3 direct and indirect competitors in Kathmandu Valley, benchmark their offerings, analyze strengths and weaknesses, and document evidence sources.',
                'background_context' => "A thorough market research study requires understanding the existing alternatives available to Kathmandu office workers. In Nepal's urban food sector, customers choose between on-demand food delivery apps, local office canteens, boutique cloud kitchens, and traditional tiffin services.\n\nSupervisor Note from Aayush Rijal:\n'Do not invent or fabricate competitor data. Research real publicly accessible businesses operating in Nepal (such as Foodmandu, Bhoj Deals, local corporate canteens, and diet kitchens). If pricing or delivery areas are not publicly published online, mark them as \"Public data unavailable\" rather than guessing. Accuracy and source documentation are essential.'",
                'instructions' => "### Objective
Identify at least three relevant competitors in Nepal, collect publicly available information, compare their strengths and weaknesses, and document evidence sources.

### Supervisor Guidance
*\"Do not invent competitor information. If pricing, delivery zones, or packaging details are not available online, label them transparently as 'Public information unavailable'. Your analysis must be grounded in verified evidence.\"* — **Aayush Rijal, Lead Business Strategist**

### Step-by-Step Instructions
1. **Identify at Least 3 Competitor Categories**:
   - Category A: On-demand delivery platforms (e.g., Foodmandu, Bhoj Deals).
   - Category B: Specialty health/diet cloud kitchens (e.g., DietNepal, HealthyBite, boutique salad bars).
   - Category C: Traditional corporate canteens or local tiffin dabba providers.
2. **Collect Public Information**:
   - Menu items, estimated portion sizes, and advertised prices.
   - Geographic delivery coverage in Kathmandu, Lalitpur, and Bhaktapur.
   - Ordering channels (mobile app, website, phone/WhatsApp).
   - Packaging materials used (single-use plastic, foil, paper, reusable dabba).
3. **Compare Strengths and Weaknesses**:
   - Where do competitors excel (e.g., vast menu variety, speed, brand trust)?
   - Where do they fall short (e.g., high delivery surcharges, oily recipes, packaging waste)?
4. **Document Data Sources**:
   - Include direct website URLs, app screenshots, or verified public links for each claim.
5. **Compile Deliverables**:
   - Populate the downloadable *Competitor_Analysis_and_Benchmarking_Matrix.xlsx* workbook.
   - Write a 1-2 page Competitor Summary Report (`PDF`).

### Deliverables
- Competitor research spreadsheet in `XLSX` (or shared Google Sheets link).
- Short PDF summary highlighting strategic implications for SwasthaBite.

### Acceptance Criteria
- Minimum of 3 competitors analyzed across different categories.
- Real public data used; unavailable data clearly marked.
- Comprehensive comparison of strengths, weaknesses, and customer segments.
- Complete documentation of evidence sources and URLs.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Competitor research spreadsheet in XLSX or Google Sheets link',
                    'Competitor analysis summary report in PDF',
                    'Documented source citations for all competitor data',
                ],
                'rubric' => [
                    ['criterion' => 'Competitor relevance', 'title' => 'Competitor relevance', 'points' => 25, 'maxScore' => 25, 'description' => 'Selection of appropriate direct and indirect competitors in Kathmandu Valley.'],
                    ['criterion' => 'Research quality', 'title' => 'Research quality', 'points' => 30, 'maxScore' => 30, 'description' => 'Thoroughness and accuracy of public data gathered regarding menus, delivery, and models.'],
                    ['criterion' => 'Comparison accuracy', 'title' => 'Comparison accuracy', 'points' => 25, 'maxScore' => 25, 'description' => 'Objective and balanced evaluation of competitor strengths, weaknesses, and positioning.'],
                    ['criterion' => 'Source documentation', 'title' => 'Source documentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Complete citation of real URLs, apps, or verified public references.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Competitive Intelligence',
                    'team' => 'Business Strategy & Market Research',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.xlsx', '.xls', '.pdf'],
                    'accepted_link_types' => ['sheets', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Competitor_Analysis_and_Benchmarking_Matrix.xlsx', 'title' => 'Competitor Benchmarking Matrix Template (XLSX)', 'size' => '14 KB'],
                        ['filename' => 'SwasthaBite_Nepal_Business_Brief.pdf', 'title' => 'SwasthaBite Client Business Brief (PDF)', 'size' => '18 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Coursera: Conducting Competitive Market Analysis', 'url' => 'https://www.coursera.org/articles/competitive-analysis', 'type' => 'Research Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 03 — Compare Products and Pricing
            // =========================================================================
            [
                'id' => 'task_br_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Compare Products and Pricing',
                'short_description' => 'Compare competitor product sizing, meal composition, packaging, delivery fees, and per-meal costs against SwasthaBite Nepal\'s proposed pricing tiers.',
                'background_context' => "Pricing is one of the most decisive elements in new product feasibility. SwasthaBite proposes pricing their Active Healthy Thali at NPR 280 and High-Protein Fitness Bowl at NPR 350. We must determine whether this fits comfortably within the price expectations of Kathmandu office workers.\n\nSupervisor Note from Aayush Rijal:\n'A meal that looks cheap on a menu may end up costing 40% more once delivery surcharges, VAT, and packaging fees are factored in. Calculate the true out-of-pocket cost per meal for customers over a standard 22-day working month. If public prices cannot be verified, clearly state that rather than making up numbers.'",
                'instructions' => "### Objective
Select competitor products or services, compare their key features and verified prices, evaluate customer value, and prepare a pricing observation report.

### Supervisor Guidance
*\"Look beyond headline prices. A 250-rupee meal with an 80-rupee delivery surcharge and 30-rupee packaging fee costs 360 rupees. Calculate what an employee actually spends across a 22-day working month.\"* — **Aayush Rijal, Lead Business Strategist**

### Step-by-Step Instructions
1. **Select 4 Competitor Meal Products**:
   - Example 1: Fast-food / restaurant lunch via Foodmandu.
   - Example 2: In-house corporate office canteen plate.
   - Example 3: Premium diet kitchen fitness meal.
   - Example 4: Traditional local dabba tiffin service.
2. **Break Down Total Per-Meal Costs**:
   - Base meal price (NPR).
   - Delivery surcharge / rider fee (NPR).
   - Packaging, platform, or service fee (NPR).
   - Total effective price per meal.
3. **Calculate Monthly Customer Outlay**:
   - Multiply the effective cost by 22 working days to calculate the monthly financial commitment.
4. **Evaluate Value-to-Price Ratio**:
   - Compare nutritional disclosure, packaging sustainability, portion satisfaction, and convenience.
   - Position SwasthaBite's proposed tiers (NPR 280 and NPR 350 with free delivery) against these alternatives.
5. **Author Pricing Observations**:
   - Explain whether SwasthaBite's price point is perceived as premium, accessible, or budget in the Kathmandu market.

### Deliverables
- Comparison workbook in `XLSX` (or shared Google Sheets link).
- Short explanatory memorandum in `PDF` or `DOCX`.

### Acceptance Criteria
- Detailed breakdown of base prices, delivery fees, and 22-day monthly totals.
- Verified pricing sources documented or unverified data labeled transparently.
- Critical analysis of SwasthaBite's competitive price-value positioning.
- Professional spreadsheet formatting with clear labels and formulas.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Product and pricing comparison workbook in XLSX or Google Sheets link',
                    'Pricing observation summary memo in PDF or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Comparison completeness', 'title' => 'Comparison completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Thoroughness of product features, portion sizes, packaging, and delivery fees analyzed.'],
                    ['criterion' => 'Accuracy and source quality', 'title' => 'Accuracy and source quality', 'points' => 30, 'maxScore' => 30, 'description' => 'Verifiable pricing data, transparent notes on unlisted fees, and accurate formula calculations.'],
                    ['criterion' => 'Market observations', 'title' => 'Market observations', 'points' => 25, 'maxScore' => 25, 'description' => 'Insightful commentary on price elasticity, monthly spend, and customer value perception.'],
                    ['criterion' => 'Presentation', 'title' => 'Presentation', 'points' => 15, 'maxScore' => 15, 'description' => 'Clean tabular layout, currency formatting, and professional document presentation.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Pricing & Unit Economics',
                    'team' => 'Business Strategy & Market Research',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.xlsx', '.xls', '.pdf', '.docx'],
                    'accepted_link_types' => ['sheets', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Product_and_Pricing_Comparison_Model.xlsx', 'title' => 'Product & Pricing Comparison Model (XLSX)', 'size' => '15 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Harvard Business School: Strategic Pricing Fundamentals', 'url' => 'https://online.hbs.edu/blog/post/pricing-strategies', 'type' => 'Economics Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 04 — Develop Customer Personas
            // =========================================================================
            [
                'id' => 'task_br_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Develop Customer Personas',
                'short_description' => 'Create two detailed, realistic customer personas representing key target segments in Kathmandu Valley (The Busy Tech Professional and The Corporate Banking Executive).',
                'background_context' => "Customer personas transform abstract demographic data into relatable human archetypes that guide marketing, menu design, and delivery operations.\n\nSupervisor Note from Aayush Rijal:\n'A great persona feels like a real professional living and working in Kathmandu, but you must strictly distinguish between grounded market facts and creative assumptions. Give your personas realistic daily schedules, lunch break habits, pain points with existing oily food, and specific buying motivations.'",
                'instructions' => "### Objective
Identify two distinct potential customer segments in Kathmandu Valley, develop two realistic customer personas, and explain how SwasthaBite directly solves their daily workplace challenges.

### Supervisor Guidance
*\"Do not present invented personas as actual interviewed individuals. Clearly label your empirical data versus your logical assumptions. Anchor them in the real realities of Kathmandu: traffic, office breaks, and lunch budgets.\"* — **Aayush Rijal, Lead Business Strategist**

### Step-by-Step Instructions
1. **Develop Persona 1 — The Busy Tech Professional**:
   - Location: Kupondole / Pulchowk tech corridor, Lalitpur.
   - Role: Software Engineer / QA Analyst / UI Designer.
   - Demographics: Age 24-30, tech-savvy, orders food online.
   - Core Frustrations: Canteen food causes afternoon sluggishness; Foodmandu is expensive for daily lunch; delivery delays interrupt team standups.
   - Buying Triggers: High-protein clean food, predictable 12:45 PM desk delivery, WhatsApp 1-click reordering.
2. **Develop Persona 2 — The Corporate Banking Executive**:
   - Location: Commercial banking hub, New Baneshwor, Kathmandu.
   - Role: Relationship Manager / Operations Officer.
   - Demographics: Age 30-38, professional attire, client-facing schedule.
   - Core Frustrations: Strict 30-minute lunch break; no time to prep fresh salads in the morning; uncomfortable eating heavy oily snacks.
   - Buying Triggers: Hygienic sealed packaging, balanced traditional thali, zero plastic waste via reusable tiffin dabba.
3. **Map Value Alignment**:
   - For each persona, articulate how SwasthaBite's menu, pricing, and packaging address their daily routine.
4. **Distinguish Assumptions from Evidence**:
   - Include a dedicated section specifying which traits are based on observable trends and which are hypotheses.

### Deliverables
- Two complete customer persona profiles in `PDF`, `DOCX`, `PNG`, or an approved design link (Figma / Canva).

### Acceptance Criteria
- Two distinct, culturally grounded personas representing Kathmandu office workers.
- Clear breakdown of daily routines, lunch behaviors, frustrations, and price tolerance.
- Transparent labeling of analytical assumptions.
- Visually polished and professional layout.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Two complete customer persona profiles in PDF, DOCX, PNG, or design link',
                    'Value proposition alignment table for each persona',
                ],
                'rubric' => [
                    ['criterion' => 'Audience relevance', 'title' => 'Audience relevance', 'points' => 30, 'maxScore' => 30, 'description' => 'Realism and commercial relevance of selected Kathmandu corporate and tech segments.'],
                    ['criterion' => 'Persona completeness', 'title' => 'Persona completeness', 'points' => 25, 'maxScore' => 25, 'description' => 'Depth of background, daily schedules, lunch habits, and purchasing triggers.'],
                    ['criterion' => 'Customer problem understanding', 'title' => 'Customer problem understanding', 'points' => 25, 'maxScore' => 25, 'description' => 'Insightful grasp of pain points (hygiene, afternoon sluggishness, cost, delivery delays).'],
                    ['criterion' => 'Presentation', 'title' => 'Presentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Visual clarity, empathy mapping, and professional formatting.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — Customer Discovery',
                    'team' => 'Business Strategy & Market Research',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.png', '.jpg'],
                    'accepted_link_types' => ['figma', 'canva', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Customer_Persona_Design_Template.docx', 'title' => 'Customer Persona Design Template (DOCX)', 'size' => '12 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'HubSpot: Guide to Creating Actionable Buyer Personas', 'url' => 'https://blog.hubspot.com/marketing/buyer-persona-research', 'type' => 'Persona Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 05 — Prepare a Customer Survey
            // =========================================================================
            [
                'id' => 'task_br_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Prepare a Customer Survey',
                'short_description' => 'Formulate 10-14 clear, unbiased survey questions, establish ethical research disclosures, and create a functional questionnaire using Google Forms or Microsoft Forms.',
                'background_context' => "To validate our initial assumptions, the strategy team needs quantitative empirical data from working professionals in Kathmandu.\n\nSupervisor Note from Aayush Rijal:\n'Writing a sound survey requires objectivity. Avoid leading questions like \"Wouldn't you love healthy organic food delivered to your desk?\". Ask neutral, multiple-choice and Likert-scale questions. You are not required to collect a minimum number of live responses; we provide a complete synthetic dataset of 120 respondents in Assignment 06. For any survey you test or share, include an ethical disclosure stating its educational research purpose and never collect sensitive personal information.'",
                'instructions' => "### Objective
Identify what SwasthaBite needs to learn from potential customers, design 10-14 neutral survey questions, create the live questionnaire in Google Forms, and test its usability.

### Supervisor Guidance
*\"Avoid leading questions. Never ask 'Don't you agree our food is healthier?'. Instead ask 'How satisfied are you with the hygiene of your current lunch? (1 to 5)'. Also ensure your survey is completely anonymous—do not ask for phone numbers or personal financial records.\"* — **Aayush Rijal, Lead Business Strategist**

### Step-by-Step Instructions
1. **Establish Survey Research Objectives**:
   - Quantify current lunch sources (canteen vs delivery vs home-cooked).
   - Measure satisfaction with workplace food hygiene and nutritional quality.
   - Measure price tolerance for daily healthy meals (NPR 220, 280, 350, 420+).
   - Identify preferred delivery time slots and subscription formats (weekly vs monthly).
2. **Draft Survey Questions**:
   - Formulate 10-14 clear questions using single-choice, multiple-choice, and 5-point Likert rating scales.
   - Include clear, non-overlapping answer options.
3. **Include Mandatory Ethical Disclosure**:
   - Clearly state that the survey is an academic exercise conducted for an InternProven virtual internship.
   - Ensure participation is voluntary and anonymous.
4. **Build the Survey in Google Forms**:
   - Create the form using Google Forms (or Microsoft Forms).
   - Organize into logical sections (Demographics & Habits -> Current Satisfaction -> Concept Evaluation -> Pricing & Delivery).
5. **Test the Survey**:
   - Preview the form on both smartphone and desktop screens. Verify question flow and required fields.
6. **Prepare Your Submission**:
   - Provide the active Google Forms sharing link and a specification document (`PDF` or `DOCX`).

### Deliverables
- Active Google Forms (or Microsoft Forms) survey link.
- Survey Design Specification document in `PDF` or `DOCX` containing questions, options, and research rationale.

### Acceptance Criteria
- 10-14 well-structured, neutral, and unbiased survey questions.
- Clear ethical disclosure statement included at the top of the form.
- Working, accessible Google Forms link.
- Logical flow and mobile-friendly question design.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Live Google Forms or survey sharing link',
                    'Survey design specification document in PDF or DOCX',
                    'Ethical research disclosure statement',
                ],
                'rubric' => [
                    ['criterion' => 'Relevance of questions', 'title' => 'Relevance of questions', 'points' => 30, 'maxScore' => 30, 'description' => 'Alignment of survey questions with SwasthaBite\'s core business and research objectives.'],
                    ['criterion' => 'Clarity and neutrality', 'title' => 'Clarity and neutrality', 'points' => 25, 'maxScore' => 25, 'description' => 'Unbiased wording, absence of leading questions, and clear, unambiguous answer options.'],
                    ['criterion' => 'Survey structure', 'title' => 'Survey structure', 'points' => 25, 'maxScore' => 25, 'description' => 'Logical progression from general behavior to specific pricing, delivery, and concept feedback.'],
                    ['criterion' => 'Testing and documentation', 'title' => 'Testing and documentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Working public form link, mobile responsiveness, and ethical research disclosure.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — Survey Methodology',
                    'team' => 'Business Strategy & Market Research',
                    'requires_file' => false,
                    'requires_link' => true,
                    'optional_file' => true,
                    'optional_link' => false,
                    'accepted_link_types' => ['forms', 'survey', 'drive'],
                    'accepted_file_types' => ['.pdf', '.docx', '.doc'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Customer_Survey_Design_Specification.docx', 'title' => 'Customer Survey Design Specification (DOCX)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Pew Research Center: Writing Neutral Survey Questions', 'url' => 'https://www.pewresearch.org/our-methods/u-s-surveys/writing-survey-questions/', 'type' => 'Methodology Reference'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 06 — Analyze Customer Research Data
            // =========================================================================
            [
                'id' => 'task_br_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Analyze Customer Research Data',
                'short_description' => 'Clean, organize, and analyze customer survey data (using our supplied 120-respondent dataset or voluntary responses), calculate frequencies and cross-tabulations, generate 3+ charts, and write a summary.',
                'background_context' => "Raw survey numbers must be converted into meaningful strategic intelligence. Our research team has prepared a clean, realistic dataset of 120 Kathmandu office respondents (`SwasthaBite_Customer_Survey_Dataset_120.xlsx`).\n\nSupervisor Note from Aayush Rijal:\n'Download our supplied dataset (or use your own voluntary responses if you collected any). Open it in Excel or Google Sheets. Calculate percentage distributions for current lunch sources, hygiene satisfaction, and price willingness. Build cross-tabulations comparing profession with willingness to pay. Most importantly, produce at least three clear charts with labeled axes and write an executive interpretation of what the numbers mean for SwasthaBite.'",
                'instructions' => "### Objective
Download the supplied dataset or use voluntary responses, clean and analyze the numerical data, build at least 3 analytical charts, and summarize the business findings.

### Supervisor Guidance
*\"Data without interpretation is just noise. Tell me what the charts mean for our client: What percentage of IT workers are willing to pay NPR 280+? What is the single biggest lunch frustration? Explicitly declare whether your analysis uses our supplied 120-row dataset or your own survey responses.\"* — **Aayush Rijal, Lead Business Strategist**

### Step-by-Step Instructions
1. **Acquire & Inspect the Dataset**:
   - Download *SwasthaBite_Customer_Survey_Dataset_120.xlsx* (or `.csv`) from the Reference Templates section.
   - Inspect columns: Location, Profession, Current Lunch Source, Daily Spend, Hygiene Satisfaction (1-5), Subscription Interest (1-5), Max Price Willing to Pay, Preferred Meal, Preferred Model, Delivery Slot, and Primary Pain Point.
2. **Data Cleaning & Hygiene**:
   - Verify there are no missing or anomalous records.
3. **Calculate Descriptive Statistics & Percentages**:
   - Percentage breakdown of current lunch sources.
   - Average daily lunch spend by profession.
   - Cross-tabulation: Location vs. Maximum Willingness to Pay.
   - Proportion of respondents rating current hygiene at 1 or 2 (Dissatisfied).
4. **Generate at Least 3 Meaningful Charts**:
   - Chart 1: Bar or column chart of current lunch sources.
   - Chart 2: Donut or pie chart showing customer willingness to pay tiers.
   - Chart 3: Clustered column chart comparing hygiene satisfaction against interest in a healthy subscription.
   - Ensure all charts have clear titles, axis labels, and data callouts.
5. **Write the Executive Findings Summary**:
   - Draft a 2-3 page summary (`PDF`) interpreting the data and recommending specific operational decisions for SwasthaBite.

### Deliverables
- Analysis workbook in `XLSX` or `CSV` format.
- Findings summary report in `PDF` with embedded charts and narrative.

### Acceptance Criteria
- Explicit declaration of dataset origin (supplied sample dataset vs. voluntary responses).
- Accurate statistical calculations and frequency distributions.
- Minimum of 3 clean, properly labeled charts.
- Actionable business interpretation directly tied to SwasthaBite's launch strategy.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Analysis workbook with calculations and pivot tables in XLSX or CSV',
                    'Data findings summary report in PDF with 3+ charts and narrative',
                ],
                'rubric' => [
                    ['criterion' => 'Data organization', 'title' => 'Data organization', 'points' => 20, 'maxScore' => 20, 'description' => 'Structure, cleanliness, and logical layout of the spreadsheet workbook.'],
                    ['criterion' => 'Calculation accuracy', 'title' => 'Calculation accuracy', 'points' => 25, 'maxScore' => 25, 'description' => 'Correct use of formulas, sums, percentages, averages, and cross-tabulations.'],
                    ['criterion' => 'Charts and visualization', 'title' => 'Charts and visualization', 'points' => 20, 'maxScore' => 20, 'description' => 'Clarity, visual appeal, axis labeling, and appropriateness of the 3+ generated charts.'],
                    ['criterion' => 'Interpretation', 'title' => 'Interpretation', 'points' => 25, 'maxScore' => 25, 'description' => 'Quality of strategic insights drawn from data regarding pricing, demand, and hygiene.'],
                    ['criterion' => 'Presentation', 'title' => 'Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Professional report formatting and clear data presentation.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Quantitative Data Analytics',
                    'team' => 'Business Strategy & Market Research',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.xlsx', '.xls', '.csv', '.pdf'],
                    'accepted_link_types' => ['sheets', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'SwasthaBite_Customer_Survey_Dataset_120.xlsx', 'title' => 'Survey Dataset 120 Responses (XLSX)', 'size' => '16 KB'],
                        ['filename' => 'SwasthaBite_Customer_Survey_Dataset_120.csv', 'title' => 'Survey Dataset 120 Responses (CSV)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Microsoft Support: Creating PivotTables to Analyze Data', 'url' => 'https://support.microsoft.com/en-us/office/create-a-pivottable-to-analyze-worksheet-data-a9a84538-bfe9-40a9-a8e9-f99134456576', 'type' => 'Technical Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 07 — Prepare a SWOT Analysis
            // =========================================================================
            [
                'id' => 'task_br_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Prepare a SWOT Analysis',
                'short_description' => 'Synthesize competitor intelligence, pricing models, and survey findings into a strategic 4-quadrant SWOT matrix and write an analytical narrative.',
                'background_context' => "Now that you have compiled competitor benchmarks and customer survey data, it is time to evaluate SwasthaBite Nepal's strategic positioning using a structured SWOT framework.\n\nSupervisor Note from Aayush Rijal:\n'Avoid superficial one-word entries like \"Competition\" or \"Good taste\". Ground every strength and weakness in operational reality—such as organic sourcing in Kavre, the logistics of returning reusable tiffin dabbas, and bootstrapped capital constraints. Connect opportunities and threats directly to Kathmandu's urban landscape, traffic realities, and health trends.'",
                'instructions' => "### Objective
Review the business scenario and previous research, identify internal strengths and weaknesses alongside external opportunities and threats, and author a strategic SWOT analysis.

### Supervisor Guidance
*\"A SWOT matrix is only as good as the actionable strategies it produces. After filling in the four quadrants, explain how SwasthaBite can use its strengths to capture market opportunities while shielding itself against threats like monsoon delivery delays.\"* — **Aayush Rijal, Lead Business Strategist**

### Step-by-Step Instructions
1. **Identify Internal Strengths**:
   - Direct farm partnerships in Kavre ensuring fresh organic vegetables.
   - Eco-friendly stainless steel tiffin dabba system eliminating single-use plastic.
   - Standardized, calorie-counted recipes designed by food technologists.
   - Lower overhead than high-rent full-service restaurants.
2. **Identify Internal Weaknesses**:
   - Limited bootstrapped seed capital (NPR 2,500,000).
   - Brand new brand without consumer recognition.
   - Reverse logistics burden of collecting, inspecting, and sanitizing reusable dabbas daily.
   - Narrow 75-minute lunch delivery window requiring precise dispatch timing.
3. **Identify External Opportunities**:
   - Rising health and fitness awareness in Kathmandu tech and banking corridors.
   - Deep dissatisfaction with oily office canteens and expensive app delivery surcharges.
   - Corporate HR employee wellness partnerships and subsidized lunch contracts.
4. **Identify External Threats**:
   - Aggressive voucher discounting and cash-burning promotions by major food delivery apps.
   - Unpredictable Kathmandu monsoon traffic jams and road infrastructure disruptions.
   - Seasonal volatility in raw organic vegetable prices.
5. **Develop the Strategic Narrative**:
   - Formulate actionable SO, WO, ST, and WT strategic recommendations.

### Deliverables
- SWOT Matrix and Strategic Narrative document in `PDF`, `DOCX`, `PNG`, or `PPTX`.

### Acceptance Criteria
- Complete 4-quadrant SWOT matrix populated with realistic, detailed points.
- Grounded in Kathmandu's operational and competitive context.
- Meaningful strategic narrative connecting internal capabilities to market dynamics.
- Professional presentation.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'SWOT matrix document in PDF, DOCX, PNG, or presentation format',
                    'Strategic narrative explaining implications for SwasthaBite Nepal',
                ],
                'rubric' => [
                    ['criterion' => 'Relevance of SWOT findings', 'title' => 'Relevance of SWOT findings', 'points' => 35, 'maxScore' => 35, 'description' => 'Realism, depth, and relevance of identified strengths, weaknesses, opportunities, and threats.'],
                    ['criterion' => 'Reasoning', 'title' => 'Reasoning', 'points' => 25, 'maxScore' => 25, 'description' => 'Logical rigor and strategic coherence in the analytical narrative.'],
                    ['criterion' => 'Evidence and context', 'title' => 'Evidence and context', 'points' => 20, 'maxScore' => 20, 'description' => 'Grounded in previously gathered competitor data, survey results, and Kathmandu operating conditions.'],
                    ['criterion' => 'Presentation', 'title' => 'Presentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Clarity of matrix layout, quadrant visualization, and professional writing.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Strategic Synthesis',
                    'team' => 'Business Strategy & Market Research',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx', '.png', '.pptx'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'SWOT_Analysis_Matrix_Template.docx', 'title' => 'SWOT Analysis Matrix Template (DOCX)', 'size' => '12 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'MindTools: Actionable SWOT Analysis Framework', 'url' => 'https://www.mindtools.com/pages/article/newTMC_05.htm', 'type' => 'Strategic Framework'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 08 — Identify Market Opportunities
            // =========================================================================
            [
                'id' => 'task_br_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Identify Market Opportunities',
                'short_description' => 'Formulate at least 3 distinct market opportunities for SwasthaBite, evaluate their commercial feasibility using a weighted decision matrix, and recommend a prioritized rollout order.',
                'background_context' => "Successful startups do not try to serve everyone on Day 1. They find a high-probability beachhead market where customer pain is acute and willingness to pay is high.\n\nSupervisor Note from Aayush Rijal:\n'Evaluate 3 concrete commercial opportunities: (A) Direct B2B Corporate Lunch Contracts with tech and banking firms; (B) Individual B2C Monthly Subscriptions in Lalitpur/Kathmandu office corridors; and (C) High-Protein Fitness Bowls partnered with urban gyms. Use our weighted scoring matrix to rank them by market demand, willingness to pay, competition level, and operational feasibility.'",
                'instructions' => "### Objective
Identify at least 3 distinct market opportunities for SwasthaBite, evaluate their customer relevance, competition, and operational feasibility, and recommend a prioritized rollout strategy.

### Supervisor Guidance
*\"Rank opportunities objectively using numbers, not just gut feelings. If an opportunity sounds exciting but requires 5 million rupees in kitchen equipment we don't have, its feasibility score must reflect that.\"* — **Aayush Rijal, Lead Business Strategist**

### Step-by-Step Instructions
1. **Define 3 Specific Market Opportunities**:
   - Opportunity A: *B2B Corporate Lunch Catering Partnerships* (Contracting directly with tech/banking offices to deliver 20-50 meals daily to a single corporate drop point).
   - Opportunity B: *Individual B2C 22-Day Monthly Subscriptions* (Direct delivery to individual office desks via digital ordering).
   - Opportunity C: *Gym & Fitness Center Nutrition Bowls* (Partnering with premier gyms in Jhamsikhel, Baluwatar, and Thamel for post-workout protein meals).
2. **Build the Opportunity Evaluation Matrix**:
   - Download *Market_Opportunity_Scoring_Matrix.xlsx*.
   - Score each opportunity (1 to 5 scale) on:
     - Market Demand & Customer Need (Weight: 25%)
     - Customer Willingness to Pay & Margin (Weight: 25%)
     - Low Competition & Market Differentiation (Weight: 25%)
     - Operational Feasibility with NPR 2.5M Seed Capital (Weight: 25%)
3. **Calculate Weighted Composite Scores**:
   - Determine which opportunity emerges as the primary beachhead.
4. **Draft Prioritization Recommendation**:
   - Write a 2-page memorandum (`PDF`) explaining why the winning opportunity should be pursued first, and how the other two fit into subsequent expansion phases.

### Deliverables
- Opportunity analysis spreadsheet (`XLSX` or Google Sheets link).
- Recommendation memorandum in `PDF` explaining the scoring rationale and prioritized roadmap.

### Acceptance Criteria
- Minimum of 3 well-defined, distinct market opportunities evaluated.
- Weighted scoring matrix with transparent criteria and calculations.
- Objective rationale explaining rankings based on data and capital constraints.
- Clear phased rollout recommendation.",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Opportunity analysis spreadsheet in XLSX or Google Sheets link',
                    'Opportunity recommendation summary memorandum in PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Opportunity identification', 'title' => 'Opportunity identification', 'points' => 25, 'maxScore' => 25, 'description' => 'Creativity, clarity, and market relevance of the 3 defined commercial opportunities.'],
                    ['criterion' => 'Evidence and reasoning', 'title' => 'Evidence and reasoning', 'points' => 30, 'maxScore' => 30, 'description' => 'Use of survey findings, competitor analysis, and sound economic logic to justify scores.'],
                    ['criterion' => 'Feasibility', 'title' => 'Feasibility', 'points' => 25, 'maxScore' => 25, 'description' => 'Realistic evaluation of startup resource constraints, delivery logistics, and capital limits.'],
                    ['criterion' => 'Prioritization and presentation', 'title' => 'Prioritization and presentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear executive memo structure, formula transparency, and polished presentation.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 5 — Opportunity Assessment',
                    'team' => 'Business Strategy & Market Research',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.xlsx', '.xls', '.pdf'],
                    'accepted_link_types' => ['sheets', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Market_Opportunity_Scoring_Matrix.xlsx', 'title' => 'Market Opportunity Scoring Matrix (XLSX)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Strategy+Business: Evaluating Market Opportunity Sizing', 'url' => 'https://www.strategy-business.com/article/00257', 'type' => 'Business Strategy'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 09 — Recommend a Market Entry Strategy
            // =========================================================================
            [
                'id' => 'task_br_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'Recommend a Market Entry Strategy',
                'short_description' => 'Author a comprehensive Go-to-Market (GTM) playbook detailing geographic launch clusters, pricing architecture, customer acquisition channels, delivery logistics, and risk contingencies.',
                'background_context' => "Our client is preparing to launch their pilot service. They need an operational roadmap answering: Where do we launch first? How do we acquire our first 100 subscribers? How do we deliver on time without food spoiling?\n\nSupervisor Note from Aayush Rijal:\n'Translate our research into an actionable 60-day launch playbook. Define the primary delivery zone (e.g. Kupondole, Pulchowk, Sanepa, and New Baneshwor), outline customer acquisition channels (direct HR presentations, LinkedIn health campaigns, WhatsApp Business bot), specify electric fleet delivery logistics, and define clear mitigation plans for the top 3 operational risks.'",
                'instructions' => "### Objective
Formulate a practical market entry recommendation for SwasthaBite Nepal covering target segments, pricing strategy, distribution logistics, risk management, and key performance indicators.

### Supervisor Guidance
*\"A strategy that looks good on paper but cannot survive Kathmandu traffic or monsoon rain is useless. Give our client practical, step-by-step guidance they can execute tomorrow morning with their NPR 2.5M seed capital.\"* — **Aayush Rijal, Lead Business Strategist**

### Step-by-Step Instructions
1. **Select the Primary Launch Cluster**:
   - Focus on Kupondole, Pulchowk, Sanepa (Lalitpur) and New Baneshwor (Kathmandu).
   - Detail geographic boundaries and why this cluster maximizes delivery efficiency.
2. **Define Pricing & Promotional Architecture**:
   - Confirm retail price points (Active Thali at NPR 280, High-Protein Bowl at NPR 350).
   - Outline launch incentives (15% introductory discount on 5-Day Weekly Trial Passes).
   - Detail the refundable deposit mechanism for reusable stainless steel tiffins (e.g., NPR 300 deposit).
3. **Specify Customer Acquisition & Marketing Channels**:
   - Direct B2B outreach: Free lunch tasting sessions for corporate office managers and HR leads.
   - Digital marketing: Geo-targeted LinkedIn and Instagram campaigns highlighting hygiene, calories, and eco-packaging.
   - Ordering channels: Streamlined WhatsApp Business automated ordering and mobile-friendly web catalog.
4. **Detail Logistics & Delivery Operations**:
   - Electric two-wheeler fleet (Yatri / NIU scooters) with insulated thermal food carriers.
   - Strict batching schedule: Kitchen dispatch by 11:30 AM, delivery window between 12:00 PM and 1:15 PM.
5. **Formulate Risk Management & Contingency Protocols**:
   - Risk 1: Traffic congestion causing delivery delays -> Mitigation: Dedicated zoning within 3 km radii.
   - Risk 2: Loss or damage to stainless steel tiffins -> Mitigation: QR-code laser engraving on each dabba.
   - Risk 3: Ingredient cost inflation -> Mitigation: Fixed-price seasonal contracts with Kavre farming cooperatives.
6. **Define 60-Day Success KPIs**:
   - Number of active monthly subscribers (Target: 150 by Day 60).
   - On-time delivery rate (Target: 98%).
   - Monthly subscription renewal rate (Target: 70%+).

### Deliverables
- Market Entry Strategy Playbook in `PDF` or `DOCX` format.
- Optional executive presentation deck (`PPTX` or Google Slides link).

### Acceptance Criteria
- Clear, actionable 60-day Go-To-Market execution plan.
- Well-reasoned pricing, distribution, and customer acquisition channels.
- Practical mitigation strategies for top 3 operational and logistical risks.
- Measurable 60-day KPIs aligned with startup goals.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Market entry strategy playbook in PDF or DOCX',
                    'Optional executive slide deck (PPTX or presentation link)',
                ],
                'rubric' => [
                    ['criterion' => 'Strategic relevance', 'title' => 'Strategic relevance', 'points' => 25, 'maxScore' => 25, 'description' => 'Alignment of the launch plan with customer research, competitive dynamics, and brand identity.'],
                    ['criterion' => 'Feasibility', 'title' => 'Feasibility', 'points' => 25, 'maxScore' => 25, 'description' => 'Operational practicality considering Kathmandu geography, electric logistics, and seed budget.'],
                    ['criterion' => 'Marketing and pricing reasoning', 'title' => 'Marketing and pricing reasoning', 'points' => 20, 'maxScore' => 20, 'description' => 'Coherence of acquisition channels, trial promotions, and pricing structure.'],
                    ['criterion' => 'Risk analysis', 'title' => 'Risk analysis', 'points' => 15, 'maxScore' => 15, 'description' => 'Identification and actionable mitigation of top logistical, financial, and product risks.'],
                    ['criterion' => 'Presentation', 'title' => 'Presentation', 'points' => 15, 'maxScore' => 15, 'description' => 'Professional playbook structure, clarity, and executive-level formatting.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 5 — Go-to-Market Playbook',
                    'team' => 'Business Strategy & Market Research',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.pptx'],
                    'accepted_link_types' => ['slides', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Market_Entry_Strategy_Playbook_Template.docx', 'title' => 'Market Entry Strategy Playbook Template (DOCX)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Andreessen Horowitz: Go-To-Market Strategy for Startups', 'url' => 'https://a16z.com/growth/go-to-market/', 'type' => 'Executive Strategy'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 10 — Final Market Research Report
            // =========================================================================
            [
                'id' => 'task_br_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'Final Market Research Report',
                'short_description' => 'Synthesize all 6 weeks of research into a formal 13-section executive Market Feasibility Report and supporting master research workbook for SwasthaBite Nepal\'s leadership.',
                'background_context' => "The capstone milestone of your internship! You will assemble your findings, competitor matrices, survey analyses, SWOT evaluations, and launch recommendations into a unified, formal consulting report.\n\nSupervisor Note from Aayush Rijal:\n'This final report is your premier portfolio deliverable. Executives at SwasthaBite and potential angel investors will review this document to decide whether to fund the startup. Ensure all 13 required sections are covered, include your data charts, cite public sources, and present a cohesive, defensible business verdict.'",
                'instructions' => "### Objective
Prepare a formal, comprehensive Market Research Report combining your work from earlier assignments into an executive consulting deliverable.

### Supervisor Guidance
*\"Connect all pieces into a logical narrative. Your executive summary should summarize the entire business case in one page. Your findings must connect directly to earlier assignments without forcing the reader to hunt through disconnected files. This report belongs in your professional Skill Passport!\"* — **Aayush Rijal, Lead Business Strategist**

### Required Report Structure (13 Mandatory Sections)
1. **Executive Summary** (1-page overview of opportunity, findings, and recommendations)
2. **Business Background & Problem Statement** (SwasthaBite Nepal context and the Kathmandu lunch dilemma)
3. **Research Objectives & Scope** (Hypotheses, research questions, and geographic boundaries)
4. **Research Methodology** (Competitor profiling approach, survey design, data hygiene, and ethical safeguards)
5. **Competitor Analysis & Benchmarking** (Platforms, canteens, boutique kitchens, and tiffin providers)
6. **Customer Personas & Target Audience** (The Busy Tech Professional and Corporate Banking Executive)
7. **Survey Results & Quantitative Data Analysis** (Analysis of 120 respondents with at least 3 embedded charts)
8. **Strategic SWOT Analysis** (4-quadrant matrix accompanied by an analytical narrative)
9. **Market Opportunity Assessment** (Weighted decision matrix evaluating B2B contracts, individual passes, and gym bowls)
10. **Recommended Market Entry Strategy & 60-Day Roadmap** (Launch cluster, pricing, channels, and electric logistics)
11. **Risks, Limitations & Contingency Planning** (Logistical, operational, and financial mitigations)
12. **Conclusion & Strategic Next Steps** (Final commercial verdict and phased rollout guidance)
13. **References & Source List** (Full citation of public websites, menus, and dataset references)

### Deliverables
- Final Market Research Report in `PDF` format (12-20 pages).
- Master Supporting Research Workbook in `XLSX` (combining competitor benchmarks, survey data, and opportunity scoring).
- Relevant survey or research links (optional).
- Optional presentation slide deck (`PPTX` or presentation link).

### Acceptance Criteria
- All 13 mandatory sections covered thoroughly and professionally.
- Integration of verified competitor data and quantitative survey charts.
- Coherent, evidence-based Go-to-Market recommendations.
- Impeccable professional formatting, typography, and citation of sources.
- Passing score: 60 / 100 marks.",
                'estimated_hours' => '8-12 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Comprehensive Final Market Research Report in PDF (13 mandatory sections)',
                    'Master supporting research spreadsheet workbook in XLSX',
                    'Optional executive slide deck or relevant research links',
                ],
                'rubric' => [
                    ['criterion' => 'Research completeness', 'title' => 'Research completeness', 'points' => 20, 'maxScore' => 20, 'description' => 'Thorough coverage of all 13 required sections from executive summary to references.'],
                    ['criterion' => 'Quality of evidence', 'title' => 'Quality of evidence', 'points' => 20, 'maxScore' => 20, 'description' => 'Grounded in empirical survey findings, realistic competitor benchmarks, and cited sources.'],
                    ['criterion' => 'Analysis and interpretation', 'title' => 'Analysis and interpretation', 'points' => 20, 'maxScore' => 20, 'description' => 'Logical rigor in connecting data to SWOT, opportunity scoring, and customer personas.'],
                    ['criterion' => 'Practical recommendations', 'title' => 'Practical recommendations', 'points' => 20, 'maxScore' => 20, 'description' => 'Actionability, financial feasibility, and strategic clarity of the 60-day launch playbook.'],
                    ['criterion' => 'Professional presentation and references', 'title' => 'Professional presentation and references', 'points' => 20, 'maxScore' => 20, 'description' => 'Executive-level formatting, clean chart graphics, and formal citation of references.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 6 — Capstone Executive Delivery',
                    'team' => 'Business Strategy & Market Research',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.xlsx', '.zip', '.pptx'],
                    'accepted_link_types' => ['drive', 'sheets', 'slides', 'forms'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Final_Market_Research_Report_Template.docx', 'title' => 'Final Market Research Report Template (DOCX)', 'size' => '16 KB'],
                        ['filename' => 'SwasthaBite_Customer_Survey_Dataset_120.xlsx', 'title' => 'Survey Dataset 120 Responses (XLSX)', 'size' => '16 KB'],
                        ['filename' => 'SwasthaBite_Nepal_Business_Brief.pdf', 'title' => 'SwasthaBite Client Business Brief (PDF)', 'size' => '18 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'UNC Writing Center: Writing Professional Executive Reports', 'url' => 'https://writingcenter.unc.edu/tips-and-tools/business-reports/', 'type' => 'Professional Writing'],
                    ],
                ],
            ],
        ];
    }
}
