<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DigitalMarketingCurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds to install the complete 10-assignment Digital Marketing & Growth Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Locate and update the Digital Marketing Internship record
            $internship = Internship::where('id', 'int_mkt_05')
                ->orWhere('slug', 'digital-marketing-internship')
                ->first();

            if (!$internship) {
                $internship = new Internship();
                $internship->id = 'int_mkt_05';
            }

            $internship->fill([
                'title' => 'Digital Marketing & Growth',
                'slug' => 'digital-marketing-internship',
                'discipline' => 'Digital Marketing & Growth',
                'level' => 'Beginner',
                'academic_tier' => 'bachelor',
                'target_audience' => 'Students interested in marketing, business, communications, and digital media',
                'estimated_duration' => '6 weeks',
                'weekly_effort' => '6–8 hours per week',
                'total_tasks' => 10,
                'status' => 'published',
                'featured' => true,
                'is_featured' => true,
                'recommended' => true,
                'final_project_title' => 'Pahadi Naturals Comprehensive Digital Marketing & Growth Strategy',
                'instructor_name' => 'Er. Pooja Adhikari',
                'instructor_title' => 'Lead Digital Marketing Strategist & Growth Practice Lead',
                'instructor_organization' => 'Himalayan Digital Growth Agency (HDGA)',
                'short_description' => 'A practical 6-week digital marketing virtual internship executing an authentic growth strategy for Nepali brand Pahadi Naturals at Himalayan Digital Growth Agency.',
                'description' => 'An immersive 6-week virtual digital marketing agency internship at the Himalayan Digital Growth Agency (HDGA). As a Junior Digital Marketing & Growth Associate, you will develop an end-to-end multi-channel marketing strategy for fictional client Pahadi Naturals—a handcrafted, zero-waste Himalayan botanical personal-care brand based in Pokhara and Kathmandu. Guided by lead strategist Er. Pooja Adhikari, you will translate business briefs into measurable SMART marketing objectives, evaluate real public competitors, build research-informed buyer personas, design 30-day content calendars and visual social concepts in Canva, perform free on-page SEO keyword research, architect organic community engagement playbooks, design measurable growth experiments with hypothetical budgets, audit and analyze a 60-row simulated campaign analytics dataset, and deliver an executive boardroom-ready marketing strategy and slide deck.',
                'learning_outcomes' => [
                    'Translate client business requirements into measurable SMART digital marketing objectives and KPI scorecards',
                    'Conduct ethical market research and competitor benchmarking using public evidence without speculating on private data',
                    'Build detailed customer personas, brand value propositions, positioning statements, and core messaging frameworks',
                    'Design multi-channel content pillars, editorial workflows, and realistic 30-day social media publishing calendars',
                    'Create publication-ready visual social media concepts, persuasive captions, and short-form video Reel storyboards',
                    'Execute keyword research, search intent categorization, and on-page SEO metadata optimization for high-converting landing pages',
                    'Develop community management guidelines, customer response protocols, and strict policies against deceptive marketing tactics',
                    'Architect integrated campaigns with hypothetical budget allocations and rigorous creative A/B testing experiment plans',
                    'Audit raw marketing datasets, identify intentional data anomalies, calculate core metrics (Reach, CTR, Engagement Rate, Conversion Rate), and formulate evidence-based recommendations',
                    'Synthesize multi-channel growth strategies into an executive boardroom report and conference-grade slide deck for your Skill Passport portfolio',
                ],
                'prerequisites' => [
                    'Basic digital literacy, familiarity with popular social platforms (Instagram, TikTok, Facebook), and web navigation skills',
                    'Creative communication, analytical curiosity, and an interest in consumer psychology and brand growth',
                    'Access to a computer with an internet browser and free tools (Canva Free, Google Docs/Sheets, CapCut Free). Programming and paid advertising subscriptions are strictly NOT required.',
                ],
                'next_task_id' => 'task_mkt_01',
                'next_task_title' => 'Assignment 1: Client Brief and Digital Marketing Objectives',
            ]);
            $internship->save();

            // 2. Define the exact 10 curriculum milestones
            $curriculum = $this->getCurriculumData($internship->id);
            $newCurriculumIds = array_column($curriculum, 'id');

            foreach ($curriculum as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // Clean up obsolete tasks (e.g. task_dm_01 .. task_dm_24) with no submissions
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
     * Complete 10-assignment curriculum data for Himalayan Digital Growth Agency & Pahadi Naturals.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // ASSIGNMENT 01 — Client Brief and Digital Marketing Objectives
            // =========================================================================
            [
                'id' => 'task_mkt_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Client Brief and Digital Marketing Objectives',
                'short_description' => 'Review the Pahadi Naturals brand dossier, analyze products and channels, identify core marketing bottlenecks, formulate 3 SMART marketing objectives, and select appropriate KPIs.',
                'background_context' => "Welcome to the Himalayan Digital Growth Agency (HDGA)! You have joined our client services practice in Putalisadak, Kathmandu as a Junior Digital Marketing & Growth Associate.\n\nSupervisor Guidance from Er. Pooja Adhikari (Lead Digital Marketing Strategist):\n'Welcome to the growth team! In professional digital marketing, campaigns never start with random social posts or boosted ads. We start by deeply understanding the client's commercial reality. Pahadi Naturals is an artisan Nepali startup with beloved natural products—like stinging nettle shampoo bars and Jumla apricot face oil—but they have minimal digital brand awareness and uncoordinated marketing. Your first assignment is to review our client onboarding dossier, isolate their core marketing problem, establish three measurable SMART objectives, and create a foundational KPI selection matrix.'",
                'instructions' => "### Objective
Analyze the fictional Pahadi Naturals client brief, identify commercial and digital marketing bottlenecks, formulate three measurable SMART objectives across awareness, acquisition, and retention, and construct a KPI selection matrix.

### Supervisor Guidance
*\"A vague goal like 'get more followers' will fail your client. A professional marketer states: 'Increase organic Instagram reach by 75% across Kathmandu and Pokhara demographics within 60 days to expand top-of-funnel consideration.' Precision in your objectives establishes accountability.\"* — **Er. Pooja Adhikari, Lead Digital Marketing Strategist**

### Step-by-Step Instructions
1. **Review Brand & Catalog Overview**:
   - Study the Pahadi Naturals brand story, mission, and 5 core products (Himalayan Nettle Shampoo Bar, Jumla Apricot Kernel Moisturizer, Mountain Honey Lip Balm, Hemp Clarifying Serum, Rhododendron Herbal Soap).
   - Review current sales channels: in-person popups in Jhamsikhel/Lakeside, manual Instagram DMs, and an underperforming Shopify storefront.
2. **Define the Marketing Problem Statement**:
   - Write a structured 150-word problem statement explaining why high physical customer satisfaction has failed to translate into digital scale.
3. **Formulate Three SMART Marketing Objectives**:
   - Objective 1 (Awareness / Top-of-Funnel): Specific, measurable reach and impressions growth target.
   - Objective 2 (Traffic & Acquisition / Middle-of-Funnel): Measurable monthly qualified website sessions target.
   - Objective 3 (Retention & Community / Bottom-of-Funnel): Measurable email subscriber list growth and engagement rate target.
4. **Construct the KPI Selection Matrix**:
   - Map each objective to specific tracking metrics (Impressions, Engagement Rate, Website Sessions, Email Open Rate), data sources (Meta Insights, GA4, Mailchimp), current baseline, and 60-day targets.
5. **Author Client Briefing Memorandum**:
   - Synthesize your findings into a 2-page executive client brief document.

### Deliverables
- Client Brief Analysis & Product Catalog Review
- Formulated Marketing Problem Statement
- Three Measurable SMART Marketing Objectives
- KPI Selection & Tracking Matrix

### Accepted Formats
PDF, DOCX, XLSX, PPTX.

### Acceptance Criteria
- Thorough analysis of all 5 Pahadi Naturals products and existing distribution channels.
- Clear, evidence-based marketing problem statement grounded in the client scenario.
- All 3 marketing objectives meet strict SMART criteria with realistic timelines and metrics.
- Complete KPI selection table connecting funnel stages to specific data tools.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Client Brief Analysis & Product Catalog Review in DOCX or PDF',
                    'Marketing Problem Statement in DOCX or PDF',
                    'Three Measurable SMART Marketing Objectives in DOCX or PDF',
                    'KPI Selection & Tracking Matrix in XLSX or DOCX',
                ],
                'rubric' => [
                    ['criterion' => 'Client Understanding & Business Context', 'title' => 'Client Understanding & Business Context', 'points' => 25, 'maxScore' => 25, 'description' => 'Comprehension of Pahadi Naturals business model, product line, and distribution challenges.'],
                    ['criterion' => 'Marketing Problem Definition', 'title' => 'Marketing Problem Definition', 'points' => 25, 'maxScore' => 25, 'description' => 'Precision in identifying the root causes of the digital discovery and conversion disconnect.'],
                    ['criterion' => 'SMART Marketing Objectives Formulation', 'title' => 'SMART Marketing Objectives Formulation', 'points' => 30, 'maxScore' => 30, 'description' => 'Formulation of three distinct, measurable, realistic objectives across the customer journey.'],
                    ['criterion' => 'KPI Alignment & Measurement Logic', 'title' => 'KPI Alignment & Measurement Logic', 'points' => 20, 'maxScore' => 20, 'description' => 'Direct logical linkage between chosen metrics, tracking tools, baselines, and milestone targets.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Client Brief & Objectives',
                    'team' => 'Digital Marketing & Growth',
                    'requires_file' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc', '.xlsx', '.csv', '.pptx', '.png', '.jpg', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Pahadi_Naturals_Marketing_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Brand Brief (PDF)', 'size' => '14 KB'],
                        ['filename' => 'Pahadi_Naturals_Client_Brief_and_Marketing_Objectives_Template.docx', 'title' => 'Client Brief & Objectives Template (DOCX)', 'size' => '3 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'HubSpot Academy: Setting SMART Marketing Goals', 'url' => 'https://academy.hubspot.com/lessons/setting-marketing-goals', 'type' => 'Video Lesson'],
                        ['title' => 'Google Digital Garage: Fundamentals of Digital Marketing', 'url' => 'https://learndigital.withgoogle.com/digitalgarage', 'type' => 'Course Module'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 02 — Market Research and Competitor Analysis
            // =========================================================================
            [
                'id' => 'task_mkt_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Market Research and Competitor Analysis',
                'short_description' => 'Define the target market, evaluate real public personal-care competitors in Nepal (Juas, Wild Earth, Urban Yeti), identify market white space, and document verified sources.',
                'background_context' => "Effective marketing requires understanding who else is competing for your audience's attention and budget.\n\nSupervisor Guidance from Er. Pooja Adhikari:\n'Do not guess what competitors are doing! Examine public digital channels for established Nepali personal-care brands: Wild Earth Nepal, Juas, Urban Yeti, and mass-market imports. Compare their product offerings, price points, social content styles, and customer reviews. Where are they strong? Where are they weak? That whitespace is where Pahadi Naturals can win.'",
                'instructions' => "### Objective
Conduct an evidence-based competitor analysis of the natural personal-care market in Nepal, evaluate 4 distinct competitor profiles across positioning, pricing, content, and distribution, identify market differentiation opportunities, and compile an authentic source attribution log.

### Step-by-Step Instructions
1. **Define the Natural Personal-Care Target Market in Nepal**:
   - Detail market demographics, urban consumer shifts toward clean beauty, and concerns regarding chemical additives.
2. **Benchmark 4 Competitors Using Public Information**:
   - Competitor 1 (Wild Earth Nepal): Premium aromatherapy and heritage wellness brand.
   - Competitor 2 (Juas Nepal): Cold-pressed health oils and superfood lifestyle brand.
   - Competitor 3 (Urban Yeti): Youth-focused natural men grooming brand.
   - Competitor 4 (Mass-Market Commercial Brands): Conventional sulfate-based synthetic products.
3. **Analyze Comparative Dimensions**:
   - Compare price points (NPR), primary social channels, observed posting frequency, visual aesthetic, content themes, strengths, and weaknesses.
4. **Identify Pahadi Naturals Strategic Whitespace**:
   - Articulate the unique opportunity: Combining 100% plastic-free solid formulations (shampoo bars), indigenous Himalayan herbs, and accessible everyday pricing (NPR 250-850).
5. **Compile Evidence and Source Attribution**:
   - Record exact URLs, channels, and observation dates. Do not invent sales figures or private internal metrics.

### Deliverables
- Competitor Comparison Spreadsheet (XLSX)
- Target Audience & Market Overview Summary (DOCX or PDF)
- Strategic Market Whitespace & Differentiation Memo (DOCX or PDF)
- Source Citation & Observation Evidence Log (DOCX or PDF)

### Accepted Formats
PDF, DOCX, XLSX.

### Acceptance Criteria
- Structured comparison of at least 4 competitors across at least 8 dimensions.
- Grounded solely in verifiable public information; zero invented financial metrics.
- Clear identification of Pahadi Naturals market whitespace and differentiation wedge.
- Complete source citation log with dates and public URLs.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Competitor Comparison Spreadsheet in XLSX',
                    'Target Audience & Market Overview Summary in DOCX or PDF',
                    'Strategic Market Whitespace Memo in DOCX or PDF',
                    'Source Citation & Observation Evidence Log in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Competitor Selection & Comparative Analysis', 'title' => 'Competitor Selection & Comparative Analysis', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehensive benchmarking across positioning, pricing, channels, and observed content.'],
                    ['criterion' => 'Target Audience Insights & Market Opportunity', 'title' => 'Target Audience Insights & Market Opportunity', 'points' => 25, 'maxScore' => 25, 'description' => 'Quality of market context and understanding of urban Nepali consumer preferences.'],
                    ['criterion' => 'Strategic Differentiation & Whitespace', 'title' => 'Strategic Differentiation & Whitespace', 'points' => 25, 'maxScore' => 25, 'description' => 'Clarity and feasibility of Pahadi Naturals competitive wedge.'],
                    ['criterion' => 'Research Integrity & Source Citation', 'title' => 'Research Integrity & Source Citation', 'points' => 20, 'maxScore' => 20, 'description' => 'Ethical sourcing, verifiable public citations, observation dates, and absence of speculative data.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 1 — Competitor Research',
                    'team' => 'Digital Marketing & Growth',
                    'requires_file' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc', '.xlsx', '.csv', '.pptx', '.png', '.jpg', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Pahadi_Naturals_Competitor_Analysis_Workbook.xlsx', 'title' => 'Competitor Analysis Workbook (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'Pahadi_Naturals_Marketing_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Brand Brief (PDF)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'HubSpot: How to Conduct a Competitive Analysis', 'url' => 'https://blog.hubspot.com/marketing/competitive-analysis-kit', 'type' => 'Guide'],
                        ['title' => 'Shopify: Competitive Analysis for E-commerce', 'url' => 'https://www.shopify.com/blog/competitive-analysis', 'type' => 'Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 03 — Customer Personas and Marketing Positioning
            // =========================================================================
            [
                'id' => 'task_mkt_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Customer Personas and Marketing Positioning',
                'short_description' => 'Segment potential buyers, create two evidence-informed fictional personas (Ananya & Roshan), craft a value proposition, brand positioning statement, and core messaging framework.',
                'background_context' => "If you try to speak to everyone, you speak to no one.\n\nSupervisor Guidance from Er. Pooja Adhikari:\n'In marketing, buyer personas bring customer data to life. You will craft two distinct, hypothetical customer personas for Pahadi Naturals: Eco-Conscious Ananya (who prioritizes plastic-free zero-waste living and ingredient transparency) and Pragmatic Professional Roshan (who wants simple, non-greasy anti-smog skincare that works in 2 minutes). Then, craft a compelling value proposition and brand positioning statement that resonate directly with their motivations and resolve their objections.'",
                'instructions' => "### Objective
Develop two evidence-informed hypothetical customer personas, write a crisp value proposition, articulate a formal brand positioning statement, and build a 4-pillar messaging framework.

### Step-by-Step Instructions
1. **Develop Persona 1 (Eco-Conscious Ananya)**:
   - Demographic profile (age, occupation, location in urban Nepal).
   - Psychographics, daily digital lifestyle, values, skincare frustrations (greenwashing, plastic bottles).
   - Motivations to choose Pahadi Naturals and potential buying objections with proposed rebuttals.
2. **Develop Persona 2 (Pragmatic Urban Roshan)**:
   - Demographic profile (busy tech professional in Kathmandu).
   - Daily habits, grooming challenges (winter smog, motorbike dust, dry skin).
   - Product alignment (Jumla Apricot face oil as all-in-one moisturizer/aftershave) and ease of online ordering.
3. **Formulate the Brand Value Proposition**:
   - Write a clear, 2-sentence value proposition articulating the target, benefit, and distinct difference.
4. **Draft the Brand Positioning Statement**:
   - Structure: *Among [category], Pahadi Naturals is the only [brand type] that [unique benefit] because [reason to believe].*
5. **Establish the Core Messaging Framework**:
   - Define messaging pillars: Purity & Provenance, Zero-Waste Living, Honest Simplicity, Community Empowerment.

### Deliverables
- Two Comprehensive Customer Persona Profiles (DOCX, PDF, or visual format)
- Value Proposition Statement Document
- Brand Positioning Statement
- 4-Pillar Core Messaging Framework

### Accepted Formats
PDF, DOCX, PPTX, PNG.

### Acceptance Criteria
- Personas clearly labeled as hypothetical profiles informed by market research.
- Clear articulation of pain points, media habits, motivations, and objection rebuttals.
- Distinct, customer-centric value proposition and formal positioning statement.
- Four actionable messaging pillars with tone-of-voice guidelines.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Two Customer Persona Profiles in DOCX or PDF',
                    'Value Proposition & Brand Positioning Statement in DOCX or PDF',
                    'Core Messaging Framework in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Persona Depth & Psychological Empathy', 'title' => 'Persona Depth & Psychological Empathy', 'points' => 30, 'maxScore' => 30, 'description' => 'Realism and granularity of motivations, pain points, daily habits, and objections.'],
                    ['criterion' => 'Value Proposition & Problem-Solution Fit', 'title' => 'Value Proposition & Problem-Solution Fit', 'points' => 25, 'maxScore' => 25, 'description' => 'Clarity and persuasiveness of the core value proposition for urban Nepali consumers.'],
                    ['criterion' => 'Brand Positioning Statement Clarity', 'title' => 'Brand Positioning Statement Clarity', 'points' => 25, 'maxScore' => 25, 'description' => 'Correct formal structure, distinct competitive wedge, and compelling reason to believe.'],
                    ['criterion' => 'Messaging Framework & Voice Alignment', 'title' => 'Messaging Framework & Voice Alignment', 'points' => 20, 'maxScore' => 20, 'description' => 'Coherence of 4 messaging pillars and alignment with Pahadi Naturals brand voice.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Personas & Positioning',
                    'team' => 'Digital Marketing & Growth',
                    'requires_file' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc', '.xlsx', '.csv', '.pptx', '.png', '.jpg', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Pahadi_Naturals_Customer_Personas_and_Positioning_Framework.docx', 'title' => 'Customer Personas & Positioning Framework (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'Pahadi_Naturals_Marketing_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Brand Brief (PDF)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'HubSpot: Make My Persona Tool & Guide', 'url' => 'https://www.hubspot.com/make-my-persona', 'type' => 'Interactive Tool'],
                        ['title' => 'Coursera: Brand Positioning Fundamentals', 'url' => 'https://www.coursera.org/articles/brand-positioning', 'type' => 'Article'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 04 — Content Strategy and Marketing Calendar
            // =========================================================================
            [
                'id' => 'task_mkt_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Content Strategy and Marketing Calendar',
                'short_description' => 'Establish multi-channel content pillars, map content formats to funnel stages, create a comprehensive 30-day editorial publishing calendar, and tie every post to measurable KPIs.',
                'background_context' => "Consistency and strategy turn social media followers into loyal customers.\n\nSupervisor Guidance from Er. Pooja Adhikari:\n'In marketing agencies, random posting is prohibited. We organize content around strategic pillars: Education, Zero-Waste Lifestyle, Behind-the-Scenes/Farmer Community, and Product Spotlights. For Assignment 4, you will architect a full 30-day multi-channel calendar across Instagram, TikTok, Facebook, and the brand blog, explaining the strategic timing and KPI for each post.'",
                'instructions' => "### Objective
Develop a 4-pillar content strategy and construct an actionable 30-day content marketing calendar detailing publishing cadence, formats, post hooks, calls to action, and mapped performance KPIs.

### Step-by-Step Instructions
1. **Define 4 Strategic Content Pillars**:
   - Pillar 1 (Provenance & Botany): Exploring Himalayan herbs (Sisnoo, Apricot kernel, Hemp seed).
   - Pillar 2 (Zero-Waste & Eco-Living): Practical plastic-free bathroom tips and sustainability hacks.
   - Pillar 3 (Honest Education & Demos): Step-by-step skincare routines, lathering demos, mythbusting.
   - Pillar 4 (Community & Farmer Stories): Spotlights on women harvesting cooperatives in Jumla and Dolakha.
2. **Channel Strategy & Format Allocation**:
   - Instagram: Carousels (high saves), Reels (discovery), Stories (daily polls & Q&A).
   - TikTok: ASMR soap cutting, behind-the-scenes handcrafting, relatable humor.
   - Blog / Website: In-depth SEO guides on herbal haircare and skincare.
3. **Build the 30-Day Content Calendar (XLSX)**:
   - Structure table: Day (1-30), Day of Week, Content Pillar, Platform, Format, Hook / Headline, Core Message & CTA, Visual Creative Concept, Mapped KPI.
4. **Content-to-Objective Mapping Document**:
   - Author a 2-page strategy document explaining how this calendar drives the 3 SMART objectives formulated in Task 1.

### Deliverables
- Content Strategy & Pillar Architecture Document (DOCX or PDF)
- Complete 30-Day Multi-Channel Content Calendar (XLSX)
- Content-to-Objective Mapping & Scheduling Rationale Memo (DOCX or PDF)

### Accepted Formats
PDF, DOCX, XLSX, PPTX.

### Acceptance Criteria
- Full 30-day schedule with diverse content formats and clear daily hooks.
- Balanced distribution across the 4 content pillars; no excessive hard-selling.
- Every post mapped to an explicit marketing objective and KPI.
- Professional spreadsheet formatting with clear labels and logical sequencing.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Content Strategy Document in DOCX or PDF',
                    '30-Day Content Calendar in XLSX',
                    'Content-to-Objective Mapping Memo in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Content Pillar Architecture & Balance', 'title' => 'Content Pillar Architecture & Balance', 'points' => 25, 'maxScore' => 25, 'description' => 'Structure and balance of educational, lifestyle, community, and product pillars.'],
                    ['criterion' => 'Channel Strategy & Format Alignment', 'title' => 'Channel Strategy & Format Alignment', 'points' => 25, 'maxScore' => 25, 'description' => 'Appropriateness of content formats (Reels, Carousels, Stories, Blogs) to platform strengths.'],
                    ['criterion' => '30-Day Calendar Realism & Cadence', 'title' => '30-Day Calendar Realism & Cadence', 'points' => 30, 'maxScore' => 30, 'description' => 'Feasibility of posting cadence, quality of post hooks, and actionable creative concepts.'],
                    ['criterion' => 'Objective & KPI Mapping', 'title' => 'Objective & KPI Mapping', 'points' => 20, 'maxScore' => 20, 'description' => 'Direct alignment between individual posts and measurable marketing outcomes.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 2 — Content Strategy & Calendar',
                    'team' => 'Digital Marketing & Growth',
                    'requires_file' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc', '.xlsx', '.csv', '.pptx', '.png', '.jpg', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Pahadi_Naturals_30_Day_Content_Calendar_and_Pillars.xlsx', 'title' => '30-Day Content Calendar & Pillars (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'Pahadi_Naturals_Marketing_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Brand Brief (PDF)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'HubSpot: How to Create a Social Media Calendar', 'url' => 'https://blog.hubspot.com/marketing/how-to-create-a-social-media-content-calendar-tip-templates', 'type' => 'Guide'],
                        ['title' => 'Buffer: The Complete Guide to Content Pillars', 'url' => 'https://buffer.com/resources/content-pillars/', 'type' => 'Article'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 05 — Social Media Content Creation
            // =========================================================================
            [
                'id' => 'task_mkt_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Social Media Content Creation',
                'short_description' => 'Produce practical social creatives using free tools (Canva/CapCut): design three post concepts, write persuasive captions with CTAs, develop a 20-second Reel storyboard, and review truth-in-advertising standards.',
                'background_context' => "Great strategy requires standout creative execution.\n\nSupervisor Guidance from Er. Pooja Adhikari:\n'Now you move from planning into creative production. Using free tools like Canva, produce three high-impact visual post concepts: an Educational Carousel detailing shampoo chemical red flags, an Aesthetic Flatlay showcasing Jumla Apricot Oil, and a 20-second Reel storyboard with scene-by-scene script. Ensure your captions include engaging hooks and clear calls to action, and verify all claims comply with truth-in-advertising guidelines.'",
                'instructions' => "### Objective
Create three publication-grade social media post designs, author persuasive accompanying captions with localized hashtags and CTAs, draft a 20-second short-form video Reel storyboard, and document an accessibility and ethical marketing review.

### Step-by-Step Instructions
1. **Design Post 1 (Educational Carousel for Instagram)**:
   - Theme: '3 Chemical Red Flags in Commercial Shampoo (And the Himalayan Alternative)'.
   - Concept: 5-slide visual sequence with bold typography on earthy sage/slate tones.
2. **Design Post 2 (Product Aesthetic Flatlay for Instagram/Facebook)**:
   - Theme: 'Kathmandu Winter Smog Defense: 3 Drops of Jumla Apricot Oil'.
   - Concept: Natural stone texture, morning sunlight, amber glass bottle, minimalist elegance.
3. **Draft Three Caption Sets**:
   - Include attention-grabbing first-line hooks, concise body copy emphasizing benefits, localized hashtags (#PahadiNaturals #ZeroWasteNepal), and clear CTAs (e.g. 'Comment NETTLE for link', 'Tap bio to order').
4. **Develop Short-Form Video / Reel Storyboard (TikTok/Instagram)**:
   - 20-second script broken into second-by-second scenes (Hook, Problem, Transformation/Crafting, Product Reveal, CTA).
   - Audio suggestion, camera angles, text overlays, and spoken script.
5. **Conduct Accessibility & Ethical Review**:
   - Check color contrast (WCAG AA ratio), write descriptive alt-text for images, and confirm zero misleading medical or cure claims.

### Deliverables
- Three Social Media Post Visual Designs (PNG, JPG, or PDF export from Canva)
- Three Persuasive Captions with Calls-to-Action (DOCX or PDF)
- 20-Second Short-Form Video / Reel Storyboard Script (DOCX or PDF)
- Accessibility & Truth-in-Advertising Compliance Memo (DOCX or PDF)

### Accepted Formats
PNG, JPG, PDF, DOCX, PPTX, MP4.

### Acceptance Criteria
- Cohesive visual aesthetic aligned with Pahadi Naturals botanical, earth-toned branding.
- Compelling copywriting with strong hooks and frictionless calls to action.
- Scene-by-second storyboard with realistic camera framing and engaging pacing.
- Verified compliance with truth-in-advertising standards (no unproven medical claims).",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Three Social Media Post Designs in PNG, JPG, or PDF',
                    'Three Captions & Hashtag Sets in DOCX or PDF',
                    'Reel / Short Video Storyboard Script in DOCX or PDF',
                    'Accessibility & Ethical Compliance Memo in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Visual Concept & Aesthetic Execution', 'title' => 'Visual Concept & Aesthetic Execution', 'points' => 30, 'maxScore' => 30, 'description' => 'Quality, visual hierarchy, branding consistency, and Canva layout execution.'],
                    ['criterion' => 'Caption Copywriting & Hook Strength', 'title' => 'Caption Copywriting & Hook Strength', 'points' => 30, 'maxScore' => 30, 'description' => 'Persuasiveness, conversational tone, hook strength, and clear calls to action.'],
                    ['criterion' => 'Short-Form Video Storyboard & Pacing', 'title' => 'Short-Form Video Storyboard & Pacing', 'points' => 25, 'maxScore' => 25, 'description' => 'Scene structure, timing, text overlays, audio selection, and visual storytelling.'],
                    ['criterion' => 'Accessibility & Ethical Marketing Standards', 'title' => 'Accessibility & Ethical Marketing Standards', 'points' => 15, 'maxScore' => 15, 'description' => 'Alt-text descriptions, color contrast awareness, and absence of deceptive health claims.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — Content Creation & Storyboards',
                    'team' => 'Digital Marketing & Growth',
                    'requires_file' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc', '.xlsx', '.csv', '.pptx', '.png', '.jpg', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Pahadi_Naturals_Social_Media_Content_and_Storyboard_Brief.docx', 'title' => 'Content & Storyboard Brief Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'Pahadi_Naturals_Marketing_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Brand Brief (PDF)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Canva Design School: Social Media Mastery', 'url' => 'https://www.canva.com/designschool/courses/social-media-mastery/', 'type' => 'Course'],
                        ['title' => 'Meta Blueprint: Creative Best Practices for Reels', 'url' => 'https://www.facebook.com/business/learn/lessons/reels-creative-best-practices', 'type' => 'Tutorial'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 06 — SEO and Website Content Optimization
            // =========================================================================
            [
                'id' => 'task_mkt_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'SEO and Website Content Optimization',
                'short_description' => 'Understand search intent, conduct free keyword research for the Nepali market, draft optimized page titles and meta descriptions, design a high-converting product page, and compile an on-page SEO checklist.',
                'background_context' => "Social media generates quick attention, but search engine optimization (SEO) builds permanent, compounding organic traffic.\n\nSupervisor Guidance from Er. Pooja Adhikari:\n'Currently, if someone in Kathmandu searches for natural shampoo bar Nepal or organic skincare Kathmandu, Pahadi Naturals does not appear anywhere on page one. In Assignment 6, you will map out high-intent commercial and informational keywords, optimize page titles and meta tags under character limits, write an SEO-optimized landing page outline, and assemble an on-page optimization checklist.'",
                'instructions' => "### Objective
Execute an on-page search engine optimization (SEO) plan for Pahadi Naturals, including keyword research categorized by search intent, metadata drafting, product landing page copywriting, and an on-page technical checklist.

### Step-by-Step Instructions
1. **Keyword Research & Search Intent Mapping (XLSX)**:
   - Identify at least 6 primary keywords relevant to Pahadi Naturals in Nepal.
   - Categorize each keyword by Search Intent (Commercial, Transactional, Informational).
   - Estimate relative search demand tier and competition level using free methods (Google Autocomplete, Google Trends, related searches).
   - Map each keyword to an appropriate target page (Homepage, Category Page, Product Page, Blog Guide).
2. **Draft Optimized Page Titles & Meta Descriptions**:
   - Write titles (under 60 characters) and meta descriptions (140-160 characters) incorporating primary keywords and compelling click incentives.
3. **Develop Product Landing Page Content Draft**:
   - Write the content outline for `/products/himalayan-nettle-shampoo-bar`:
   - H1 Tag, compelling introductory hook, benefit bullet points, ingredient provenance story, FAQs addressing lathering/storage, customer review snippet, and trust badges (Plastic-Free, Handcrafted in Nepal).
4. **Compile On-Page SEO Technical Checklist**:
   - Document essential on-page requirements: URL structure, image alt-text, header hierarchy (H1, H2, H3), internal linking strategy, mobile responsiveness, and page speed considerations.

### Deliverables
- Keyword Research & Intent Mapping Spreadsheet (XLSX)
- Page Title & Meta Description Optimization Sheet (DOCX or XLSX)
- Optimized Product Landing Page Content Outline (DOCX or PDF)
- Basic On-Page SEO Audit Checklist (DOCX or PDF)

### Accepted Formats
XLSX, CSV, PDF, DOCX.

### Acceptance Criteria
- At least 6 targeted keywords properly classified by commercial, transactional, or informational intent.
- Meta tags adhere strictly to search engine character display guidelines (Titles &le; 60 chars, Descriptions 140-160 chars).
- Well-structured landing page draft utilizing proper semantic header tags (H1, H2, H3).
- Realistic, actionable on-page SEO checklist without requiring paid enterprise SEO subscriptions.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Keyword Research & Intent Mapping Spreadsheet in XLSX',
                    'Page Titles & Meta Descriptions in DOCX or XLSX',
                    'Product Landing Page Content Outline in DOCX or PDF',
                    'On-Page SEO Checklist in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Keyword Research & Search Intent Categorization', 'title' => 'Keyword Research & Search Intent Categorization', 'points' => 30, 'maxScore' => 30, 'description' => 'Relevance, localized search intent grouping, and page mapping accuracy.'],
                    ['criterion' => 'Title & Meta Description Optimization', 'title' => 'Title & Meta Description Optimization', 'points' => 25, 'maxScore' => 25, 'description' => 'Adherence to character limits, keyword placement, and click-through incentive.'],
                    ['criterion' => 'Landing Page Content Structure & UX', 'title' => 'Landing Page Content Structure & UX', 'points' => 25, 'maxScore' => 25, 'description' => 'Hierarchy of headers, persuasive benefit copy, ingredient storytelling, and conversion prompts.'],
                    ['criterion' => 'Technical On-Page SEO Checklist', 'title' => 'Technical On-Page SEO Checklist', 'points' => 20, 'maxScore' => 20, 'description' => 'Clarity and completeness of URL slugs, alt-text guidelines, internal links, and speed factors.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 3 — SEO & Content Optimization',
                    'team' => 'Digital Marketing & Growth',
                    'requires_file' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc', '.xlsx', '.csv', '.pptx', '.png', '.jpg', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Pahadi_Naturals_SEO_Keyword_Research_and_Optimization_Workbook.xlsx', 'title' => 'SEO Keyword & Optimization Workbook (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'Pahadi_Naturals_Marketing_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Brand Brief (PDF)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Google Search Central: SEO Starter Guide', 'url' => 'https://developers.google.com/search/docs/fundamentals/seo-starter-guide', 'type' => 'Official Documentation'],
                        ['title' => 'Moz: Beginner Guide to SEO Keyword Research', 'url' => 'https://moz.com/beginners-guide-to-seo/keyword-research', 'type' => 'Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 07 — Social Media Growth and Community Engagement Strategy
            // =========================================================================
            [
                'id' => 'task_mkt_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Social Media Growth and Community Engagement Strategy',
                'short_description' => 'Develop an organic audience growth strategy, justify platform selection, create conversational customer service response templates, and establish community management guidelines with strict anti-spam ethics.',
                'background_context' => "Sustainable social media growth comes from building genuine relationships with an audience, not exploiting engagement hacks.\n\nSupervisor Guidance from Er. Pooja Adhikari:\n'Customers in Nepal buy from brands they trust. When someone asks about pricing in a DM or comments on Instagram with a skin allergy concern, how our team responds makes or breaks the sale. In Assignment 7, you will select and justify our core social channels, build conversational customer support response scripts, and define an organic community growth playbook that strictly prohibits spam, bought followers, and deceptive reviews.'",
                'instructions' => "### Objective
Architect an organic community growth playbook for Pahadi Naturals, establish response protocols for customer inquiries and feedback, and author strict governance guidelines against unethical marketing tactics.

### Step-by-Step Instructions
1. **Platform Selection & Strategic Channel Roles**:
   - Justify the allocation of marketing effort across primary (Instagram), secondary (TikTok), and tertiary (Facebook) channels based on target demographics.
2. **Organic Growth Tactics (Zero Ad Spend)**:
   - Outline collaborative tactics: micro-creator gifting to zero-waste bloggers, user-generated content (UGC) incentives, interactive weekly quizzes, local sustainability community events.
3. **Conversational Community Management Protocols**:
   - Author standard, warm response templates for 3 frequent customer interactions:
     * Query 1: Pricing, bar longevity (60+ washes), and delivery timelines/fees across Nepal.
     * Query 2: Sensitive skin / patch test recommendations.
     * Query 3: Constructive feedback (e.g. shampoo bar melting in wet soap dish, offering wooden soap dish care advice).
4. **Ethical Marketing & Anti-Spam Governance Policy**:
   - Detail the agency's strict policy against: purchasing bot followers, participating in engagement pods, sending unsolicited cold DMs, creating fake reviews, and disparaging competitors dishonestly.

### Deliverables
- Organic Social Growth Strategy Document (DOCX or PDF)
- Platform Prioritization Justification Memo
- Community Response Scripts for 3 Customer Scenarios
- Anti-Spam & Ethical Governance Policy

### Accepted Formats
PDF, DOCX, PPTX.

### Acceptance Criteria
- Clear strategic differentiation of channel roles (Instagram for visual branding, TikTok for discovery, Facebook for service).
- Practical, respectful response templates incorporating warm Nepali conversational nuances.
- Actionable zero-cost organic growth tactics centered on community value.
- Comprehensive ethical policy strictly condemning deceptive and spam practices.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Organic Social Growth Strategy in DOCX or PDF',
                    'Platform Selection Justification Memo in DOCX or PDF',
                    'Community Response Scripts in DOCX or PDF',
                    'Anti-Spam & Ethical Policy in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Platform Prioritization & Channel Role Clarity', 'title' => 'Platform Prioritization & Channel Role Clarity', 'points' => 25, 'maxScore' => 25, 'description' => 'Strategic justification for channel allocation aligned with audience demographics.'],
                    ['criterion' => 'Organic Growth & Community Distribution Tactics', 'title' => 'Organic Growth & Community Distribution Tactics', 'points' => 25, 'maxScore' => 25, 'description' => 'Feasibility and ingenuity of zero-cost audience acquisition and community engagement.'],
                    ['criterion' => 'Customer Care & Conversational Protocol', 'title' => 'Customer Care & Conversational Protocol', 'points' => 30, 'maxScore' => 30, 'description' => 'Tone of voice, empathy, accuracy, and de-escalation in customer response templates.'],
                    ['criterion' => 'Anti-Spam & Ethical Marketing Governance', 'title' => 'Anti-Spam & Ethical Marketing Governance', 'points' => 20, 'maxScore' => 20, 'description' => 'Rigorous prohibition of artificial engagement, spamming, and deceptive social practices.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Community & Growth Strategy',
                    'team' => 'Digital Marketing & Growth',
                    'requires_file' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc', '.xlsx', '.csv', '.pptx', '.png', '.jpg', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Pahadi_Naturals_Community_Management_and_Growth_Playbook.docx', 'title' => 'Community Management & Growth Playbook (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'Pahadi_Naturals_Marketing_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Brand Brief (PDF)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Sprout Social: Community Management Guide', 'url' => 'https://sproutsocial.com/insights/community-management/', 'type' => 'Guide'],
                        ['title' => 'HubSpot: Ethical Social Media Marketing Practices', 'url' => 'https://blog.hubspot.com/marketing/ethical-marketing', 'type' => 'Article'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 08 — Campaign Planning and Growth Experiment
            // =========================================================================
            [
                'id' => 'task_mkt_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Campaign Planning and Growth Experiment',
                'short_description' => 'Design a multi-channel Earth Month campaign ("Clean Skin, Cleaner Mountains"), prepare a hypothetical budget model (NPR 32,000), and design a creative A/B testing growth experiment with clear decision rules.',
                'background_context' => "Great marketing combines big creative campaign concepts with scientific growth experimentation.\n\nSupervisor Guidance from Er. Pooja Adhikari:\n'For Assignment 8, you will design a 3-week integrated campaign for Pahadi Naturals centered on Earth Month: 'Clean Skin, Cleaner Mountains'. You will outline the multi-phase timeline, model a hypothetical planning budget of NPR 32,000 (remember: no real money is ever spent!), and design an A/B testing growth experiment comparing a Plastic-Free Sustainability Hook against a Scalp Health Hook to see which achieves a higher Click-Through Rate.'",
                'instructions' => "### Objective
Design an integrated marketing campaign concept, architect a 3-phase execution timeline, construct a hypothetical planning budget across channels, and design a scientific A/B test growth experiment with explicit decision rules.

### Step-by-Step Instructions
1. **Develop Campaign Concept & Big Idea**:
   - Campaign Name: 'Clean Skin, Cleaner Mountains' (Earth Month Zero-Waste Activation).
   - Core Hook: Connect daily shower routines in Kathmandu to preserving Himalayan rivers and trails.
   - Promotional Offer: Limited-edition 'Starter Zero-Waste Duo' bundle with Lokta paper travel pouch.
2. **Phase-by-Phase Campaign Timeline**:
   - Phase 1 (Week 1 — Awareness & Provocation): Provocative video content exposing plastic waste in Nepal.
   - Phase 2 (Week 2 — Consideration & Education): Ingredient breakdowns, shampoo bar longevity math, downloadable guide.
   - Phase 3 (Week 3 — Conversion & Social Proof): Bundle reveal, customer unboxings, limited Earth Month incentives.
3. **Hypothetical Budget Allocation (Planning Model)**:
   - Model a realistic NPR 32,000 hypothetical budget: Meta Paid Social (NPR 15,000), Google Search Ads (NPR 8,000), Content Props (NPR 5,000), Micro-Creator Gifting (NPR 4,000).
   - Project impressions, estimated CTR, and traffic estimates. (Explicitly label as hypothetical planning simulations).
4. **Design the A/B Testing Growth Experiment**:
   - Hypothesis: Variant A (Plastic-Free Eco Hook) vs. Variant B (Scalp Health Detox Hook).
   - Test variables, controlled parameters (identical price, landing page, budget), sample size target (5,000 impressions/variant).
   - Decision Rules: State the specific primary metric (CTR) and the rule for reallocating the remaining creative budget to the winning angle.

### Deliverables
- Integrated Campaign Strategy & Concept Document (DOCX or PDF)
- 3-Phase Campaign Execution Timeline (DOCX or PPTX)
- Hypothetical Campaign Budget & Projection Model (DOCX or XLSX)
- Creative A/B Growth Experiment Design & Decision Rules Plan (DOCX or PDF)

### Accepted Formats
PDF, DOCX, XLSX, PPTX, PNG.

### Acceptance Criteria
- Cohesive campaign theme directly linked to Pahadi Naturals brand mission.
- Logical 3-phase timeline moving audiences from awareness to conversion.
- Complete hypothetical budget breakdown with reasonable e-commerce benchmarks.
- Well-formed scientific A/B test hypothesis with rigorous control variables and unambiguous decision rules.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Campaign Strategy & Concept Document in DOCX or PDF',
                    '3-Phase Campaign Execution Timeline in DOCX or PPTX',
                    'Hypothetical Budget Allocation Model in DOCX or XLSX',
                    'A/B Experiment Plan & Decision Rules in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Integrated Campaign Concept & Narrative', 'title' => 'Integrated Campaign Concept & Narrative', 'points' => 25, 'maxScore' => 25, 'description' => 'Originality, emotional resonance, and strategic alignment of the campaign concept.'],
                    ['criterion' => 'Multi-Channel Timeline & Sequencing', 'title' => 'Multi-Channel Timeline & Sequencing', 'points' => 25, 'maxScore' => 25, 'description' => 'Logic of 3-phase rollout from awareness to consideration and conversion.'],
                    ['criterion' => 'Hypothetical Budgeting & Resource Allocation', 'title' => 'Hypothetical Budgeting & Resource Allocation', 'points' => 25, 'maxScore' => 25, 'description' => 'Realism and balance of hypothetical budget allocation and traffic forecasts.'],
                    ['criterion' => 'A/B Experiment Design & Decision Rules', 'title' => 'A/B Experiment Design & Decision Rules', 'points' => 25, 'maxScore' => 25, 'description' => 'Rigor of hypothesis formulation, control variables, and actionable post-test decision logic.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 4 — Campaign Planning & Experiments',
                    'team' => 'Digital Marketing & Growth',
                    'requires_file' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc', '.xlsx', '.csv', '.pptx', '.png', '.jpg', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Pahadi_Naturals_Campaign_Plan_and_Growth_Experiment_Template.docx', 'title' => 'Campaign Plan & Growth Experiment Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'Pahadi_Naturals_Marketing_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Brand Brief (PDF)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Optimizely: Complete Guide to A/B Testing', 'url' => 'https://www.optimizely.com/optimization-glossary/ab-testing/', 'type' => 'Guide'],
                        ['title' => 'Meta: A/B Testing Best Practices', 'url' => 'https://www.facebook.com/business/help/1738164643098669', 'type' => 'Documentation'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 09 — Marketing Analytics and Performance Reporting
            // =========================================================================
            [
                'id' => 'task_mkt_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'Marketing Analytics and Performance Reporting',
                'short_description' => 'Audit and analyze the 60-row simulated marketing campaign dataset, identify 4 data quality defects, calculate core metrics (Reach, Impressions, CTR, Engagement Rate, Conversion Rate), create 3 visualizations, and provide data-backed insights.',
                'background_context' => "In modern digital marketing, intuition initiates campaigns, but data optimization scales them.\n\nSupervisor Guidance from Er. Pooja Adhikari:\n'Our analytics tracking software captured 60 campaign records across our pilot activations for Pahadi Naturals. However, real-world data is messy. In this assignment, you will audit the dataset, spot four intentional logging defects, clean the data, calculate core digital marketing KPIs (Reach, Impressions, CTR, Engagement Rate, Conversion Rate), construct at least three meaningful charts, and synthesize actionable growth recommendations.'",
                'instructions' => "### Objective
Audit a 60-row simulated multi-channel campaign dataset, document and resolve 4 intentional data defects, calculate foundational digital marketing KPIs with mathematical consistency, construct three analytical charts, and author a performance summary report.

### Step-by-Step Instructions
1. **Audit Raw Dataset for 4 Intentional Data Defects**:
   - Defect 1: Negative impressions on Row 14 (-1,200).
   - Defect 2: Impossible metric on Row 28 where Reach (15,400) > Impressions (12,000).
   - Defect 3: Missing / blank platform name on Row 42.
   - Defect 4: Campaign name typo on Row 51 ('Dashain Festive Glow' vs 'Dashain Festival Gift Sets').
   - Document how each anomaly was detected and your clean remediation rule.
2. **Calculate Foundational Marketing KPIs (XLSX)**:
   - Click-Through Rate (CTR %): `(Clicks / Impressions) * 100`.
   - Engagement Rate (%): `(Engagements / Reach) * 100`.
   - Conversion Rate (%): `(Conversions / Clicks) * 100`.
   - Cost Per Conversion (NPR): `Spend / Conversions` (where spend > 0).
   - Aggregate channel totals across Instagram, TikTok, Facebook, Google Search, Email, and Blog.
3. **Construct Three Meaningful Visualizations**:
   - Chart 1 (Grouped Bar Chart): Average Conversion Rate by Channel (identifying Email & Google Search as top converters).
   - Chart 2 (Stacked Bar Chart or Donut): Distribution of Total Impressions and Reach across Platforms.
   - Chart 3 (Scatter Plot or Column Chart): Spend vs Conversions for Paid Campaign Slices.
4. **Author Performance Reporting Memo**:
   - Summarize top-performing channels, identify underperforming formats, highlight data limitations (cross-sectional simulated dataset), and formulate 3 data-driven recommendations.

### Deliverables
- Marketing Analytics Workbook with Raw and Cleaned Sheets (XLSX)
- Data Quality & Anomaly Remediation Log (DOCX or XLSX)
- Three Exported Marketing Performance Visualizations (PNG, PDF, or embedded)
- Executive Performance Reporting & Recommendations Memo (DOCX or PDF)

### Accepted Formats
XLSX, CSV, PDF, DOCX, PNG, PPTX.

### Acceptance Criteria
- Identification and reasoned correction of all 4 data quality defects.
- 100% mathematical accuracy in calculating Reach, Impressions, CTR, Engagement Rate, and Conversion Rate.
- Three publication-quality visualizations with labeled axes, units, and clear legends.
- Objective performance interpretation acknowledging data limitations and avoiding speculation.",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'spreadsheet',
                'deliverables' => [
                    'Marketing Analytics Workbook in XLSX',
                    'Data Quality & Anomaly Log in DOCX or XLSX',
                    'Three Marketing Visualizations in PNG, PDF, or XLSX',
                    'Executive Performance Memo in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Data Cleaning & Defect Identification', 'title' => 'Data Cleaning & Defect Identification', 'points' => 25, 'maxScore' => 25, 'description' => 'Systematic detection and logical remediation of all 4 data quality anomalies.'],
                    ['criterion' => 'KPI Calculation Accuracy & Consistency', 'title' => 'KPI Calculation Accuracy & Consistency', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision in computing CTR, Engagement Rate, Conversion Rate, and Cost Per Conversion.'],
                    ['criterion' => 'Data Visualization & Chart Clarity', 'title' => 'Data Visualization & Chart Clarity', 'points' => 25, 'maxScore' => 25, 'description' => 'Quality, axis labeling, visual integrity, and insightfulness of the 3 performance charts.'],
                    ['criterion' => 'Analytical Insight & Commercial Recommendations', 'title' => 'Analytical Insight & Commercial Recommendations', 'points' => 20, 'maxScore' => 20, 'description' => 'Depth of channel comparison and commercial feasibility of data-backed recommendations.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 5 — Analytics & Reporting',
                    'team' => 'Digital Marketing & Growth',
                    'requires_file' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc', '.xlsx', '.csv', '.pptx', '.png', '.jpg', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Pahadi_Naturals_Simulated_Marketing_Campaign_Dataset.csv', 'title' => 'Simulated Campaign Dataset (CSV)', 'size' => '8 KB'],
                        ['filename' => 'Pahadi_Naturals_Simulated_Marketing_Campaign_Dataset.xlsx', 'title' => 'Simulated Campaign Dataset (XLSX)', 'size' => '8 KB'],
                        ['filename' => 'Pahadi_Naturals_Marketing_Analytics_Reporting_Workbook.xlsx', 'title' => 'Analytics Reporting Workbook (XLSX)', 'size' => '2 KB'],
                        ['filename' => 'Pahadi_Naturals_Marketing_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Codebook (PDF)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'Google Analytics Academy: GA4 Fundamentals', 'url' => 'https://analytics.google.com/analytics/academy/', 'type' => 'Course'],
                        ['title' => 'HubSpot: Essential Marketing Metrics to Track', 'url' => 'https://blog.hubspot.com/marketing/marketing-metrics', 'type' => 'Guide'],
                    ],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 10 — Final Digital Marketing Strategy and Portfolio Project
            // =========================================================================
            [
                'id' => 'task_mkt_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'Final Digital Marketing Strategy and Portfolio Project',
                'short_description' => 'Synthesize all internship work into an integrated executive marketing strategy report (PDF), deliver a 10-slide boardroom presentation (PPTX), and compile a personal reflection for your Skill Passport portfolio.',
                'background_context' => "The capstone of your agency internship.\n\nSupervisor Guidance from Er. Pooja Adhikari:\n'Congratulations on reaching your final milestone! You have completed client analysis, competitor research, persona profiling, content scheduling, creative production, SEO planning, community management, campaign experimentation, and performance analytics. In this final project, you will synthesize all your work into an integrated, boardroom-ready Digital Marketing Strategy Report and a 10-slide presentation deck for Pahadi Naturals founders, completing your professional Skill Passport portfolio.'",
                'instructions' => "### Objective
Synthesize your 6 weeks of marketing work into an integrated, professional Digital Marketing Strategy Report, author a 10-slide boardroom presentation, and write a personal reflection documenting professional growth.

### Step-by-Step Instructions
1. **Synthesize the Complete Marketing Strategy Report (PDF)**:
   - Executive Summary
   - Client Understanding & Commercial Problem Statement
   - Competitor Benchmarking & Whitespace Opportunity
   - Customer Personas (Ananya & Roshan) & Brand Positioning Statement
   - Multi-Channel Content Pillars & 30-Day Editorial Calendar
   - Sample Creatives (Carousels, Product Flatlays, 20s Reel Storyboards)
   - Search Engine Optimization (SEO) Roadmap & Product Page Layout
   - Organic Community Growth Playbook & Anti-Spam Governance
   - Earth Month Campaign Architecture & A/B Experiment Design
   - Simulated Performance Analytics Insights & Channel Evaluation
   - Prioritized 90-Day Implementation Roadmap
2. **Author Executive Boardroom Slide Deck (PPTX or PDF)**:
   - 10 structured slides highlighting the client challenge, positioning wedge, content showcase, SEO plan, experiment design, analytics takeaways, and executive recommendations.
3. **Write Personal Professional Reflection**:
   - 250-word reflection evaluating your development in ethical marketing, analytical data literacy, and agency strategic planning.

### Deliverables
- Complete Integrated Digital Marketing Strategy Report (PDF)
- Executive Boardroom Presentation Slide Deck (PPTX or PDF)
- Complete Marketing Calendar & Creative Portfolio Assets
- Short Personal Reflection Statement

### Accepted Formats
PDF, DOCX, PPTX, XLSX, CSV, PNG, JPG, ZIP.

### Acceptance Criteria
- Comprehensive integration of all 9 preceding assignments into a unified brand growth strategy.
- Publication-quality visual presentation suitable for an executive boardroom review.
- Clear alignment between client objectives, creative outputs, and performance analytics.
- Honest, articulate personal reflection connecting coursework to real-world marketing capabilities.",
                'estimated_hours' => '8-10 hours',
                'submission_type' => 'document',
                'deliverables' => [
                    'Complete Digital Marketing Strategy Report in PDF',
                    'Executive Boardroom Presentation in PPTX or PDF',
                    'Consolidated Marketing Strategy Portfolio in ZIP or PDF',
                    'Personal Reflection Statement in DOCX or PDF',
                ],
                'rubric' => [
                    ['criterion' => 'Strategic Integration & Workflow Completeness', 'title' => 'Strategic Integration & Workflow Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Seamless synthesis of client brief, competitor research, personas, content, SEO, and analytics.'],
                    ['criterion' => 'Execution Quality & Creative Professionalism', 'title' => 'Execution Quality & Creative Professionalism', 'points' => 25, 'maxScore' => 25, 'description' => 'Visual polish, clarity of copywriting, and aesthetic consistency across all deliverables.'],
                    ['criterion' => 'Analytics Rigor & Data-Backed Recommendations', 'title' => 'Analytics Rigor & Data-Backed Recommendations', 'points' => 25, 'maxScore' => 25, 'description' => 'Depth of performance interpretation and feasibility of 90-day implementation roadmap.'],
                    ['criterion' => 'Executive Presentation & Reflective Evaluation', 'title' => 'Executive Presentation & Reflective Evaluation', 'points' => 20, 'maxScore' => 20, 'description' => 'Slide deck structure, verbal delivery readiness, and depth of personal learning reflection.'],
                ],
                'submission_config' => [
                    'stage' => 'Week 6 — Final Strategy & Portfolio',
                    'team' => 'Digital Marketing & Growth',
                    'requires_file' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc', '.xlsx', '.csv', '.pptx', '.png', '.jpg', '.zip'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'downloadable_templates' => [
                        ['filename' => 'Pahadi_Naturals_Final_Digital_Marketing_Strategy_Report_Template.docx', 'title' => 'Final Marketing Strategy Report Template (DOCX)', 'size' => '3 KB'],
                        ['filename' => 'Pahadi_Naturals_Executive_Marketing_Presentation_Template.pptx', 'title' => 'Executive Presentation Template (PPTX)', 'size' => '3 KB'],
                        ['filename' => 'Pahadi_Naturals_Marketing_Project_Dossier_and_README.pdf', 'title' => 'Project Dossier & Brand Brief (PDF)', 'size' => '14 KB'],
                    ],
                    'learning_resources' => [
                        ['title' => 'HubSpot: How to Create a Marketing Plan', 'url' => 'https://blog.hubspot.com/marketing/marketing-plan-template-generator', 'type' => 'Guide'],
                        ['title' => 'Canva: Pitch Deck and Presentation Design', 'url' => 'https://www.canva.com/designschool/courses/pitch-deck-presentation/', 'type' => 'Course'],
                    ],
                ],
            ],
        ];
    }
}
