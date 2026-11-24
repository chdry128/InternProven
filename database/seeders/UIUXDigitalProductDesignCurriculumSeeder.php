<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Internship;
use App\Models\Task;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\Submission;

class UIUXDigitalProductDesignCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Locate or create the UI/UX & Digital Product Design Internship record
            $internship = Internship::where('id', 'int_uiux_12')
                ->orWhere('slug', 'ui-ux-digital-product-design')
                ->first();

            if (!$internship) {
                $internship = new Internship();
                $internship->id = 'int_uiux_12';
            }

            $internship->title = 'UI/UX & Digital Product Design';
            $internship->slug = 'ui-ux-digital-product-design';
            $internship->discipline = 'Design & Human-Computer Interaction';
            $internship->level = 'Beginner'; // MySQL enum compatible
            $internship->academic_tier = 'bachelor';
            $internship->status = 'published';
            $internship->target_audience = 'Students interested in UI/UX, product design, Figma, and usability engineering';
            $internship->estimated_duration = '6 weeks';
            $internship->weekly_effort = '6–8 hours per week';
            $internship->total_tasks = 10;
            $internship->featured = true;
            $internship->is_featured = true;
            $internship->instructor_name = 'Aayush Shrestha';
            $internship->instructor_title = 'Head of Product Design';
            $internship->instructor_organization = 'Himalayan Digital Labs';
            $internship->short_description = 'Design an accessible, mobile-first service discovery & booking app (Sahayak) from user research to handoff.';
            $internship->description = "Step into the role of a Junior Product Designer at Himalayan Digital Labs in Kathmandu, Nepal.\n\nIn this practical 6-week virtual internship, you will redesign 'Sahayak'—a mobile-first service discovery and booking platform connecting households with verified local plumbers, electricians, and technicians across Kathmandu Valley.\n\nYou will conduct ethical user research, synthesize evidence-based personas, map user journeys and information architectures, draft low-fidelity wireframes on an 8pt spatial grid, establish an accessible WCAG 2.1 AA design system in Figma or Penpot, craft high-fidelity responsive screens, build clickable interactive prototypes, execute usability testing sessions, and deliver production-ready developer handoff specifications.\n\n100% of the curriculum can be completed using free and open design tools (Figma free plan, Penpot, Excalidraw, diagrams.net, and Google Docs/Sheets) with zero paid subscriptions required.";
            $internship->learning_outcomes = [
                'Analyze product briefs, decompose business goals, and conduct heuristic usability audits',
                'Plan and execute ethical user research and synthesize qualitative and quantitative data',
                'Create evidence-based user personas and end-to-end user journey maps',
                'Architect scalable product taxonomies, sitemaps, and multi-branch user flow diagrams',
                'Construct low-fidelity mobile wireframes on a standardized 8pt layout grid system',
                'Build accessible UI design systems compliant with WCAG 2.1 AA color contrast standards',
                'Design high-fidelity responsive user interfaces for mobile, tablet, and desktop viewports',
                'Build interactive clickable prototypes with state transitions and realistic micro-interactions',
                'Conduct structured usability tests, calculate System Usability Scale (SUS) scores, and iterate',
                'Package comprehensive developer handoff documentation, design tokens, and capstone case studies'
            ];
            $internship->prerequisites = [
                'Basic computer literacy and comfort with web browsers',
                'Interest in human-computer interaction, visual design, and user problem solving',
                'Access to a free Figma or Penpot account (zero paid design tools or plugins required)'
            ];
            $internship->save();

            $internshipId = $internship->id;

            // 2. Define the complete 10-milestone curriculum
            $curriculum = $this->getCurriculumData($internshipId);
            $newCurriculumIds = array_column($curriculum, 'id');

            // 3. Remove obsolete tasks if any exist
            $existingTasks = Task::where('internship_id', $internshipId)->get();
            foreach ($existingTasks as $et) {
                if (!in_array($et->id, $newCurriculumIds)) {
                    Submission::where('task_id', $et->id)->delete();
                    $et->delete();
                }
            }

            // 4. Upsert each curriculum task
            foreach ($curriculum as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // 5. Ensure test student enrollment
            $student = User::where('email', 'abhay@example.com')->first();
            if ($student) {
                Enrollment::updateOrCreate(
                    [
                        'user_id' => $student->id,
                        'internship_id' => $internshipId
                    ],
                    [
                        'status' => 'enrolled',
                        'enrolled_at' => now(),
                        'completed_tasks' => 0,
                        'progress_percent' => 0.0,
                    ]
                );
            }

            echo "UI/UX & Digital Product Design Internship successfully seeded with 10 practical milestones.\n";
        });
    }

    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // TASK 1: Product Brief and UX Problem Discovery
            // =========================================================================
            [
                'id' => 'task_uiux_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Product Brief and UX Problem Discovery',
                'short_description' => "Analyze the Sahayak product brief, review the legacy beta app audit, identify critical usability bottlenecks, and formulate measurable UX design objectives.",
                'submission_type' => 'document',
                'background_context' => "Welcome to the Himalayan Digital Labs design team! Our flagship on-demand home service product, 'Sahayak', connects Kathmandu residents with verified local electricians, plumbers, and home repair professionals. However, our beta launch revealed significant friction: a 68% bounce rate on search, inconsistent provider rate disclosures, and a 74% checkout abandonment rate. As our Junior Product Designer, your first mission is to unpack the product vision, conduct a heuristic evaluation of the legacy interface, document at least five usability violations, and articulate quantifiable UX success metrics.",
                'instructions' => "1. Download and read the Sahayak Product Brief ('Sahayak_Product_Brief_and_UX_Charter.pdf') and the Legacy Interface Audit ('Sahayak_Legacy_Interface_Screens_and_Audit.pdf').\n2. Review the product's value proposition, target user segments in Kathmandu Valley, and core business objectives.\n3. Analyze the legacy interface screens against Nielsen's 10 Usability Heuristics (e.g., Visibility of System Status, Error Prevention, Aesthetic & Minimalist Design).\n4. Document at least five distinct usability flaws observed in the legacy app, detailing the screen, observed user friction, violated heuristic, and severity rating (1=Cosmetic to 4=Catastrophic).\n5. Formulate a crisp, human-centered Problem Statement using the format: '[User group] struggles with [specific obstacle] because [root cause], which results in [negative outcome]'.\n6. Define at least three measurable UX goals and target KPIs for the redesign sprint (e.g., Booking completion rate >= 80%, average checkout duration <= 2.5 minutes, SUS score >= 75).\n7. Compile your findings into a professional Product Understanding and UX Discovery Report (.pdf or .docx).",
                'deliverables' => [
                    'Product Understanding and Business Goal Analysis Document',
                    'Human-Centered UX Problem Statement',
                    'Heuristic Audit of at least Five Usability Issues with Severity Ratings',
                    'Measurable UX Objectives and Quantitative Success KPI Matrix'
                ],
                'submission_config' => [
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'enable_notes' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.png', '.jpg', '.pptx'],
                    'accepted_link_types' => ['figma', 'drive', 'live'],
                    'downloadable_templates' => [
                        [
                            'name' => 'Sahayak_Product_Brief_and_UX_Charter.pdf',
                            'url' => '/tasks/templates/Sahayak_Product_Brief_and_UX_Charter.pdf',
                            'description' => 'Comprehensive 4-page product charter, market background, and supervisor mandate'
                        ],
                        [
                            'name' => 'Sahayak_Legacy_Interface_Screens_and_Audit.pdf',
                            'url' => '/tasks/templates/Sahayak_Legacy_Interface_Screens_and_Audit.pdf',
                            'description' => 'Annotated heuristic audit of the legacy Sahayak beta interface'
                        ],
                        [
                            'name' => 'Sahayak_Product_Requirements_Document_PRD.docx',
                            'url' => '/tasks/templates/Sahayak_Product_Requirements_Document_PRD.docx',
                            'description' => 'Functional and non-functional product specifications and technical constraints'
                        ]
                    ]
                ],
                'rubric' => [
                        [
                            'criterion' => 'Product Understanding & Context',
                            'title' => 'Product Understanding & Context',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Accurate comprehension of Sahayak\'s business model, service categories, and Kathmandu Valley market dynamics.'
                        ],
                        [
                            'criterion' => 'Usability Issue Identification & Heuristics',
                            'title' => 'Usability Issue Identification & Heuristics',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Identification and rigorous heuristic categorization of at least five real usability violations with justified severity ratings.'
                        ],
                        [
                            'criterion' => 'Problem Statement Precision',
                            'title' => 'Problem Statement Precision',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Formulation of a clear, user-centric problem statement linking root causes to observed user drop-off.'
                        ],
                        [
                            'criterion' => 'Measurable UX Objectives & KPIs',
                            'title' => 'Measurable UX Objectives & KPIs',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Definition of specific, quantifiable, and achievable UX redesign targets (task completion, duration, SUS score).'
                        ]
                    ]
                
            ],

            // =========================================================================
            // TASK 2: User Research and Research Synthesis
            // =========================================================================
            [
                'id' => 'task_uiux_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'User Research and Research Synthesis',
                'short_description' => "Plan an ethical user research protocol, analyze synthetic and qualitative research datasets, identify behavioral patterns, and extract actionable design insights.",
                'submission_type' => 'document',
                'background_context' => "Exceptional digital products are built on evidence, not guesswork. To redesign Sahayak effectively, we must discover how urban homeowners, working professionals, and tenants in Kathmandu actually hire service providers, what triggers their anxiety, and why they abandon digital booking attempts. We provide you with our research interview guide and a rich synthetic dataset of 20 realistic user interviews. Your objective is to formulate a research plan, analyze the qualitative and quantitative responses, identify recurring behavioral patterns, and extract actionable design insights while upholding strict research ethics.",
                'instructions' => "1. Download the User Research Plan Guide ('Sahayak_User_Interview_and_Survey_Plan_Template.docx') and the Simulated User Research Dataset ('Sahayak_Simulated_User_Research_Dataset.xlsx').\n2. Establish a clear research plan defining your research objectives, screener criteria, target participant demographics, and ethical consent protocols.\n3. Formulate a qualitative interview script with at least eight open-ended questions targeting service discovery habits, pricing expectations, punctuality, and trust factors.\n4. Analyze the 20 participant responses in the supplied dataset. Categorize pain points into key themes (e.g., Hidden Visiting Fees, Punctuality Anxiety, Complex Form Fields, Trust & Verification).\n5. Calculate key quantitative indicators from the dataset (e.g., average baseline SUS score, percentage of users requiring digital payment, task completion rate by demographic).\n6. Separate observed empirical evidence from assumptions or design preconceptions.\n7. Document the limitations of the research (e.g., sample size, geographic concentration in Kathmandu Valley) and summarize five core actionable design takeaways.\n8. Submit your research plan, synthesized dataset analysis, and insights summary report (.pdf, .docx, or .xlsx).",
                'deliverables' => [
                    'User Research Plan and Ethical Consent Framework',
                    'Qualitative Interview Guide with at least 8 Open-Ended Questions',
                    'Thematic Synthesis and Quantitative Analysis of the 20-Participant Dataset',
                    'Actionable Design Insights Summary and Research Limitations'
                ],
                'submission_config' => [
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'enable_notes' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.xlsx', '.csv'],
                    'accepted_link_types' => ['figma', 'drive', 'live'],
                    'downloadable_templates' => [
                        [
                            'name' => 'Sahayak_User_Interview_and_Survey_Plan_Template.docx',
                            'url' => '/tasks/templates/Sahayak_User_Interview_and_Survey_Plan_Template.docx',
                            'description' => 'Research protocol, screener questions, interview script, and consent guidelines'
                        ],
                        [
                            'name' => 'Sahayak_Simulated_User_Research_Dataset.xlsx',
                            'url' => '/tasks/templates/Sahayak_Simulated_User_Research_Dataset.xlsx',
                            'description' => 'Dataset of 20 detailed user interview responses with verbatim quotes and SUS scores'
                        ]
                    ]
                ],
                'rubric' => [
                        [
                            'criterion' => 'Research Methodology & Question Quality',
                            'title' => 'Research Methodology & Question Quality',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Well-structured research protocol with unbiased, non-leading interview questions addressing key user behaviors.'
                        ],
                        [
                            'criterion' => 'Data Synthesis & Pattern Recognition',
                            'title' => 'Data Synthesis & Pattern Recognition',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Systematic thematic clustering of qualitative responses and accurate extraction of quantitative baseline metrics.'
                        ],
                        [
                            'criterion' => 'Insight Derivation vs. Assumption Separation',
                            'title' => 'Insight Derivation vs. Assumption Separation',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Extraction of grounded, actionable design insights clearly distinguished from unverified assumptions.'
                        ],
                        [
                            'criterion' => 'Research Ethics & Limitations Recognition',
                            'title' => 'Research Ethics & Limitations Recognition',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Adherence to privacy safeguards (anonymization, consent) and honest appraisal of methodological limitations.'
                        ]
                    ]
                
            ],

            // =========================================================================
            // TASK 3: User Personas and User Journey Mapping
            // =========================================================================
            [
                'id' => 'task_uiux_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'User Personas and User Journey Mapping',
                'short_description' => "Translate user research findings into two evidence-based user personas and construct As-Is versus To-Be customer journey maps.",
                'submission_type' => 'document',
                'background_context' => "Welcome to Week 2 at Himalayan Digital Labs! Supervisor Briefing from Aayush Shrestha:\n'Raw research data becomes powerful when transformed into empathetic, memorable design artifacts for Sahayak. Based on our 20-user research synthesis, two distinct customer archetypes have emerged: the time-pressed urban professional needing urgent electrical or plumbing repairs, and the thorough family homeowner scheduling preventative home maintenance. In this milestone, you will craft two detailed personas and map their end-to-end emotional journey across discovery, comparison, booking, and post-service evaluation—highlighting friction points in the current journey and designing an optimized future-state experience.'",
                'instructions' => "1. Download the Persona Template ('Sahayak_User_Persona_Template.docx') and the Journey Map Template ('Sahayak_User_Journey_Map_Template.docx').\n2. Create Persona 1: 'The Busy Urban Professional' (e.g., Rashmi Adhikari, 31, living in Baneshwor, renting an apartment, highly tech-savvy, constrained by time, anxious about safety and opaque pricing).\n3. Create Persona 2: 'The Careful Family Homeowner' (e.g., Rameshwor Sharma, 49, living in Patan, moderate tech literacy, prioritizes verified trade credentials, transparent billing, and receipt generation).\n4. For each persona, document demographics, psychographics, core goals, primary frustrations, technological comfort, and a realistic verbatim quote grounded in research.\n5. Construct a Current-State (As-Is) User Journey Map across five stages: (1) Awareness & Trigger, (2) Search & Discovery, (3) Provider Evaluation, (4) Booking Checkout, and (5) Service Delivery & Review.\n6. For each stage in the As-Is journey, map user actions, touchpoints, emotional curve (frustrated to delighted), specific pain points, and system breakdowns.\n7. Construct an Improved-State (To-Be) User Journey Map illustrating how Sahayak's redesigned features resolve each pain point.\n8. Provide a concise narrative connecting your persona insights directly to proposed design decisions.",
                'deliverables' => [
                    'Two Detailed, Evidence-Based User Personas (Primary and Secondary)',
                    'Current-State (As-Is) Customer Journey Map with Emotional Curve and Pain Points',
                    'Optimized Future-State (To-Be) Customer Journey Map with Design Interventions',
                    'Design Rationale Connecting Research Findings to Persona and Journey Decisions'
                ],
                'submission_config' => [
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'enable_notes' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.png', '.jpg', '.pptx'],
                    'accepted_link_types' => ['figma', 'drive', 'live'],
                    'downloadable_templates' => [
                        [
                            'name' => 'Sahayak_User_Persona_Template.docx',
                            'url' => '/tasks/templates/Sahayak_User_Persona_Template.docx',
                            'description' => 'Archetype guide covering goals, pain points, behaviors, and research quotes'
                        ],
                        [
                            'name' => 'Sahayak_User_Journey_Map_Template.docx',
                            'url' => '/tasks/templates/Sahayak_User_Journey_Map_Template.docx',
                            'description' => '5-stage customer journey framework with emotional curve and opportunity mapping'
                        ]
                    ]
                ],
                'rubric' => [
                        [
                            'criterion' => 'Persona Depth & Evidence Alignment',
                            'title' => 'Persona Depth & Evidence Alignment',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Personas represent realistic archetypes directly supported by empirical research data and verbatim quotes.'
                        ],
                        [
                            'criterion' => 'Current-State Journey Map Accuracy',
                            'title' => 'Current-State Journey Map Accuracy',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Detailed mapping of the baseline journey capturing emotional highs, friction dips, and touchpoints.'
                        ],
                        [
                            'criterion' => 'Improved-State Journey Optimization',
                            'title' => 'Improved-State Journey Optimization',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Logical, high-impact design interventions that directly eliminate identified friction and elevate user sentiment.'
                        ],
                        [
                            'criterion' => 'Research-to-Design Rationale',
                            'title' => 'Research-to-Design Rationale',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Clear, articulate justification linking persona motivations and journey pain points to future feature priorities.'
                        ]
                    ]
                
            ],

            // =========================================================================
            // TASK 4: Information Architecture and User Flows
            // =========================================================================
            [
                'id' => 'task_uiux_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Information Architecture and User Flows',
                'short_description' => "Structure the product's taxonomy, design a mobile-first sitemap, and map multi-branch user flows for core service discovery and booking tasks.",
                'submission_type' => 'document',
                'background_context' => "Before designing wireframes or touching UI components, a digital product requires a robust structural backbone. In the legacy Sahayak app, users got lost because categories were chaotic, search lacked clear filters, and booking had no backward navigation. In this assignment, you will organize Sahayak's information architecture into a logical hierarchical taxonomy and map two critical end-to-end user flows with clear decision logic, alternative branches, empty states, and error handling pathways.",
                'instructions' => "1. Download the Information Architecture Guide ('Sahayak_Information_Architecture_and_Sitemap_Guide.docx') and User Flow Template ('Sahayak_User_Flow_Diagram_Template.docx').\n2. Design a hierarchical Sitemap for the mobile application, defining the 4 global navigation tabs (Explore, Bookings, Messages, Account) and secondary/tertiary screen relationships.\n3. Organize the service category taxonomy into at least five logical domains (Electrical, Plumbing, Appliance Repair, Cleaning & Sanitation, Carpentry/Painting) with standard sub-categories.\n4. Create User Flow 1: 'Service Discovery and Standard Technician Booking'—from app launch, home exploration, category filter, provider profile inspection, slot selection, upfront fee review, to booking confirmation.\n5. Create User Flow 2: 'Emergency Breakdown Request (< 45 Min Dispatch)'—featuring geo-location detection, instant SOS trade selection, urgent surcharge confirmation, and immediate provider dispatch.\n6. In both user flows, explicitly incorporate: (a) decision diamonds (e.g., 'Is user logged in?', 'Are technicians available in ward?'), (b) empty states (e.g., 'No plumbers available nearby'), and (c) error recovery paths.\n7. Provide an accompanying design rationale explaining your navigational hierarchy and why it reduces cognitive load for mobile users.",
                'deliverables' => [
                    'Comprehensive Mobile Sitemap and Information Architecture Diagram',
                    'Complete User Flow Diagram 1: Discovery to Standard Booking (with Happy & Edge Paths)',
                    'Complete User Flow Diagram 2: Urgent Breakdown Request & Fast-Track Dispatch',
                    'Navigation and Taxonomy Design Rationale Document'
                ],
                'submission_config' => [
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'enable_notes' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.png', '.jpg', '.docx'],
                    'accepted_link_types' => ['figma', 'drive', 'live'],
                    'downloadable_templates' => [
                        [
                            'name' => 'Sahayak_Information_Architecture_and_Sitemap_Guide.docx',
                            'url' => '/tasks/templates/Sahayak_Information_Architecture_and_Sitemap_Guide.docx',
                            'description' => '4-level taxonomy hierarchy, navigation paradigms, and card sorting guidelines'
                        ],
                        [
                            'name' => 'Sahayak_User_Flow_Diagram_Template.docx',
                            'url' => '/tasks/templates/Sahayak_User_Flow_Diagram_Template.docx',
                            'description' => 'Standard flowchart notation symbols and reference user flows for Sahayak'
                        ]
                    ]
                ],
                'rubric' => [
                        [
                            'criterion' => 'Information Architecture & Hierarchy',
                            'title' => 'Information Architecture & Hierarchy',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Logical, intuitive categorization of trades and services with a shallow, frictionless navigation tree.'
                        ],
                        [
                            'criterion' => 'User Flow Completeness & Decision Logic',
                            'title' => 'User Flow Completeness & Decision Logic',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Clear start-to-end task flows using standard flowchart conventions with unambiguous decision diamonds.'
                        ],
                        [
                            'criterion' => 'Edge Case, Empty State & Error Path Coverage',
                            'title' => 'Edge Case, Empty State & Error Path Coverage',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Thoughtful inclusion of unlogged states, no-results fallbacks, network timeouts, and cancellation exits.'
                        ],
                        [
                            'criterion' => 'Navigation Rationale & Efficiency',
                            'title' => 'Navigation Rationale & Efficiency',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Compelling justification demonstrating how the sitemap and flows minimize clicks and cognitive effort.'
                        ]
                    ]
                
            ],

            // =========================================================================
            // TASK 5: Low-Fidelity Wireframing
            // =========================================================================
            [
                'id' => 'task_uiux_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Low-Fidelity Wireframing',
                'short_description' => "Translate user flows into low-fidelity mobile wireframes for at least six core screens on an 8pt spatial grid, establishing clear visual hierarchy.",
                'submission_type' => 'document',
                'background_context' => "Wireframes are the structural blueprints of digital products. By stripping away colors, photos, and decorative styling, low-fidelity wireframing allows designers and stakeholders to focus purely on content hierarchy, functional layout, navigation signifiers, and thumb-zone ergonomics. Working within a standard 375x812px mobile viewport and an 8pt spatial grid, you will sketch or draft wireframes for the six essential screens of Sahayak, ensuring seamless correspondence with the user flows approved in Task 4.",
                'instructions' => "1. Download the Wireframing Specification ('Sahayak_Wireframing_Grid_and_Layout_Sheet.pdf').\n2. Open your preferred design tool (Figma, Penpot, Balsamiq, or diagrams.net) and set up a mobile canvas (375 x 812 px) with a 4-column layout grid (16px margins, 16px gutters, 8pt vertical baseline).\n3. Wireframe Screen 1 — Home / Service Discovery: Top location selector, search bar with clear placeholder, 2x3 service trade cards, emergency booking banner, and bottom navigation bar.\n4. Wireframe Screen 2 — Category Listing & Search Results: Filter pills (Distance, Rating, Price, Availability), provider cards with thumbnail placeholder, rating badge, visiting fee, and 'Quick View' button.\n5. Wireframe Screen 3 — Provider Detail: Header banner, verified badge, experience stats, tabbed sections (Services & Rates, Reviews, About), and a sticky bottom CTA bar.\n6. Wireframe Screen 4 — Booking Slot & Issue Input: Interactive date selector, time slot radio buttons (Morning, Afternoon, Urgent), issue description text area, and photo attachment placeholder.\n7. Wireframe Screen 5 — Order Review & Upfront Fee Breakdown: Clear line-item summary (Visiting fee NPR 350, estimated labor, VAT/tax), payment method selector, and 'Confirm Booking' button.\n8. Wireframe Screen 6 — Booking Confirmation & Status Tracker: Success confirmation badge, technician photo placeholder, ETA arrival countdown, and action buttons ('Call Technician', 'Cancel Booking').\n9. Document annotations explaining layout decisions, content hierarchy, and touch target sizing (minimum 48px).",
                'deliverables' => [
                    'Low-Fidelity Wireframes for Six Core Screens (375x812 Viewport)',
                    'Annotation Notes Detailing Visual Hierarchy and Ergonomic Layout Decisions',
                    'Direct Cross-Reference Mapping Linking Wireframe Screens to Task 4 User Flows',
                    'Exported PDF/PNG Package or Accessible View-Only Figma/Penpot Share Link'
                ],
                'submission_config' => [
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'enable_notes' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.png', '.jpg', '.zip', '.docx'],
                    'accepted_link_types' => ['figma', 'drive', 'live'],
                    'downloadable_templates' => [
                        [
                            'name' => 'Sahayak_Wireframing_Grid_and_Layout_Sheet.pdf',
                            'url' => '/tasks/templates/Sahayak_Wireframing_Grid_and_Layout_Sheet.pdf',
                            'description' => '8pt spatial grid specifications, layout rules, and low-fi component stencil guide'
                        ],
                        [
                            'name' => 'Sahayak_Wireframing_Grid_and_Layout_Sheet.docx',
                            'url' => '/tasks/templates/Sahayak_Wireframing_Grid_and_Layout_Sheet.docx',
                            'description' => 'Editable wireframe checklist and screen specification document'
                        ]
                    ]
                ],
                'rubric' => [
                        [
                            'criterion' => 'Layout Structure & 8pt Spatial Grid',
                            'title' => 'Layout Structure & 8pt Spatial Grid',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Consistent application of the 8pt layout grid, balanced spacing, and adherence to mobile thumb zones.'
                        ],
                        [
                            'criterion' => 'Visual & Content Hierarchy',
                            'title' => 'Visual & Content Hierarchy',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Clear distinction between primary, secondary, and tertiary screen elements with intuitive focal points.'
                        ],
                        [
                            'criterion' => 'Six-Screen Flow Coverage & Completeness',
                            'title' => 'Six-Screen Flow Coverage & Completeness',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Complete, professional drafting of all six mandatory screens with all functional controls represented.'
                        ],
                        [
                            'criterion' => 'Flow Alignment & Usability Rationale',
                            'title' => 'Flow Alignment & Usability Rationale',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Seamless alignment with Task 4 user flows supported by well-reasoned ergonomic and UX annotations.'
                        ]
                    ]
                
            ],

            // =========================================================================
            // TASK 6: Visual Design and UI Foundations
            // =========================================================================
            [
                'id' => 'task_uiux_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Visual Design and UI Foundations',
                'short_description' => "Establish an accessible design system for Sahayak, including WCAG AA compliant color palettes, typography hierarchy, and a reusable component library.",
                'submission_type' => 'document',
                'background_context' => "High-quality digital products maintain visual coherence through disciplined design systems. An ad-hoc collection of mismatched colors, arbitrary font sizes, and inconsistent buttons creates cognitive strain and damages user trust. In this milestone, you will build the foundational design system for Sahayak in Figma or Penpot. You will curate an accessible color palette strictly compliant with WCAG 2.1 AA contrast ratios, establish a harmonious typography scale, specify spacing tokens, and build a reusable component library with documented interactive states.",
                'instructions' => "1. Download the Style Guide Specification ('Sahayak_Design_System_and_Style_Guide_Template.docx').\n2. Define a Brand & Functional Color Palette: Primary Brand (#4F46E5 Indigo), Secondary Accent (#0EA5E9 Sky), Success (#059669 Emerald), Warning (#D97706 Amber), Emergency/Error (#DC2626 Red), Neutral Dark Text (#0F172A), Neutral Muted Text (#64748B), and Neutral Surface (#F8FAFC / #FFFFFF).\n3. Validate all text-on-background color pairings against WCAG 2.1 AA standards (minimum 4.5:1 for body copy, 3:1 for large text and UI controls). Document contrast test scores.\n4. Establish a modular Typography Scale using a clean, open sans-serif font (Inter, Roboto, or system sans): Display (24px/32px line-height), H1 (20px/28px), H2 (16px/24px), Body (14px/20px), and Caption (12px/16px).\n5. Build a Reusable Component Library including: (a) Primary, Secondary, Outline, and Emergency Buttons, (b) Text Inputs with active, focus, and error states, (c) Filter Pills (active vs inactive), (d) Provider Card component, (e) Rating Star badge, and (f) Status Tag badges.\n6. For each core component, document interactive states: Default, Hover, Focused (with 2px focus ring), Active/Pressed, and Disabled.\n7. Compile your design system tokens into a polished UI Style Guide and Component Sheet (.pdf, .png, or accessible Figma share link).",
                'deliverables' => [
                    'Comprehensive UI Style Guide Document with Token Specifications',
                    'WCAG 2.1 AA Color Contrast Verification Matrix',
                    'Typography Hierarchy Scale with Font Sizes, Weights, and Line Heights',
                    'Reusable Component Sheet Illustrating Default, Hover, Focus, Active, and Disabled States'
                ],
                'submission_config' => [
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'enable_notes' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.png', '.jpg', '.docx'],
                    'accepted_link_types' => ['figma', 'drive', 'live'],
                    'downloadable_templates' => [
                        [
                            'name' => 'Sahayak_Design_System_and_Style_Guide_Template.docx',
                            'url' => '/tasks/templates/Sahayak_Design_System_and_Style_Guide_Template.docx',
                            'description' => 'Complete token guide, color hex codes, contrast ratios, and component state templates'
                        ]
                    ]
                ],
                'rubric' => [
                        [
                            'criterion' => 'Color Palette & WCAG AA Contrast Compliance',
                            'title' => 'Color Palette & WCAG AA Contrast Compliance',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Aesthetic, harmonious color choices with 100% verified compliance with WCAG 2.1 AA contrast standards.'
                        ],
                        [
                            'criterion' => 'Typography Scale & Readability',
                            'title' => 'Typography Scale & Readability',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Clear typographic scale with consistent font sizing, proportional line-heights, and strict hierarchy.'
                        ],
                        [
                            'criterion' => 'Component Library Completeness & Reusability',
                            'title' => 'Component Library Completeness & Reusability',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Well-crafted, modular UI components built with auto-layout and reusable variants in Figma/Penpot.'
                        ],
                        [
                            'criterion' => 'Interactive Component States & Documentation',
                            'title' => 'Interactive Component States & Documentation',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Rigorous documentation of interaction states (default, hover, focus, active, disabled, error).'
                        ]
                    ]
                
            ],

            // =========================================================================
            // TASK 7: High-Fidelity Responsive UI Design
            // =========================================================================
            [
                'id' => 'task_uiux_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'High-Fidelity Responsive UI Design',
                'short_description' => "Transform low-fidelity wireframes into polished, high-fidelity responsive screens for mobile (375px) with tablet and desktop adaptations.",
                'submission_type' => 'document',
                'background_context' => "Now you will bring Sahayak to life. Applying your approved wireframe layouts from Task 5 and your UI design system from Task 6, you will craft high-fidelity mockups that look, feel, and function like a production-ready application. You must populate the screens with realistic Nepali content (authentic technician names, local wards like Baneshwor, Pulchowk, Maharajgunj, and realistic NPR pricing), avoid generic 'Lorem Ipsum' placeholders, and demonstrate responsive flexibility by adapting core layouts for tablet or desktop viewports.",
                'instructions' => "1. Download the Responsive Layout Guide ('Sahayak_Responsive_UI_Layout_Specification.docx').\n2. Convert the six low-fidelity wireframe screens from Task 5 into polished, pixel-perfect High-Fidelity Mockups for mobile viewport (375 x 812 px):\n   - Screen 1: Home / Service Discovery (Location selector, hero search, category grid, emergency CTA, bottom navigation).\n   - Screen 2: Category & Search Results (Filter pills, provider cards with verified badges, ratings, and transparent fees).\n   - Screen 3: Provider Profile & Rates (Technician bio, trade qualifications, standardized rate table, customer reviews).\n   - Screen 4: Booking & Time Slot Selection (Date selector, slot chips, problem description field, photo upload).\n   - Screen 5: Order Review & Transparent Pricing (Itemized base visit fee NPR 350 + labor estimate + VAT, payment picker).\n   - Screen 6: Confirmation & Status Tracker (Confirmed state, technician ETA arrival window, emergency contact button).\n3. Use realistic, contextual Kathmandu Valley data (no placeholder dummy text).\n4. Design at least two responsive adaptations demonstrating how the interface scales to Tablet (768px) or Desktop (1280px) viewports (e.g. 2-column split booking layout, sidebar navigation).\n5. Ensure all interactive tap targets exceed 48x48 px and touch padding complies with mobile ergonomics.\n6. Export your high-fidelity artboards into a structured design presentation (.pdf, .png, or viewable Figma link).",
                'deliverables' => [
                    'Six High-Fidelity Mobile Screens (375x812px Viewport) with Realistic Contextual Data',
                    'At Least Two Responsive Adaptations (Tablet 768px or Desktop 1280px Viewports)',
                    'Microcopy and Visual Hierarchy Documentation',
                    'Exported PDF/PNG Design Deck or Accessible Figma/Penpot Share Link'
                ],
                'submission_config' => [
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'enable_notes' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.png', '.jpg', '.zip'],
                    'accepted_link_types' => ['figma', 'drive', 'live'],
                    'downloadable_templates' => [
                        [
                            'name' => 'Sahayak_Responsive_UI_Layout_Specification.docx',
                            'url' => '/tasks/templates/Sahayak_Responsive_UI_Layout_Specification.docx',
                            'description' => 'Breakpoint definitions, responsive grid rules, and multi-device layout guidelines'
                        ]
                    ]
                ],
                'rubric' => [
                        [
                            'criterion' => 'High-Fidelity Visual Craft & Polish',
                            'title' => 'High-Fidelity Visual Craft & Polish',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Exceptional visual polish, clean alignment, balance, professional whitespace, and modern aesthetic standards.'
                        ],
                        [
                            'criterion' => 'Design System Adherence & Consistency',
                            'title' => 'Design System Adherence & Consistency',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Strict fidelity to approved typography tokens, color palette, and reusable component styles.'
                        ],
                        [
                            'criterion' => 'Mobile Ergonomics & Responsive Adaptations',
                            'title' => 'Mobile Ergonomics & Responsive Adaptations',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Thumb-friendly touch zones (>= 48px) and elegant, well-architected tablet/desktop layout adaptations.'
                        ],
                        [
                            'criterion' => 'Realistic Content & Microcopy Quality',
                            'title' => 'Realistic Content & Microcopy Quality',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Authentic local context (Nepali names, Kathmandu wards, NPR pricing) with zero generic placeholder text.'
                        ]
                    ]
                
            ],

            // =========================================================================
            // TASK 8: Interactive Prototyping
            // =========================================================================
            [
                'id' => 'task_uiux_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Interactive Prototyping',
                'short_description' => "Connect high-fidelity screens into an interactive, clickable mobile prototype demonstrating the primary user booking journey and realistic micro-interactions.",
                'submission_type' => 'document',
                'background_context' => "Supervisor Briefing from Aayush Shrestha, Head of Product Design at Himalayan Digital Labs:\n'Static screens cannot communicate the dynamic rhythm of Sahayak's product experience. An interactive prototype allows designers, product managers, and end-users to experience page transitions, feel tap responsiveness, and validate task flows before writing a single line of frontend code. In this assignment, you will link your high-fidelity screens in Figma or Penpot to create a fully interactive, clickable prototype simulating the primary service booking flow and demonstrating thoughtful micro-interactions, modal overlays, and error states.'",
                'instructions' => "1. Download the Prototype Walkthrough Guide ('Sahayak_Interactive_Prototype_Walkthrough_Guide.docx').\n2. Open your high-fidelity file in Figma or Penpot and switch to Prototype mode.\n3. Connect the primary happy path: Home -> Tap 'Plumbing' -> Search Results -> Select 'Shyam Shrestha (Plumber)' -> Tap 'Book Service' -> Select Tomorrow 10:00 AM Slot -> Review Fee Breakdown -> Tap 'Confirm Booking' -> Booking Confirmed Tracker.\n4. Configure realistic transitions: Use 'Slide In / Push Left' (300ms ease-out) for forward screen progression and 'Slide Out / Push Right' for backward navigation.\n5. Implement interactive micro-interactions: (a) Filter pill toggling (switching between active/inactive states on tap), (b) Category card tap feedback, (c) Date slot selection active border, and (d) Bottom-sheet modal presentation for fee breakdown.\n6. Include at least one error recovery branch: Simulate tapping an unavailable time slot to display an inline error toast ('Slot already reserved. Please pick another time').\n7. Configure Figma sharing permissions to 'Anyone with the link can view' and verify that the prototype preview opens properly.\n8. Submit your accessible prototype share URL along with a walkthrough document (.pdf or .docx) featuring key interaction flow screenshots.",
                'deliverables' => [
                    'Accessible Interactive Prototype Link (Figma, Penpot, or Exported HTML/ZIP)',
                    'Primary User Journey Flow Walkthrough Document with Annotated Screen Transitions',
                    'Demonstration of at least Three Micro-Interactions (Filter Toggle, Slot Selection, Modal)',
                    'Error State Demonstration and Recovery Flow Path'
                ],
                'submission_config' => [
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'enable_notes' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.png', '.jpg', '.zip'],
                    'accepted_link_types' => ['figma', 'drive', 'live'],
                    'downloadable_templates' => [
                        [
                            'name' => 'Sahayak_Interactive_Prototype_Walkthrough_Guide.docx',
                            'url' => '/tasks/templates/Sahayak_Interactive_Prototype_Walkthrough_Guide.docx',
                            'description' => 'Figma/Penpot prototyping checklist, animation curves, and public review sharing settings'
                        ]
                    ]
                ],
                'rubric' => [
                        [
                            'criterion' => 'Primary Flow Continuity & Operability',
                            'title' => 'Primary Flow Continuity & Operability',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Flawless, unbroken clickable navigation through the complete discovery and booking journey.'
                        ],
                        [
                            'criterion' => 'Micro-Interactions, Feedback & Transitions',
                            'title' => 'Micro-Interactions, Feedback & Transitions',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Natural, intuitive animations, button feedback, modal slide-ins, and active state changes.'
                        ],
                        [
                            'criterion' => 'Error State & Recovery Demonstrations',
                            'title' => 'Error State & Recovery Demonstrations',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Realistic simulation of edge cases, unavailable slots, and clear inline user guidance.'
                        ],
                        [
                            'criterion' => 'Reviewer Accessibility & Sharing Compliance',
                            'title' => 'Reviewer Accessibility & Sharing Compliance',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Correctly configured public review link with designated flow starting frame and clear instructions.'
                        ]
                    ]
                
            ],

            // =========================================================================
            // TASK 9: Usability Testing and Design Iteration
            // =========================================================================
            [
                'id' => 'task_uiux_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'Usability Testing and Design Iteration',
                'short_description' => "Conduct structured usability testing with participants or analyze simulated test results, calculate SUS metrics, and produce evidence-based design iterations.",
                'submission_type' => 'document',
                'background_context' => "Design is an iterative science. No matter how confident a design team feels, true usability is validated only when real users interact with the prototype. In this milestone, you will evaluate your redesigned Sahayak prototype by conducting a usability test with at least three participants (or by analyzing the provided 8-participant simulated usability dataset). You will measure task completion rates, log errors, calculate System Usability Scale (SUS) scores, prioritize observed friction points, and implement tangible 'before-and-after' design improvements.",
                'instructions' => "1. Download the Usability Testing Plan & Scoring Workbook ('Sahayak_Usability_Testing_Plan_and_Scoring_Sheet.xlsx').\n2. Formulate three concrete, scenario-based usability test tasks:\n   - Task A: 'Find an electrician in Baneshwor with at least a 4.5 rating.'\n   - Task B: 'Compare visiting charges between two plumbers and find who has the lowest base fee.'\n   - Task C: 'Schedule an appointment for tomorrow morning, review the total estimated fee, and confirm the booking.'\n3. Define quantitative metrics for each task: (a) Task Completion Rate (Success/Failure), (b) Time on Task (seconds), and (c) Error Count.\n4. Administer the test with peers/colleagues under informed consent, or synthesize findings from the 8-participant simulated dataset in the workbook.\n5. Calculate the System Usability Scale (SUS) score and compare it against the legacy app baseline (48.5/100).\n6. Categorize observed usability issues by severity (Critical, Major, Minor) and prioritize high-impact fixes.\n7. Implement revisions in your prototype or UI screens and produce a 'Before vs After' visual comparison showcasing how the feedback was addressed.\n8. Submit your complete Usability Testing Report and Evidence Matrix (.pdf, .docx, or .xlsx).",
                'deliverables' => [
                    'Usability Testing Plan with 3 Scenario Tasks and Success Criteria',
                    'Testing Execution Matrix with Task Completion, Duration, Errors, and SUS Scores',
                    'Prioritized Usability Issue Breakdown with Severity Classifications',
                    'Before-and-After Visual Evidence Demonstrating Design Iterations'
                ],
                'submission_config' => [
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'enable_notes' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.xlsx', '.csv', '.png', '.jpg'],
                    'accepted_link_types' => ['figma', 'drive', 'live'],
                    'downloadable_templates' => [
                        [
                            'name' => 'Sahayak_Usability_Testing_Plan_and_Scoring_Sheet.xlsx',
                            'url' => '/tasks/templates/Sahayak_Usability_Testing_Plan_and_Scoring_Sheet.xlsx',
                            'description' => 'Usability matrix, automated SUS score calculator, and severity triage sheet'
                        ]
                    ]
                ],
                'rubric' => [
                        [
                            'criterion' => 'Test Plan Rigor & Task Realism',
                            'title' => 'Test Plan Rigor & Task Realism',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Realistically framed scenario tasks with unambiguous success criteria and objective performance metrics.'
                        ],
                        [
                            'criterion' => 'Findings Synthesis & Severity Categorization',
                            'title' => 'Findings Synthesis & Severity Categorization',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Thorough analysis of user friction, accurate SUS calculation, and disciplined severity triage.'
                        ],
                        [
                            'criterion' => 'Prioritization & Actionable Recommendations',
                            'title' => 'Prioritization & Actionable Recommendations',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Clear, evidence-backed recommendations targeting root causes rather than superficial cosmetic tweaks.'
                        ],
                        [
                            'criterion' => 'Evidence-Based Before-and-After Iteration',
                            'title' => 'Evidence-Based Before-and-After Iteration',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Compelling visual proof showing tangible screen modifications directly addressing user testing feedback.'
                        ]
                    ]
                
            ],

            // =========================================================================
            // TASK 10: Final Product Design and Developer Handoff
            // =========================================================================
            [
                'id' => 'task_uiux_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'Final Product Design and Developer Handoff',
                'short_description' => "Consolidate the complete end-to-end Sahayak redesign into an industry-grade portfolio case study, developer handoff specifications, and executive presentation.",
                'submission_type' => 'document',
                'background_context' => "Supervisor Briefing from Aayush Shrestha, Head of Product Design at Himalayan Digital Labs:\n'Congratulations on reaching the capstone milestone of your UI/UX & Digital Product Design internship on Sahayak! A designer's work does not end with pretty screens—it culminates in bridging the gap between design and engineering. In this final milestone, you will assemble your entire 6-week design journey into a comprehensive, professional UX Case Study suitable for your public design portfolio. You will prepare developer-ready handoff specifications (design tokens, spacing redlines, asset exports, responsive behaviors), build an executive stakeholder slide deck, and publish your verified competency in your Public Skill Passport.'",
                'instructions' => "1. Download the Developer Handoff Checklist ('Sahayak_Developer_Handoff_Specification_Checklist.docx'), Capstone Case Study Guide ('Sahayak_Final_UIUX_Case_Study_and_Portfolio_Template.docx'), and Presentation Deck ('Sahayak_Product_Design_Presentation_Template.pptx').\n2. Consolidate your work across the entire design lifecycle into a cohesive Capstone UX Case Study covering:\n   - Executive Summary, Problem Statement, and Business Context.\n   - Research Findings, Persona Profiles, and Customer Journey Maps.\n   - Information Architecture, Taxonomy, and User Flow Diagrams.\n   - Wireframes and Spatial 8pt Grid System.\n   - WCAG 2.1 AA Compliant Design System and Reusable Component Tokens.\n   - High-Fidelity Responsive Mockups (Mobile, Tablet, Desktop).\n   - Interactive Prototype Walkthrough Link.\n   - Usability Testing Results, SUS Benchmark (Target: > 75), and Iterations.\n3. Prepare a Developer Handoff Specification Document detailing:\n   - Token name mapping (e.g. Tailwind CSS or CSS variables for colors, typography, spacing).\n   - Component layout redlines, auto-layout parameters, and responsive breakpoints.\n   - Asset export guide (SVGs for icons, WebP for photos) and edge state handling.\n4. Build an 8-slide Executive Presentation Slide Deck defending your design decisions, measured ROI, and time-savings impact to Himalayan Digital Labs leadership.\n5. Verify that your Public Skill Passport portfolio entry highlights your verified competencies in UX Research, Wireframing, Figma Prototyping, Design Systems, and Developer Handoff.\n6. Submit your complete capstone portfolio package (.pdf, .docx, .pptx, and design links).",
                'deliverables' => [
                    'Comprehensive Capstone UX/UI Case Study Portfolio Document',
                    'Production-Grade Developer Handoff Specification and Design Token Guide',
                    'Executive Stakeholder Presentation Slide Deck (8+ Slides)',
                    'Verified Public Skill Passport Portfolio Entry and Interactive Prototype Link'
                ],
                'submission_config' => [
                    'requires_file' => true,
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'enable_notes' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.pptx', '.png', '.jpg', '.zip'],
                    'accepted_link_types' => ['figma', 'drive', 'live'],
                    'downloadable_templates' => [
                        [
                            'name' => 'Sahayak_Developer_Handoff_Specification_Checklist.docx',
                            'url' => '/tasks/templates/Sahayak_Developer_Handoff_Specification_Checklist.docx',
                            'description' => 'Design token mappings, CSS redlining, asset export rules, and edge-case specs'
                        ],
                        [
                            'name' => 'Sahayak_Final_UIUX_Case_Study_and_Portfolio_Template.docx',
                            'url' => '/tasks/templates/Sahayak_Final_UIUX_Case_Study_and_Portfolio_Template.docx',
                            'description' => 'Complete case study structure for Behance, Medium, or personal portfolio'
                        ],
                        [
                            'name' => 'Sahayak_Product_Design_Presentation_Template.pptx',
                            'url' => '/tasks/templates/Sahayak_Product_Design_Presentation_Template.pptx',
                            'description' => 'Executive slide deck for design review and stakeholder defense'
                        ]
                    ]
                ],
                'rubric' => [
                        [
                            'criterion' => 'End-to-End Design Process & Case Study Rigor',
                            'title' => 'End-to-End Design Process & Case Study Rigor',
                            'points' => 30,
                            'maxScore' => 30,
                            'description' => 'Coherent, evidence-based storytelling demonstrating the complete Double Diamond UX design methodology.'
                        ],
                        [
                            'criterion' => 'Design System & High-Fidelity UI Execution',
                            'title' => 'Design System & High-Fidelity UI Execution',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Flawless visual craft, responsive layouts, accessible typography, and component-driven architecture.'
                        ],
                        [
                            'criterion' => 'Developer Handoff Specs & Token Precision',
                            'title' => 'Developer Handoff Specs & Token Precision',
                            'points' => 25,
                            'maxScore' => 25,
                            'description' => 'Unambiguous technical documentation, CSS/Tailwind token mappings, redlines, and asset export guidelines.'
                        ],
                        [
                            'criterion' => 'Executive Presentation & Professional Defense',
                            'title' => 'Executive Presentation & Professional Defense',
                            'points' => 20,
                            'maxScore' => 20,
                            'description' => 'High-impact executive presentation effectively articulating business ROI, user satisfaction, and design leadership.'
                        ]
                    ]
            ]
        ];
    }
}
