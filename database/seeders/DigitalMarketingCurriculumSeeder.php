<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DigitalMarketingCurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds to install the complete 24-task Digital Marketing Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Locate and update the Digital Marketing Internship record
            $internship = Internship::where('id', 'int_mkt_05')
                ->orWhere('slug', 'digital-marketing-internship')
                ->firstOrFail();

            $internship->update([
                'title' => 'Digital Marketing Internship',
                'level' => 'Intermediate',
                'estimated_duration' => '8 weeks',
                'weekly_effort' => '8-10 hrs/week',
                'total_tasks' => 24,
                'description' => 'An immersive 8-week virtual digital marketing agency simulation where you join GrowthWave Digital as a Junior Digital Marketing Executive. Guided by senior marketing directors, you will craft multi-channel growth strategies for client UrbanNest Home Decor. You will conduct market and audience research, build buyer personas, design social media content calendars and creative visual assets in Canva, execute on-page SEO audits and keyword strategies, architect simulated search and paid social campaigns, design email nurture sequences, analyze performance metrics (CTR, CPC, CPA, ROAS), and deliver boardroom-ready executive campaign presentations.',
                'learning_outcomes' => [
                    'Master multi-channel digital marketing fundamentals across Content, SEO, Social Media, Search Ads, Paid Social, and Email',
                    'Conduct demographic, psychographic, and behavioral audience segmentation to build comprehensive buyer personas',
                    'Design high-engagement content calendars and publication-grade creative visual assets adhering to brand guidelines',
                    'Execute keyword research, on-page SEO technical audits, and search intent content optimization',
                    'Architect simulated Google Search and Meta Ads campaigns with audience targeting, ad copywriting, and budget allocation',
                    'Analyze marketing performance data, compute core KPIs (CTR, CPA, ROAS), and formulate data-driven optimization reports',
                    'Synthesize multi-channel strategies into an integrated digital marketing portfolio and executive board presentation',
                ],
                'prerequisites' => [
                    'Basic computer literacy and familiarity with digital media, social networks, and web browsing',
                    'Creative writing, analytical curiosity, and interest in consumer psychology and brand growth',
                    'Access to a personal computer with a modern web browser and free design tools (e.g., Canva, Google Docs/Sheets)',
                ],
                'instructor_name' => 'GrowthWave Marketing Practice Board',
                'instructor_title' => 'Senior Growth Marketing Director',
                'instructor_organization' => 'GrowthWave Digital & Pathway',
                'next_task_id' => 'task_dm_01',
                'next_task_title' => 'DM-01: Welcome to the Marketing Team',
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
     * Complete curriculum data for all 24 tasks across 8 weeks for GrowthWave Digital & UrbanNest Home Decor.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // WEEK 1 — Marketing Onboarding and Fundamentals
            // =========================================================================
            [
                'id' => 'task_dm_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'DM-01: Welcome to the Marketing Team',
                'short_description' => 'Understand junior digital marketing executive responsibilities, explore the UrbanNest client engagement, and master digital workflows and marketing ethics.',
                'background_context' => "Welcome to GrowthWave Digital! You have officially joined our client services practice as a Junior Digital Marketing Executive. GrowthWave is a fast-growing digital marketing agency that accelerates direct-to-consumer (D2C) brands through integrated organic and paid growth strategies.\n\nYour supervisor, Maya Lin (Senior Growth Marketing Director), has briefed you on our primary client engagement: UrbanNest Home Decor. UrbanNest is an emerging e-commerce startup specializing in modern, Scandinavian-inspired, sustainable home furnishings and decor at accessible price points. While their product quality is praised by early adopters, their brand visibility is low, their organic search presence is minimal, and customer acquisition costs require optimization.\n\nBefore launching campaigns, you must understand your professional role, standard agency workflows, commercial confidentiality, ethical advertising standards (avoiding deceptive claims and respecting privacy), and formulate your 8-week professional goals.",
                'instructions' => "### Objective\nUnderstand the responsibilities of a Junior Digital Marketing Executive, review the UrbanNest Home Decor consulting engagement, and complete the Marketing Onboarding Questionnaire.\n\n### Workplace Context & Ethical Standards\nIn professional digital marketing, campaigns must respect consumer privacy regulations (CAN-SPAM, GDPR, CCPA) and truth-in-advertising principles (FTC guidelines). Marketers never purchase unconsented email lists, deploy clickbait or deceptive claims, or compromise consumer data. All strategies must be evidence-based and aligned with client business goals.\n\n### Step-by-Step Instructions\n1. **Review Junior Marketing Executive Core Responsibilities**:\n   - Conducting target audience research and persona mapping\n   - Designing content pillars, multi-platform calendars, and creative assets\n   - Auditing websites for on-page SEO factors and high-intent search keywords\n   - Structuring simulated search and paid social campaigns with disciplined budget models\n   - Analyzing campaign analytics (CTR, CPC, CPA, ROAS) to deliver data-backed recommendations\n2. **Study the UrbanNest Home Decor Client Brief**:\n   - Client: UrbanNest Home Decor (Modern, minimalist home accessories, lighting, wall art, ceramics, and textiles).\n   - Mission: Help young professionals and new homeowners curate stylish, cozy living spaces affordably.\n   - Challenge: High product interest among existing customers, but low top-of-funnel traffic and underdeveloped social channels.\n   - Goal: Build an integrated 8-week digital marketing engine driving organic reach, qualified site visitors, and customer inquiries.\n3. **Complete the Marketing Operations Onboarding Questionnaire**:\n   - Prompt 1: Detail the 3 stages of the Marketing Funnel (Top-of-Funnel / Awareness, Middle-of-Funnel / Consideration, Bottom-of-Funnel / Conversion) and provide a relevant tactic for UrbanNest at each stage.\n   - Prompt 2: What is the ethical and legal importance of transparent advertising disclosures and consumer consent under FTC and data privacy standards?\n   - Prompt 3: Explain the strategic difference between organic marketing (SEO, social community, content) and paid marketing (PPC, sponsored ads).\n   - Prompt 4: How does brand consistency in visual aesthetics, tone of voice, and messaging impact customer trust in an emerging e-commerce brand?\n4. **Personal Introduction & Professional Goals**:\n   - Write a 150-250 word professional statement detailing your background, marketing interests, and specific 8-week learning goals.\n\n### Deliverables\n- Completed Marketing Onboarding Questionnaire responses\n- Personal Marketer Profile & 8-Week Professional Goals Statement\n\n### Acceptance Criteria\n- All 4 technical prompts answered thoroughly with accurate marketing terminology\n- Clear comprehension of the marketing funnel and ethical digital advertising standards\n- Articulate, professional writing suitable for a modern digital growth agency",
                'estimated_hours' => '4-5 hours',
                'submission_type' => 'written_answer',
                'deliverables' => [
                    'Completed Marketing Onboarding Questionnaire responses',
                    'Personal Marketer Profile & 8-Week Goals statement',
                ],
                'rubric' => [
                    ['criterion' => 'Marketing Funnel & Role Understanding', 'title' => 'Marketing Funnel & Role Understanding', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate comprehension of digital marketing executive duties, funnel stages (TOFU, MOFU, BOFU), and agency workflows.'],
                    ['criterion' => 'Client Engagement Context', 'title' => 'Client Engagement Context', 'points' => 25, 'maxScore' => 25, 'description' => 'Applies digital marketing principles specifically to UrbanNest Home Decor retail business model.'],
                    ['criterion' => 'Marketing Ethics & Privacy Compliance', 'title' => 'Marketing Ethics & Privacy Compliance', 'points' => 20, 'maxScore' => 20, 'description' => 'Demonstrates deep understanding of consumer consent, transparent advertising, and FTC/privacy standards.'],
                    ['criterion' => 'Goal Setting & Professional Readiness', 'title' => 'Goal Setting & Professional Readiness', 'points' => 15, 'maxScore' => 15, 'description' => 'Articulates clear, realistic 8-week learning milestones aligned with modern growth marketing.'],
                    ['criterion' => 'Formatting & Professional Presentation', 'title' => 'Formatting & Professional Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Adheres to formal corporate communication standards with polished formatting.'],
                ],
            ],
            [
                'id' => 'task_mkt_02', // Preserved for foreign key and existing submission sub_002 backward compatibility
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'DM-02: Understand the Digital Marketing Landscape',
                'short_description' => 'Compare primary digital channels (SEO, SEM, Social Media, Email, Content), evaluate organic vs paid dynamics, and build a channel matrix for UrbanNest.',
                'background_context' => "Digital marketing is a multi-channel ecosystem where each platform serves distinct customer journey objectives. Maya Lin has asked you to conduct a comprehensive landscape analysis across SEO, Search Engine Marketing (PPC), Organic Social Media, Email Marketing, and Content Marketing, evaluating the commercial strengths, resource requirements, and conversion velocity of each channel for UrbanNest Home Decor.",
                'instructions' => "### Objective\nEvaluate the 5 primary digital marketing channels, compare organic versus paid acquisition mechanics, and build a strategic Marketing Channel Evaluation Matrix for UrbanNest.\n\n### The 5 Digital Channels Under Evaluation\n1. **Search Engine Optimization (SEO)**: Organic discovery, high long-term ROI, slow compounding velocity.\n2. **Search Engine Marketing (PPC / Google Ads)**: High intent, immediate traffic, pay-per-click cost model.\n3. **Social Media Marketing (Instagram, Pinterest, TikTok)**: Visual inspiration, brand affinity, community engagement.\n4. **Email & Retention Marketing**: Owned audience, high conversion rate, direct customer relationship.\n5. **Content Marketing (Blog, Guides, Styling Tips)**: Thought leadership, educational value, organic backlinks.\n\n### Step-by-Step Instructions\n1. **Digital Marketing Fundamentals Worksheet**:\n   - Define each of the 5 channels with clear commercial explanations.\n   - Analyze the trade-offs between Organic Growth (high effort, slow ramp, compounding value) vs Paid Growth (fast ramp, scalable, ongoing ad cost).\n2. **Channel Comparison Matrix**:\n   - Construct a structured comparative matrix in Excel or Google Sheets evaluating: Channel Name, Target Funnel Stage, Primary Objective, Cost Structure, Time to Results, Strengths, Limitations, and UrbanNest Priority Level (High/Medium/Low).\n3. **UrbanNest Channel Recommendation**:\n   - Provide a 250-word strategic rationale detailing which 2 channels UrbanNest should prioritize during its initial launch quarter and why visual discovery channels (Instagram & Pinterest) combined with organic SEO offer the optimal balance of immediate engagement and long-term brand equity.\n\n### Deliverables\n- Digital Marketing Fundamentals Worksheet (`.pdf` or `.docx`)\n- Marketing Channel Evaluation Matrix (`.xlsx` or `.pdf`)\n\n### Acceptance Criteria\n- Complete analysis of all 5 channels with accurate definitions and commercial mechanics\n- Thorough comparative matrix evaluating cost, time-to-value, and funnel alignment\n- Persuasive, data-grounded rationale for UrbanNest channel prioritization",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Digital Marketing Fundamentals Worksheet (.pdf or .docx)',
                    'Marketing Channel Evaluation Matrix (.xlsx or .pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Channel Ecosystem Comprehension', 'title' => 'Channel Ecosystem Comprehension', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate, thorough understanding of SEO, SEM, Social Media, Email, and Content marketing mechanisms.'],
                    ['criterion' => 'Organic vs Paid Evaluation Rigor', 'title' => 'Organic vs Paid Evaluation Rigor', 'points' => 25, 'maxScore' => 25, 'description' => 'Insightful analysis of compounding organic equity versus immediate paid customer acquisition trade-offs.'],
                    ['criterion' => 'Channel Matrix Completeness', 'title' => 'Channel Matrix Completeness', 'points' => 20, 'maxScore' => 20, 'description' => 'Comprehensive evaluation of cost structures, funnel alignment, and resource intensity across all channels.'],
                    ['criterion' => 'UrbanNest Commercial Strategy', 'title' => 'UrbanNest Commercial Strategy', 'points' => 15, 'maxScore' => 15, 'description' => 'Well-reasoned channel prioritization tailored to UrbanNest modern home decor business model.'],
                    ['criterion' => 'Document Polish & Formatting', 'title' => 'Document Polish & Formatting', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean spreadsheet tabular design and executive-ready document formatting.'],
                ],
            ],
            [
                'id' => 'task_dm_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'DM-03: Analyze the Client Online Presence',
                'short_description' => 'Conduct an initial digital presence audit of UrbanNest: evaluate website UX, branding consistency, social presence, and identify high-priority improvements.',
                'background_context' => "Before proposing new campaigns, an agency must baseline the client's current digital footprint. Maya Lin has provided UrbanNest's preliminary digital assets: their staging e-commerce storefront, prototype Instagram profile, and Pinterest mood boards. You will conduct an initial Online Presence Audit evaluating user experience (UX), branding cohesion, messaging clarity, and conversion friction.",
                'instructions' => "### Objective\nExecute an initial digital presence audit of UrbanNest Home Decor, evaluate digital touchpoints, identify strengths and vulnerabilities, and compile actionable recommendations.\n\n### UrbanNest Digital Asset Profile Under Audit\n- **E-Commerce Website**: Minimalist Shopify storefront, high-resolution product photography, but missing clear value propositions above the fold, no customer reviews/social proof, and slow mobile loading.\n- **Instagram Profile (`@urbannest.decor`)**: 420 followers, inconsistent post cadence (gaps of 3 weeks), aesthetic photography but lacking engagement captions or call-to-action (CTA) bio links.\n- **Pinterest Presence**: 3 mood boards with pin saves, but boards lack keyword-optimized titles and direct product destination URLs.\n- **Search Visibility**: No ranking for primary commercial keywords; missing basic meta descriptions on product collection pages.\n\n### Step-by-Step Instructions\n1. **Website User Experience & Conversion Audit**:\n   - Evaluate homepage navigation, mobile responsiveness, visual hierarchy, and checkout friction.\n   - Document 3 specific UX roadblocks that could cause visitor bounce.\n2. **Brand & Visual Consistency Review**:\n   - Assess color palette (warm neutrals, sage green, terracotta), logo placement, and typography across website and social touchpoints.\n3. **Social Media Health Check**:\n   - Review bio clarity, profile highlights, posting frequency, and community interaction.\n4. **SWOT Analysis Matrix**:\n   - Build a formal SWOT matrix (Strengths, Weaknesses, Opportunities, Threats) for UrbanNest's digital presence.\n5. **Initial Actionable Recommendations**:\n   - Provide 5 prioritized, low-cost/high-impact improvements that UrbanNest should implement immediately.\n\n### Deliverables\n- Online Presence Audit Report (`.pdf`, 3–4 pages)\n- Digital Touchpoint SWOT Analysis Matrix (`.xlsx` or embedded in report)\n\n### Acceptance Criteria\n- Comprehensive evaluation covering website, branding, social channels, and search visibility\n- Balanced SWOT matrix identifying realistic commercial opportunities and risks\n- Specific, actionable recommendations with clear rationale and expected impact",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Online Presence Audit Report (.pdf)',
                    'Digital Touchpoint SWOT Analysis Matrix (.xlsx or embedded in report)',
                ],
                'rubric' => [
                    ['criterion' => 'Digital Audit Depth & Observation Quality', 'title' => 'Digital Audit Depth & Observation Quality', 'points' => 30, 'maxScore' => 30, 'description' => 'Thorough inspection across website UX, mobile responsiveness, social channels, and brand consistency.'],
                    ['criterion' => 'SWOT Matrix Rigor', 'title' => 'SWOT Matrix Rigor', 'points' => 25, 'maxScore' => 25, 'description' => 'Insightful, balanced identification of digital strengths, weaknesses, growth opportunities, and competitive threats.'],
                    ['criterion' => 'Actionable Optimization Recommendations', 'title' => 'Actionable Optimization Recommendations', 'points' => 20, 'maxScore' => 20, 'description' => 'Feasible, prioritized recommendations that address discovered UX and messaging bottlenecks.'],
                    ['criterion' => 'Commercial Awareness & Brand Understanding', 'title' => 'Commercial Awareness & Brand Understanding', 'points' => 15, 'maxScore' => 15, 'description' => 'Deep understanding of modern home decor consumer expectations and e-commerce conversion drivers.'],
                    ['criterion' => 'Report Structure & Visual Evidence', 'title' => 'Report Structure & Visual Evidence', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-organized report featuring structured tables, screenshot annotations, and executive polish.'],
                ],
            ],

            // =========================================================================
            // WEEK 2 — Audience Research and Marketing Strategy
            // =========================================================================
            [
                'id' => 'task_dm_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'DM-04: Identify the Target Audience',
                'short_description' => 'Conduct demographic, geographic, psychographic, and behavioral customer segmentation to identify primary and secondary audiences for UrbanNest.',
                'background_context' => "Effective marketing speaks directly to specific people with specific problems. Maya Lin has provided customer survey summaries and early purchasing data from UrbanNest. You will analyze these consumer signals to conduct a 4-dimensional market segmentation (Demographic, Geographic, Psychographic, Behavioral) and define UrbanNest's primary and secondary target audience groups.",
                'instructions' => "### Objective\nSegment the modern home decor market across 4 dimensions, evaluate segment commercial attractiveness, and select primary and secondary target audiences for UrbanNest.\n\n### 4 Segmentation Dimensions to Map\n1. **Demographic**: Age brackets, income tiers, household types, career stages, marital status.\n2. **Geographic**: Urban apartments, suburban homes, metropolitan clusters, climate and living space size.\n3. **Psychographic**: Values (sustainability, minimalism, cozy aesthetics / 'hygge'), design preferences, lifestyle aspirations.\n4. **Behavioral**: Shopping frequency, price sensitivity, research habits (Pinterest vs Instagram vs Google), trigger events (moving apartments, renovating, seasonal refresh).\n\n### Step-by-Step Instructions\n1. **Audience Segmentation Worksheet**:\n   - Deconstruct the home decor market into 3 distinct customer segments:\n     - Segment A: 'Aesthetic Urban Renters' (Ages 23–32, apartment living, design-conscious, budget-limited)\n     - Segment B: 'First-Time Homeowners' (Ages 30–42, suburban starter homes, seeking durable, cohesive room styling)\n     - Segment C: 'Empty-Nest Redecorators' (Ages 48–62, downsizing, premium quality, classic modern tastes)\n2. **Segment Evaluation & Prioritization Matrix**:\n   - Score each segment (1–5) on: Market Size, Purchasing Power, Digital Reachability, and Product Fit.\n3. **Primary & Secondary Audience Selection**:\n   - Formally select the Primary Audience (highest immediate growth potential) and Secondary Audience.\n   - Author an audience justification brief detailing why UrbanNest's price point (\$25–\$180) and modern aesthetic perfectly match urban renters and young homeowners.\n\n### Deliverables\n- Target Audience Analysis Worksheet (`.xlsx` or `.pdf`)\n- Customer Segmentation & Evaluation Matrix (`.xlsx` or `.pdf`)\n\n### Acceptance Criteria\n- Complete segmentation covering all 4 dimensions (demographic, geographic, psychographic, behavioral)\n- Objective evaluation matrix scoring all 3 customer segments\n- Persuasive, evidence-backed selection of primary and secondary target audiences",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Target Audience Analysis Worksheet (.xlsx or .pdf)',
                    'Customer Segmentation & Evaluation Matrix (.xlsx or .pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Segmentation Depth & Multidimensional Rigor', 'title' => 'Segmentation Depth & Multidimensional Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Thorough analysis across demographic, geographic, psychographic, and behavioral criteria.'],
                    ['criterion' => 'Segment Prioritization & Scoring Logic', 'title' => 'Segment Prioritization & Scoring Logic', 'points' => 25, 'maxScore' => 25, 'description' => 'Objective scoring methodology evaluating market size, purchasing power, and brand alignment.'],
                    ['criterion' => 'Audience Alignment to Client Offerings', 'title' => 'Audience Alignment to Client Offerings', 'points' => 20, 'maxScore' => 20, 'description' => 'Logically bridges UrbanNest product catalog and price points with customer lifestyle realities.'],
                    ['criterion' => 'Consumer Psychology Insights', 'title' => 'Consumer Psychology Insights', 'points' => 15, 'maxScore' => 15, 'description' => 'Insightful understanding of emotional triggers (moving, nesting, self-expression) driving decor purchases.'],
                    ['criterion' => 'Worksheet Structure & Presentation', 'title' => 'Worksheet Structure & Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean tabular design, clear definitions, and professional formatting.'],
                ],
            ],
            [
                'id' => 'task_dm_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'DM-05: Create Customer Personas',
                'short_description' => 'Develop two comprehensive, visual buyer personas for UrbanNest detailing demographics, pain points, motivations, shopping habits, and messaging hooks.',
                'background_context' => "Personas humanize market data, giving creative and copy teams a vivid mental model of the person they are addressing. Maya Lin has tasked you with developing two comprehensive, professional Buyer Personas for UrbanNest Home Decor: one representing the primary target audience and one representing the secondary audience.",
                'instructions' => "### Objective\nDevelop two detailed, visually compelling Buyer Personas for UrbanNest Home Decor, document consumer journeys, and define high-converting messaging hooks.\n\n### Required Buyer Personas to Develop\n1. **Persona 1 (Primary): 'Eco-Conscious Urban Renter' — e.g., Emma Laurent (Age 27)**\n   - Graphic Designer living in a rented 1-bedroom apartment in Seattle.\n   - Values: Clean Scandinavian aesthetics, eco-friendly materials, multifunctional decor.\n   - Pain Points: Limited square footage, rental restrictions on wall damage, fast-furniture breaks easily.\n   - Media Habits: Daily Instagram and Pinterest user, listens to design podcasts, shops via mobile.\n   - Purchasing Trigger: Redecorating living room space to feel peaceful after work.\n2. **Persona 2 (Secondary): 'First-Time Suburban Homeowner' — e.g., Marcus & David Chen (Age 34)**\n   - Tech Project Manager & School Administrator who recently purchased a 3-bedroom starter home.\n   - Values: Durability, cohesive room styling, warm hospitality, value for money.\n   - Pain Points: Overwhelmed by empty rooms, interior designer fees are too high, mismatch between big box stores and boutique prices.\n   - Media Habits: Reads home renovation blogs, searches Google for 'how to style open shelving', active on Facebook home groups.\n\n### Step-by-Step Instructions\n1. **Build Persona Profile Sheets**:\n   - Include for each persona: Name, Photo / Avatar representation, Demographic Snapshot, Day-in-the-Life narrative, Goals & Aspirations, Frustrations & Pain Points, Preferred Digital Channels, and Objections to Buying.\n2. **Formulate Brand Messaging Hooks**:\n   - Craft 2 specific messaging hooks / value propositions tailored to each persona (e.g., 'Rental-Friendly Sophistication: Decor that moves with you without sacrificing elegance').\n3. **Channel Mapping**:\n   - Identify which social platform, content format, and ad type is most effective at reaching each persona.\n\n### Deliverables\n- Two Complete Buyer Persona Profiles (`.pdf` or visual presentation slides)\n- Persona Strategy & Messaging Hooks Brief (`.pdf` or `.docx`)\n\n### Acceptance Criteria\n- Two fully fleshed-out personas with rich demographic, psychographic, and behavioral details\n- Authentic consumer pain points reflecting real home furnishing challenges\n- Compelling, distinct messaging hooks and communication channels mapped to each persona",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Two Complete Buyer Persona Profiles (.pdf or slides)',
                    'Persona Strategy & Messaging Hooks Brief (.pdf or .docx)',
                ],
                'rubric' => [
                    ['criterion' => 'Persona Depth & Psychological Realism', 'title' => 'Persona Depth & Psychological Realism', 'points' => 30, 'maxScore' => 30, 'description' => 'Vivid, authentic profiles capturing genuine consumer aspirations, lifestyle frictions, and shopping behaviors.'],
                    ['criterion' => 'Pain Point & Motivation Alignment', 'title' => 'Pain Point & Motivation Alignment', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear correlation between persona decor challenges (small spaces, budget limits) and UrbanNest solutions.'],
                    ['criterion' => 'Messaging Hooks & Value Proposition', 'title' => 'Messaging Hooks & Value Proposition', 'points' => 20, 'maxScore' => 20, 'description' => 'Persuasive, customer-centric value propositions and marketing hooks tailored to each profile.'],
                    ['criterion' => 'Channel & Media Habit Mapping', 'title' => 'Channel & Media Habit Mapping', 'points' => 15, 'maxScore' => 15, 'description' => 'Accurate mapping of digital touchpoints and content formats matching each persona browsing habits.'],
                    ['criterion' => 'Visual Polish & Design Presentation', 'title' => 'Visual Polish & Design Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Aesthetic, well-organized persona layout with professional typography and clean visual hierarchy.'],
                ],
            ],
            [
                'id' => 'task_dm_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'DM-06: Develop a Digital Marketing Strategy',
                'short_description' => 'Architect a comprehensive 6-month digital marketing strategy for UrbanNest: define SMART objectives, channel mixes, budgets, and KPI scorecards.',
                'background_context' => "Tactics without strategy lead to wasted marketing budgets. With audience research completed, Maya Lin has asked you to architect a 6-month Digital Marketing Strategy for UrbanNest Home Decor. You will formulate SMART objectives, determine channel allocations, establish leading and lagging KPIs, and map a cohesive campaign timeline across the marketing funnel.",
                'instructions' => "### Objective\nDevelop an integrated 6-month Digital Marketing Strategy for UrbanNest Home Decor, establish measurable KPIs, and create a strategic implementation timeline.\n\n### Strategy Architecture Requirements\n1. **SMART Marketing Objectives** (Specific, Measurable, Achievable, Relevant, Time-Bound):\n   - Objective 1: Grow website organic traffic from 1,200 to 12,000 monthly unique visitors within 6 months.\n   - Objective 2: Build an owned email subscriber community of 3,500 qualified leads with $\ge 25\%$ open rate.\n   - Objective 3: Achieve 250 monthly e-commerce transactions with an Average Order Value (AOV) of $\ge \$65.00$.\n2. **Channel Strategy & Funnel Mapping**:\n   - **Top of Funnel (Awareness)**: Instagram visual reels, Pinterest inspirational boards, SEO lifestyle blogs.\n   - **Middle of Funnel (Consideration)**: Room styling guides, email welcome series, customer reviews/UGC.\n   - **Bottom of Funnel (Conversion)**: Google Search commercial ads, abandoned cart email automations, retargeting.\n3. **KPI & Measurement Framework**:\n   - Define metrics for Reach, Engagement, Acquisition, Conversion, and Retention.\n4. **Campaign Phasing Timeline (Gantt Chart)**:\n   - Phase 1 (Months 1–2): Foundation & Discovery (SEO optimization, social content setup, email capture).\n   - Phase 2 (Months 3–4): Traffic Acceleration (Launch seasonal campaign, Pinterest expansion, PPC testing).\n   - Phase 3 (Months 5–6): Conversion & Retention (Retargeting, VIP referral program, holiday prep).\n\n### Deliverables\n- Master Digital Marketing Strategy Document (`.pdf`, 5–7 pages)\n- Strategy KPI & Implementation Roadmap Spreadsheet (`.xlsx`)\n\n### Acceptance Criteria\n- Complete strategic document covering SMART objectives, audience alignment, and channel mixes\n- Comprehensive KPI scorecard mapping metrics to each funnel stage\n- Professional implementation roadmap with realistic milestones and resource assumptions",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Master Digital Marketing Strategy Document (.pdf)',
                    'Strategy KPI & Implementation Roadmap Spreadsheet (.xlsx)',
                ],
                'rubric' => [
                    ['criterion' => 'Strategic Alignment & SMART Objectives', 'title' => 'Strategic Alignment & SMART Objectives', 'points' => 30, 'maxScore' => 30, 'description' => 'Formulation of clear, measurable, time-bound commercial objectives aligned with UrbanNest growth targets.'],
                    ['criterion' => 'Multi-Channel Funnel Architecture', 'title' => 'Multi-Channel Funnel Architecture', 'points' => 25, 'maxScore' => 25, 'description' => 'Seamless integration of awareness, consideration, and conversion tactics across digital channels.'],
                    ['criterion' => 'KPI Scorecard & Measurability', 'title' => 'KPI Scorecard & Measurability', 'points' => 20, 'maxScore' => 20, 'description' => 'Comprehensive performance measurement framework linking metrics to business ROI.'],
                    ['criterion' => 'Implementation Feasibility & Phasing', 'title' => 'Implementation Feasibility & Phasing', 'points' => 15, 'maxScore' => 15, 'description' => 'Realistic 6-month phased roadmap with logical milestone sequencing and resource allocation.'],
                    ['criterion' => 'Document Polish & Executive Presentation', 'title' => 'Document Polish & Executive Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'High-caliber strategic report with clear executive summary, diagrams, and corporate typography.'],
                ],
            ],

            // =========================================================================
            // WEEK 3 — Content Marketing and Social Media
            // =========================================================================
            [
                'id' => 'task_dm_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'DM-07: Develop a Content Marketing Plan',
                'short_description' => 'Define 4 core content pillars, establish brand tone of voice, map formats to customer funnel stages, and build a Content Marketing Matrix.',
                'background_context' => "Modern consumers do not buy products; they buy better versions of their living environments. Maya Lin has tasked you with developing an editorial Content Marketing Plan for UrbanNest. You will establish 4 distinct content pillars that provide ongoing value to home decor enthusiasts, establish an authentic brand tone of voice, and map content formats to customer buying stages.",
                'instructions' => "### Objective\nArchitect an editorial Content Marketing Plan for UrbanNest Home Decor, establish 4 core content pillars, and construct a Content Funnel Matrix.\n\n### The 4 Content Pillars to Establish\n1. **Pillar 1: 'Room Styling & Space Transformation' (Educational / Inspiration)**\n   - Topics: Small-space apartment styling hacks, seasonal color palette guides, how to layer textiles and lighting.\n2. **Pillar 2: 'Product Spotlight & Sustainable Craftsmanship' (Value / Trust)**\n   - Topics: Behind the design of artisan ceramic vases, sustainably harvested linen care, multifunctional furniture features.\n3. **Pillar 3: 'Real Homes & Community Living' (Social Proof / UGC)**\n   - Topics: Customer room tours, tagged #MyUrbanNest photo features, interior design Q&As.\n4. **Pillar 4: 'Mindful Living & Hygge Rituals' (Lifestyle / Brand Affinity)**\n   - Topics: Creating cozy reading nooks, decluttering for mental clarity, affordable weekend home upgrades.\n\n### Step-by-Step Instructions\n1. **Brand Voice & Tone Guidelines**:\n   - Define UrbanNest's brand voice: Warm, encouraging, design-literate, approachable, unpretentious.\n   - Document 'We Are / We Are Not' guidelines (e.g., 'We are stylish and accessible; We are NOT luxury-exclusive or snobby').\n2. **Content Pillar Matrix**:\n   - Construct a matrix in Excel or Docs mapping each pillar to: Content Objective, Target Persona, Formats (Carousel, Reel, Blog post, Infographic), Publishing Frequency, and Sample Post Headlines.\n3. **Funnel Content Mapping**:\n   - Map 3 specific content assets to Top-of-Funnel (Viral Reel styling tips), Middle-of-Funnel (Downloadable Apartment Styling Guide PDF), and Bottom-of-Funnel (Customer Room Makeover Before/After with product shopping tags).\n\n### Deliverables\n- Content Marketing Strategy Document (`.pdf`, 3–4 pages)\n- Content Pillar & Funnel Mapping Matrix (`.xlsx` or `.pdf`)\n\n### Acceptance Criteria\n- Comprehensive definition of 4 distinct, engaging content pillars tailored to home decor enthusiasts\n- Actionable brand voice guidelines with clear 'do and don't' communication rules\n- Logical mapping of content assets across all three funnel stages",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Content Marketing Strategy Document (.pdf)',
                    'Content Pillar & Funnel Mapping Matrix (.xlsx or .pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Content Pillar Diversity & Relevance', 'title' => 'Content Pillar Diversity & Relevance', 'points' => 30, 'maxScore' => 30, 'description' => 'Rich, complementary content pillars balancing education, aesthetic inspiration, social proof, and lifestyle.'],
                    ['criterion' => 'Brand Voice & Tone Definition', 'title' => 'Brand Voice & Tone Definition', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear, authentic brand personality guidelines distinguishing UrbanNest from generic competitors.'],
                    ['criterion' => 'Funnel Stage Content Mapping', 'title' => 'Funnel Stage Content Mapping', 'points' => 20, 'maxScore' => 20, 'description' => 'Precise alignment of content formats and messaging to awareness, consideration, and conversion phases.'],
                    ['criterion' => 'Creative Ideation & Headline Quality', 'title' => 'Creative Ideation & Headline Quality', 'points' => 15, 'maxScore' => 15, 'description' => 'Engaging, click-worthy post titles and creative concepts that spark customer interest.'],
                    ['criterion' => 'Documentation Polish & Presentation', 'title' => 'Documentation Polish & Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Professional report structure, clean spreadsheet layout, and thoughtful design.'],
                ],
            ],
            [
                'id' => 'task_dm_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'DM-08: Create a Social Media Content Calendar',
                'short_description' => 'Construct a detailed 14-day multi-platform social media publishing calendar in Excel/Sheets featuring copy hooks, formats, CTAs, and hashtags.',
                'background_context' => "Consistency is the lifeblood of social media algorithms and community growth. Maya Lin has assigned you to prepare an operational 14-day Social Media Content Calendar for UrbanNest Home Decor across Instagram, Pinterest, and TikTok. You will schedule daily posts, write engaging copy hooks, select optimal media formats, define calls to action (CTAs), and balance content pillars.",
                'instructions' => "### Objective\nDevelop a comprehensive 14-day multi-platform social media content calendar in Excel or Google Sheets, ensure pillar variety, and draft scheduling rationale.\n\n### Calendar Specification Requirements (14 Consecutive Days)\n- **Columns Required in Calendar Spreadsheet**:\n  1. Day & Date (Day 1 through Day 14)\n  2. Target Platform (Instagram, Pinterest, TikTok, Facebook)\n  3. Assigned Content Pillar\n  4. Post Format (Reel / Short Video, Carousel Post, Single Aesthetic Image, Infographic, Story)\n  5. Working Post Title / Concept Hook\n  6. Caption Draft & Storytelling Angle\n  7. Call to Action (CTA) — e.g., 'Save this pin for your next weekend room refresh'\n  8. Curated Hashtags (3–5 targeted tags: #UrbanNestDecor #SmallSpaceStyling #JapandiHome)\n  9. Visual Asset Description / Creative Brief notes\n  10. Business KPI / Goal (Saves, Shares, Comments, Profile Bio Clicks)\n\n### Step-by-Step Instructions\n1. **Build the Calendar Spreadsheet**:\n   - Structure a dynamic spreadsheet with color-coded content pillars and clear status flags.\n2. **Balance Content Distribution**:\n   - Apply the 70/20/10 rule: 70% value/educational/inspirational, 20% community/shared UGC, 10% direct commercial/promotional.\n   - Ensure weekend posts focus on leisure browsing and home improvement projects.\n3. **Author Scheduling Rationale Brief**:\n   - Write a 1-page brief explaining optimal posting times, platform-specific adaptations, and community management response protocols.\n\n### Deliverables\n- 14-Day Social Media Content Calendar (`.xlsx` or Google Sheets export)\n- Content Scheduling Strategy & Workflow Brief (`.pdf`)\n\n### Acceptance Criteria\n- Complete 14-day schedule with all 10 required data attributes populated for every post\n- Strategic balance of content pillars without back-to-back repetitive promotions\n- Platform-native post formats and high-converting calls to action",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    '14-Day Social Media Content Calendar (.xlsx)',
                    'Content Scheduling Strategy & Workflow Brief (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Calendar Completeness & Granularity', 'title' => 'Calendar Completeness & Granularity', 'points' => 30, 'maxScore' => 30, 'description' => 'Exhaustive 14-day schedule detailing platforms, formats, hooks, captions, CTAs, and hashtags without omissions.'],
                    ['criterion' => 'Pillar Balance & Variety (70/20/10 Rule)', 'title' => 'Pillar Balance & Variety (70/20/10 Rule)', 'points' => 25, 'maxScore' => 25, 'description' => 'Harmonious mix of educational styling tips, aesthetic imagery, social proof, and commercial promotions.'],
                    ['criterion' => 'Platform-Specific Adaptation', 'title' => 'Platform-Specific Adaptation', 'points' => 20, 'maxScore' => 20, 'description' => 'Thoughtful tailoring of content formats for Instagram (carousels), Pinterest (vertical pins), and TikTok (short video).'],
                    ['criterion' => 'Copy Hooks & Call-to-Action Strength', 'title' => 'Copy Hooks & Call-to-Action Strength', 'points' => 15, 'maxScore' => 15, 'description' => 'Compelling engagement prompts, save-worthy styling advice, and clear conversion paths.'],
                    ['criterion' => 'Spreadsheet Architecture & Usability', 'title' => 'Spreadsheet Architecture & Usability', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean, color-coded tabular layout with filters, frozen panes, and professional presentation.'],
                ],
            ],
            [
                'id' => 'task_dm_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'DM-09: Design Social Media Marketing Creatives',
                'short_description' => 'Design at least 3 distinct, publication-grade social media creative visual assets using Canva or design tools, adhering to UrbanNest brand guidelines.',
                'background_context' => "In home decor marketing, visuals make or break a campaign. Consumers decide whether to engage within 1.5 seconds of scrolling. Maya Lin has tasked you with designing 3 distinct, professional social media creative assets for UrbanNest Home Decor using Canva (free version) or preferred design software, accompanied by a Design Rationale Document.",
                'instructions' => "### Objective\nDesign 3 publication-ready social media visual creative concepts for UrbanNest Home Decor, apply brand styling principles, and author a Design Rationale Brief.\n\n### UrbanNest Brand Design Guidelines\n- **Color Palette**:\n  - Primary: Warm Sand (`#E8DFD8`), Soft Terracotta (`#C27D60`), Sage Green (`#8A9A86`)\n  - Neutrals: Charcoal Grey (`#2B2B2B`) for text, Crisp Off-White (`#FAF8F5`) for backgrounds\n- **Typography**: Clean modern serif for headlines (e.g., Playfair Display or Cormorant Garamond), clean minimalist sans-serif for body copy (e.g., Montserrat, Inter, or Open Sans).\n- **Visual Aesthetic**: Minimalist, uncluttered Scandinavian/Japandi vibe, warm natural sunlight, balanced negative space.\n\n### Required 3 Creative Concepts to Produce\n1. **Concept 1: Product Collection Showcase (Instagram 1:1 or 4:5 Portrait)**\n   - Featuring UrbanNest's 'Nordic Ceramic Vase Collection' with clean typography, price callout, and subtle 'New In' badge.\n2. **Concept 2: Educational Styling Tip Carousel / Graphic (1:1 Square or 9:16 Story)**\n   - '3 Rules for Styling Your Living Room Coffee Table' with step-by-step visual bullet points and product staging.\n3. **Concept 3: Seasonal Promotional / Flash Offer Graphic (1:1 or Pinterest 2:3 Pin)**\n   - 'Spring Living Refresh: Enjoy 15% Off Your First Order' with coupon code callout `SPRINGNEST` and clear CTA button graphic.\n\n### Step-by-Step Instructions\n1. **Design Creative Assets**:\n   - Use Canva or design tools to produce high-resolution assets (1080x1080px or 1080x1350px).\n   - Ensure high image quality, readable contrast, and proper margins.\n2. **Design Rationale Document**:\n   - Detail design choices for each creative: Visual hierarchy, color psychology, typography pairing, target audience appeal, and expected engagement metric.\n\n### Deliverables\n- 3+ High-Resolution Creative Asset Files (`.png` / `.jpg` or compiled in PDF)\n- Creative Design Rationale & Brand Asset Guide (`.pdf`)\n\n### Acceptance Criteria\n- 3 distinct, visually polished creatives matching the 3 specified conceptual briefs\n- Strict adherence to UrbanNest brand color palette, typography, and minimalist aesthetic\n- Professional design rationale explaining visual choices and marketing objectives",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    '3+ High-Resolution Creative Asset Files (.png or .pdf)',
                    'Creative Design Rationale & Brand Asset Guide (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Visual Quality & Aesthetic Appeal', 'title' => 'Visual Quality & Aesthetic Appeal', 'points' => 30, 'maxScore' => 30, 'description' => 'Publication-grade graphic design, balanced negative space, clean layout, and high-resolution imagery.'],
                    ['criterion' => 'Brand Consistency & Guidelines Adherence', 'title' => 'Brand Consistency & Guidelines Adherence', 'points' => 25, 'maxScore' => 25, 'description' => 'Strict compliance with UrbanNest color palette, typography pairings, and minimalist aesthetic.'],
                    ['criterion' => 'Marketing Impact & Hierarchy of Information', 'title' => 'Marketing Impact & Hierarchy of Information', 'points' => 20, 'maxScore' => 20, 'description' => 'Effective visual hierarchy guiding viewer eye from headline to product focal point to CTA.'],
                    ['criterion' => 'Concept Diversity across Touchpoints', 'title' => 'Concept Diversity across Touchpoints', 'points' => 15, 'maxScore' => 15, 'description' => 'Distinct execution across product showcase, educational styling tip, and promotional offer formats.'],
                    ['criterion' => 'Design Rationale Document Quality', 'title' => 'Design Rationale Document Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Articulate explanation of visual psychology, typography decisions, and commercial objectives.'],
                ],
            ],

            // =========================================================================
            // WEEK 4 — SEO and Website Optimization
            // =========================================================================
            [
                'id' => 'task_dm_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'DM-10: Perform Keyword Research',
                'short_description' => 'Conduct keyword research for UrbanNest using Google Trends and free SEO tools, categorize by search intent, and construct a prioritization matrix.',
                'background_context' => "Organic search traffic represents the highest-converting, most sustainable channel for e-commerce brands. Maya Lin has assigned you to execute comprehensive Keyword Research for UrbanNest Home Decor. You will identify 30+ commercial and informational search queries using Google Trends, free SEO tools, and competitor benchmarking, classify them by search intent, and prioritize target keywords.",
                'instructions' => "### Objective\nExecute keyword research for UrbanNest Home Decor, classify search intent across the buyer journey, and build an actionable Keyword Prioritization Matrix.\n\n### 4 Search Intent Categories to Classify\n1. **Informational**: User wants to learn (e.g., 'how to style small living room', 'minimalist home decor ideas').\n2. **Navigational**: User looking for a specific brand/site (e.g., 'UrbanNest website', 'UrbanNest ceramics').\n3. **Commercial Investigation**: User comparing options (e.g., 'best affordable home decor brands', 'scandinavian dining chair reviews').\n4. **Transactional**: User ready to purchase (e.g., 'buy ceramic vase online', 'modern table lamp free shipping').\n\n### Step-by-Step Instructions\n1. **Keyword Discovery**:\n   - Discover 30+ keywords across UrbanNest's 4 core product categories: Living Room Accents, Lighting, Kitchen & Dining, Textiles & Wall Art.\n   - Utilize Google Trends, Google Keyword Planner concepts, AnswerThePublic, or free keyword generators.\n2. **Keyword Research Spreadsheet**:\n   - Record: Target Keyword, Search Intent (Informational / Commercial / Transactional), Estimated Monthly Search Volume tier (High / Medium / Low), Keyword Difficulty proxy (Low / Medium / High), Target UrbanNest Web Page / URL mapping, and Priority Tier (P1 / P2 / P3).\n3. **Keyword Strategy Brief**:\n   - Write a 2-page brief analyzing long-tail keyword opportunities (e.g., 'sustainable ceramic vase set' vs broad 'vase') and explain how long-tail terms offer higher conversion intent for emerging startups.\n\n### Deliverables\n- Keyword Research Spreadsheet (`shopease_keyword_research.xlsx` or `.pdf`)\n- Keyword Strategy & Search Intent Analysis Brief (`.pdf`)\n\n### Acceptance Criteria\n- Minimum of 30 relevant home decor keywords properly classified into all 4 search intent types\n- Objective prioritization framework mapping keywords to specific product collection pages\n- Strategic analysis detailing the commercial value of long-tail vs head search queries",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Keyword Research Spreadsheet (.xlsx)',
                    'Keyword Strategy & Search Intent Analysis Brief (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Keyword Relevance & Research Breadth', 'title' => 'Keyword Relevance & Research Breadth', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehensive catalog of 30+ highly relevant keywords reflecting genuine decor search demand.'],
                    ['criterion' => 'Search Intent Classification Rigor', 'title' => 'Search Intent Classification Rigor', 'points' => 25, 'maxScore' => 25, 'description' => 'Flawless categorization of informational, navigational, commercial, and transactional search queries.'],
                    ['criterion' => 'Long-Tail Opportunity Analysis', 'title' => 'Long-Tail Opportunity Analysis', 'points' => 20, 'maxScore' => 20, 'description' => 'Perceptive identification of low-competition, high-converting long-tail keyword clusters.'],
                    ['criterion' => 'Prioritization & Page URL Mapping', 'title' => 'Prioritization & Page URL Mapping', 'points' => 15, 'maxScore' => 15, 'description' => 'Logical assignment of keywords to relevant product categories, collection pages, and blog posts.'],
                    ['criterion' => 'Spreadsheet Quality & Documentation', 'title' => 'Spreadsheet Quality & Documentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean tabular formatting, sorted columns, clear data validation, and professional brief layout.'],
                ],
            ],
            [
                'id' => 'task_dm_11',
                'internship_id' => $internshipId,
                'task_number' => 11,
                'title' => 'DM-11: Conduct an On-Page SEO Audit',
                'short_description' => 'Audit 3 sample web pages of UrbanNest for on-page SEO elements: Title tags, Meta descriptions, H1/H2 tags, URL structure, and image ALT text.',
                'background_context' => "Even the best products fail to rank if on-page technical factors confuse search engine crawlers. Maya Lin has provided mock HTML page extracts from 3 primary UrbanNest website pages: Homepage, 'Living Room Accents' Collection Page, and 'Nordic Ceramic Vase' Product Page. You will conduct a comprehensive On-Page SEO Audit evaluating meta tags, heading hierarchies, URL structures, image optimization, and internal links.",
                'instructions' => "### Objective\nExecute an On-Page SEO Audit on 3 UrbanNest website page templates, identify technical SEO deficiencies, and compile an actionable Audit Findings Report.\n\n### Sample Pages Under Audit\n1. **Page A: Homepage (`/`)**\n   - Current Title: `Home - UrbanNest` (Generic, under 20 chars, misses primary keywords)\n   - Current Meta Description: `Welcome to our shop. We sell home decor.` (Missing value proposition, no CTA, only 42 chars)\n   - Current Headings: Multiple `<h1>` tags found (`<h1>New Arrivals</h1>`, `<h1>Featured</h1>`)\n2. **Page B: Collection Page (`/collections/living-room-decor`)**\n   - Current Title: `Living Room` (Missing brand name and descriptive keywords)\n   - Current URL: `/products_category_id_22?filter=all` (Messy dynamic parameter, poor readability)\n   - Image ALT Text: All 12 product thumbnails have generic ALT text `image1.jpg`, `photo.png`\n3. **Page C: Product Page (`/products/nordic-ceramic-vase`)**\n   - Product description is a flat 30-word paragraph without bullet points, dimensions, or material specifications.\n\n### Step-by-Step Instructions\n1. **Audit Checklist Development**:\n   - Build an On-Page SEO Audit Checklist in Excel evaluating: URL Structure, Title Tag Length (50–60 chars), Meta Description (150–160 chars), H1 Uniqueness, H2/H3 Structure, Image ALT Text, Keyword Density, Internal Linking, and Mobile Friendliness.\n2. **Audit Execution & Defect Logging**:\n   - Systematically audit all 3 pages and document every discovered issue with its severity (High / Medium / Low).\n3. **On-Page SEO Findings Report**:\n   - Author an executive report explaining why duplicate H1s harm keyword relevance, how missing ALT text breaks accessibility and image search, and how poorly written meta descriptions reduce organic Click-Through Rate (CTR).\n\n### Deliverables\n- On-Page SEO Audit Checklist (`.xlsx` or `.pdf`)\n- Technical SEO Findings & Recommendations Report (`.pdf`)\n\n### Acceptance Criteria\n- Complete audit across all 3 pages evaluating meta tags, headings, URLs, images, and links\n- Accurate identification of Title/Meta character limits and technical on-page deficiencies\n- Clear, actionable technical guidance for web developers to implement fixes",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'On-Page SEO Audit Checklist (.xlsx or .pdf)',
                    'Technical SEO Findings & Recommendations Report (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'On-Page Audit Thoroughness', 'title' => 'On-Page Audit Thoroughness', 'points' => 30, 'maxScore' => 30, 'description' => 'Exhaustive audit evaluating Title tags, Meta descriptions, heading tags, URLs, ALT text, and internal links.'],
                    ['criterion' => 'Technical Precision & Character Limits', 'title' => 'Technical Precision & Character Limits', 'points' => 25, 'maxScore' => 25, 'description' => 'Exact understanding of SERP snippet character boundaries (50-60 title, 150-160 meta) and heading hierarchies.'],
                    ['criterion' => 'Accessibility & Image SEO Analysis', 'title' => 'Accessibility & Image SEO Analysis', 'points' => 20, 'maxScore' => 20, 'description' => 'Insightful evaluation of image ALT text, file compression, and descriptive naming for Google Image search.'],
                    ['criterion' => 'Actionable Developer Guidance', 'title' => 'Actionable Developer Guidance', 'points' => 15, 'maxScore' => 15, 'description' => 'Clear, prioritized remediation recommendations that can be directly implemented by web developers.'],
                    ['criterion' => 'Report Organization & Professional Layout', 'title' => 'Report Organization & Professional Layout', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-structured technical report with clear checklists, tables, and before-and-after callout boxes.'],
                ],
            ],
            [
                'id' => 'task_dm_12',
                'internship_id' => $internshipId,
                'task_number' => 12,
                'title' => 'DM-12: Develop an SEO Content Optimization Plan',
                'short_description' => 'Rewrite meta tags, optimize heading hierarchies, and draft rich, keyword-integrated product copy for UrbanNest with before-and-after comparisons.',
                'background_context' => "Identifying SEO deficiencies is only the diagnostic phase; the real commercial gain comes from rewriting web assets to rank and convert. Maya Lin has assigned you to develop a complete SEO Content Optimization Plan for UrbanNest's premier product page: 'Nordic Ceramic Vase Set'. You will rewrite title tags, craft compelling meta descriptions, optimize headers, and produce persuasive, keyword-rich product copy.",
                'instructions' => "### Objective\nDevelop an SEO Content Optimization Plan for an UrbanNest product page, write optimized copy with natural keyword integration, and produce a before-and-after comparison.\n\n### Step-by-Step Instructions\n1. **Target Keyword Mapping**:\n   - Primary Keyword: `modern ceramic vase set` (Search volume: High, Intent: Commercial/Transactional)\n   - Secondary Keywords: `scandinavian flower vase`, `minimalist ceramic home decor`, `matte terracotta table vase`\n2. **SERP Snippet Optimization**:\n   - **Before Title**: `Ceramic Vase - UrbanNest` (24 chars)\n   - **Proposed Optimized Title**: `Modern Ceramic Vase Set | Minimalist Home Decor | UrbanNest` (58 chars — exact SERP sweet spot)\n   - **Before Meta**: `Buy our ceramic vase online. Great quality.` (41 chars)\n   - **Proposed Optimized Meta**: `Elevate your living space with our handcrafted modern ceramic vase set. Sustainable, Scandinavian design with a matte finish. Free shipping on orders over $50!` (158 chars)\n3. **Heading Hierarchy & On-Page Copy Rewrite**:\n   - Structure single `<h1>` with primary keyword.\n   - Craft `<h2>` and `<h3>` subheadings addressing styling ideas, materials, and dimensions.\n   - Write a 200–300 word rich product description balancing persuasive consumer storytelling with natural, unforced keyword placement.\n   - Add structured bullet points: Dimensions, Material (100% Stoneware Ceramic), Care Instructions, and Shipping/Returns.\n4. **Image ALT Text Specifications**:\n   - Draft descriptive ALT tags for 3 product gallery images incorporating secondary keywords naturally.\n5. **Before-and-After Comparison Document**:\n   - Package the optimization plan in a clean, side-by-side comparison format.\n\n### Deliverables\n- SEO Content Optimization Plan & Copy Rewrite (`.pdf` or `.docx`)\n- Before-and-After SERP Snippet & Copy Comparison Table (`.xlsx` or embedded in report)\n\n### Acceptance Criteria\n- Optimized Title tag (50–60 chars) and Meta description (150–160 chars) containing primary keywords and persuasive CTAs\n- Flawless heading hierarchy with single H1 and organized H2/H3 subheadings\n- High-converting, engaging 200–300 word product copy free of keyword stuffing",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'SEO Content Optimization Plan & Copy Rewrite (.pdf or .docx)',
                    'Before-and-After SERP Snippet & Copy Comparison Table (.xlsx or .pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'SERP Metadata Craftsmanship', 'title' => 'SERP Metadata Craftsmanship', 'points' => 30, 'maxScore' => 30, 'description' => 'Precision writing of Title tag and Meta description within strict character counts with compelling CTAs.'],
                    ['criterion' => 'Keyword Integration & Natural Density', 'title' => 'Keyword Integration & Natural Density', 'points' => 25, 'maxScore' => 25, 'description' => 'Natural, elegant integration of primary and secondary keywords without awkward repetition or stuffing.'],
                    ['criterion' => 'Persuasive Copywriting & Conversion Focus', 'title' => 'Persuasive Copywriting & Conversion Focus', 'points' => 20, 'maxScore' => 20, 'description' => 'Compelling, sensory product descriptions addressing consumer desires, material quality, and styling versatility.'],
                    ['criterion' => 'Content Structure & Technical SEO Elements', 'title' => 'Content Structure & Technical SEO Elements', 'points' => 15, 'maxScore' => 15, 'description' => 'Proper heading tags (H1, H2, H3), structured bullet lists, and descriptive image ALT text tags.'],
                    ['criterion' => 'Before-and-After Presentation Quality', 'title' => 'Before-and-After Presentation Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Clear visual comparison demonstrating the dramatic quality improvement over baseline copy.'],
                ],
            ],

            // =========================================================================
            // WEEK 5 — Social Media Campaign Management
            // =========================================================================
            [
                'id' => 'task_dm_13',
                'internship_id' => $internshipId,
                'task_number' => 13,
                'title' => 'DM-13: Plan a Social Media Campaign',
                'short_description' => 'Architect a 4-week integrated social media campaign for UrbanNest Spring Collection launch: define objectives, flight phases, channels, and KPIs.',
                'background_context' => "Single social posts provide incremental reach, but structured campaigns create cultural momentum and sales surges. UrbanNest is launching its flagship 'Serene Living: Modern Spring Collection' featuring pastel ceramics, lightweight linen throws, and minimalist lighting. Maya Lin has assigned you to architect a 4-week Social Media Campaign Plan driving brand buzz, engagement, and website traffic.",
                'instructions' => "### Objective\nDevelop a 4-week integrated Social Media Campaign Plan for the 'Serene Living: Modern Spring Collection', define campaign phases, select platform mixes, and establish KPIs.\n\n### Campaign Flight Phases (4-Week Architecture)\n- **Week 1: Teaser & Anticipation Phase ('The Unveiling')**\n  - Behind-the-scenes mood boards, sneak peeks of ceramic glazing, countdown stories, VIP waitlist signup.\n- **Week 2: Official Launch & Collection Reveal ('Welcome Spring Home')**\n  - High-impact collection showcase video, hero product carousels, founder introduction, influencer PR gifting unboxings.\n- **Week 3: Social Proof & Engagement Phase ('Styled by You')**\n  - Customer styling tips, interactive room polls, user-generated content (UGC) spotlight, designer Q&A live session.\n- **Week 4: Last Chance & Urgency Phase ('Complete Your Sanctuary')**\n  - Limited-edition bundle discounts, countdown timers, seasonal shipping deadlines, customer review roundups.\n\n### Step-by-Step Instructions\n1. **Campaign Master Blueprint**:\n   - Define Campaign Name, Tagline (`#SereneLivingAtHome`), Core Value Proposition, and Target Personas.\n   - Formulate SMART Campaign Objectives (e.g., Generate 25,000 organic social impressions, 1,500 link clicks, and 300 email signups).\n2. **Platform Strategy**:\n   - Detail specific roles for Instagram (visual storytelling & reels), Pinterest (idea pins & room boards), and TikTok (short-form unboxings).\n3. **Campaign Master Timeline & Gantt Chart**:\n   - Build a weekly Gantt schedule in Excel detailing content deliverables, publishing dates, and responsibilities.\n\n### Deliverables\n- Social Media Campaign Master Plan (`.pdf`, 4–5 pages)\n- Campaign Flight Timeline & Gantt Schedule (`.xlsx` or `.pdf`)\n\n### Acceptance Criteria\n- Cohesive 4-week phased campaign architecture covering teaser, launch, engagement, and conversion\n- Clear platform role differentiation and measurable engagement KPIs\n- Well-structured campaign timeline with specific asset delivery milestones",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Social Media Campaign Master Plan (.pdf)',
                    'Campaign Flight Timeline & Gantt Schedule (.xlsx or .pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Campaign Architecture & Phasing Logic', 'title' => 'Campaign Architecture & Phasing Logic', 'points' => 30, 'maxScore' => 30, 'description' => 'Strategic 4-week flight structure smoothly transitioning from teaser curiosity to launch momentum and final conversion.'],
                    ['criterion' => 'Objective Precision & Target Audience Alignment', 'title' => 'Objective Precision & Target Audience Alignment', 'points' => 25, 'maxScore' => 25, 'description' => 'Measurable SMART targets directly addressing the desires and browsing behaviors of core decor personas.'],
                    ['criterion' => 'Multi-Platform Role Differentiation', 'title' => 'Multi-Platform Role Differentiation', 'points' => 20, 'maxScore' => 20, 'description' => 'Strategic exploitation of Instagram, Pinterest, and TikTok native strengths without copy-pasting.'],
                    ['criterion' => 'Timeline Feasibility & Operational Realism', 'title' => 'Timeline Feasibility & Operational Realism', 'points' => 15, 'maxScore' => 15, 'description' => 'Realistic scheduling of production, reviews, publishing windows, and community engagement.'],
                    ['criterion' => 'Document Polish & Strategic Polish', 'title' => 'Document Polish & Strategic Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Professional campaign brief layout with executive summary, Gantt visual, and aesthetic styling.'],
                ],
            ],
            [
                'id' => 'task_dm_14',
                'internship_id' => $internshipId,
                'task_number' => 14,
                'title' => 'DM-14: Develop Campaign Captions and Creative Assets',
                'short_description' => 'Write 6 high-converting platform-tailored post captions with hashtags and design 2 supporting campaign creative assets for the Spring Collection.',
                'background_context' => "A great campaign strategy requires exceptional execution in copy and design. Maya Lin has tasked you with developing the creative assets for the 'Serene Living: Modern Spring Collection' campaign. You will write 6 distinct, platform-tailored captions with engaging storytelling hooks and CTAs, curate a strategic hashtag matrix, and design 2 fresh campaign visual assets.",
                'instructions' => "### Objective\nWrite 6 platform-tailored social media captions with storytelling hooks and CTAs, curate hashtag sets, and design 2 campaign creative graphics for UrbanNest.\n\n### Captions Requirements (6 Posts Across the 4 Phases)\n- **Post 1 (Teaser)**: Mysterious behind-the-scenes hook building anticipation for the new ceramic glaze colors.\n- **Post 2 (Official Launch)**: Celebration announcement revealing the full collection with hero product features.\n- **Post 3 (Educational Styling Carousel)**: 3-step guide on 'How to Bring Spring Warmth into a Neutral Living Room'.\n- **Post 4 (Community & UGC Prompt)**: Interactive question asking followers to vote between Sage Green vs Terracotta styling.\n- **Post 5 (Customer Spotlight / Review)**: Emotional quote from an early reviewer highlighting the craftsmanship.\n- **Post 6 (Last Chance Conversion)**: Urgent reminder that limited-batch spring ceramics are selling out, with promo code `SERENE15`.\n\n### Hashtag Strategy Requirements\n- Categorize hashtags into 3 tiers for each post: Branded (#UrbanNestHome, #SereneLivingAtHome), Industry Niche (#JapandiDecor, #ModernCeramics, #ScandiLiving), and Broad Community (#HomeStylingIdeas, #InteriorInspo, #CozyLiving).\n\n### Creative Asset Production\n- Design 2 campaign visual creatives (using Canva or design tool) specifically branded for 'Serene Living: Spring Collection' (e.g., Collection Announcement Graphic & Styling Tip Carousel Slide).\n\n### Deliverables\n- Campaign Copywriting & Hashtag Master Document (`.pdf` or `.docx`)\n- 2 Campaign Visual Creative Asset Files (`.png` / `.jpg` or embedded in PDF)\n\n### Acceptance Criteria\n- 6 fully drafted captions with compelling hook lines, engaging body copy, and explicit CTAs\n- Tiered hashtag strategy balancing branded, niche, and community discoverability\n- 2 high-quality creative designs strictly following UrbanNest's spring color palette and aesthetic",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Campaign Copywriting & Hashtag Master Document (.pdf or .docx)',
                    '2 Campaign Visual Creative Asset Files (.png or .pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Copywriting Craft & Storytelling Hooks', 'title' => 'Copywriting Craft & Storytelling Hooks', 'points' => 30, 'maxScore' => 30, 'description' => 'Engaging, personality-driven copywriting with strong opening hooks, emotional resonance, and clear brand voice.'],
                    ['criterion' => 'Call-to-Action (CTA) Precision', 'title' => 'Call-to-Action (CTA) Precision', 'points' => 25, 'maxScore' => 25, 'description' => 'Persuasive, contextually relevant CTAs driving comments, saves, shares, and website visits.'],
                    ['criterion' => 'Hashtag Architecture & Discoverability', 'title' => 'Hashtag Architecture & Discoverability', 'points' => 20, 'maxScore' => 20, 'description' => 'Sophisticated 3-tier hashtag methodology optimizing organic algorithmic reach without spamming.'],
                    ['criterion' => 'Visual Asset Polish & Branding Alignment', 'title' => 'Visual Asset Polish & Branding Alignment', 'points' => 15, 'maxScore' => 15, 'description' => 'Aesthetic, professional campaign graphics harmonizing with spring color guidelines and typography.'],
                    ['criterion' => 'Document Formatting & Organization', 'title' => 'Document Formatting & Organization', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean presentation of copy decks, graphic attachments, and annotations.'],
                ],
            ],
            [
                'id' => 'task_dm_15',
                'internship_id' => $internshipId,
                'task_number' => 15,
                'title' => 'DM-15: Prepare a Social Media Campaign Performance Plan',
                'short_description' => 'Build a campaign KPI tracking spreadsheet, establish measurement methodologies, define benchmark thresholds, and outline reporting cadence.',
                'background_context' => "A campaign without measurement is just guesswork. Maya Lin has tasked you with developing an operational Social Media Campaign Performance Plan for UrbanNest's Spring Collection. You will create a tracking model in Excel or Google Sheets, define reach and engagement metrics, establish benchmark thresholds for success, and define the reporting cadence.",
                'instructions' => "### Objective\nConstruct a comprehensive campaign performance measurement framework in Excel, define formula calculations, and establish benchmark performance thresholds.\n\n### Metrics Framework Requirements\n1. **Reach & Awareness Metrics**:\n   - Total Impressions, Unique Account Reach, Follower Growth Rate (%), Share of Voice.\n2. **Engagement & Community Metrics**:\n   - Total Likes, Comments, Saves, Shares.\n   - **Engagement Rate per Reach Formula**: \$\text{ER} = (\text{Total Engagements} / \text{Reach}) \times 100\%\$\n   - **Save Rate (High Intent Metric)**: \$\text{Save Rate} = (\text{Total Saves} / \text{Impressions}) \times 100\%\$\n3. **Conversion & Traffic Metrics**:\n   - Link Clicks in Bio, Story Swipe-Ups / Link Sticker Taps, Click-Through Rate (CTR), Referral Traffic to Product Pages.\n4. **Benchmark Targets & Success Criteria**:\n   - Define Minimum Acceptable, Target, and Stretch goals for each metric across the 4-week campaign.\n5. **Reporting Cadence Protocol**:\n   - Establish weekly Flash Reports (tactical adjustments) and Post-Campaign Wrap-Up (executive insights).\n\n### Step-by-Step Instructions\n1. **Build Tracking Model Spreadsheet**:\n   - Create a clean tracking template in Excel with tabs for Daily Post Tracking, Channel Summaries, and KPI Scorecards.\n2. **Performance Measurement Protocol Document**:\n   - Detail how metrics will be extracted from native platform analytics (Instagram Insights, Pinterest Analytics), how attribution will be tracked via UTM parameters (`utm_source=instagram&utm_medium=social&utm_campaign=spring_serene`), and corrective actions if early engagement lags behind benchmarks.\n\n### Deliverables\n- Campaign Performance Tracking Spreadsheet (`shopease_campaign_tracker.xlsx`)\n- Campaign Measurement Framework & Governance Document (`.pdf`)\n\n### Acceptance Criteria\n- Complete spreadsheet model with dynamic formula calculations for ER, Save Rate, and CTR\n- Clear benchmark performance targets categorized into Minimum, Target, and Stretch tiers\n- Documented UTM naming convention and weekly reporting governance protocol",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Campaign Performance Tracking Spreadsheet (.xlsx)',
                    'Campaign Measurement Framework & Governance Document (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'KPI Architecture & Metric Selection', 'title' => 'KPI Architecture & Metric Selection', 'points' => 30, 'maxScore' => 30, 'description' => 'Comprehensive selection of awareness, engagement, and conversion metrics reflecting modern social performance.'],
                    ['criterion' => 'Mathematical Accuracy & Spreadsheet Formulas', 'title' => 'Mathematical Accuracy & Spreadsheet Formulas', 'points' => 25, 'maxScore' => 25, 'description' => 'Flawless formula implementation for Engagement Rate, Save Rate, CTR, and growth percentages.'],
                    ['criterion' => 'Benchmark Target Calibration', 'title' => 'Benchmark Target Calibration', 'points' => 20, 'maxScore' => 20, 'description' => 'Realistic, defensible performance benchmarks categorized into minimum, target, and stretch goals.'],
                    ['criterion' => 'Tracking Governance & UTM Architecture', 'title' => 'Tracking Governance & UTM Architecture', 'points' => 15, 'maxScore' => 15, 'description' => 'Actionable UTM parameter guidelines and clear weekly reporting cadence protocols.'],
                    ['criterion' => 'Template Design & Professional Layout', 'title' => 'Template Design & Professional Layout', 'points' => 10, 'maxScore' => 10, 'description' => 'Intuitive spreadsheet interface with formatted headers, auto-totals, and professional presentation.'],
                ],
            ],

            // =========================================================================
            // WEEK 6 — Paid Advertising and Email Marketing
            // =========================================================================
            [
                'id' => 'task_dm_16',
                'internship_id' => $internshipId,
                'task_number' => 16,
                'title' => 'DM-16: Develop a Search Advertising Campaign Plan',
                'short_description' => 'Structure a simulated Google Ads search campaign: select high-intent keywords, write Responsive Search Ads (RSAs), allocate budget, and project ROI.',
                'background_context' => "While organic SEO builds long-term equity, Paid Search captures ready-to-buy consumers actively searching for home furnishings. Maya Lin has asked you to structure a simulated Google Search Advertising Campaign for UrbanNest Home Decor. You will design campaign ad groups, select commercial intent keywords, author Responsive Search Ads (RSAs), allocate a hypothetical \$1,500 monthly budget, and project commercial ROI without spending any real money.",
                'instructions' => "### Objective\nStructure a simulated Google Search Advertising Campaign for UrbanNest, author high-converting Responsive Search Ads (RSAs), model budget allocation, and project performance.\n\n### Simulation Rules: Absolutely NO real ad spending or live account creation is required.\n\n### Campaign Architecture Requirements (Hypothetical \$1,500 Monthly Budget)\n1. **Campaign Structure & 3 Targeted Ad Groups**:\n   - Ad Group 1: `Ceramic Vases & Tabletop Decor`\n   - Ad Group 2: `Modern Minimalist Lighting`\n   - Ad Group 3: `Affordable Scandinavian Home Decor (Brand + Category)`\n2. **Keyword Match Types**:\n   - Select 4–6 keywords per ad group utilizing Phrase Match (`\"modern ceramic vase set\"`) and Exact Match (`[buy ceramic vase online]`).\n   - Define 5 negative keywords (e.g., `-antique`, `-plastic`, `-cheap`, `-diy`, `-wholesale`) to prevent budget waste.\n3. **Responsive Search Ad (RSA) Copywriting**:\n   - For each ad group, write:\n     - 5 distinct Headlines (under 30 characters each) highlighting brand, value, quality, and urgency.\n     - 3 distinct Descriptions (under 90 characters each) emphasizing sustainable materials, free shipping over \$50, and modern Scandinavian design.\n     - 2 Ad Extensions / Assets: Sitelink Extensions (`New Arrivals`, `Spring Sale`) and Callout Extensions (`100% Stoneware`, `Fast Free Shipping`).\n4. **Budget & Performance Modeling**:\n   - Model \$1,500/month budget (\$50/day):\n     - Estimated Average Cost-Per-Click (CPC): \$1.25\n     - Projected Clicks: 1,200 clicks\n     - Projected Conversion Rate: 2.5%\n     - Projected Orders: 30 transactions\n     - Average Order Value: \$75.00 $\to$ Projected Gross Sales: \$2,250.00 (ROAS: 1.50x).\n\n### Deliverables\n- Google Search Advertising Campaign Plan (`.pdf`)\n- Keyword, RSA Copy & Budget Modeling Spreadsheet (`.xlsx`)\n\n### Acceptance Criteria\n- Complete campaign structure with 3 ad groups, match types, and negative keywords\n- Fully compliant RSA ad copy adhering to Google's 30-char headline and 90-char description limits\n- Mathematically sound budget model with transparent CPC, conversion rate, and ROAS projections",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Google Search Advertising Campaign Plan (.pdf)',
                    'Keyword, RSA Copy & Budget Modeling Spreadsheet (.xlsx)',
                ],
                'rubric' => [
                    ['criterion' => 'Campaign Architecture & Match Type Precision', 'title' => 'Campaign Architecture & Match Type Precision', 'points' => 30, 'maxScore' => 30, 'description' => 'Logical 3-ad-group structure, correct use of phrase/exact match types, and high-value negative keyword filtering.'],
                    ['criterion' => 'RSA Copywriting & Character Limit Compliance', 'title' => 'RSA Copywriting & Character Limit Compliance', 'points' => 25, 'maxScore' => 25, 'description' => 'Compelling, click-worthy headlines (under 30 chars) and descriptions (under 90 chars) strictly following Google Ads rules.'],
                    ['criterion' => 'Negative Keywords & Budget Protection', 'title' => 'Negative Keywords & Budget Protection', 'points' => 20, 'maxScore' => 20, 'description' => 'Strategic identification of negative keywords that eliminate irrelevant search queries and save ad dollars.'],
                    ['criterion' => 'Mathematical Budget Modeling & ROAS Forecast', 'title' => 'Mathematical Budget Modeling & ROAS Forecast', 'points' => 15, 'maxScore' => 15, 'description' => 'Realistic mathematical simulation modeling CPC, click volume, conversion rates, and revenue projections.'],
                    ['criterion' => 'Document Polish & Spreadsheet Organization', 'title' => 'Document Polish & Spreadsheet Organization', 'points' => 10, 'maxScore' => 10, 'description' => 'Professional report structure, clean spreadsheet layout, and clear executive summary.'],
                ],
            ],
            [
                'id' => 'task_dm_17',
                'internship_id' => $internshipId,
                'task_number' => 17,
                'title' => 'DM-17: Create a Social Media Advertising Plan',
                'short_description' => 'Design a paid social campaign on Meta Ads Manager: define custom/lookalike audiences, create carousel and video concepts, and allocate budget.',
                'background_context' => "Visual discovery on Meta (Instagram & Facebook) drives modern direct-to-consumer lifestyle sales. Maya Lin has tasked you with developing a Paid Social Advertising Plan for UrbanNest Home Decor using Meta Ads Manager concepts. You will define cold prospecting and warm retargeting audience funnels, design multi-product carousel ad mockups, allocate a hypothetical \$1,500 monthly budget, and set performance KPIs.",
                'instructions' => "### Objective\nDevelop a paid social media advertising campaign plan for UrbanNest, design audience targeting tiers, mock up creative ad formats, and model budget splits.\n\n### Simulation Rules: No actual ad spend or live ad account creation required.\n\n### Paid Social Architecture Requirements (Hypothetical \$1,500 Budget)\n1. **Audience Funnel Segmentation**:\n   - **Tier 1: Cold Prospecting (70% Budget = \$1,050/mo)**:\n     - Detailed Interest Targeting: Modern interior design, West Elm, CB2, Architectural Digest, Japanese aesthetics, apartment living.\n     - Demographics: Ages 24–45, urban and metro regions in North America.\n   - **Tier 2: Warm Retargeting (30% Budget = \$450/mo)**:\n     - Custom Audiences: Website visitors in past 30 days, Instagram profile engagers in past 60 days, abandoned cart users.\n2. **Creative Ad Formats & Mockups**:\n   - **Ad 1 (Prospecting)**: Multi-Product Carousel Ad featuring 4 curated living room accessories with individual product links and benefit-driven cards.\n   - **Ad 2 (Retargeting)**: Social Proof / Review Collection Ad displaying customer room photo, 5-star rating quote, and promotional code `WELCOME10`.\n3. **Primary Ad Copy & Headlines**:\n   - Write primary text, headline, description, and select CTA button (`Shop Now`).\n4. **Performance KPI Scorecard**:\n   - Establish benchmark targets for: Cost-Per-Mille (CPM), Click-Through Rate (CTR), Cost-Per-Click (CPC), Cost-Per-Acquisition (CPA), and Return on Ad Spend (ROAS target: $\ge 2.2x$).\n\n### Deliverables\n- Meta Paid Advertising Master Plan (`.pdf`)\n- Paid Social Creative Mockups & Copy Deck (`.pdf` or `.png`)\n- Budget Allocation & Audience Funnel Model (`.xlsx` or embedded in report)\n\n### Acceptance Criteria\n- Complete 2-tier audience targeting strategy (prospecting vs retargeting) with clear budget splits\n- Detailed ad copy and visual mockups for at least 2 distinct ad formats (Carousel and Retargeting)\n- Realistic performance benchmarks and ROAS targets grounded in retail e-commerce standards",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Meta Paid Advertising Master Plan (.pdf)',
                    'Paid Social Creative Mockups & Copy Deck (.pdf or .png)',
                    'Budget Allocation & Audience Funnel Model (.xlsx or .pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Audience Funnel Architecture (Prospecting vs Retargeting)', 'title' => 'Audience Funnel Architecture (Prospecting vs Retargeting)', 'points' => 30, 'maxScore' => 30, 'description' => 'Precise differentiation between cold interest targeting and warm custom audience retargeting funnels.'],
                    ['criterion' => 'Creative Ad Design & Visual Storytelling', 'title' => 'Creative Ad Design & Visual Storytelling', 'points' => 25, 'maxScore' => 25, 'description' => 'Aesthetic carousel and social proof ad mockups adhering to high-converting visual advertising standards.'],
                    ['criterion' => 'Direct-Response Copywriting', 'title' => 'Direct-Response Copywriting', 'points' => 20, 'maxScore' => 20, 'description' => 'Persuasive primary text, compelling headline hooks, and clear commercial call-to-action buttons.'],
                    ['criterion' => 'Budget Allocation & KPI Modeling', 'title' => 'Budget Allocation & KPI Modeling', 'points' => 15, 'maxScore' => 15, 'description' => 'Disciplined 70/30 budget allocation and defensible projections for CPM, CPC, CPA, and ROAS.'],
                    ['criterion' => 'Document Polish & Deliverable Organization', 'title' => 'Document Polish & Deliverable Organization', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean layout with clear ad mockups, structured tables, and executive presentation.'],
                ],
            ],
            [
                'id' => 'task_dm_18',
                'internship_id' => $internshipId,
                'task_number' => 18,
                'title' => 'DM-18: Design an Email Marketing Campaign',
                'short_description' => 'Design an automated 3-part Welcome Email Series for UrbanNest: write subject lines, body copy, and CTAs, and ensure compliance with CAN-SPAM and GDPR.',
                'background_context' => "Email marketing delivers the highest ROI of any digital channel (\$36 for every \$1 spent) because the audience is owned, not rented from algorithms. Maya Lin has assigned you to design an automated 3-part Welcome Email Onboarding Sequence for new UrbanNest subscribers who sign up on the website. You will write high-converting subject lines, craft engaging body copy, design visual layout mockups, and ensure full compliance with CAN-SPAM and GDPR regulations.",
                'instructions' => "### Objective\nDesign an automated 3-part Welcome Email Sequence for UrbanNest Home Decor, write copy, create visual email layout mockups, and document privacy compliance.\n\n### Automated 3-Part Welcome Sequence Architecture\n1. **Email 1: The Warm Welcome & Immediate Value (Trigger: Immediate Upon Signup)**\n   - Subject Line: `Welcome to UrbanNest: Your sanctuary begins here ✨`\n   - Core Content: Welcome message from founders, brand philosophy on sustainable modern living, delivery of 10% discount promo code `NESTWELCOME10`, button CTA `Explore the Collection`.\n2. **Email 2: Design Inspiration & The Curated Edit (Trigger: 2 Days After Signup)**\n   - Subject Line: `3 easy styling rules for cozy, modern spaces 🌿`\n   - Core Content: Educational value, apartment styling tips, curated showcase of bestseller ceramics and throws, button CTA `Shop the Bestsellers`.\n3. **Email 3: Community, Values & Social Proof (Trigger: 5 Days After Signup)**\n   - Subject Line: `See how our community styles their sanctuary 🛋️`\n   - Core Content: Customer room photos, 5-star customer testimonials, invitation to join #MyUrbanNest on Instagram, reminder that welcome coupon expires in 48 hours.\n\n### Privacy & Compliance Mandates\n- Implement clear CAN-SPAM and GDPR compliance elements in all email footers: Physical business address, transparent one-click Unsubscribe link, and Privacy Policy link.\n\n### Deliverables\n- Email Marketing Sequence Blueprint & Copy Deck (`.pdf` or `.docx`)\n- Visual Email Layout Mockup (`.pdf` or `.png` created in Canva or Figma)\n\n### Acceptance Criteria\n- Complete copy for all 3 emails with compelling subject lines, preview text, body prose, and CTAs\n- At least 1 visual email layout mockup demonstrating aesthetic brand design and mobile-friendly structure\n- Verifiable inclusion of mandatory legal footer elements (physical address, unsubscribe link)",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Email Marketing Sequence Blueprint & Copy Deck (.pdf or .docx)',
                    'Visual Email Layout Mockup (.pdf or .png)',
                ],
                'rubric' => [
                    ['criterion' => 'Email Sequence Strategy & Pacing', 'title' => 'Email Sequence Strategy & Pacing', 'points' => 30, 'maxScore' => 30, 'description' => 'Logical 3-part sequence structure progressing from welcome offer to educational inspiration and final social proof urgency.'],
                    ['criterion' => 'Subject Lines & Open Rate Optimization', 'title' => 'Subject Lines & Open Rate Optimization', 'points' => 25, 'maxScore' => 25, 'description' => 'Curiosity-inducing, benefit-driven subject lines and preview text crafted to maximize open rates.'],
                    ['criterion' => 'Copywriting Quality & Brand Voice', 'title' => 'Copywriting Quality & Brand Voice', 'points' => 20, 'maxScore' => 20, 'description' => 'Warm, inviting brand storytelling balancing aesthetic design inspiration with clear commercial CTAs.'],
                    ['criterion' => 'Privacy Compliance & Deliverability', 'title' => 'Privacy Compliance & Deliverability', 'points' => 15, 'maxScore' => 15, 'description' => 'Strict adherence to CAN-SPAM and GDPR requirements including physical address and unsubscribe mechanics.'],
                    ['criterion' => 'Visual Layout & Mobile Email Design', 'title' => 'Visual Layout & Mobile Email Design', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean, aesthetic visual mockup demonstrating single-column mobile-friendly email architecture.'],
                ],
            ],

            // =========================================================================
            // WEEK 7 — Marketing Analytics and Optimization
            // =========================================================================
            [
                'id' => 'task_dm_19',
                'internship_id' => $internshipId,
                'task_number' => 19,
                'title' => 'DM-19: Understand Digital Marketing Metrics',
                'short_description' => 'Master digital marketing arithmetic: calculate CTR, CPC, CPA, Conversion Rate, and ROAS across 8 commercial retail problem sets.',
                'background_context' => "A digital marketer who cannot compute their numbers is operating blind. Maya Lin has assigned you to complete a rigorous Marketing Math & Performance Calculation Worksheet. You will master the exact formulas used by growth directors to evaluate media efficiency: Click-Through Rate (CTR), Cost-Per-Click (CPC), Conversion Rate (CVR), Cost-Per-Acquisition (CPA), Return on Ad Spend (ROAS), and Customer Lifetime Value (CLV) proxy.",
                'instructions' => "### Objective\nMaster foundational digital marketing arithmetic, compute core performance metrics across 8 retail scenario problems, and document formula reference sheets.\n\n### The Core Digital Marketing Formulas\n1. **Click-Through Rate (CTR)**: \$\text{CTR} = (\text{Total Clicks} / \text{Total Impressions}) \times 100\%\$\n2. **Conversion Rate (CVR)**: \$\text{CVR} = (\text{Total Conversions} / \text{Total Visitors or Clicks}) \times 100\%\$\n3. **Cost Per Click (CPC)**: \$\text{CPC} = \text{Total Ad Spend} / \text{Total Clicks}\$\n4. **Cost Per Acquisition / Lead (CPA)**: \$\text{CPA} = \text{Total Ad Spend} / \text{Total Conversions}\$\n5. **Return on Ad Spend (ROAS)**: \$\text{ROAS} = \text{Gross Revenue Generated} / \text{Total Ad Spend}\$\n6. **Average Order Value (AOV)**: \$\text{AOV} = \text{Total Revenue} / \text{Total Orders}\$\n\n### 8 Assigned Retail Problem Sets to Solve\n- Problem 1: Google Ads generated 45,000 impressions and 1,350 clicks for \$1,620 spend. Calculate CTR, CPC, and total visitors.\n- Problem 2: Meta Ads generated 900 clicks, yielding 36 customer purchases. Calculate CVR.\n- Problem 3: If total ad spend was \$1,800 and generated 45 new customer purchases, calculate CPA. If target CPA is \$35.00, is the campaign profitable?\n- Problem 4: An email blast was sent to 3,000 subscribers, opened by 750, clicked by 120, and generated \$2,400 in revenue. Calculate Open Rate, CTR (from opens), and Revenue Per Recipient.\n- Problem 5: UrbanNest spent \$2,500 on ads and generated \$7,000 in revenue. Calculate ROAS (ratio and percentage).\n- Problem 6: Calculate AOV if 140 customers generated \$9,520 in net sales.\n- Problem 7: If CPC increases from \$0.80 to \$1.20 while CVR remains flat at 2%, calculate the percentage increase in CPA.\n- Problem 8: Break-Even ROAS Calculation: If UrbanNest's gross profit margin is 60%, what is the minimum break-even ROAS needed to avoid losing money on paid ads?\n\n### Deliverables\n- Digital Marketing Metrics Calculation Workbook (`shopease_marketing_math.xlsx`)\n- KPI Formula Reference Guide & Executive Memo (`.pdf`)\n\n### Acceptance Criteria\n- All 8 scenario problems solved with 100% mathematical accuracy and visible calculation steps\n- Clear explanation of Break-Even ROAS and how margin dictates allowable acquisition costs\n- Professional spreadsheet design with formula auditing enabled",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Digital Marketing Metrics Calculation Workbook (.xlsx)',
                    'KPI Formula Reference Guide & Executive Memo (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Mathematical Calculation Accuracy', 'title' => 'Mathematical Calculation Accuracy', 'points' => 30, 'maxScore' => 30, 'description' => '100% calculation precision across all 8 problem sets with verified formula logic.'],
                    ['criterion' => 'Formula Conceptual Comprehension', 'title' => 'Formula Conceptual Comprehension', 'points' => 25, 'maxScore' => 25, 'description' => 'Flawless articulation of relationships between CTR, CPC, CVR, CPA, and ROAS.'],
                    ['criterion' => 'Break-Even ROAS & Financial Context', 'title' => 'Break-Even ROAS & Financial Context', 'points' => 20, 'maxScore' => 20, 'description' => 'Insightful commercial understanding of gross margin impact on allowable acquisition spend.'],
                    ['criterion' => 'Spreadsheet Formula Engineering', 'title' => 'Spreadsheet Formula Engineering', 'points' => 15, 'maxScore' => 15, 'description' => 'Use of dynamic Excel formulas rather than hardcoded static numbers for complete auditability.'],
                    ['criterion' => 'Document Polish & Reference Guide Quality', 'title' => 'Document Polish & Reference Guide Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean, professional reference guide suitable for agency team onboarding.'],
                ],
            ],
            [
                'id' => 'task_dm_20',
                'internship_id' => $internshipId,
                'task_number' => 20,
                'title' => 'DM-20: Analyze a Simulated Marketing Campaign Dataset',
                'short_description' => 'Analyze a 30-day multi-channel campaign dataset for UrbanNest in Excel: evaluate channel ROAS, identify winning creatives, and generate visual charts.',
                'background_context' => "Maya Lin has provided the consolidated 30-day campaign performance dataset from UrbanNest's recent multi-channel marketing push: `urbannest_campaign_results_30d.csv` (simulated educational dataset covering Google Search Ads, Meta Paid Ads, Pinterest Ads, Instagram Organic, and Email Marketing). You will ingest the data in Excel or Sheets, calculate performance ratios, cross-compare channel efficiencies, identify winning vs losing creatives, and generate comparative charts.",
                'instructions' => "### Objective\nAnalyze a 30-day multi-channel marketing performance dataset for UrbanNest Home Decor, evaluate channel efficiency, create comparison charts, and draft analytical findings.\n\n### Supplied Simulated Campaign Dataset (30-Day Snapshot)\n- **Google Search Ads**: \$1,500 spend, 42,000 impressions, 1,260 clicks, 38 orders, \$3,040 revenue.\n- **Meta Ads (Instagram & FB)**: \$1,500 spend, 95,000 impressions, 1,425 clicks, 45 orders, \$3,600 revenue.\n- **Pinterest Promoted Pins**: \$600 spend, 55,000 impressions, 825 clicks, 14 orders, \$1,120 revenue.\n- **Email Marketing (Automated Flows)**: \$120 software cost, 4,200 sends, 1,050 opens, 210 clicks, 32 orders, \$2,400 revenue.\n- **Instagram Organic Social**: \$0 ad spend (20 staff hours), 18,500 reach, 1,110 engagements, 220 bio clicks, 12 orders, \$960 revenue.\n\n### Step-by-Step Instructions\n1. **Data Cleaning & Model Construction**:\n   - Ingest data into Excel and calculate for each channel: CTR (%), CPC ($), CVR (%), CPA ($), ROAS (x), and Revenue Per Click ($).\n2. **Channel Efficiency Benchmark**:\n   - Rank channels by ROAS, CPA, and Volume.\n   - Identify the most cost-effective channel (highest ROAS / lowest CPA) vs highest volume channel.\n3. **Creative Asset Deep-Dive**:\n   - Evaluate ad creative performance: Compare the Carousel Ad (CTR 1.8%, CVR 3.2%) vs Video Ad (CTR 0.9%, CVR 1.4%). Explain why carousel out-converted video.\n4. **Data Visualization**:\n   - Build 2 clean visual charts: Chart 1: Bar chart comparing ROAS by Channel; Chart 2: Clustered column chart comparing Spend vs Revenue generated.\n5. **Analytical Findings Report**:\n   - Compile an analytical memo interpreting channel performance dynamics and identifying wasted budget pockets.\n\n### Deliverables\n- Campaign Analysis Excel Workbook (`shopease_campaign_analysis_30d.xlsx`)\n- Analytical Findings Report with Visual Charts (`.pdf`, 2–3 pages)\n\n### Acceptance Criteria\n- Complete, mathematically verified calculations across all channels without errors\n- Clear identification of channel strengths (Email highest ROAS, Meta highest volume, Pinterest high CPA)\n- Clean visual charts with accurate labels, legends, and currency formatting",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Campaign Analysis Excel Workbook (.xlsx)',
                    'Analytical Findings Report with Visual Charts (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Data Modeling & Analytical Rigor', 'title' => 'Data Modeling & Analytical Rigor', 'points' => 30, 'maxScore' => 30, 'description' => 'Exact calculation of CTR, CPC, CVR, CPA, and ROAS across all 5 marketing channels.'],
                    ['criterion' => 'Channel Performance Synthesis', 'title' => 'Channel Performance Synthesis', 'points' => 25, 'maxScore' => 25, 'description' => 'Insightful comparison highlighting email efficiency, paid social scalability, and search intent value.'],
                    ['criterion' => 'Creative & Tactical Diagnosis', 'title' => 'Creative & Tactical Diagnosis', 'points' => 20, 'maxScore' => 20, 'description' => 'Astute diagnosis of creative asset discrepancies (carousel vs video) and audience fatigue.'],
                    ['criterion' => 'Chart Quality & Data Visualization', 'title' => 'Chart Quality & Data Visualization', 'points' => 15, 'maxScore' => 15, 'description' => 'Clean, readable charts with accurate scaling, legible labels, and professional styling.'],
                    ['criterion' => 'Report Presentation & Strategic Clarity', 'title' => 'Report Presentation & Strategic Clarity', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-organized memo translating spreadsheet data into clear commercial insights.'],
                ],
            ],
            [
                'id' => 'task_dm_21',
                'internship_id' => $internshipId,
                'task_number' => 21,
                'title' => 'DM-21: Prepare a Marketing Performance Report',
                'short_description' => 'Synthesize multi-channel campaign results into an executive Marketing Performance Report for UrbanNest founders with 3 prioritized optimization actions.',
                'background_context' => "Executives do not have time to comb through spreadsheets; they need clear, structured performance narratives that explain what happened, why it happened, and what actions to take next. Maya Lin has asked you to author the official 30-Day Marketing Performance Report for UrbanNest's executive leadership team. You will summarize results against original targets, diagnose performance gaps, and formulate 3 prioritized optimization recommendations.",
                'instructions' => "### Objective\nSynthesize multi-channel campaign performance data into an executive-ready Marketing Performance Report for UrbanNest founders, and formulate 3 prioritized optimization initiatives.\n\n### Report Structure Requirements (3–5 Pages)\n1. **Executive Summary**:\n   - High-level overview: Total Spend (\$3,720), Total Revenue Generated (\$11,120), Blended ROAS (2.99x), Total New Orders (161), Blended CPA (\$23.11).\n2. **Performance vs Goals Benchmark**:\n   - Compare actuals against planned targets: Did the campaign hit its \$10K revenue target? How did acquisition costs compare to target \$25.00 CPA?\n3. **Channel-by-Channel Breakdown & Key Discoveries**:\n   - Detailed narrative analysis of Search, Social, Pinterest, Email, and Organic performance.\n4. **What Worked vs What Didn't (Analytical Post-Mortem)**:\n   - Win 1: Email welcome sequence delivered 20x ROAS with 25% open rates.\n   - Win 2: Meta Carousel ads drove 45 orders at an efficient \$33.33 CPA.\n   - Friction: Pinterest Promoted Pins delivered a high \$42.85 CPA and low conversion rate due to unoptimized mobile landing pages.\n5. **3 High-Impact Optimization Recommendations**:\n   - Action 1: Reallocate \$300 from underperforming Pinterest campaigns into high-converting Meta retargeting.\n   - Action 2: Launch abandoned-cart automated SMS/email reminders to recover an estimated 15% of dropped checkouts.\n   - Action 3: Overhaul mobile landing page speed and add customer review widgets to improve mobile conversion from 2.1% to 2.8%.\n\n### Deliverables\n- Executive Marketing Performance Report (`.pdf`, 3–5 pages)\n- Performance Summary & Budget Reallocation Table (`.xlsx` or embedded appendix)\n\n### Acceptance Criteria\n- Comprehensive executive report covering all channels, metrics, and comparisons against targets\n- Honest, evidence-backed evaluation of successful tactics versus wasted spend\n- 3 concrete, prioritized optimization recommendations with projected revenue and ROAS impact",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Executive Marketing Performance Report (.pdf)',
                    'Performance Summary & Budget Reallocation Table (.xlsx or embedded in report)',
                ],
                'rubric' => [
                    ['criterion' => 'Executive Synthesis & Metric Mastery', 'title' => 'Executive Synthesis & Metric Mastery', 'points' => 30, 'maxScore' => 30, 'description' => 'Masterful synthesis of complex multi-channel data into clear executive metrics (Blended ROAS, Blended CPA).'],
                    ['criterion' => 'Objective Benchmarking & Variance Analysis', 'title' => 'Objective Benchmarking & Variance Analysis', 'points' => 25, 'maxScore' => 25, 'description' => 'Honest, rigorous comparison of actual campaign outcomes against original marketing targets.'],
                    ['criterion' => 'Root Cause Diagnosis of Wins and Losses', 'title' => 'Root Cause Diagnosis of Wins and Losses', 'points' => 20, 'maxScore' => 20, 'description' => 'Deep analytical understanding of why specific channels and creatives succeeded while others lagged.'],
                    ['criterion' => 'Actionable Optimization Roadmap', 'title' => 'Actionable Optimization Roadmap', 'points' => 15, 'maxScore' => 15, 'description' => 'Pragmatic, prioritized recommendations with projected budget reallocations and expected financial impact.'],
                    ['criterion' => 'Report Architecture & Executive Polish', 'title' => 'Report Architecture & Executive Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Flawless corporate report layout with executive callout cards, clean tables, and professional typography.'],
                ],
            ],

            // =========================================================================
            // WEEK 8 — Final Campaign Project and Handover
            // =========================================================================
            [
                'id' => 'task_dm_22',
                'internship_id' => $internshipId,
                'task_number' => 22,
                'title' => 'DM-22: Develop an Integrated Digital Marketing Campaign',
                'short_description' => 'Synthesize all marketing channels into a master 90-day integrated growth strategy for UrbanNest Fall/Winter expansion with unified messaging and Gantt schedule.',
                'background_context' => "The final two weeks represent your capstone project for GrowthWave Digital and UrbanNest Home Decor. Maya Lin has assigned you to synthesize everything learned across the previous 7 weeks into a comprehensive 90-Day Integrated Digital Marketing Campaign for UrbanNest's major Fall/Winter holiday expansion. You will weave Content, SEO, Social Media, Search Advertising, Paid Social, and Email into a harmonious multi-channel growth engine.",
                'instructions' => "### Objective\nSynthesize all digital marketing disciplines into an integrated 90-Day Campaign Strategy for UrbanNest Home Decor, establish cross-channel attribution, and construct a master roadmap.\n\n### Integrated Strategy Components (90-Day Flight)\n1. **Core Campaign Theme & Big Idea**:\n   - 'Warmth Within: Autumn Living & Holiday Entertaining' — Unifying messaging connecting cozy seasonal textiles, ambient lighting, and holiday dining table accessories.\n2. **Integrated Channel Touchpoints**:\n   - **Content & SEO**: 4 keyword-targeted holiday decor guides + on-page collection page optimization.\n   - **Organic Social**: 14-day holiday countdown, interactive styling reels, customer holiday room UGC contest.\n   - **Search Advertising (PPC)**: High-intent holiday gift keywords (`scandinavian home gifts`, `modern table decor sale`).\n   - **Paid Social (Meta & Pinterest)**: Dynamic product catalog ads, video gift guides, and cart abandonment retargeting.\n   - **Email Marketing**: 4-part holiday nurture and VIP early-access promotional sequence.\n3. **Cross-Channel Attribution & Measurement**:\n   - Multi-touch attribution model (40% First Touch, 40% Last Touch, 20% Middle Touches).\n   - Universal UTM parameter tagging protocol.\n4. **Master 90-Day Gantt Schedule**:\n   - Phased rollout: October (Preparation & Early Inspiration), November (Black Friday / Cyber Week Push), December (Holiday Gifting & Year-End Clearance).\n\n### Deliverables\n- Integrated Digital Marketing Strategy Document (`.pdf`, 6–8 pages)\n- Master 90-Day Campaign Implementation Roadmap & Gantt Schedule (`.xlsx` or `.pdf`)\n\n### Acceptance Criteria\n- Complete integrated strategy uniting all 6 marketing disciplines under a singular commercial theme\n- Logical cross-channel attribution framework and universal tracking protocol\n- Detailed 90-day Gantt chart detailing channel handoffs, creative deliverables, and milestones",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Integrated Digital Marketing Strategy Document (.pdf)',
                    'Master 90-Day Campaign Implementation Roadmap & Gantt Schedule (.xlsx or .pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Multi-Channel Integration & Synergy', 'title' => 'Multi-Channel Integration & Synergy', 'points' => 30, 'maxScore' => 30, 'description' => 'Masterful orchestration of SEO, Content, Social, Search Ads, Paid Social, and Email reinforcing one another.'],
                    ['criterion' => 'Strategic Theme & Brand Big Idea', 'title' => 'Strategic Theme & Brand Big Idea', 'points' => 25, 'maxScore' => 25, 'description' => 'Compelling seasonal concept and unified messaging hook adapted naturally across all platforms.'],
                    ['criterion' => 'Cross-Channel Attribution & Tracking', 'title' => 'Cross-Channel Attribution & Tracking', 'points' => 20, 'maxScore' => 20, 'description' => 'Rigorous attribution modeling and systematic UTM tracking conventions avoiding data silos.'],
                    ['criterion' => 'Master 90-Day Roadmap & Scheduling', 'title' => 'Master 90-Day Roadmap & Scheduling', 'points' => 15, 'maxScore' => 15, 'description' => 'Comprehensive Gantt timeline specifying preparation, launch, peak promotion, and wrap-up phases.'],
                    ['criterion' => 'Document Architecture & Executive Quality', 'title' => 'Document Architecture & Executive Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Flawless strategic document layout with executive summary, tables, and corporate typography.'],
                ],
            ],
            [
                'id' => 'task_dm_23',
                'internship_id' => $internshipId,
                'task_number' => 23,
                'title' => 'DM-23: Prepare the Final Marketing Campaign Portfolio',
                'short_description' => 'Compile and polish your comprehensive 8-week digital marketing portfolio for UrbanNest (14-18 pages) integrating all strategy, creative, SEO, and analytics assets.',
                'background_context' => "A professional portfolio is proof of your end-to-end capabilities as a digital marketer. Maya Lin has tasked you with assembling your complete 8-week body of work into an authoritative, publication-ready Digital Marketing Campaign Portfolio (14–18 pages) for UrbanNest Home Decor. This comprehensive document serves as GrowthWave Digital's official master deliverable to UrbanNest's executive leadership and board.",
                'instructions' => "### Objective\nAssemble and polish the Comprehensive Digital Marketing Campaign Portfolio for UrbanNest Home Decor, consolidating strategy, research, creative assets, SEO audits, paid campaigns, and analytics.\n\n### Master Portfolio Structure (14–18 Pages)\n1. **Title Page & Executive Summary**\n2. **Client Overview & Market Context** (UrbanNest business model, product catalog, brand vision)\n3. **Target Audience Research & Buyer Personas** (Demographics, psychographics, Emma & Marcus personas)\n4. **Digital Marketing Strategy & SMART Objectives** (6-month roadmap, funnel architecture)\n5. **Content Marketing Strategy & Brand Voice** (4 pillars, 'We Are/Are Not' guidelines)\n6. **14-Day Social Media Content Calendar** (Multi-platform schedule, hooks, CTAs, hashtags)\n7. **Social Media Creative Asset Gallery** (High-resolution mockups, design rationale, brand palette)\n8. **SEO Strategy & Technical Audit** (Keyword research matrix, on-page audit, before-and-after copy rewrites)\n9. **Paid Search Advertising Plan (Google Ads)** (3 ad groups, RSAs, negative keywords, budget model)\n10. **Paid Social Advertising Plan (Meta Ads)** (Prospecting vs retargeting funnels, carousel mockups)\n11. **Email Marketing Onboarding Sequence** (3-part automated welcome sequence, compliance footers)\n12. **Campaign Analytics & Performance Modeling** (30-day dataset results, CTR, CPA, ROAS benchmarks)\n13. **Executive Optimization Recommendations** (3 prioritized initiatives, budget reallocation, projected ROI)\n14. **90-Day Integrated Campaign Roadmap** (Holiday expansion Gantt chart, cross-channel attribution)\n\n### Deliverables\n- Comprehensive Digital Marketing Campaign Portfolio (`.pdf`, 14–18 pages)\n- Master Supporting Analytical Workbook (`.xlsx` containing all project spreadsheets)\n- Complete High-Resolution Creative Asset Archive (`.pdf` or image zip)\n\n### Acceptance Criteria\n- Complete, polished 14–18 page formal portfolio covering every phase of the 8-week engagement\n- High aesthetic quality: consistent corporate branding, clean typography, tables, and callouts\n- 100% data consistency across personas, strategy, ad budgets, and performance models",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Comprehensive Digital Marketing Campaign Portfolio (.pdf, 14-18 pages)',
                    'Master Supporting Analytical Workbook (.xlsx)',
                    'Complete High-Resolution Creative Asset Archive (.pdf or images)',
                ],
                'rubric' => [
                    ['criterion' => 'Portfolio Completeness & Strategic Cohesion', 'title' => 'Portfolio Completeness & Strategic Cohesion', 'points' => 30, 'maxScore' => 30, 'description' => 'Exhaustive 14-18 page compilation harmonizing audience research, content, SEO, ads, email, and analytics.'],
                    ['criterion' => 'Design Polish & Visual Presentation', 'title' => 'Design Polish & Visual Presentation', 'points' => 25, 'maxScore' => 25, 'description' => 'Boardroom-ready document design, beautiful typography, crisp graphics, and elegant layout.'],
                    ['criterion' => 'Analytical Rigor & Cross-Section Consistency', 'title' => 'Analytical Rigor & Cross-Section Consistency', 'points' => 20, 'maxScore' => 20, 'description' => '100% mathematical and strategic consistency across spreadsheets, budget models, and report text.'],
                    ['criterion' => 'Commercial Value & Actionable Guidance', 'title' => 'Commercial Value & Actionable Guidance', 'points' => 15, 'maxScore' => 15, 'description' => 'Authoritative strategic recommendations delivering undeniable commercial value to UrbanNest.'],
                    ['criterion' => 'Professional Packaging & Organization', 'title' => 'Professional Packaging & Organization', 'points' => 10, 'maxScore' => 10, 'description' => 'Impeccable deliverable packaging with table of contents, executive summary, and appendix.'],
                ],
            ],
            [
                'id' => 'task_dm_24',
                'internship_id' => $internshipId,
                'task_number' => 24,
                'title' => 'DM-24: Present Campaign Strategy and Results',
                'short_description' => 'Deliver the final executive presentation to GrowthWave leadership and UrbanNest founders, defend strategy, and author your career reflection.',
                'background_context' => "The final milestone of your internship is the boardroom presentation and client handover. Maya Lin and the executive leadership team at GrowthWave Digital have invited you to co-present the completed UrbanNest marketing transformation to UrbanNest's founding team. You will prepare a 12–15 slide executive presentation translating multi-channel tactics into commercial ROI, walk through creative assets and performance models, defend recommendations, and compile your career reflection.",
                'instructions' => "### Objective\nDeliver the final executive slide presentation to the GrowthWave Digital committee and UrbanNest founders, defend strategic recommendations, and compile a career reflection statement.\n\n### Executive Presentation Structure (12–15 Slides with Speaker Notes)\n- Slide 1: Title Slide & Engagement Overview\n- Slide 2: Executive Summary & Client Growth Opportunity (UrbanNest)\n- Slide 3: Target Audience Insights & Persona Profiles (Emma & Marcus)\n- Slide 4: Strategic Marketing Architecture & Funnel Alignment\n- Slide 5: Brand Voice & 4 Content Marketing Pillars\n- Slide 6: Creative Visual Asset Showcase (Canva designs & brand palette)\n- Slide 7: Organic Search Foundation (Keyword strategy & on-page SEO audit)\n- Slide 8: Paid Search Engine Marketing (Google Ads RSAs & match types)\n- Slide 9: Paid Social Media Strategy (Meta prospecting & retargeting)\n- Slide 10: Retention & Email Nurture Sequence (3-part welcome automation)\n- Slide 11: 30-Day Campaign Performance Analysis (Blended ROAS & CPA wins)\n- Slide 12: Strategic Optimization Recommendations (The 3 Action Pillars)\n- Slide 13: 90-Day Integrated Campaign Roadmap (Holiday flight)\n- Slide 14: Career Reflection & Professional Growth\n- Slide 15: Q&A and Stakeholder Project Handover\n\n### Step-by-Step Instructions\n1. **Slide Deck Development**:\n   - Create a clean 12–15 slide executive deck (`.pptx` or `.pdf`) with high-impact visual design, data charts, and bullet summaries.\n2. **Presentation Speaker Notes**:\n   - Include detailed speaker notes for each slide explaining the narrative points and talking track.\n3. **Internship Career Portfolio & Reflection**:\n   - Compile an annotated index of all 24 completed milestones with artifact links.\n   - Write a 300–500 word career reflection detailing your growth from marketing fundamentals to integrated multi-channel strategy, paid media modeling, and executive consulting presentations.\n\n### Deliverables\n- Executive Boardroom Presentation Slides (`.pptx` or `.pdf`, 12–15 slides with speaker notes)\n- 8-Week Professional Internship Portfolio Index & Career Reflection Statement (`.pdf`)\n\n### Acceptance Criteria\n- Compelling 12–15 slide executive presentation effectively communicating technical results to business leadership\n- Exhaustive speaker notes providing rich context for each slide\n- Comprehensive portfolio indexing all 24 milestones and reflecting deep professional growth",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Executive Boardroom Presentation Slides (.pptx or .pdf)',
                    '8-Week Professional Internship Portfolio Index & Career Reflection Statement (.pdf)',
                ],
                'rubric' => [
                    ['criterion' => 'Executive Presentation & Strategic Storytelling', 'title' => 'Executive Presentation & Strategic Storytelling', 'points' => 30, 'maxScore' => 30, 'description' => 'Skillful translation of multi-channel marketing tactics into board-level strategic insights and commercial ROI.'],
                    ['criterion' => 'Slide Quality, Visualization & Polish', 'title' => 'Slide Quality, Visualization & Polish', 'points' => 25, 'maxScore' => 25, 'description' => 'Elegant, professional slide design with high-impact chart visuals, clear hierarchy, and zero clutter.'],
                    ['criterion' => 'Strategy Defense & Multi-Channel Mastery', 'title' => 'Strategy Defense & Multi-Channel Mastery', 'points' => 20, 'maxScore' => 20, 'description' => 'Articulate defense of channel allocations, audience funnels, and performance optimization decisions.'],
                    ['criterion' => 'Portfolio Completeness & Career Reflection', 'title' => 'Portfolio Completeness & Career Reflection', 'points' => 15, 'maxScore' => 15, 'description' => 'Comprehensive portfolio indexing all 24 project milestones and thoughtful career growth reflection.'],
                    ['criterion' => 'Speaker Notes & Professional Delivery', 'title' => 'Speaker Notes & Professional Delivery', 'points' => 10, 'maxScore' => 10, 'description' => 'Detailed, professional speaker notes demonstrating executive communication readiness.'],
                ],
            ],
        ];
    }
}

