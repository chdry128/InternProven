<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Internship;
use App\Models\Submission;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WebDevelopmentCurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds to install the complete 24-task Web Development Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Update or locate the Web Development Internship
            $internship = Internship::where('id', 'int_fe_01')
                ->orWhere('slug', 'frontend-development-internship')
                ->firstOrFail();

            $internship->update([
                'title' => 'Web Development Internship',
                'level' => 'Intermediate',
                'estimated_duration' => '8 weeks',
                'weekly_effort' => '8-10 hrs/week',
                'total_tasks' => 24,
                'description' => 'An intensive 8-week virtual company simulation where you join GreenLeaf Business Solutions as a Junior Web Developer. Under technical mentorship, you will plan, design, build, test, and deploy a full-stack web application utilizing HTML5, CSS3, JavaScript, PHP, and MySQL.',
                'learning_outcomes' => [
                    'Plan and architect modern, accessible web applications from client specifications',
                    'Build semantic, responsive user interfaces with HTML5, CSS3, and JavaScript',
                    'Implement relational databases and server-side processing using PHP and MySQL',
                    'Establish secure authentication, session management, and role-based access control',
                    'Execute professional testing, debugging, and cloud deployment pipelines',
                    'Document software architecture and deliver formal technical handovers',
                ],
                'prerequisites' => [
                    'Basic computer literacy and familiarity with code editors',
                    'Curiosity and motivation to learn full-stack web development from the ground up',
                    'A personal computer running VS Code, XAMPP, and modern web browsers',
                ],
                'instructor_name' => 'Academic Engineering Board',
                'instructor_title' => 'Lead Software Architect',
                'instructor_organization' => 'GreenLeaf Business Solutions & Pathway',
            ]);

            // 2. Define the 24 curriculum milestones
            $curriculum = $this->getCurriculumData($internship->id);

            foreach ($curriculum as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // 3. Re-synchronize total_tasks on internship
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
     * Complete curriculum data for all 24 tasks across 8 weeks.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // WEEK 1 — Company Onboarding and Web Foundations
            // =========================================================================
            [
                'id' => 'task_fe_01', // Preserved for foreign key & test backward compatibility
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'WD-01: Welcome to the Development Team (Web Foundations)',
                'short_description' => 'Understand junior web developer responsibilities, review the development workflow for the GreenLeaf Business Solutions project, and complete the team onboarding questionnaire.',
                'background_context' => "Welcome to GreenLeaf Business Solutions! You have officially joined our engineering team as a Junior Web Development Intern. GreenLeaf is a sustainable business consultancy providing energy audits, carbon accounting, and eco-certifications to enterprise clients. Your engineering supervisor has prepared this initial orientation to introduce our software development lifecycle, code review standards, and expectations for the client web portal you will build.",
                'instructions' => "### Objective\nFamiliarize yourself with your responsibilities as a Junior Web Developer at GreenLeaf, understand our development workflow, and complete the onboarding questionnaire.\n\n### Workplace Context\nIn a professional software team, every developer must understand team communication channels, ticket lifecycles, and code review criteria before writing production code.\n\n### Step-by-Step Instructions\n1. **Review Junior Developer Responsibilities**: Understand core duties including semantic markup, responsive styling, client-side interactions, server-side processing, and clean Git commits.\n2. **Study Team Workflow**: Review how feature branches, PR reviews, and sprint milestones function.\n3. **Complete Onboarding Questionnaire**: Answer the following key questions:\n   - What are the core responsibilities of a junior web developer on a client project?\n   - Why is version control (Git) critical when working on a software team?\n   - What steps will you follow when you encounter an unexpected technical bug?\n   - How does GreenLeaf's business mission shape the user experience we need to deliver?\n4. **Personal Introduction & Goals**: Write a brief (150-250 word) professional introduction detailing your technical background and specific goals for this 8-week internship.\n\n### Deliverables\n- Completed Onboarding Questionnaire answers\n- Personal Engineering Introduction & 8-Week Learning Objectives\n\n### Acceptance Criteria\n- All questionnaire prompts thoroughly addressed\n- Demonstrates realistic comprehension of engineering team workflows\n- Written in clear, professional English suitable for an engineering team",
                'estimated_hours' => '4-5 hours',
                'submission_type' => 'written_answer',
                'deliverables' => [
                    'Completed Onboarding Questionnaire responses',
                    'Personal Engineering Introduction & 8-Week Goals statement',
                ],
                'rubric' => [
                    ['criterion' => 'Requirements & Role Understanding', 'title' => 'Requirements & Role Understanding', 'points' => 30, 'maxScore' => 30, 'description' => 'Demonstrates thorough comprehension of junior web developer duties and team responsibilities.'],
                    ['criterion' => 'Development Lifecycle Comprehension', 'title' => 'Development Lifecycle Comprehension', 'points' => 25, 'maxScore' => 25, 'description' => 'Accurately describes feature branching, code reviews, and testing expectations.'],
                    ['criterion' => 'Quality & Organization', 'title' => 'Quality & Organization', 'points' => 20, 'maxScore' => 20, 'description' => 'Well-structured written answers with clear headings and professional engineering vocabulary.'],
                    ['criterion' => 'Goal Setting & Actionability', 'title' => 'Goal Setting & Actionability', 'points' => 15, 'maxScore' => 15, 'description' => 'Concrete, realistic 8-week learning milestones aligned with full-stack web development.'],
                    ['criterion' => 'Professional Presentation', 'title' => 'Professional Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Proper formatting, grammar, and adherence to workplace communication standards.'],
                ],
            ],
            [
                'id' => 'task_fe_04', // Preserved for foreign key & test backward compatibility
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'WD-02: Understanding the Client Requirements',
                'short_description' => 'Analyze the GreenLeaf Business Solutions client brief, identify target users and business goals, and produce a formal Software Requirements Specification (SRS) document.',
                'background_context' => "GreenLeaf Business Solutions requires a modern web platform to showcase consulting services, capture enterprise inquiries, provide client case studies, and manage incoming leads through an administrative back-office. Before writing any code, your supervisor requires a structured requirements analysis to prevent scope creep and ensure our engineering deliverables match business objectives.",
                'instructions' => "### Objective\nDeconstruct the client brief into actionable functional and non-functional requirements for the GreenLeaf Business Solutions web application.\n\n### Client Brief Summary\nGreenLeaf requires:\n1. A public homepage communicating corporate sustainability services\n2. An interactive services catalog (Energy Audits, Waste Reduction, Carbon Offsetting, Green Building Compliance)\n3. An enterprise consultation inquiry form with client-side and server-side validation\n4. A client case studies showcase with filtering\n5. An authenticated administrative dashboard for GreenLeaf consultants to triage incoming inquiries\n\n### Step-by-Step Instructions\n1. **Identify Business Objectives**: Define how the website drives corporate client leads and establishes brand trust.\n2. **Define User Personas**: Create at least two target personas (e.g., Enterprise Sustainability Director, Small Business Owner).\n3. **Itemize Functional Requirements**: Detail required pages, user actions, input forms, and administrative capabilities.\n4. **Specify Non-Functional Requirements**: Establish criteria for responsive design, page load performance (<2s), browser compatibility, and accessibility (WCAG 2.1 AA).\n5. **Compile Formal Report**: Format into a clean PDF or DOCX requirements document.\n\n### Deliverables\n- Requirements Analysis Document (PDF or DOCX)\n- Feature Scope Matrix mapping business goals to technical requirements\n\n### Acceptance Criteria\n- Covers all 5 major functional modules required by the client\n- Explicit separation between functional and non-functional requirements\n- Clear, measurable acceptance thresholds for each requirement",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Requirements Analysis Document (PDF/DOCX)',
                    'User Persona & Feature Matrix',
                ],
                'rubric' => [
                    ['criterion' => 'Requirements Completeness', 'title' => 'Requirements Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Thoroughly covers all public, client-facing, and administrative modules.'],
                    ['criterion' => 'Functional vs Non-Functional Separation', 'title' => 'Functional vs Non-Functional Separation', 'points' => 25, 'maxScore' => 25, 'description' => 'Clearly distinguishes system behavior from performance, security, and responsive criteria.'],
                    ['criterion' => 'User Personas & Use Cases', 'title' => 'User Personas & Use Cases', 'points' => 20, 'maxScore' => 20, 'description' => 'Realistic user profiles with clear interaction goals and pain points.'],
                    ['criterion' => 'Technical Feasibility & Scope', 'title' => 'Technical Feasibility & Scope', 'points' => 15, 'maxScore' => 15, 'description' => 'Requirements are actionable, unambiguous, and appropriate for an 8-week timeline.'],
                    ['criterion' => 'Document Formatting & Polish', 'title' => 'Document Formatting & Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean typography, section numbering, and executive summary formatting.'],
                ],
            ],
            [
                'id' => 'task_fe_06', // Preserved for foreign key & test backward compatibility
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'WD-03: Web Development Environment Setup',
                'short_description' => 'Set up and verify your local development stack (VS Code, XAMPP, PHP, MySQL), initialize the Git project repository on GitHub, and document your environment readiness.',
                'background_context' => "A reliable, consistent local development environment is essential for professional web development. Your supervisor has instructed you to install and verify the engineering tools used across our team: VS Code as your primary editor, XAMPP for Apache, PHP, and MySQL runtimes, and Git with GitHub for version control.",
                'instructions' => "### Objective\nConfigure and verify your complete local full-stack development environment and initialize the public GitHub repository for GreenLeaf Business Solutions.\n\n### Step-by-Step Instructions\n1. **Verify VS Code Configuration**: Ensure VS Code is installed with essential extensions (Prettier, PHP Intelephense, HTML CSS Support).\n2. **Configure XAMPP Stack**: Verify Apache and MySQL services run successfully. Verify PHP execution via terminal (`php -v`) and verify phpMyAdmin is accessible.\n3. **Initialize Git Repository**:\n   - Create a clean local project directory `greenleaf-portal` in your XAMPP `htdocs` folder.\n   - Initialize git: `git init`.\n   - Configure a clean `.gitignore` excluding temporary OS files, editor configs, and environment secrets.\n4. **Create Initial Project Structure**:\n   - Create directory skeleton: `/css`, `/js`, `/images`, `/includes`, `index.html`, `README.md`.\n   - Author an initial `README.md` detailing project name, stack, and author info.\n5. **Publish to GitHub**: Create a public GitHub repository `greenleaf-business-solutions` and push your initial commit.\n6. **Capture Verification Evidence**: Take screenshots showing working terminal versions (`git --version`, `php -v`), running XAMPP control panel, and GitHub repo page.\n\n### Deliverables\n- Public GitHub Repository URL with initial commit\n- Setup Checklist & Environment Verification Screenshots (embedded in README or uploaded)\n\n### Acceptance Criteria\n- Publicly accessible GitHub repository with initial commit\n- Clean directory structure and appropriate `.gitignore`\n- Verified Apache and MySQL operational status",
                'estimated_hours' => '5-6 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'Public GitHub Repository URL for the GreenLeaf project',
                    'Initial project skeleton with README.md and .gitignore',
                    'Environment verification documentation with runtime versions',
                ],
                'rubric' => [
                    ['criterion' => 'Environment Verification', 'title' => 'Environment Verification', 'points' => 30, 'maxScore' => 30, 'description' => 'Apache, PHP, and MySQL confirmed running and accessible on local machine.'],
                    ['criterion' => 'Repository Configuration & Git Standards', 'title' => 'Repository Configuration & Git Standards', 'points' => 25, 'maxScore' => 25, 'description' => 'Initialized repository with sensible .gitignore, clean commit message, and main branch.'],
                    ['criterion' => 'Toolchain Comprehension', 'title' => 'Toolchain Comprehension', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear understanding of each tool role in full-stack web engineering.'],
                    ['criterion' => 'Directory Organization', 'title' => 'Directory Organization', 'points' => 15, 'maxScore' => 15, 'description' => 'Structured project root with separated folders for css, js, images, and includes.'],
                    ['criterion' => 'Documentation & Verification Evidence', 'title' => 'Documentation & Verification Evidence', 'points' => 10, 'maxScore' => 10, 'description' => 'Clear README setup instructions and verification evidence.'],
                ],
            ],

            // =========================================================================
            // WEEK 2 — UI/UX Planning and Frontend Foundations
            // =========================================================================
            [
                'id' => 'task_wd_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'WD-04: Create the Website Sitemap and Page Structure',
                'short_description' => 'Design a hierarchical website sitemap and information architecture for GreenLeaf Business Solutions mapping navigation routes and page purposes.',
                'background_context' => "Before laying down HTML markup, our UI/UX team maps the complete information architecture. A structured sitemap ensures enterprise visitors can effortlessly discover consulting services, review case studies, submit audit inquiries, and access portal accounts.",
                'instructions' => "### Objective\nArchitect the complete information architecture and visual sitemap for the GreenLeaf Business Solutions web portal.\n\n### Step-by-Step Instructions\n1. **Map Top-Level Navigation**: Define primary routes: Home, About Us, Services, Case Studies, Contact, and Portal Login.\n2. **Map Sub-Pages & Nested Content**:\n   - Services: Energy Audits, Carbon Accounting, Green Building Compliance, Waste Reduction\n   - Inquiries: Inquiry Confirmation, Audit Booking Flow\n   - Admin: Admin Login, Dashboard, Inquiry Management, Audit Log\n3. **Define Page Objectives & User CTAs**: For each page, note its primary goal (e.g., 'Drive contact form submissions', 'Educate on ISO compliance') and key interactive elements.\n4. **Create Visual Sitemap**: Use a visual tool (draw.io, Figma, Miro, or clean diagram software) to generate a hierarchical tree diagram.\n5. **Export & Annotate**: Export diagram as PDF/PNG with a brief technical commentary on user navigation pathways.\n\n### Deliverables\n- Visual Sitemap Diagram (PDF or PNG)\n- Page Hierarchy & Navigation Rationale Memo\n\n### Acceptance Criteria\n- Complete representation of all public, inquiry, and administrative pages\n- Clear parent-child navigation relationships without dead ends\n- Explicit identification of primary conversion CTAs on key pages",
                'estimated_hours' => '4-5 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Visual Sitemap Diagram (PDF or PNG)',
                    'Information Architecture & Navigation Rationale Memo',
                ],
                'rubric' => [
                    ['criterion' => 'Information Architecture Quality', 'title' => 'Information Architecture Quality', 'points' => 30, 'maxScore' => 30, 'description' => 'Logical, intuitive page hierarchy without dead ends or orphaned pages.'],
                    ['criterion' => 'Requirements Coverage', 'title' => 'Requirements Coverage', 'points' => 25, 'maxScore' => 25, 'description' => 'Accounts for all client specifications identified in the requirements phase.'],
                    ['criterion' => 'Navigation User Flows', 'title' => 'Navigation User Flows', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear paths from discovery to conversion and administrative operations.'],
                    ['criterion' => 'Explanatory Clarity', 'title' => 'Explanatory Clarity', 'points' => 15, 'maxScore' => 15, 'description' => 'Concise explanation of each page objective and target audience.'],
                    ['criterion' => 'Diagram Presentation', 'title' => 'Diagram Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean, readable visual formatting adhering to industry diagramming standards.'],
                ],
            ],
            [
                'id' => 'task_wd_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'WD-05: Design the Client Website Wireframes',
                'short_description' => 'Create low-fidelity desktop and mobile wireframes for GreenLeaf core pages focusing on content hierarchy, usability, and responsive layout.',
                'background_context' => "Wireframing bridges the gap between written requirements and code. Your supervisor has requested low-fidelity wireframes for the Homepage, Services Catalog, and Contact Form for both Desktop (1200px+) and Mobile (375px) viewports before frontend development begins.",
                'instructions' => "### Objective\nProduce low-fidelity wireframes demonstrating responsive page layouts, visual hierarchy, and component placement for GreenLeaf Business Solutions.\n\n### Required Pages to Wireframe\n1. **Homepage** (Desktop & Mobile): Brand header, Hero section with dual CTAs, Services overview grid, Sustainability metrics counter, Testimonials, Footer.\n2. **Services Catalog Page** (Desktop & Mobile): Category filter bar, detailed service cards with icons and pricing tiers, consultation booking CTA.\n3. **Contact & Inquiry Page** (Desktop & Mobile): Form fields (Name, Email, Phone, Company, Service, Message), business office details, Google Map placeholder.\n\n### Step-by-Step Instructions\n1. **Design Desktop Layouts (1200px)**: Plan multi-column layouts, whitespace, typography scale, and button placements.\n2. **Design Mobile Layouts (375px)**: Adapt layouts into single-column flows with collapsed mobile navigation and thumb-friendly touch targets (min 44px).\n3. **Focus on UX Standards**: Ensure clear content hierarchy, readable typography sizes, and logical scanning patterns (Z-pattern / F-pattern).\n4. **Export Deliverable**: Combine into a structured PDF document with wireframing tool identified (Figma, Whimsical, Balsamiq, etc.) and brief annotations.\n\n### Deliverables\n- Desktop and Mobile Wireframes (PDF or PNG bundle)\n- UI/UX Design Decisions & Responsive Adaptation Notes\n\n### Acceptance Criteria\n- Complete wireframes for Homepage, Services, and Contact pages\n- Both Desktop and Mobile layouts provided for each page\n- Consistent visual hierarchy and clear call-to-action emphasis",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Desktop & Mobile Wireframes (PDF or Image bundle)',
                    'UX Design Rationale & Responsive Strategy notes',
                ],
                'rubric' => [
                    ['criterion' => 'Layout Hierarchy & Usability', 'title' => 'Layout Hierarchy & Usability', 'points' => 30, 'maxScore' => 30, 'description' => 'Clear visual priority, structured sections, and intuitive content flow.'],
                    ['criterion' => 'Responsive Adaptation', 'title' => 'Responsive Adaptation', 'points' => 25, 'maxScore' => 25, 'description' => 'Thoughtful mobile adaptations with touch-friendly elements and single-column reflow.'],
                    ['criterion' => 'Client Requirements Alignment', 'title' => 'Client Requirements Alignment', 'points' => 20, 'maxScore' => 20, 'description' => 'All required GreenLeaf business sections accurately represented.'],
                    ['criterion' => 'Design Rationale', 'title' => 'Design Rationale', 'points' => 15, 'maxScore' => 15, 'description' => 'Well-reasoned explanations for section ordering, CTAs, and layout choices.'],
                    ['criterion' => 'Document Quality', 'title' => 'Document Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean, high-resolution wireframe presentation with clear labels.'],
                ],
            ],
            [
                'id' => 'task_wd_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'WD-06: Build the Initial HTML Page Structure',
                'short_description' => 'Construct the foundational HTML5 semantic markup and multi-page skeleton for GreenLeaf Business Solutions with accessible document outlines.',
                'background_context' => "With wireframes approved, it is time to write code! Clean, semantic HTML is the foundation of accessible, SEO-friendly, and maintainable web applications. Div-heavy markup ('div soup') is forbidden on our engineering team.",
                'instructions' => "### Objective\nConvert your wireframes into a fully functional multi-page semantic HTML5 skeleton for GreenLeaf Business Solutions.\n\n### Step-by-Step Instructions\n1. **Build Multi-Page Files**: Create `index.html`, `about.html`, `services.html`, `contact.html`, and `login.html`.\n2. **Implement HTML5 Semantic Tags**: Use `<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<aside>`, and `<footer>` appropriately.\n3. **Configure Document Head**:\n   - Proper `<!DOCTYPE html>` and `<html lang=\"en\">`\n   - UTF-8 character encoding and responsive viewport meta tag\n   - Descriptive page titles (`<title>GreenLeaf | Sustainable Business Solutions</title>`)\n   - Meta descriptions for SEO\n4. **Establish Heading Structure**: Ensure strict heading hierarchy (`<h1>` through `<h3>`) with zero skipped levels.\n5. **Add Navigation Links**: Interlink all pages using relative URLs ensuring no broken navigation.\n6. **Commit and Push**: Push your work to your GitHub repository with clear commit messages.\n\n### Deliverables\n- GitHub Repository URL with multi-page HTML markup\n- Screenshots showing browser rendering of pages with semantic outlines\n\n### Acceptance Criteria\n- Valid HTML5 markup validated via W3C validator with zero fatal errors\n- Strict use of semantic tags instead of generic divs\n- Functional inter-page navigation links across all pages",
                'estimated_hours' => '5-6 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository URL with completed HTML5 pages',
                    'Semantic HTML source files (index, about, services, contact, login)',
                    'Browser screenshots of initial unstyled markup',
                ],
                'rubric' => [
                    ['criterion' => 'Semantic HTML Hierarchy', 'title' => 'Semantic HTML Hierarchy', 'points' => 30, 'maxScore' => 30, 'description' => 'Proper use of header, nav, main, section, article, footer; absence of div-soup.'],
                    ['criterion' => 'Multi-page File Organization', 'title' => 'Multi-page File Organization', 'points' => 25, 'maxScore' => 25, 'description' => 'Clean directory structure with functional relative links between all pages.'],
                    ['criterion' => 'Accessibility Foundation', 'title' => 'Accessibility Foundation', 'points' => 20, 'maxScore' => 20, 'description' => 'Logical heading levels, language attributes, and descriptive image alt tags.'],
                    ['criterion' => 'Metadata & Document Setup', 'title' => 'Metadata & Document Setup', 'points' => 15, 'maxScore' => 15, 'description' => 'Viewport meta tags, clean titles, and standard DOCTYPE definitions.'],
                    ['criterion' => 'Git Commit Quality', 'title' => 'Git Commit Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Frequent, atomic commits documenting development progress.'],
                ],
            ],

            // =========================================================================
            // WEEK 3 — Frontend Development: HTML and CSS
            // =========================================================================
            [
                'id' => 'task_wd_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'WD-07: Develop the Website Navigation and Header',
                'short_description' => 'Build a modular, reusable site header with desktop navigation, accessible dropdowns, active page indicators, and a mobile-friendly menu layout.',
                'background_context' => "Navigation is the backbone of user experience. GreenLeaf needs a header that looks polished on desktop screens, highlights the current active page, and seamlessly collapses into an accessible mobile layout on compact screens.",
                'instructions' => "### Objective\nStyle and build a reusable, responsive header and navigation system using modern CSS Flexbox.\n\n### Step-by-Step Instructions\n1. **Structure Header**: Include company logo, brand wordmark, primary navigation menu, and a highlighted 'Book Audit' CTA button.\n2. **Apply Flexbox Layout**: Align logo on the left, navigation items in center, and CTA on the right using `justify-content: space-between`.\n3. **Active Page Styling**: Add an active class with visual accent (underline/pill) and `aria-current=\"page\"` to indicate the active page.\n4. **Dropdown Sub-Menu**: Style a clean dropdown menu under 'Services' displaying sub-specialties.\n5. **Mobile Navigation Layout**: Create a mobile header layout featuring a hamburger button and slide-out or collapsed navigation drawer.\n6. **Keyboard Focus States**: Style prominent `:focus-visible` rings for keyboard navigation accessibility.\n\n### Deliverables\n- GitHub Repository URL with updated header HTML and CSS stylesheets\n- Screenshots showing desktop (1200px) and mobile (375px) header presentations\n\n### Acceptance Criteria\n- Flawless Flexbox alignment on desktop screens\n- Clear visual indication of active page\n- Zero horizontal page overflow at any viewport width",
                'estimated_hours' => '5-6 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository URL with modular header code',
                    'Desktop and mobile screenshots of the navigation system',
                    'Brief technical notes on Flexbox alignment and mobile toggle layout',
                ],
                'rubric' => [
                    ['criterion' => 'Layout & Alignment', 'title' => 'Layout & Alignment', 'points' => 30, 'maxScore' => 30, 'description' => 'Clean Flexbox implementation with proper logo, navigation, and CTA alignment.'],
                    ['criterion' => 'Mobile Navigation Architecture', 'title' => 'Mobile Navigation Architecture', 'points' => 25, 'maxScore' => 25, 'description' => 'Responsive layout with appropriate mobile navigation styling.'],
                    ['criterion' => 'Accessibility & Focus States', 'title' => 'Accessibility & Focus States', 'points' => 20, 'maxScore' => 20, 'description' => 'Visible focus rings and semantic aria-current indicators.'],
                    ['criterion' => 'Code Modularization', 'title' => 'Code Modularization', 'points' => 15, 'maxScore' => 15, 'description' => 'Well-commented, organized CSS rules avoiding global style contamination.'],
                    ['criterion' => 'Commit History & Evidence', 'title' => 'Commit History & Evidence', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean commits and clear visual evidence across viewports.'],
                ],
            ],
            [
                'id' => 'task_wd_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'WD-08: Build the Homepage Layout Using CSS',
                'short_description' => 'Style the complete GreenLeaf homepage using CSS Flexbox, Grid, custom properties, and cohesive typography aligned with the sustainability brand theme.',
                'background_context' => "The homepage is GreenLeaf's digital storefront. Your engineering supervisor has provided the brand guidelines: modern green and earth-tone palette (#1b4332, #2d6a4f, #d8f3dc), clean sans-serif typography, generous whitespace, and responsive card grids.",
                'instructions' => "### Objective\nDevelop the complete CSS styling for the GreenLeaf Business Solutions homepage incorporating CSS Grid, custom properties, and brand aesthetics.\n\n### Step-by-Step Instructions\n1. **Set Up Design Tokens (CSS Variables)**: Define `:root` variables for brand colors (primary, secondary, accent, surface), font stacks, line heights, and spacing units.\n2. **Hero Section**: Style the hero banner with a compelling headline, value proposition paragraph, primary CTA ('Request Energy Audit'), and secondary CTA ('Explore Services').\n3. **Services Grid**: Implement CSS Grid (`repeat(auto-fit, minmax(280px, 1fr))`) to display service cards with icons, summary text, and hover lift effects.\n4. **Stats / Impact Metrics**: Style a 4-column metrics counter banner (e.g., '140+ Audits Completed', '42% Avg Energy Saved', '12k Tons CO2 Offset').\n5. **Client Testimonials & Footer**: Build card layouts for corporate client quotes and a comprehensive 4-column footer with links, newsletter input, and legal disclaimers.\n\n### Deliverables\n- GitHub Repository URL with styled homepage and modular CSS\n- Full-page desktop screenshots of the rendered homepage\n- Written explanation of CSS Grid decisions and variable structure\n\n### Acceptance Criteria\n- Fully styled homepage matching GreenLeaf brand guidelines\n- CSS Grid used for multi-dimensional card sections and Flexbox for linear elements\n- Zero hardcoded hex colors in component rules (use CSS variables)",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository URL with complete homepage styling',
                    'Full-page desktop screenshots of rendered homepage',
                    'Technical explanation of CSS custom properties and Grid layout',
                ],
                'rubric' => [
                    ['criterion' => 'CSS Grid & Flexbox Execution', 'title' => 'CSS Grid & Flexbox Execution', 'points' => 30, 'maxScore' => 30, 'description' => 'Idiomatic use of modern CSS Grid for cards and Flexbox for linear components.'],
                    ['criterion' => 'Brand Consistency & Styling', 'title' => 'Brand Consistency & Styling', 'points' => 25, 'maxScore' => 25, 'description' => 'Cohesive color palette, typography hierarchy, and consistent padding/margins.'],
                    ['criterion' => 'CSS Custom Properties', 'title' => 'CSS Custom Properties', 'points' => 20, 'maxScore' => 20, 'description' => 'Centralized design tokens for colors, spacing, and font sizes.'],
                    ['criterion' => 'Micro-interactions & Polish', 'title' => 'Micro-interactions & Polish', 'points' => 15, 'maxScore' => 15, 'description' => 'Smooth CSS transitions on interactive elements without layout jumps.'],
                    ['criterion' => 'Code Cleanliness', 'title' => 'Code Cleanliness', 'points' => 10, 'maxScore' => 10, 'description' => 'Modular naming conventions with zero unnecessary !important flags.'],
                ],
            ],
            [
                'id' => 'task_wd_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'WD-09: Implement Responsive Design for Mobile and Desktop',
                'short_description' => 'Implement fluid typography, media queries, and responsive breakpoints across mobile, tablet, and desktop viewports with zero horizontal scroll.',
                'background_context' => "Over 55% of GreenLeaf's prospective corporate clients review our website on mobile devices and tablets. Your supervisor requires a mobile-first responsive audit to eliminate horizontal overflow, unreadable text, and cramped touch targets across all target breakpoints.",
                'instructions' => "### Objective\nApply responsive CSS media queries and fluid design techniques to ensure flawless presentation on mobile, tablet, and widescreen desktop monitors.\n\n### Target Breakpoints\n- **Mobile**: `<640px` (single-column stacking, large touch targets, simplified tables)\n- **Tablet**: `640px - 1024px` (2-column grids, adjusted hero padding)\n- **Desktop**: `>1024px` (full multi-column grid, expanded navigation)\n\n### Step-by-Step Instructions\n1. **Audit Viewport Layouts**: Use Chrome DevTools Device Mode to inspect rendering on iPhone SE (375px), iPad (768px), and Desktop (1440px).\n2. **Implement Media Queries**: Add targeted `@media` blocks adjusting layout containers, font sizes, and grid column templates.\n3. **Eliminate Overflow**: Detect and fix any elements causing horizontal scrolling (`overflow-x: hidden` is not a fix for broken content widths).\n4. **Responsive Typography**: Utilize fluid font scaling (`clamp(1.5rem, 4vw, 2.75rem)`) for major headings.\n5. **Compile Test Report**: Document tested viewports, identified layout defects, and CSS fixes implemented.\n\n### Deliverables\n- GitHub Repository URL with responsive media queries implemented\n- Multi-device screenshots demonstrating rendering at 375px, 768px, and 1280px+\n- Responsive Testing & Verification Report\n\n### Acceptance Criteria\n- Zero horizontal scrollbar at any viewport width from 320px to 2560px\n- All buttons and touch targets meet minimum 44x44px mobile touch standards\n- Images scale fluidly without aspect ratio distortion",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository URL with responsive CSS',
                    'Screenshots across Mobile (375px), Tablet (768px), and Desktop (1280px)',
                    'Responsive testing and overflow troubleshooting report',
                ],
                'rubric' => [
                    ['criterion' => 'Fluidity & Breakpoint Execution', 'title' => 'Fluidity & Breakpoint Execution', 'points' => 30, 'maxScore' => 30, 'description' => 'Smooth transitions across all screen sizes with zero horizontal scrolling.'],
                    ['criterion' => 'Mobile Usability', 'title' => 'Mobile Usability', 'points' => 25, 'maxScore' => 25, 'description' => 'Touch-friendly buttons, readable typography, and sensible single-column stacking.'],
                    ['criterion' => 'Tablet & Desktop Adaptation', 'title' => 'Tablet & Desktop Adaptation', 'points' => 20, 'maxScore' => 20, 'description' => 'Effective utilization of wider screens without stretched line lengths.'],
                    ['criterion' => 'Testing Thoroughness', 'title' => 'Testing Thoroughness', 'points' => 15, 'maxScore' => 15, 'description' => 'Clear evidence of testing across specified device dimensions.'],
                    ['criterion' => 'Code Organization', 'title' => 'Code Organization', 'points' => 10, 'maxScore' => 10, 'description' => 'Logical placement of media queries and clean maintainable CSS rules.'],
                ],
            ],

            // =========================================================================
            // WEEK 4 — JavaScript and Interactive Features
            // =========================================================================
            [
                'id' => 'task_wd_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'WD-10: Add Interactive Website Components',
                'short_description' => 'Implement vanilla JavaScript DOM manipulation to create a functional mobile navigation toggle, interactive FAQ accordion, and scroll-to-top button.',
                'background_context' => "Modern websites require engaging, accessible interactivity. To maintain high performance and avoid framework bloat, GreenLeaf utilizes clean vanilla JavaScript for client-side behaviors.",
                'instructions' => "### Objective\nDevelop interactive client-side components using vanilla JavaScript DOM manipulation and event listeners.\n\n### Step-by-Step Instructions\n1. **Mobile Menu Toggle**:\n   - Add event listener to hamburger button toggling an `.is-active` class on the navigation drawer.\n   - Update `aria-expanded` attribute dynamically between `\"true\"` and `\"false\"`.\n   - Close the menu when user clicks outside or presses the `Escape` key.\n2. **Interactive FAQ Accordion**:\n   - Build an accordion for GreenLeaf's sustainability audit FAQ section.\n   - Clicking a question expands its answer while collapsing previously opened items.\n   - Ensure accessible keyboard navigation (`Tab` and `Enter`/`Space`).\n3. **Back-to-Top Button**:\n   - Detect window scroll position (`window.scrollY > 300`).\n   - Smoothly fade in a floating back-to-top button; clicking triggers smooth scroll to page top.\n4. **Script Organization**: Place code in `/js/main.js` with `DOMContentLoaded` or defer attribute.\n\n### Deliverables\n- GitHub Repository URL with JavaScript modules\n- Screenshots or screen capture showing interactive components in action\n- Written explanation of event listeners, classList manipulation, and accessibility states\n\n### Acceptance Criteria\n- Zero JavaScript console errors during interaction\n- Accordion and navigation operate seamlessly with mouse and keyboard\n- Accessible ARIA attributes update synchronously with visual state",
                'estimated_hours' => '5-6 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository URL with interactive JavaScript components',
                    'Screenshots or screen capture of menu, accordion, and scroll button',
                    'Technical explanation of DOM events and accessibility states',
                ],
                'rubric' => [
                    ['criterion' => 'Interactive Functionality', 'title' => 'Interactive Functionality', 'points' => 30, 'maxScore' => 30, 'description' => 'Navigation toggle and FAQ accordion operate smoothly without console errors.'],
                    ['criterion' => 'DOM Manipulation Quality', 'title' => 'DOM Manipulation Quality', 'points' => 25, 'maxScore' => 25, 'description' => 'Efficient use of addEventListener, querySelector, and classList toggle.'],
                    ['criterion' => 'Keyboard & Accessibility States', 'title' => 'Keyboard & Accessibility States', 'points' => 20, 'maxScore' => 20, 'description' => 'Proper updating of ARIA attributes (aria-expanded) and keyboard support.'],
                    ['criterion' => 'Code Architecture', 'title' => 'Code Architecture', 'points' => 15, 'maxScore' => 15, 'description' => 'Clean, modular JavaScript structure avoiding global namespace pollution.'],
                    ['criterion' => 'Documentation & Commits', 'title' => 'Documentation & Commits', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-commented code explaining interactive logic and event flows.'],
                ],
            ],
            [
                'id' => 'task_wd_11',
                'internship_id' => $internshipId,
                'task_number' => 11,
                'title' => 'WD-11: Develop and Validate the Contact Form',
                'short_description' => 'Build an interactive contact and audit inquiry form with robust client-side validation, custom regex, real-time error feedback, and submit prevention.',
                'background_context' => "The contact form is GreenLeaf's primary lead generation funnel. Incomplete or invalid submissions waste engineering and consulting hours. Your supervisor has assigned you to implement robust client-side validation that guides users in real time.",
                'instructions' => "### Objective\nConstruct a comprehensive contact inquiry form and implement rigorous client-side JavaScript validation with real-time feedback.\n\n### Form Specifications\nFields: Full Name, Company Name, Work Email, Phone Number, Service Required (dropdown), Estimated Facility Size (sq ft), and Message.\n\n### Step-by-Step Instructions\n1. **Validation Rules**:\n   - Name & Company: Non-empty, minimum 2 characters.\n   - Work Email: Valid RFC email pattern using regular expression.\n   - Phone Number: 10-15 digits allowing standard international formats.\n   - Service Selection: Must select a valid option from the dropdown.\n   - Message: Minimum 20 characters explaining their project requirements.\n2. **Real-time Feedback**: Trigger validation on `blur` or input changes. Highlight fields with red border and display helper error text beneath.\n3. **Submission Prevention**: Intercept submit event (`e.preventDefault()`). If invalid, focus the first invalid field and prevent submission.\n4. **Success State UI**: When all fields validate, display a success toast/banner confirming client-side validation pass.\n\n### Deliverables\n- GitHub Repository URL with complete form HTML and validation JavaScript\n- Screenshots illustrating both invalid error states and valid completed form states\n- Validation Rules Specification document detailing regex patterns\n\n### Acceptance Criteria\n- Complete validation of all required inputs before submission\n- Clear, informative inline error messages for each field\n- Prevents form dispatch when any field is invalid",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository URL with form validation script',
                    'Screenshots showing invalid error states and valid form states',
                    'Validation rules specification explaining regex patterns and feedback',
                ],
                'rubric' => [
                    ['criterion' => 'Validation Completeness', 'title' => 'Validation Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Rigorous checking of all required fields, email format, phone, and message length.'],
                    ['criterion' => 'User Feedback & Error UX', 'title' => 'User Feedback & Error UX', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear, helpful inline error messages with appropriate visual cues.'],
                    ['criterion' => 'Form Submission Control', 'title' => 'Form Submission Control', 'points' => 20, 'maxScore' => 20, 'description' => 'Effectively suppresses invalid submission and provides clean success confirmation.'],
                    ['criterion' => 'JavaScript Code Quality', 'title' => 'JavaScript Code Quality', 'points' => 15, 'maxScore' => 15, 'description' => 'Modular validation helper functions, event debouncing or blur triggers.'],
                    ['criterion' => 'Documentation & Commits', 'title' => 'Documentation & Commits', 'points' => 10, 'maxScore' => 10, 'description' => 'Clear explanation of validation rules and regular expressions used.'],
                ],
            ],
            [
                'id' => 'task_wd_12',
                'internship_id' => $internshipId,
                'task_number' => 12,
                'title' => 'WD-12: Implement Dynamic Content and User Interactions',
                'short_description' => 'Implement dynamic service filtering and interactive search in vanilla JavaScript with graceful empty states and smooth DOM updates.',
                'background_context' => "GreenLeaf offers multiple specialized services across Energy Auditing, Waste Management, Carbon Offsetting, and Green Building Compliance. Clients need to filter and search through offerings dynamically without page reloads.",
                'instructions' => "### Objective\nBuild a dynamic, data-driven service catalog featuring client-side category filtering, keyword search, and graceful empty states.\n\n### Step-by-Step Instructions\n1. **Data Modeling**: Define a structured JavaScript array of service objects (id, title, category, description, duration, estimatedSavings, icon).\n2. **Dynamic DOM Rendering**: Write a function that accepts an array of services and renders responsive cards into the catalog container.\n3. **Category Filter Buttons**: Add filter buttons (All, Energy, Carbon, Waste, Compliance). Clicking filters the service array and re-renders the grid with smooth opacity transitions.\n4. **Live Search Filter**: Add a search input with an `input` event listener filtering services by keyword matches in title or description.\n5. **Empty State Display**: If no services match the active filter/search, display an illustrated empty state: 'No consulting services found matching your criteria. Try adjusting your search keywords.'\n6. **Counter Indicator**: Display a dynamic count: 'Showing X of Y services'.\n\n### Deliverables\n- GitHub Repository URL with dynamic catalog scripts and UI\n- Screenshots showing category filtering, search query filtering, and empty state\n- Brief technical write-up detailing data structures and DOM rendering strategy\n\n### Acceptance Criteria\n- Instant filtering without full page reloads or UI lag\n- Both category pills and text search work in combination\n- Friendly, helpful empty state when zero results match",
                'estimated_hours' => '5-6 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository URL with dynamic catalog script and filter UI',
                    'Screenshots illustrating category filtering, search queries, and empty state',
                    'Technical explanation of data structures and DOM rendering strategy',
                ],
                'rubric' => [
                    ['criterion' => 'Filtering & Search Functionality', 'title' => 'Filtering & Search Functionality', 'points' => 30, 'maxScore' => 30, 'description' => 'Instant category filtering and text search operating without lag or bugs.'],
                    ['criterion' => 'Dynamic DOM Rendering', 'title' => 'Dynamic DOM Rendering', 'points' => 25, 'maxScore' => 25, 'description' => 'Clean template literal or DOM node creation from underlying data structures.'],
                    ['criterion' => 'Empty State & Edge Case Handling', 'title' => 'Empty State & Edge Case Handling', 'points' => 20, 'maxScore' => 20, 'description' => 'Helpful, friendly empty state when zero results match filter criteria.'],
                    ['criterion' => 'Code Structure & Performance', 'title' => 'Code Structure & Performance', 'points' => 15, 'maxScore' => 15, 'description' => 'Clear separation of data, filter logic, and UI rendering functions.'],
                    ['criterion' => 'Documentation & Commits', 'title' => 'Documentation & Commits', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-documented technical explanation and atomic commit logs.'],
                ],
            ],

            // =========================================================================
            // WEEK 5 — Backend Development and Database
            // =========================================================================
            [
                'id' => 'task_wd_13',
                'internship_id' => $internshipId,
                'task_number' => 13,
                'title' => 'WD-13: Understand Server-Side Development and HTTP',
                'short_description' => 'Explore server-side architecture, HTTP request-response cycles, GET vs POST semantics, and develop a standalone PHP testing endpoint in XAMPP.',
                'background_context' => "Frontend applications cannot safely process payments, store customer records, or manage sensitive data alone. Transitioning to full-stack engineering requires mastering server-side execution, HTTP headers, request methods, and PHP runtime behavior.",
                'instructions' => "### Objective\nMaster the HTTP Request-Response lifecycle and develop a standalone PHP API endpoint in your local XAMPP environment.\n\n### Step-by-Step Instructions\n1. **Server Architecture Study**: Review client-server architecture, Apache request routing, and PHP server-side execution.\n2. **Build Test PHP Script**: Create `api/test_endpoint.php` in your project.\n3. **Inspect HTTP Methods**:\n   - Check `\$_SERVER['REQUEST_METHOD']`.\n   - Handle `GET` requests: read query parameters from `\$_GET` and return a welcome message.\n   - Handle `POST` requests: read body parameters from `\$_POST` or `php://input`.\n4. **Set Headers & JSON Response**: Set `header('Content-Type: application/json')` and return structured JSON responses with appropriate HTTP status codes (200 OK, 400 Bad Request, 405 Method Not Allowed).\n5. **DevTools Inspection**: Use browser DevTools Network tab to inspect request headers, response headers, status codes, and JSON payload.\n\n### Deliverables\n- GitHub Repository URL with PHP endpoint script\n- DevTools Network screenshots demonstrating HTTP request, headers, and JSON response\n- Technical memo comparing client-side vs server-side execution\n\n### Acceptance Criteria\n- Working PHP endpoint responding with valid JSON and proper headers\n- Clear differentiation between GET and POST parameter handling\n- Error handling returning HTTP 400/405 when invalid requests occur",
                'estimated_hours' => '4-6 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository URL with PHP endpoint script',
                    'DevTools Network screenshots demonstrating request, headers, and response',
                    'Technical report explaining client-side vs server-side processing',
                ],
                'rubric' => [
                    ['criterion' => 'HTTP Lifecycle Comprehension', 'title' => 'HTTP Lifecycle Comprehension', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate explanation of request/response headers, status codes, and HTTP verbs.'],
                    ['criterion' => 'PHP Endpoint Implementation', 'title' => 'PHP Endpoint Implementation', 'points' => 25, 'maxScore' => 25, 'description' => 'Working PHP script that processes parameters and outputs valid JSON responses.'],
                    ['criterion' => 'GET vs POST Handling', 'title' => 'GET vs POST Handling', 'points' => 20, 'maxScore' => 20, 'description' => 'Correct understanding of idempotency, parameter exposure, and body payloads.'],
                    ['criterion' => 'Evidence & Network Inspection', 'title' => 'Evidence & Network Inspection', 'points' => 15, 'maxScore' => 15, 'description' => 'Clear screenshots of Network tab inspecting headers and payload data.'],
                    ['criterion' => 'Technical Writing Quality', 'title' => 'Technical Writing Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Professional software engineering explanations and clean formatting.'],
                ],
            ],
            [
                'id' => 'task_wd_14',
                'internship_id' => $internshipId,
                'task_number' => 14,
                'title' => 'WD-14: Design the Database for the Client Website',
                'short_description' => 'Design a normalized relational MySQL database schema, Entity-Relationship (ER) diagram, and DDL script for GreenLeaf customer inquiries and users.',
                'background_context' => "Data persistence requires thoughtful schema design. GreenLeaf needs to store customer inquiries, service catalog items, user accounts, and audit status logs with referential integrity, appropriate data types, and primary keys.",
                'instructions' => "### Objective\nDesign and implement a normalized relational database schema for GreenLeaf Business Solutions in MySQL.\n\n### Required Tables\n1. `users`: Store administrative staff and registered clients (`id`, `name`, `email`, `password_hash`, `role`, `created_at`).\n2. `services`: Store consulting offerings (`id`, `title`, `slug`, `category`, `estimated_savings`, `description`, `created_at`).\n3. `inquiries`: Store enterprise consultation requests (`id`, `user_id` [FK nullable], `full_name`, `company_name`, `email`, `phone`, `service_id` [FK], `facility_size_sqft`, `message`, `status` ['new', 'in_review', 'completed'], `created_at`).\n\n### Step-by-Step Instructions\n1. **Normalization**: Ensure tables satisfy Third Normal Form (3NF) to eliminate redundant data.\n2. **Constraints**: Define primary keys, foreign key constraints (`ON DELETE CASCADE` or `SET NULL`), and unique indexes on email.\n3. **Data Types**: Choose appropriate MySQL types (`INT AUTO_INCREMENT`, `VARCHAR`, `TEXT`, `ENUM`, `TIMESTAMP`).\n4. **Write DDL Script**: Author `schema.sql` with `CREATE TABLE` and sample `INSERT` seed records.\n5. **Create ER Diagram**: Visualize entity relationships, cardinalities (1:M), and foreign key connections.\n6. **Verify in phpMyAdmin**: Execute `schema.sql` in phpMyAdmin/MySQL and verify table creation.\n\n### Deliverables\n- Executable SQL Schema File (`schema.sql`)\n- Entity-Relationship Diagram (PDF or PNG)\n- Schema Design & Normalization Memo\n\n### Acceptance Criteria\n- Syntactically flawless SQL script that executes cleanly in MySQL\n- Proper foreign key relationships enforcing referential integrity\n- Accurate ER diagram reflecting all entities and attributes",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Executable SQL Schema File (schema.sql)',
                    'Entity-Relationship (ER) Diagram (PDF or PNG)',
                    'Database Design & Normalization Memo',
                ],
                'rubric' => [
                    ['criterion' => 'Schema Normalization & Design', 'title' => 'Schema Normalization & Design', 'points' => 30, 'maxScore' => 30, 'description' => 'Clean relational architecture with proper primary and foreign keys adhering to 3NF.'],
                    ['criterion' => 'Data Types & Constraints', 'title' => 'Data Types & Constraints', 'points' => 25, 'maxScore' => 25, 'description' => 'Appropriate type selection, NOT NULL constraints, default values, and unique constraints.'],
                    ['criterion' => 'SQL DDL Executability', 'title' => 'SQL DDL Executability', 'points' => 20, 'maxScore' => 20, 'description' => 'Flawless script execution in MySQL without syntax errors or foreign key ordering issues.'],
                    ['criterion' => 'ER Diagram Accuracy', 'title' => 'ER Diagram Accuracy', 'points' => 15, 'maxScore' => 15, 'description' => 'Clear visual representation of 1-to-many relationships and cardinality.'],
                    ['criterion' => 'Documentation & Rationale', 'title' => 'Documentation & Rationale', 'points' => 10, 'maxScore' => 10, 'description' => 'Thorough explanation of table structures and indexing strategies.'],
                ],
            ],
            [
                'id' => 'task_wd_15',
                'internship_id' => $internshipId,
                'task_number' => 15,
                'title' => 'WD-15: Develop Backend Contact Form Processing',
                'short_description' => 'Connect PHP to MySQL using PDO, sanitize input, execute prepared statements to prevent SQL injection, and persist customer inquiries reliably.',
                'background_context' => "Client-side validation can be bypassed by anyone with developer tools. The backend must enforce absolute data validation and secure database operations. SQL injection vulnerabilities can destroy an enterprise, making parameterized PDO queries mandatory.",
                'instructions' => "### Objective\nDevelop a secure PHP backend service utilizing PHP Data Objects (PDO) and prepared statements to persist GreenLeaf client inquiries into MySQL.\n\n### Step-by-Step Instructions\n1. **Database Connection Module (`db.php`)**:\n   - Establish PDO connection to MySQL (`mysql:host=localhost;dbname=greenleaf_db`).\n   - Configure attributes: `ATTR_ERRMODE => ERRMODE_EXCEPTION`, `ATTR_DEFAULT_FETCH_MODE => FETCH_ASSOC`.\n2. **Form Processing Script (`process_inquiry.php`)**:\n   - Verify request method is `POST`.\n   - Sanitize and validate all incoming inputs (name, company, email, phone, message).\n   - Validate email format with `filter_var(\$email, FILTER_VALIDATE_EMAIL)`.\n3. **Execute Prepared Statement**:\n   - Construct parameterized query: `INSERT INTO inquiries (full_name, company_name, email, phone, service_id, message, created_at) VALUES (:name, :company, :email, :phone, :service, :message, NOW())`.\n   - Bind parameters safely using `\$stmt->execute([...])`.\n4. **Handle Errors Safely**: Wrap in `try/catch` block; log detailed database errors internally while returning user-friendly messages.\n5. **Verify Persistence**: Verify newly submitted records appear accurately in phpMyAdmin.\n\n### Deliverables\n- GitHub Repository URL with PHP backend processing scripts and database connection module\n- Screenshots showing saved inquiry records inside the MySQL database\n- Security memo explaining prepared statements and SQL injection prevention\n\n### Acceptance Criteria\n- Zero concatenation of user inputs into SQL query strings (100% prepared statements)\n- Strict server-side validation rejecting invalid or missing fields\n- Successful persistence of verified form inquiries in MySQL",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository URL with PHP backend code and db connection',
                    'Database screenshots showing saved records in MySQL',
                    'Security write-up explaining prepared statements and SQL injection prevention',
                ],
                'rubric' => [
                    ['criterion' => 'PDO Database Integration', 'title' => 'PDO Database Integration', 'points' => 30, 'maxScore' => 30, 'description' => 'Correct PDO connection configuration, exception handling, and resource safety.'],
                    ['criterion' => 'SQL Injection Prevention', 'title' => 'SQL Injection Prevention', 'points' => 25, 'maxScore' => 25, 'description' => '100% parameter binding; strict avoidance of raw string concatenation in queries.'],
                    ['criterion' => 'Server-Side Validation', 'title' => 'Server-Side Validation', 'points' => 20, 'maxScore' => 20, 'description' => 'Comprehensive field verification, sanitization, and invalid payload rejection.'],
                    ['criterion' => 'Persistence Verification', 'title' => 'Persistence Verification', 'points' => 15, 'maxScore' => 15, 'description' => 'Clear evidence of successfully inserted records in the MySQL database.'],
                    ['criterion' => 'Code Organization & Security', 'title' => 'Code Organization & Security', 'points' => 10, 'maxScore' => 10, 'description' => 'Clean, modular PHP scripts with secure configuration separation.'],
                ],
            ],

            // =========================================================================
            // WEEK 6 — Full-Stack Integration
            // =========================================================================
            [
                'id' => 'task_wd_16',
                'internship_id' => $internshipId,
                'task_number' => 16,
                'title' => 'WD-16: Connect Frontend with Backend Services',
                'short_description' => 'Integrate the frontend contact form with the PHP backend using asynchronous JavaScript (Fetch API), handling JSON responses and status UI.',
                'background_context' => "Modern web applications provide seamless interactions without full-page reloads. Your supervisor has tasked you with connecting the GreenLeaf contact form to the PHP processing endpoint using asynchronous fetch(), displaying interactive loading states, and handling server responses gracefully.",
                'instructions' => "### Objective\nConnect the client-side inquiry form to the PHP backend processing service using asynchronous JavaScript (Fetch API) without reloading the page.\n\n### Step-by-Step Instructions\n1. **Refactor Backend to JSON**: Update `process_inquiry.php` to emit structured JSON responses (`{ status: 'success', message: 'Inquiry received' }` or `{ status: 'error', errors: [...] }`).\n2. **Implement Fetch in Frontend**:\n   - Intercept form submit event in JavaScript.\n   - Gather form data using `FormData` or JSON object.\n   - Dispatch asynchronous `fetch('api/process_inquiry.php', { method: 'POST', body: ... })`.\n3. **Display Interactive Loading State**:\n   - Disable submit button and display a loading spinner: 'Submitting consultation inquiry...'.\n4. **Process Server Responses**:\n   - On success: Display a celebration banner, clear input fields, and show GreenLeaf's follow-up SLA notice.\n   - On validation error: Display specific field error messages returned by PHP.\n   - On network error: Display a friendly retry alert.\n\n### Deliverables\n- GitHub Repository URL with integrated full-stack contact flow\n- Screenshots demonstrating asynchronous submission, loading spinner, and success confirmation\n- Brief technical integration summary detailing request/response contracts\n\n### Acceptance Criteria\n- Complete inquiry submission without page refresh\n- Clear loading feedback during network transmission\n- Graceful handling and display of backend validation error messages",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository URL with integrated frontend and backend code',
                    'Screenshots of successful asynchronous submission and error handling',
                    'Technical integration summary documenting API contracts and error handling',
                ],
                'rubric' => [
                    ['criterion' => 'Asynchronous Integration', 'title' => 'Asynchronous Integration', 'points' => 30, 'maxScore' => 30, 'description' => 'Flawless AJAX/Fetch implementation transmitting data without full page reload.'],
                    ['criterion' => 'Response & State Handling', 'title' => 'Response & State Handling', 'points' => 25, 'maxScore' => 25, 'description' => 'Smooth loading indicators, button disablement, and clear success/error UI states.'],
                    ['criterion' => 'Backend JSON Contract', 'title' => 'Backend JSON Contract', 'points' => 20, 'maxScore' => 20, 'description' => 'Standardized JSON response payload structure.'],
                    ['criterion' => 'Error Resilience', 'title' => 'Error Resilience', 'points' => 15, 'maxScore' => 15, 'description' => 'Graceful recovery from HTTP 400/500 errors and network disconnects.'],
                    ['criterion' => 'Documentation & Commits', 'title' => 'Documentation & Commits', 'points' => 10, 'maxScore' => 10, 'description' => 'Clear integration documentation and clean git commit logs.'],
                ],
            ],
            [
                'id' => 'task_wd_17',
                'internship_id' => $internshipId,
                'task_number' => 17,
                'title' => 'WD-17: Implement User Registration and Login',
                'short_description' => 'Build secure user registration, password hashing with BCRYPT, authenticated login, session state management, and logout functionality.',
                'background_context' => "GreenLeaf clients and staff require secure account access. Password security is paramount: plain text passwords or weak hashes (MD5/SHA1) are unacceptable. Your supervisor requires modern password hashing with password_hash(), secure session cookies, and safe session termination.",
                'instructions' => "### Objective\nDevelop a secure user authentication system in PHP including account registration, BCRYPT password hashing, session-based login, and logout.\n\n### Step-by-Step Instructions\n1. **User Registration (`register.php`)**:\n   - Form fields: Name, Email, Password, Password Confirmation.\n   - Enforce password rules: Minimum 8 characters, at least 1 uppercase and 1 number.\n   - Check for existing email to prevent duplicate accounts.\n   - Hash password using `password_hash(\$password, PASSWORD_BCRYPT)`.\n   - Store user with role `client` in the `users` table.\n2. **User Login (`login.php`)**:\n   - Query user by email using PDO prepared statements.\n   - Verify password using `password_verify(\$password, \$user['password_hash'])`.\n   - If valid, regenerate session ID (`session_regenerate_id(true)`) and store user ID, name, and role in `\$_SESSION`.\n3. **User Logout (`logout.php`)**:\n   - Unset `\$_SESSION` variables, destroy session cookie, and call `session_destroy()`.\n   - Redirect to login page with logout confirmation notice.\n4. **Authentication Guard**:\n   - Write a reusable auth check helper (`require_auth()`) redirecting unauthenticated visitors to login.\n\n### Deliverables\n- GitHub Repository URL with registration, login, logout, and auth guard scripts\n- Screenshots showing registration, database hashed password records, login session, and logout\n- Security summary explaining BCRYPT, salt generation, and session hijacking defenses\n\n### Acceptance Criteria\n- Zero plaintext password storage in database (strictly BCRYPT hashes)\n- Session fixation protection via session regeneration\n- Complete session teardown on logout",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository URL with complete authentication scripts and SQL table',
                    'Screenshots of registration, hashed passwords in MySQL, login, and logout',
                    'Security memo explaining password hashing algorithms and session defense',
                ],
                'rubric' => [
                    ['criterion' => 'Password Hashing & Security', 'title' => 'Password Hashing & Security', 'points' => 30, 'maxScore' => 30, 'description' => 'Proper use of password_hash with BCRYPT and password_verify; zero plaintext exposure.'],
                    ['criterion' => 'Session Management & Lifecycle', 'title' => 'Session Management & Lifecycle', 'points' => 25, 'maxScore' => 25, 'description' => 'Secure session initialization, variable handling, and thorough session destruction on logout.'],
                    ['criterion' => 'Registration & Login UX', 'title' => 'Registration & Login UX', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear forms with helpful validation and friendly error messages on failed credentials.'],
                    ['criterion' => 'Access Control Guard', 'title' => 'Access Control Guard', 'points' => 15, 'maxScore' => 15, 'description' => 'Unauthenticated visitors are prevented from opening protected pages.'],
                    ['criterion' => 'Documentation & Code Hygiene', 'title' => 'Documentation & Code Hygiene', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-commented security explanations and clean modular code.'],
                ],
            ],
            [
                'id' => 'task_wd_18',
                'internship_id' => $internshipId,
                'task_number' => 18,
                'title' => 'WD-18: Develop the Admin Content Management Module',
                'short_description' => 'Construct a protected back-office administrative panel allowing authorized staff to view, filter, update status, and delete customer inquiries.',
                'background_context' => "Capturing client leads is only half the battle; GreenLeaf consultants need an intuitive back-office dashboard to triage incoming inquiries, update consultation status ('New', 'Contacted', 'Proposal Sent', 'Closed'), and manage client records securely.",
                'instructions' => "### Objective\nBuild a protected administrative management portal for GreenLeaf consultants with full CRUD functionality over incoming inquiries.\n\n### Step-by-Step Instructions\n1. **Role-Based Access Control**:\n   - Verify `\$_SESSION['user_role'] === 'admin'`. Non-admin users must receive HTTP 403 Forbidden or redirect.\n2. **Inquiry Listing Dashboard (`admin/dashboard.php`)**:\n   - Query and display inquiries in a responsive table with columns: ID, Client Name, Company, Email, Service, Status, Date, Actions.\n   - Color-code status badges (New = Blue, In Review = Yellow, Completed = Green).\n3. **View & Update Inquiry Status**:\n   - Create a detail/modal view showing the full message and contact information.\n   - Allow administrators to update status and add internal consultant notes using prepared `UPDATE` queries.\n4. **Delete Inquiry**:\n   - Implement delete action with confirmation modal to prevent accidental data loss.\n   - Execute prepared `DELETE` query.\n5. **Feedback Messaging**: Provide dismissible alert banners upon successful updates or deletions.\n\n### Deliverables\n- GitHub Repository URL with complete admin dashboard code and styles\n- Screenshots showing administrative dashboard, status update form, and deletion confirmation\n- Technical explanation of role-based authorization and CRUD queries\n\n### Acceptance Criteria\n- Strict access control preventing non-admin access\n- Full CRUD operations over inquiry records\n- All database modifications executed via prepared statements",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository URL with admin dashboard code and queries',
                    'Screenshots of the admin interface, status update form, and delete flow',
                    'Technical explanation of role-based access control and CRUD query design',
                ],
                'rubric' => [
                    ['criterion' => 'CRUD Operations Completeness', 'title' => 'CRUD Operations Completeness', 'points' => 30, 'maxScore' => 30, 'description' => 'Full Create, Read, Update, and Delete functionality operating reliably.'],
                    ['criterion' => 'Role-Based Access Control', 'title' => 'Role-Based Access Control', 'points' => 25, 'maxScore' => 25, 'description' => 'Strict server-side verification blocking non-admin users and guests.'],
                    ['criterion' => 'Dashboard UI & Data Presentation', 'title' => 'Dashboard UI & Data Presentation', 'points' => 20, 'maxScore' => 20, 'description' => 'Clean, readable tabular layout with clear status pills and action buttons.'],
                    ['criterion' => 'Data Integrity & Validation', 'title' => 'Data Integrity & Validation', 'points' => 15, 'maxScore' => 15, 'description' => 'Parameterized queries for updates/deletes and safe confirmation flows.'],
                    ['criterion' => 'Documentation & Git Quality', 'title' => 'Documentation & Git Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Clear write-up of administrative architecture and structured commits.'],
                ],
            ],

            // =========================================================================
            // WEEK 7 — Testing, Debugging and Deployment
            // =========================================================================
            [
                'id' => 'task_wd_19',
                'internship_id' => $internshipId,
                'task_number' => 19,
                'title' => 'WD-19: Perform Functional and Responsive Testing',
                'short_description' => 'Develop and execute a comprehensive Quality Assurance test matrix covering all functional user journeys, edge cases, cross-browser compatibility, and mobile responsiveness.',
                'background_context' => "Software quality differentiates amateur projects from enterprise systems. Before deployment, our QA standards require rigorous testing across all user pathways: navigation, form submissions, validation edge cases, session timeouts, and responsive breakpoints.",
                'instructions' => "### Objective\nDesign and execute a comprehensive QA test plan validating functional behavior, edge cases, and cross-device responsiveness for GreenLeaf Business Solutions.\n\n### Step-by-Step Instructions\n1. **Design Test Matrix**: Create a structured test plan spreadsheet / document with columns: Test ID, Feature Area, Test Case Description, Step-by-Step Actions, Expected Result, Actual Result, Pass/Fail Status, Notes.\n2. **Develop at least 15 Test Cases**:\n   - Functional: Navigation links, dynamic service filter, search keyword matching\n   - Form Validation: Empty fields, invalid emails, boundary message lengths, special characters\n   - Authentication: Valid registration, duplicate email rejection, invalid password login, logout session termination\n   - Security: Direct URL access to admin dashboard as guest, SQL injection strings in form inputs\n   - Responsive: Mobile viewport layout, table horizontal scrolling, hamburger menu toggle\n3. **Execute & Record Results**: Perform tests in Chrome, Firefox, and Edge. Record exact results and screenshot any anomalies.\n4. **Compile QA Report**: Summarize overall pass rate and list any failed test cases.\n\n### Deliverables\n- Comprehensive QA Test Report (PDF or DOCX) with completed Test Matrix\n- Screenshots illustrating test executions and results\n- Defect Log detailing any issues discovered\n\n### Acceptance Criteria\n- Minimum 15 documented test cases covering functional, security, and responsive domains\n- Clear pass/fail determination for each test case\n- Professional document formatting suitable for executive review",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Comprehensive QA Test Report (PDF/DOCX) with completed matrix',
                    'Visual evidence and screenshots illustrating test executions',
                    'Defect Log detailing any bugs uncovered during test execution',
                ],
                'rubric' => [
                    ['criterion' => 'Test Coverage & Depth', 'title' => 'Test Coverage & Depth', 'points' => 30, 'maxScore' => 30, 'description' => 'Covers all core features, edge cases, authorization boundaries, and viewports.'],
                    ['criterion' => 'Test Plan Structure', 'title' => 'Test Plan Structure', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear test case descriptions, step-by-step reproduction, and expected vs actual outcomes.'],
                    ['criterion' => 'Cross-Browser & Multi-Device Testing', 'title' => 'Cross-Browser & Multi-Device Testing', 'points' => 20, 'maxScore' => 20, 'description' => 'Verification across multiple browser engines and mobile/desktop viewports.'],
                    ['criterion' => 'Defect Reporting Quality', 'title' => 'Defect Reporting Quality', 'points' => 15, 'maxScore' => 15, 'description' => 'Actionable defect descriptions with severity levels and steps to reproduce.'],
                    ['criterion' => 'Professional Document Layout', 'title' => 'Professional Document Layout', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-formatted, legible test document suitable for an engineering team.'],
                ],
            ],
            [
                'id' => 'task_wd_20',
                'internship_id' => $internshipId,
                'task_number' => 20,
                'title' => 'WD-20: Identify and Fix Website Bugs',
                'short_description' => 'Document, reproduce, and resolve at least 5 meaningful bugs or defects across frontend rendering, form validation, error handling, or database operations.',
                'background_context' => "Testing naturally uncovers defects. Professional developers take pride in systematic debugging: isolating the root cause, creating a reproducible test case, implementing a clean fix, and verifying that no regressions are introduced.",
                'instructions' => "### Objective\nTriage, document, reproduce, and resolve at least five (5) distinct software defects discovered during testing.\n\n### Step-by-Step Instructions\n1. **Identify 5 Meaningful Bugs**: Review your test findings or inspect the application for defects (e.g., mobile layout shifts, special characters breaking form submissions, unhandled empty filter states, session expiration edge cases, database query warnings).\n2. **Document Each Bug**:\n   - Bug ID & Title\n   - Severity (Critical, High, Medium, Low)\n   - Steps to Reproduce\n   - Root Cause Analysis (why did the bug occur in code?)\n3. **Implement Code Fixes**: Write clean, targeted fixes in HTML, CSS, JavaScript, or PHP.\n4. **Verify & Regression Test**: Confirm the bug is eliminated and related functionality remains healthy.\n5. **Commit Fixes**: Push commits to GitHub with descriptive messages (e.g., `fix(form): sanitize special characters in inquiry textarea`).\n6. **Capture Evidence**: Capture before-and-after screenshots demonstrating the resolution.\n\n### Deliverables\n- Bug Triage & Resolution Report (PDF or DOCX)\n- GitHub Repository Link with atomic bug fix commits\n- Before-and-After Visual Evidence confirming defect resolution\n\n### Acceptance Criteria\n- Documentation and complete resolution of at least 5 distinct defects\n- Root cause explanations demonstrate genuine technical understanding\n- Clean git commits demonstrating traceable fixes",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Bug Triage & Resolution Report (PDF/DOCX) detailing 5 resolved defects',
                    'GitHub Repository Link with individual bug fix commit history',
                    'Before-and-After visual evidence demonstrating the fixes',
                ],
                'rubric' => [
                    ['criterion' => 'Root Cause Diagnosis', 'title' => 'Root Cause Diagnosis', 'points' => 30, 'maxScore' => 30, 'description' => 'Accurate technical explanation of why each defect occurred in code.'],
                    ['criterion' => 'Resolution Effectiveness', 'title' => 'Resolution Effectiveness', 'points' => 25, 'maxScore' => 25, 'description' => 'Clean, robust code modifications that solve issues without introducing regressions.'],
                    ['criterion' => 'Commit Quality & Traceability', 'title' => 'Commit Quality & Traceability', 'points' => 20, 'maxScore' => 20, 'description' => 'Clear, targeted git commit messages for each bug fix.'],
                    ['criterion' => 'Before-and-After Verification', 'title' => 'Before-and-After Verification', 'points' => 15, 'maxScore' => 15, 'description' => 'Compelling visual or log evidence proving the bug was resolved.'],
                    ['criterion' => 'Report Presentation', 'title' => 'Report Presentation', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-structured engineering bug report following industry triage conventions.'],
                ],
            ],
            [
                'id' => 'task_wd_21',
                'internship_id' => $internshipId,
                'task_number' => 21,
                'title' => 'WD-21: Deploy the Website to a Test Environment',
                'short_description' => 'Deploy the full-stack GreenLeaf application to an accessible cloud or online staging environment with configured database and documented deployment procedures.',
                'background_context' => "A project running only on localhost cannot serve clients. Your supervisor has approved staging deployment to an accessible online hosting environment (e.g., InfinityFree, Render, 000webhost, Railway, or GitHub Pages + hosted backend) so stakeholders can test live.",
                'instructions' => "### Objective\nDeploy the GreenLeaf Business Solutions web application to an online staging environment and document the deployment workflow.\n\n### Step-by-Step Instructions\n1. **Environment Preparation**:\n   - Separate environment configurations (database host, username, password) into a dedicated config file.\n   - Ensure database credentials are not committed to public repositories.\n2. **Database Staging Setup**:\n   - Export your local MySQL database schema and initial data (`greenleaf_export.sql`).\n   - Import schema into remote staging database (e.g., FreeSQLDatabase, Clever Cloud, remote phpMyAdmin).\n3. **Code Deployment**:\n   - Upload application files via Git deployment, FTP, or cloud hosting control panel.\n   - Verify file permissions (ensuring configuration files are not publicly browseable).\n4. **Live Smoke Testing**:\n   - Access the live URL over HTTPS.\n   - Verify public pages load, images display, contact form submits successfully into remote DB, and admin login functions.\n5. **Author Deployment Documentation**: Detail hosting provider, live URL, configuration steps, and smoke test results.\n\n### Deliverables\n- Public Live Website URL accessible over internet\n- GitHub Repository URL with production-ready branch\n- Deployment Documentation & Verification Guide\n\n### Acceptance Criteria\n- Live website accessible without errors over public internet\n- Database connection and form persistence operational on live server\n- Clear, reproducible deployment steps documented",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'Live Public Website URL accessible over HTTPS',
                    'GitHub Repository URL with production-ready branch',
                    'Deployment Documentation detailing setup, migration, and smoke tests',
                ],
                'rubric' => [
                    ['criterion' => 'Live Site Functionality', 'title' => 'Live Site Functionality', 'points' => 30, 'maxScore' => 30, 'description' => 'Publicly accessible website with working styling, images, and database operations.'],
                    ['criterion' => 'Deployment Process & Documentation', 'title' => 'Deployment Process & Documentation', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear step-by-step documentation enabling reproducible deployment.'],
                    ['criterion' => 'Configuration Security', 'title' => 'Configuration Security', 'points' => 20, 'maxScore' => 20, 'description' => 'Proper environment configuration avoiding exposed credentials in public repo.'],
                    ['criterion' => 'Live Smoke Testing', 'title' => 'Live Smoke Testing', 'points' => 15, 'maxScore' => 15, 'description' => 'Verified functionality of key user journeys on the live production URL.'],
                    ['criterion' => 'Documentation Quality', 'title' => 'Documentation Quality', 'points' => 10, 'maxScore' => 10, 'description' => 'Well-written guide with URLs, provider details, and server requirements.'],
                ],
            ],

            // =========================================================================
            // WEEK 8 — Final Delivery and Professional Handover
            // =========================================================================
            [
                'id' => 'task_wd_22',
                'internship_id' => $internshipId,
                'task_number' => 22,
                'title' => 'WD-22: Conduct a Basic Security and Performance Review',
                'short_description' => 'Audit the deployed website for OWASP Top 10 web vulnerabilities, Google Lighthouse performance metrics, image compression, and credential safety.',
                'background_context' => "Before final client handover, GreenLeaf requires an engineering security and performance review. We must ensure our application protects customer privacy, prevents common web attacks (XSS, SQLi, CSRF), and achieves fast load times on mobile networks.",
                'instructions' => "### Objective\nExecute a comprehensive security assessment and Google Lighthouse performance audit on the GreenLeaf web application.\n\n### Step-by-Step Instructions\n1. **OWASP Web Security Checklist**:\n   - SQL Injection: Verify 100% of queries use PDO prepared statements.\n   - Cross-Site Scripting (XSS): Verify all echoed user inputs pass through `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.\n   - Broken Access Control: Verify admin routes reject unauthenticated sessions with HTTP 403.\n   - Sensitive Data Exposure: Verify database passwords are never exposed in client HTML or public Git history.\n2. **Google Lighthouse Audit**:\n   - Run Chrome DevTools Lighthouse audit on Homepage and Contact page (Mobile and Desktop).\n   - Record scores for: Performance, Accessibility, Best Practices, SEO.\n3. **Apply Optimizations**:\n   - Compress image assets and convert to modern WebP format.\n   - Implement resource hints and verify browser caching headers.\n4. **Compile Audit Memo**: Format findings, before/after Lighthouse scores, and security checklist into a formal review report.\n\n### Deliverables\n- Security & Performance Audit Report (PDF/DOCX)\n- OWASP Security Checklist Verification Table\n- Google Lighthouse Audit Scorecard Screenshots (Mobile and Desktop)\n\n### Acceptance Criteria\n- Documented verification of SQL injection and XSS defenses\n- Lighthouse Accessibility score of 90+ on core pages\n- Clear before-and-after optimization evidence",
                'estimated_hours' => '5-6 hours',
                'submission_type' => 'file_upload',
                'deliverables' => [
                    'Security & Performance Audit Report (PDF/DOCX) with Lighthouse scores',
                    'OWASP Security Checklist showing verification of core defenses',
                    'Optimization Evidence demonstrating before-and-after improvements',
                ],
                'rubric' => [
                    ['criterion' => 'Security Vulnerability Analysis', 'title' => 'Security Vulnerability Analysis', 'points' => 30, 'maxScore' => 30, 'description' => 'Rigorous inspection of SQL injection, XSS escaping, and credential handling.'],
                    ['criterion' => 'Lighthouse Performance Evaluation', 'title' => 'Lighthouse Performance Evaluation', 'points' => 25, 'maxScore' => 25, 'description' => 'Comprehensive audit scores with actionable optimization analysis.'],
                    ['criterion' => 'Practical Optimizations', 'title' => 'Practical Optimizations', 'points' => 20, 'maxScore' => 20, 'description' => 'Real evidence of asset compression, image optimization, or script efficiency gains.'],
                    ['criterion' => 'Remediation Plan', 'title' => 'Remediation Plan', 'points' => 15, 'maxScore' => 15, 'description' => 'Clear technical recommendations for ongoing maintenance and security hardening.'],
                    ['criterion' => 'Report Structure', 'title' => 'Report Structure', 'points' => 10, 'maxScore' => 10, 'description' => 'Professional engineering audit format with executive summary and metric charts.'],
                ],
            ],
            [
                'id' => 'task_wd_23',
                'internship_id' => $internshipId,
                'task_number' => 23,
                'title' => 'WD-23: Prepare Technical Documentation and Project Handover',
                'short_description' => 'Author comprehensive technical documentation, an enterprise-grade README.md, database schema documentation, and a developer onboarding handover guide.',
                'background_context' => "Code without documentation is a liability. For GreenLeaf's internal engineering team to maintain, extend, and deploy this application in the future, your supervisor requires a complete project handover package including an exemplary README.",
                'instructions' => "### Objective\nAuthor comprehensive technical documentation and project handover materials enabling any software engineer to configure, run, and maintain the GreenLeaf application.\n\n### Step-by-Step Instructions\n1. **Author Enterprise-Grade `README.md`**:\n   - Project Banner, Title, and Description\n   - Technology Stack badges (HTML5, CSS3, JavaScript, PHP, MySQL, Apache)\n   - System Architecture Diagram & Directory Structure breakdown\n   - Prerequisites and Step-by-Step Local Setup instructions (XAMPP configuration)\n   - Database Setup Guide (importing `schema.sql`)\n   - Environment Configuration (database variables without secrets)\n   - Testing and Deployment Guide\n   - Author information and acknowledgments\n2. **Database Data Dictionary**: Include a markdown table documenting each table, column name, data type, and business description.\n3. **Developer Handover Memo**: Write a brief (1-2 page) handover memo detailing architectural choices, known technical debt, and recommended next steps.\n4. **Commit & Format**: Commit all documentation to GitHub using professional markdown formatting.\n\n### Deliverables\n- GitHub Repository Link featuring comprehensive, polished `README.md`\n- Complete Database Data Dictionary and Schema Guide\n- Developer Handover & Architecture Memo\n\n### Acceptance Criteria\n- Another developer can clone, configure, and run the project using only the README\n- Complete documentation of all database tables, columns, and relationships\n- Professional GitHub Flavored Markdown with tables, code blocks, and badges",
                'estimated_hours' => '5-7 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'GitHub Repository Link featuring comprehensive README.md',
                    'Complete Database Setup Script and Table Reference documentation',
                    'Developer Handover Memo explaining design patterns and recommendations',
                ],
                'rubric' => [
                    ['criterion' => 'README Completeness & Utility', 'title' => 'README Completeness & Utility', 'points' => 30, 'maxScore' => 30, 'description' => 'Another developer can clone, configure, and run the project using only the README.'],
                    ['criterion' => 'Architecture & Directory Documentation', 'title' => 'Architecture & Directory Documentation', 'points' => 25, 'maxScore' => 25, 'description' => 'Clear structural mapping of frontend, backend, assets, and database files.'],
                    ['criterion' => 'Setup & Configuration Instructions', 'title' => 'Setup & Configuration Instructions', 'points' => 20, 'maxScore' => 20, 'description' => 'Explicit, foolproof local environment setup and database import guide.'],
                    ['criterion' => 'Codebase Internal Documentation', 'title' => 'Codebase Internal Documentation', 'points' => 15, 'maxScore' => 15, 'description' => 'Meaningful docstrings, function comments, and parameter explanations.'],
                    ['criterion' => 'Presentation & Markdown Formatting', 'title' => 'Presentation & Markdown Formatting', 'points' => 10, 'maxScore' => 10, 'description' => 'Impeccable GitHub Flavored Markdown with badges, tables, and code blocks.'],
                ],
            ],
            [
                'id' => 'task_wd_24',
                'internship_id' => $internshipId,
                'task_number' => 24,
                'title' => 'WD-24: Final Project Demonstration and Internship Review',
                'short_description' => 'Present the completed full-stack GreenLeaf website, submit the final internship report with live URLs, and provide a reflective engineering self-evaluation.',
                'background_context' => "Congratulations on reaching the final milestone of your 8-week internship! Today you present the completed GreenLeaf Business Solutions web platform to the technical directors. This capstone evaluation synthesizes everything you have designed, coded, tested, and deployed throughout the program.",
                'instructions' => "### Objective\nDeliver the final GreenLeaf Business Solutions web application, submit the comprehensive final internship report, and complete your professional self-reflection.\n\n### Step-by-Step Instructions\n1. **Final System Verification**:\n   - Confirm the live website is accessible over HTTPS with working database persistence.\n   - Confirm the GitHub repository is complete with full commit history from Week 1 to Week 8.\n2. **Compile Final Internship Project Report (PDF/DOCX)**:\n   - **Executive Summary**: Project overview, client goals achieved, and business value delivered.\n   - **Technical Architecture**: Frontend styling, JavaScript DOM architecture, PHP backend, and MySQL schema.\n   - **Feature Showcase**: Detailed walkthrough with screenshots of Homepage, Services Catalog with live search/filters, Contact Form with validation, User Authentication, and Admin Content Dashboard.\n   - **Quality Assurance & Security**: Testing matrix summary, resolved bugs log, and Lighthouse audit results.\n   - **Deployment Overview**: Live staging environment setup and server configuration.\n3. **Engineering Reflection**:\n   - What were the most challenging technical hurdles encountered, and how did you overcome them?\n   - How did your understanding of full-stack web engineering evolve over the 8 weeks?\n   - What engineering skills will you carry forward into your next professional role?\n4. **Final Submission**: Submit your live website URL, GitHub repository link, final project report, and reflective self-evaluation.\n\n### Deliverables\n- Live Public Website URL & Public GitHub Repository URL\n- Final Comprehensive Internship Project Report (PDF or DOCX)\n- Engineering Reflection & Skills Self-Evaluation\n\n### Acceptance Criteria\n- Complete, polished full-stack application meeting all GreenLeaf business specifications\n- Verified live deployment and accessible GitHub repository\n- Thorough final report detailing architecture, testing, and engineering reflection",
                'estimated_hours' => '6-8 hours',
                'submission_type' => 'github_url',
                'deliverables' => [
                    'Live Deployed Website URL and Public GitHub Repository URL',
                    'Final Comprehensive Project Report (PDF or DOCX)',
                    'Engineering Reflection & Skills Summary articulating technical growth',
                ],
                'rubric' => [
                    ['criterion' => 'Project Completeness & Quality', 'title' => 'Project Completeness & Quality', 'points' => 30, 'maxScore' => 30, 'description' => 'Fully realized full-stack application meeting all GreenLeaf business specifications.'],
                    ['criterion' => 'Technical Architecture & Execution', 'title' => 'Technical Architecture & Execution', 'points' => 25, 'maxScore' => 25, 'description' => 'Robust integration of HTML5, CSS3, JavaScript, PHP, and MySQL.'],
                    ['criterion' => 'Report Depth & Professionalism', 'title' => 'Report Depth & Professionalism', 'points' => 20, 'maxScore' => 20, 'description' => 'Thorough documentation of features, testing, deployment, and architecture.'],
                    ['criterion' => 'Reflective Evaluation & Growth', 'title' => 'Reflective Evaluation & Growth', 'points' => 15, 'maxScore' => 15, 'description' => 'Insightful reflection on engineering challenges, debugging victories, and lessons learned.'],
                    ['criterion' => 'Final Presentation Polish', 'title' => 'Final Presentation Polish', 'points' => 10, 'maxScore' => 10, 'description' => 'Flawless presentation, working URLs, and exemplary repository organization.'],
                ],
            ],
        ];
    }
}
