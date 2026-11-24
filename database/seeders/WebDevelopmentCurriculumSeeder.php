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
     * Run the database seeds to install the complete 10-assignment Web Development Internship Curriculum.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Update or locate the Web Development Internship
            $internship = Internship::where('id', 'int_fe_01')
                ->orWhere('slug', 'frontend-development-internship')
                ->orWhere('slug', 'web-development-internship')
                ->firstOrFail();

            $internship->update([
                'title' => 'Web Development Internship',
                'slug' => 'web-development-internship',
                'discipline' => 'Technology & Software Development',
                'level' => 'Intermediate',
                'estimated_duration' => '8 weeks',
                'weekly_effort' => '8–10 hours per week',
                'total_tasks' => 10,
                'description' => 'An intensive 8-week virtual company simulation where you join the engineering team of Himalayan Organic Teas (a premier Nepali sustainable tea producer) as a Junior Web Developer. Under technical mentorship, you will plan, design, build, test, and deliver a complete, responsive modern website from initial client brief to final production handover.',
                'learning_outcomes' => [
                    'Understand business briefs, user requirements, and functional specifications',
                    'Plan website structure and create hierarchical navigation sitemaps',
                    'Design wireframes considering desktop and mobile user journeys',
                    'Build responsive, semantic web pages with HTML5, CSS3, and JavaScript',
                    'Implement client-side form validation and accessible feedback states',
                    'Execute systematic cross-device and functional testing with detailed bug reporting',
                    'Troubleshoot, debug, and document technical solutions with comprehensive READMEs',
                    'Deliver a professional handover package suitable for an engineering supervisor',
                ],
                'prerequisites' => [
                    'Basic computer literacy and a text editor such as VS Code',
                    'Fundamental familiarity with HTML, CSS, and basic JavaScript concepts',
                    'Curiosity and motivation to experience a realistic software engineering workflow',
                ],
                'instructor_name' => 'Bikram Shah',
                'instructor_title' => 'Lead Software Architect',
                'instructor_organization' => 'InternProven & Himalayan Organic Teas',
            ]);

            // 2. Define the exact 10 curriculum assignments
            $curriculum = $this->getCurriculumData($internship->id);
            $newCurriculumIds = array_column($curriculum, 'id');

            foreach ($curriculum as $taskData) {
                Task::updateOrCreate(
                    ['id' => $taskData['id']],
                    $taskData
                );
            }

            // Remove obsolete tasks that were in old seeders and have no submissions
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
     * Complete curriculum data for all 10 assignments across 8 weeks.
     */
    private function getCurriculumData(string $internshipId): array
    {
        return [
            // =========================================================================
            // ASSIGNMENT 01 — Understand the Client Requirements
            // =========================================================================
            [
                'id' => 'task_fe_01',
                'internship_id' => $internshipId,
                'task_number' => 1,
                'title' => 'Understand the Client Requirements',
                'short_description' => 'Review the client brief for Himalayan Organic Teas, identify target audience and website goals, and prepare a structured project requirement document.',
                'background_context' => "Welcome to the Software Engineering team at InternProven! We have been engaged by Himalayan Organic Teas, a leading specialty tea producer based in Ilam and Kathmandu, Nepal. They need a modern, trustworthy web presence to tell their story, showcase their tea varieties, and enable customer and wholesale inquiries. Before writing a single line of code, our engineering standard requires a thorough requirements analysis. Read the client brief carefully, extract key user and business requirements, and draft a clear project requirement specification.",
                'instructions' => "### Objective
Analyze the client brief for Himalayan Organic Teas and produce a comprehensive requirement specification document detailing business goals, target personas, required pages, and key website features.

### Supervisor Message
\"Welcome to the team! Our agency has been engaged by Himalayan Organic Teas, a leading specialty tea producer based in Ilam, Nepal. They need a modern, trustworthy web presence to tell their story, showcase their tea varieties, and enable customer inquiries. Before writing a single line of code, our engineering standard requires a thorough requirements analysis. Read the client brief carefully, extract key user and business requirements, and draft a clear project requirement specification.\"

### Why the Team Needs This Work
Clear requirements prevent costly rework. In professional software engineering, starting without agreed functional specifications leads to missed deadlines and unsatisfied clients. This document guides our entire development sprint.

### Step-by-Step Instructions
1. **Review the Client Brief**: Download and carefully read `Himalayan_Organic_Teas_Client_Brief.pdf` from the downloadable templates below.
2. **Identify Target Audiences**: Differentiate between domestic tea enthusiasts, international wholesale buyers, and gift shoppers.
3. **Determine Required Pages**: Define the functional requirements for Homepage, About Us / Heritage, Products / Tea Collections, and Contact / Wholesale Inquiry.
4. **Identify Key Features**: Detail required components such as hero banners, tea tasting highlights, sustainability story, and an inquiry contact form.
5. **Establish Non-Functional Requirements**: Note responsiveness, browser compatibility, and accessibility standards.
6. **Compile Specification**: Use the provided `Project_Requirements_Specification_Template.docx` or export to a clean PDF document.

### Learning Outcomes
- Translate client briefs into actionable technical requirements
- Differentiate between functional and non-functional website specifications
- Formulate structured software project requirement documents

### Learning Resources
- [InternProven Guide: How to Analyze a Website Client Brief](https://developer.mozilla.org/en-US/docs/Learn/Getting_started_with_the_web/Planning_a_web_site)
- [W3C Introduction to Web Accessibility Standards](https://www.w3.org/WAI/fundamentals/accessibility-intro/)

### Downloadable Reference Templates
- `Himalayan_Organic_Teas_Client_Brief.pdf` (Client Brief & Brand Overview)
- `Project_Requirements_Specification_Template.docx` (Structured Requirements Template)

### Required Deliverables
- Completed Project Requirements Document in PDF or DOCX format
- Short explanation summary in the notes field
- Declaration of originality and independent completion",
                'estimated_hours' => '4–6 hours',
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'stage' => 'Week 1 — Discovery & Planning',
                    'team' => 'Software Engineering',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.doc'],
                    'accepted_link_types' => ['drive', 'docs'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'learning_resources' => [
                        ['title' => 'MDN: Planning a Web Site', 'url' => 'https://developer.mozilla.org/en-US/docs/Learn/Getting_started_with_the_web/Planning_a_web_site', 'type' => 'guide'],
                        ['title' => 'W3C Web Accessibility Overview', 'url' => 'https://www.w3.org/WAI/fundamentals/accessibility-intro/', 'type' => 'reference'],
                    ],
                    'downloadable_templates' => [
                        ['filename' => 'Himalayan_Organic_Teas_Client_Brief.pdf', 'title' => 'Client Brief: Himalayan Organic Teas (PDF)', 'size' => '128 KB'],
                        ['filename' => 'Project_Requirements_Specification_Template.docx', 'title' => 'Requirements Specification Template (DOCX)', 'size' => '45 KB'],
                    ],
                ],
                'deliverables' => [
                    'Completed Project Requirements Document (PDF or DOCX)',
                    'Short explanation summary of key requirements identified',
                    'Signed declaration of originality',
                ],
                'rubric' => [
                    ['criterion' => 'Understanding of Business Requirements', 'points' => 30, 'description' => 'Accurately captures Himalayan Organic Teas business background, brand values, and target user personas.'],
                    ['criterion' => 'Correct Identification of Pages & Features', 'points' => 30, 'description' => 'Correctly specifies all required pages (Home, About, Products, Contact) and key functional components.'],
                    ['criterion' => 'Clarity and Completeness of Specification', 'points' => 25, 'description' => 'Requirements are unambiguous, logically categorized into functional and non-functional, and thorough.'],
                    ['criterion' => 'Professional Presentation and Structure', 'points' => 15, 'description' => 'Formatted cleanly according to professional agency standards with consistent typography and layout.'],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 02 — Create a Website Sitemap
            // =========================================================================
            [
                'id' => 'task_fe_02',
                'internship_id' => $internshipId,
                'task_number' => 2,
                'title' => 'Create a Website Sitemap',
                'short_description' => 'Organize the information architecture and navigation hierarchy for the Himalayan Organic Teas website into a clear visual sitemap.',
                'background_context' => "Now that our team has approved the requirements, we must map out the website's information architecture. A sitemap serves as the structural blueprint for navigation menus, internal links, and content hierarchy. It guarantees that customers and wholesale buyers can access any page or tea variety in 3 clicks or less.",
                'instructions' => "### Objective
Create a visual sitemap showing all primary pages, child sections, and navigation relationships for the Himalayan Organic Teas website, accompanied by a brief rationale for your structural choices.

### Supervisor Message
\"Now that we have agreed on the requirements, we need to map out the website's information architecture. A sitemap serves as the blueprint for our navigation menus, internal linking, and content hierarchy. Make sure the structure feels intuitive for both retail customers and wholesale buyers.\"

### Why the Team Needs This Work
Information architecture ensures users can find products and contact details in 3 clicks or less. It also establishes the routing and file structure our frontend developers will follow.

### Step-by-Step Instructions
1. **Review Approved Requirements**: Check the approved pages and features from Assignment 01.
2. **Define Top-Level Navigation**: Establish primary parent pages (Home, About Us, Tea Collections, Contact Us).
3. **Map Sub-Sections**: Organize secondary nodes (e.g., Orthodox Black, Green Tea, Herbal Wellness under Collections; Wholesale Inquiries and Store Locations under Contact).
4. **Draft Visual Hierarchy**: Use a free diagramming tool such as Draw.io (diagrams.net), Whimsical, Figma, or a neat hand-drawn diagram scanned cleanly.
5. **Write Architecture Rationale**: Include a short 100–150 word note explaining why this hierarchy serves both domestic shoppers and international buyers.
6. **Export Deliverable**: Save your sitemap as a PNG, JPG, or PDF file.

### Learning Outcomes
- Master website information architecture and visual hierarchy
- Organize content for optimal user flow and search discoverability
- Prepare structural blueprints for engineering implementation

### Learning Resources
- [Draw.io / Diagrams.net Free Diagramming Tool](https://app.diagrams.net/)
- [MDN: Structuring the Web with HTML](https://developer.mozilla.org/en-US/docs/Learn/HTML/Introduction_to_HTML)

### Downloadable Reference Templates
- `Website_Sitemap_Reference_Example.pdf` (Visual Sitemap Reference Sample)

### Required Deliverables
- Visual sitemap diagram (PNG, JPG, or PDF)
- Short structural rationale note explaining hierarchy decisions
- Signed declaration of originality",
                'estimated_hours' => '4–5 hours',
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'stage' => 'Week 2 — Information Architecture',
                    'team' => 'Software Engineering',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.png', '.jpg', '.jpeg', '.pdf'],
                    'accepted_link_types' => ['figma', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'learning_resources' => [
                        ['title' => 'Draw.io Free Diagramming Tool', 'url' => 'https://app.diagrams.net/', 'type' => 'tool'],
                        ['title' => 'MDN: Structuring Content', 'url' => 'https://developer.mozilla.org/en-US/docs/Learn/HTML/Introduction_to_HTML', 'type' => 'guide'],
                    ],
                    'downloadable_templates' => [
                        ['filename' => 'Website_Sitemap_Reference_Example.pdf', 'title' => 'Sitemap Reference Sample (PDF)', 'size' => '86 KB'],
                    ],
                ],
                'deliverables' => [
                    'Visual Sitemap Diagram (PNG, JPG, or PDF)',
                    'Short explanation of navigation logic and information architecture',
                    'Signed declaration of originality',
                ],
                'rubric' => [
                    ['criterion' => 'Logical Navigation Structure', 'points' => 35, 'description' => 'Navigation flow is intuitive, coherent, and adheres to 3-click user access standards.'],
                    ['criterion' => 'Requirements & Content Coverage', 'points' => 35, 'description' => 'Includes all mandatory sections: Home, About Us, Tea Collections, Contact, and wholesale paths.'],
                    ['criterion' => 'Diagram Clarity and Legibility', 'points' => 20, 'description' => 'Sitemap is cleanly drawn with unambiguous parent-child connectors and distinct labels.'],
                    ['criterion' => 'Professional Presentation', 'points' => 10, 'description' => 'Includes title block, clear legend, and concise architectural rationale.'],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 03 — Prepare the Homepage Wireframe
            // =========================================================================
            [
                'id' => 'task_fe_03',
                'internship_id' => $internshipId,
                'task_number' => 3,
                'title' => 'Prepare the Homepage Wireframe',
                'short_description' => 'Design a low-to-mid-fidelity wireframe of the homepage, structuring key sections from header and hero to product highlights and footer.',
                'background_context' => "The homepage is the primary digital storefront for Himalayan Organic Teas. Before writing code, our UI/UX and engineering team creates wireframes to validate layout balance, content spacing, visual weight, and call-to-action prominence. A solid wireframe prevents design debates during coding and accelerates frontend delivery.",
                'instructions' => "### Objective
Design a clear homepage wireframe (desktop layout with mobile considerations) displaying header navigation, hero section, brand story highlight, featured tea collections, customer trust signals, and footer.

### Supervisor Message
\"The homepage is the digital storefront for Himalayan Organic Teas. Before writing CSS and markup, our UI/UX team creates wireframes to establish layout, content spacing, visual hierarchy, and call-to-action placement. Keep the layout clean, spacious, and focused on showcasing premium organic tea.\"

### Why the Team Needs This Work
Wireframing allows us to test page flow and section placement before investing hours in coding. It ensures our development phase proceeds smoothly with zero layout ambiguity.

### Step-by-Step Instructions
1. **Analyze Sitemaps & Goals**: Review the key sections agreed in Assignments 01 and 02.
2. **Design Header & Navigation**: Place logo, primary navigation links (Home, About, Collections, Contact), and an 'Inquire Now' CTA button.
3. **Design Hero Section**: Position headline ('Pure Organic Himalayan Tea from Ilam'), sub-headline, and 'Explore Teas' button.
4. **Design Featured Collections**: Create a 3–4 card grid showcasing Orthodox Black Tea, Organic Green Tea, and Herbal Infusions.
5. **Design Brand Story Teaser**: Position image container and excerpt highlighting Ilam organic tea farming.
6. **Design Footer**: Include quick links, contact info, social icons, and copyright.
7. **Write Design Rationale**: Add a short 100–150 word note explaining your layout decisions.
8. **Export / Share**: Provide a public Figma link OR export as PNG/PDF.

### Learning Outcomes
- Understand low-to-mid-fidelity wireframing and user experience layout principles
- Plan visual hierarchy and call-to-action prominence
- Prepare implementation-ready layout guides for frontend development

### Learning Resources
- [Figma: Getting Started with Wireframing](https://www.figma.com/resource-library/what-is-wireframing/)
- [MDN: Responsive Web Design Basics](https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout/Responsive_Design)

### Downloadable Reference Templates
- `Homepage_Wireframe_Grid_Template.pdf` (Printable & Digital Wireframe Grid Template)

### Required Deliverables
- Wireframe file (PNG, JPG, or PDF) OR shared Figma link
- Short design rationale explaining layout decisions
- Signed declaration of originality",
                'estimated_hours' => '5–7 hours',
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'stage' => 'Week 3 — Wireframing & UX Design',
                    'team' => 'Software Engineering',
                    'requires_file' => false,
                    'requires_link' => false,
                    'optional_file' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.png', '.jpg', '.jpeg', '.pdf'],
                    'accepted_link_types' => ['figma', 'drive'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'learning_resources' => [
                        ['title' => 'Figma Wireframing Guide', 'url' => 'https://www.figma.com/resource-library/what-is-wireframing/', 'type' => 'guide'],
                        ['title' => 'MDN: Layout Principles', 'url' => 'https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout/Responsive_Design', 'type' => 'reference'],
                    ],
                    'downloadable_templates' => [
                        ['filename' => 'Homepage_Wireframe_Grid_Template.pdf', 'title' => 'Homepage Wireframe Grid (PDF)', 'size' => '94 KB'],
                    ],
                ],
                'deliverables' => [
                    'Homepage Wireframe (PNG/PDF or Figma URL)',
                    'Short design explanation note',
                    'Signed declaration of originality',
                ],
                'rubric' => [
                    ['criterion' => 'Layout Structure and Section Hierarchy', 'points' => 30, 'description' => 'Header, Hero, Product Grid, Story Teaser, and Footer are well balanced and structured.'],
                    ['criterion' => 'User Experience & Call-to-Action Placement', 'points' => 25, 'description' => 'Navigation links and primary CTA buttons are prominent, accessible, and intuitive.'],
                    ['criterion' => 'Requirements Coverage (Brand & Products)', 'points' => 25, 'description' => 'Faithfully translates Himalayan Organic Teas brand identity and product showcase goals.'],
                    ['criterion' => 'Design Explanation and Presentation', 'points' => 20, 'description' => 'Clear annotations or design note explaining UX rationale and layout spacing choices.'],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 04 — Develop the Homepage
            // =========================================================================
            [
                'id' => 'task_fe_04',
                'internship_id' => $internshipId,
                'task_number' => 4,
                'title' => 'Develop the Homepage',
                'short_description' => 'Build the working HTML, CSS, and JavaScript homepage based on your wireframe, implementing semantic structure and clean styling.',
                'background_context' => "With the wireframe approved, you are ready to begin frontend implementation. The homepage forms the design anchor and technical foundation for all other pages. You will establish the project directory structure, write semantic HTML5 markup, style with modern CSS, and verify cross-browser rendering.",
                'instructions' => "### Objective
Develop a working, accessible homepage using HTML5, CSS3, and JavaScript, strictly adhering to the approved wireframe and project asset structure.

### Supervisor Message
\"Time to write code! Using your approved wireframe, build the functional homepage for Himalayan Organic Teas. Use semantic HTML5 elements (`<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`), modular CSS, and clean JavaScript where needed. Focus on clean code structure, consistent indentation, and proper asset management.\"

### Why the Team Needs This Work
The homepage forms the architectural and styling foundation for all subsequent pages. Establishing clean CSS classes and consistent layout tokens here ensures the rest of the build proceeds efficiently.

### Step-by-Step Instructions
1. **Setup Directory Structure**: Create `index.html`, `css/styles.css`, `js/main.js`, and `assets/images/`.
2. **Implement Semantic HTML5**: Build header, navigation bar, hero banner, featured tea cards, brand story section, and footer using semantic tags.
3. **Style with CSS**: Apply the brand color palette (warm forest greens, natural creams, deep tea amber) with CSS variables.
4. **Incorporate Assets**: Use sample tea images from `Himalayan_Teas_Starter_Boilerplate.zip` or royalty-free images.
5. **Add Interactive Hovers**: Style link hovers, button active states, and card elevations.
6. **Verify in Browser**: Test in Chrome/Firefox to ensure zero console errors.
7. **Package & Submit**: Push your code to a public GitHub repository or package into a source ZIP archive. Include screenshots of the rendered page.

### Learning Outcomes
- Implement semantic HTML5 markup and modern CSS layouts (Flexbox & CSS Grid)
- Manage project assets and establish consistent CSS variables and typography
- Use Git/GitHub for version-controlled code submissions

### Learning Resources
- [MDN: HTML Semantic Elements Reference](https://developer.mozilla.org/en-US/docs/Glossary/Semantics#semantics_in_html)
- [MDN: Basic Concepts of Flexbox](https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_flexible_box_layout/Basic_concepts_of_flexbox)

### Downloadable Reference Templates
- `Himalayan_Teas_Starter_Boilerplate.zip` (Starter HTML/CSS boilerplate and sample tea assets)

### Required Deliverables
- GitHub repository URL OR source code ZIP archive
- Screenshots of the rendered homepage in a browser
- Implementation note describing technical choices
- Signed declaration of originality",
                'estimated_hours' => '8–10 hours',
                'submission_type' => 'github_url',
                'submission_config' => [
                    'stage' => 'Week 4 — Frontend Core Development',
                    'team' => 'Software Engineering',
                    'requires_file' => false,
                    'requires_link' => false,
                    'optional_file' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.zip', '.png', '.jpg'],
                    'accepted_link_types' => ['github'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'learning_resources' => [
                        ['title' => 'MDN: HTML Semantics', 'url' => 'https://developer.mozilla.org/en-US/docs/Glossary/Semantics#semantics_in_html', 'type' => 'reference'],
                        ['title' => 'MDN: CSS Flexbox Guide', 'url' => 'https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_flexible_box_layout/Basic_concepts_of_flexbox', 'type' => 'guide'],
                    ],
                    'downloadable_templates' => [
                        ['filename' => 'Himalayan_Teas_Starter_Boilerplate.zip', 'title' => 'Starter Boilerplate & Assets (ZIP)', 'size' => '210 KB'],
                    ],
                ],
                'deliverables' => [
                    'GitHub repository URL OR source code ZIP',
                    'Rendered homepage screenshots (PNG/JPG)',
                    'Short implementation summary note',
                    'Signed declaration of originality',
                ],
                'rubric' => [
                    ['criterion' => 'Functional Implementation & Completeness', 'points' => 35, 'description' => 'All wireframed homepage sections (Header, Hero, Teas, Story, Footer) render completely.'],
                    ['criterion' => 'HTML Semantic Structure & Code Organization', 'points' => 25, 'description' => 'Semantic tags used correctly, proper nesting, consistent indentation, and clean file hierarchy.'],
                    ['criterion' => 'Visual Design Accuracy & Styling', 'points' => 20, 'description' => 'Applies brand color palette, legible typography, proper spacing, and elegant button hovers.'],
                    ['criterion' => 'Documentation & Commit Notes', 'points' => 10, 'description' => 'Implementation note explains architecture; Git commit history reflects incremental progress.'],
                    ['criterion' => 'Deliverable Evidence & Screenshots', 'points' => 10, 'description' => 'Provides clear full-page browser screenshots verifying the completed homepage.'],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 05 — Develop Additional Website Pages
            // =========================================================================
            [
                'id' => 'task_fe_05',
                'internship_id' => $internshipId,
                'task_number' => 5,
                'title' => 'Develop Additional Website Pages',
                'short_description' => 'Build the About Us, Tea Collections (Products), and Contact pages, connecting navigation and maintaining cohesive design.',
                'background_context' => "A single homepage is never enough for an authentic business. In this milestone, you will expand the site into a cohesive multi-page web application. You will build the 'About Us' page (Ilam tea heritage), the 'Tea Collections' catalog page (Orthodox, Green, White, and Herbal teas), and the 'Contact' page shell.",
                'instructions' => "### Objective
Build three additional HTML pages (`about.html`, `products.html`, `contact.html`) linked seamlessly to the homepage, with consistent typography, header, and footer.

### Supervisor Message
\"Great job on the homepage! Now we need to expand the website into a multi-page site. Develop the 'About Us' page (celebrating Ilam's high-altitude tea gardens), the 'Tea Collections' page (cataloging Orthodox Black, Green, White, and Herbal teas), and the 'Contact' page shell. Maintain identical header navigation and footer across all pages.\"

### Why the Team Needs This Work
A multi-page website requires consistent styling, shared navigation components, and robust relative linking. Demonstrating design continuity across pages is a key milestone for junior developers.

### Step-by-Step Instructions
1. **Create `about.html`**: Detail company history, organic certifications, and sustainable farming practices in Ilam.
2. **Create `products.html`**: Build a product catalog grid with at least 6 distinct tea items (photo, title, tasting notes, price indicator).
3. **Create `contact.html`**: Establish company contact information (Kathmandu HQ, Ilam Gardens, phone, email, working hours).
4. **Unify Navigation**: Link all header and footer menus across all four pages (`index.html`, `about.html`, `products.html`, `contact.html`).
5. **Indicate Active Page**: Apply an active class to highlight the current page in the navigation bar.
6. **Extract Reusable CSS**: Ensure all styles are organized within `css/styles.css` without duplicated inline rules.
7. **Capture Screenshots**: Take full-page screenshots of all 3 newly created pages.

### Learning Outcomes
- Architect multi-page website navigation and pathing
- Maintain brand consistency and CSS component reusability across multiple templates
- Structure modular, scalable frontend codebases

### Learning Resources
- [MDN: Creating Hyperlinks](https://developer.mozilla.org/en-US/docs/Learn/HTML/Introduction_to_HTML/Creating_hyperlinks)
- [MDN: CSS Grid Layout](https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_grid_layout)

### Downloadable Reference Templates
- Refer to `Himalayan_Teas_Starter_Boilerplate.zip` from Assignment 04 for asset assets.

### Required Deliverables
- Updated GitHub repository URL OR source code ZIP
- Screenshots of all 3 new pages (About, Products, Contact)
- Short note explaining navigation integration and component consistency
- Signed declaration of originality",
                'estimated_hours' => '8–10 hours',
                'submission_type' => 'github_url',
                'submission_config' => [
                    'stage' => 'Week 5 — Multi-Page Architecture',
                    'team' => 'Software Engineering',
                    'requires_file' => false,
                    'requires_link' => false,
                    'optional_file' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.zip', '.png', '.jpg'],
                    'accepted_link_types' => ['github'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'learning_resources' => [
                        ['title' => 'MDN: Hyperlinks and Paths', 'url' => 'https://developer.mozilla.org/en-US/docs/Learn/HTML/Introduction_to_HTML/Creating_hyperlinks', 'type' => 'guide'],
                        ['title' => 'MDN: CSS Grid Layout', 'url' => 'https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_grid_layout', 'type' => 'guide'],
                    ],
                    'downloadable_templates' => [],
                ],
                'deliverables' => [
                    'Updated GitHub repository URL OR source code ZIP',
                    'Screenshots of all 3 completed pages (About, Products, Contact)',
                    'Short note summarizing multi-page navigation connectivity',
                    'Signed declaration of originality',
                ],
                'rubric' => [
                    ['criterion' => 'Page Completeness and Content Fidelity', 'points' => 30, 'description' => 'About, Products, and Contact pages have rich, realistic content and adhere to client brief.'],
                    ['criterion' => 'Navigation Integrity & Link Connectivity', 'points' => 25, 'description' => 'All internal links between pages work bidirectionally without broken relative paths.'],
                    ['criterion' => 'Design Consistency and Component Reuse', 'points' => 25, 'description' => 'Header, footer, fonts, color palettes, and button styles are cohesive across all pages.'],
                    ['criterion' => 'Code Cleanliness and File Organization', 'points' => 10, 'description' => 'CSS classes are modularized in external stylesheet; HTML markup is cleanly formatted.'],
                    ['criterion' => 'Supporting Evidence & Screenshots', 'points' => 10, 'description' => 'Includes screenshots clearly demonstrating all three finished pages.'],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 06 — Implement a Working Contact Form
            // =========================================================================
            [
                'id' => 'task_fe_06',
                'internship_id' => $internshipId,
                'task_number' => 6,
                'title' => 'Implement a Working Contact Form',
                'short_description' => 'Build an interactive contact and wholesale inquiry form with client-side validation, error messages, and success feedback.',
                'background_context' => "The Contact page needs an interactive inquiry form for retail inquiries and wholesale export orders. In this milestone, you will use JavaScript to validate user inputs, provide real-time accessible error feedback, and display a smooth confirmation state upon valid submission.",
                'instructions' => "### Objective
Create an accessible, validated contact form in `contact.html` with field validation (required checks, email format regex), real-time error messages, and a simulated success state.

### Supervisor Message
\"The Contact page needs an interactive inquiry form for retail inquiries and wholesale export orders. Implement client-side JavaScript validation to ensure required fields (Name, Email, Inquiry Type, Message) are valid before submission. Display clear, user-friendly error messages and a smooth success confirmation state.\"

### Why the Team Needs This Work
Contact forms are critical for business lead generation. Proper validation prevents spam and malformed inquiries while providing users immediate, friendly feedback.

### Step-by-Step Instructions
1. **Build Form Markup**: Add fields in `contact.html`: Full Name, Email Address, Phone (optional), Inquiry Type dropdown (Retail, Wholesale, General), and Message textarea.
2. **Attach Event Listener**: In `js/main.js` (or `js/contact.js`), listen to `submit` and intercept with `event.preventDefault()`.
3. **Validate Full Name**: Ensure name is not empty and contains at least 3 characters.
4. **Validate Email Format**: Test against standard email regex (`^\\S+@\\S+\\.\\S+$`).
5. **Validate Message Length**: Ensure message is at least 20 characters.
6. **Render Accessible Errors**: Display clear red error messages below invalid fields and highlight input borders.
7. **Simulate Submission Feedback**: When all inputs pass, display a green confirmation alert ('Thank you! Your inquiry has been sent to our sales team in Kathmandu.') and reset the form.
8. **Capture Evidence**: Take screenshots of (a) empty error state and (b) successful submission state.

### Learning Outcomes
- Master HTML5 form validation attributes and JavaScript DOM event handling
- Implement regex patterns for input verification
- Provide accessible visual feedback for error and success states

### Learning Resources
- [MDN: Client-Side Form Validation](https://developer.mozilla.org/en-US/docs/Learn/Forms/Form_validation)
- [MDN: Event.preventDefault()](https://developer.mozilla.org/en-US/docs/Web/API/Event/preventDefault)

### Required Deliverables
- Updated source code (GitHub repo link OR ZIP)
- Screenshots demonstrating validation error state AND success state
- Short explanation of validation logic
- Signed declaration of originality",
                'estimated_hours' => '6–8 hours',
                'submission_type' => 'github_url',
                'submission_config' => [
                    'stage' => 'Week 6 — Form Handling & Client Validation',
                    'team' => 'Software Engineering',
                    'requires_file' => false,
                    'requires_link' => false,
                    'optional_file' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.zip', '.png', '.jpg'],
                    'accepted_link_types' => ['github'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'learning_resources' => [
                        ['title' => 'MDN: Client-Side Form Validation', 'url' => 'https://developer.mozilla.org/en-US/docs/Learn/Forms/Form_validation', 'type' => 'guide'],
                        ['title' => 'MDN: Form Event Handling', 'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/Event/preventDefault', 'type' => 'reference'],
                    ],
                    'downloadable_templates' => [],
                ],
                'deliverables' => [
                    'Updated source code (GitHub URL OR ZIP)',
                    'Screenshots of form validation errors and success confirmation',
                    'Short explanation of validation implementation',
                    'Signed declaration of originality',
                ],
                'rubric' => [
                    ['criterion' => 'Correct Form Structure & Accessible Elements', 'points' => 25, 'description' => 'Semantic form tags, labels properly bound with "for" attributes, and accessible inputs.'],
                    ['criterion' => 'JavaScript Validation Logic & Input Checks', 'points' => 30, 'description' => 'Rigorous verification of required fields, character minimums, and valid email format.'],
                    ['criterion' => 'User Feedback States (Error & Success Handling)', 'points' => 25, 'description' => 'Clear visual error messages below inputs and a polite confirmation message upon success.'],
                    ['criterion' => 'Code Quality and Event Handling', 'points' => 10, 'description' => 'Event handling is cleanly separated into JavaScript file with preventive defaults.'],
                    ['criterion' => 'Evidence and Screenshot Demonstration', 'points' => 10, 'description' => 'Screenshots clearly verify both error feedback and success confirmation states.'],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 07 — Make the Website Responsive
            // =========================================================================
            [
                'id' => 'task_fe_07',
                'internship_id' => $internshipId,
                'task_number' => 7,
                'title' => 'Make the Website Responsive',
                'short_description' => 'Implement CSS media queries, fluid layouts, and a responsive mobile navigation drawer across mobile, tablet, and desktop viewports.',
                'background_context' => "Over 70% of website visits in Nepal originate on mobile devices. A modern website must deliver an exceptional experience whether viewed on an iPhone SE, an Android smartphone, an iPad, or a high-resolution laptop. In this milestone, you will make all four pages completely responsive.",
                'instructions' => "### Objective
Adapt all pages of the Himalayan Organic Teas website to be fully responsive using CSS media queries and flexible layouts, eliminating any horizontal scrolling or overlapping content.

### Supervisor Message
\"Over 70% of web traffic in Nepal comes from smartphones. Our website must provide an effortless user experience on mobile screens (375px–430px), tablets (768px), and desktop displays (1024px+). Add responsive CSS media queries, make product grids fluid, ensure images scale properly, and implement a mobile hamburger menu.\"

### Why the Team Needs This Work
A modern website must adapt seamlessly to any device. Unresponsive sites lose customers and rank poorly on search engines. Responsive design is a non-negotiable industry skill.

### Step-by-Step Instructions
1. **Ensure Viewport Meta**: Verify `<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">` is present in every `<head>`.
2. **Define Media Query Breakpoints**: Set standard responsive breakpoints at `768px` (mobile tablet) and `1024px` (desktop).
3. **Build Mobile Navigation**: Implement a JavaScript-powered hamburger menu toggle that opens a mobile slide-out drawer or stacked menu.
4. **Fluid Grid Layouts**: Refactor product cards and feature sections into single columns on mobile (< 768px), two columns on tablet (768px–1024px), and 3–4 columns on desktop.
5. **Scale Typography & Images**: Ensure images use `max-width: 100%; height: auto;` and typography scales comfortably without truncation.
6. **Eliminate Overflow**: Test to ensure zero horizontal scrollbars at 375px, 768px, and 1280px widths.
7. **Document & Submit**: Push code to GitHub / ZIP and capture screenshots at mobile (375px), tablet (768px), and desktop (1280px).

### Learning Outcomes
- Master CSS media queries, flexible grids, and viewport units
- Build interactive mobile navigation components with JavaScript
- Inspect and eliminate responsive overflow defects using browser developer tools

### Learning Resources
- [MDN: Responsive Design Guide](https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout/Responsive_Design)
- [Chrome DevTools: Device Mode Simulation](https://developer.chrome.com/docs/devtools/device-mode/)

### Required Deliverables
- Updated GitHub repository URL OR source code ZIP
- Screenshots across 3 viewports: mobile (375px), tablet (768px), and desktop (1280px)
- Brief testing note describing responsive adjustments made
- Signed declaration of originality",
                'estimated_hours' => '8–10 hours',
                'submission_type' => 'github_url',
                'submission_config' => [
                    'stage' => 'Week 7 — Responsive Design & Mobile Polish',
                    'team' => 'Software Engineering',
                    'requires_file' => false,
                    'requires_link' => false,
                    'optional_file' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.zip', '.png', '.jpg'],
                    'accepted_link_types' => ['github'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'learning_resources' => [
                        ['title' => 'MDN: Responsive Design', 'url' => 'https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout/Responsive_Design', 'type' => 'guide'],
                        ['title' => 'Chrome DevTools Device Mode', 'url' => 'https://developer.chrome.com/docs/devtools/device-mode/', 'type' => 'tool'],
                    ],
                    'downloadable_templates' => [],
                ],
                'deliverables' => [
                    'Updated GitHub repository URL OR source code ZIP',
                    'Multi-viewport screenshots (375px, 768px, 1280px)',
                    'Brief responsive testing summary note',
                    'Signed declaration of originality',
                ],
                'rubric' => [
                    ['criterion' => 'Mobile Layout Usability & Spacing (375px)', 'points' => 30, 'description' => 'Mobile layout is comfortable, touch targets are at least 44px, and content is legible.'],
                    ['criterion' => 'Tablet and Desktop Layout Adaptation', 'points' => 25, 'description' => 'Sections expand smoothly to multi-column arrangements on tablet and desktop screens.'],
                    ['criterion' => 'Responsive Navigation & Mobile Menu Behavior', 'points' => 20, 'description' => 'Mobile menu opens, closes cleanly, and provides seamless navigation between pages.'],
                    ['criterion' => 'Layout Consistency and Overflow Prevention', 'points' => 15, 'description' => 'Zero unintended horizontal page scrollbars and no clipped or overlapping text.'],
                    ['criterion' => 'Testing Evidence and Multi-Viewport Screenshots', 'points' => 10, 'description' => 'Clear screenshot evidence captured across mobile, tablet, and desktop viewport widths.'],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 08 — Perform Website Testing
            // =========================================================================
            [
                'id' => 'task_fe_08',
                'internship_id' => $internshipId,
                'task_number' => 8,
                'title' => 'Perform Website Testing',
                'short_description' => 'Execute structured manual functional and usability testing across all pages and record discovered defects in a formal bug report.',
                'background_context' => "Quality assurance (QA) is an indispensable discipline in professional software engineering. Before presenting deliverables to clients or pushing to production, engineers systematically verify that every link works, every form handles unexpected input gracefully, and all layouts render faithfully.",
                'instructions' => "### Objective
Complete a structured testing checklist and author a formal bug report documenting test cases, reproduction steps, expected vs. actual results, and severity ratings.

### Supervisor Message
\"Quality assurance is a core phase in our software development lifecycle. Before releasing to clients, developers must test their own work thoroughly. Execute our standard testing checklist covering navigation links, form submissions, image loading, and responsive layouts. Document at least five distinct test cases and report any discovered bugs.\"

### Why the Team Needs This Work
Catching defects before release protects the client's reputation and builds developer credibility. Systematic testing transforms amateur coding into professional engineering.

### Step-by-Step Instructions
1. **Download QA Template**: Download `Website_QA_Checklist_and_Bug_Report_Template.xlsx` or `.pdf` from the downloadable templates below.
2. **Execute Link Testing**: Check every internal link, menu link, footer link, and logo home redirect across all pages.
3. **Execute Form Testing**: Test empty submission, invalid email inputs, short messages, and successful submit triggers.
4. **Execute Responsive Checks**: Inspect pages at 375px, 768px, and 1280px widths for layout shifts or clipped content.
5. **Execute Cross-Browser Checks**: Verify appearance in Google Chrome and Mozilla Firefox or Microsoft Edge.
6. **Formulate Test Cases**: Record at least 5 structured test cases with specific steps, expected results, and actual outcomes.
7. **Document Bugs**: If any issues are found (or edge cases identified), document reproduction steps, expected behavior, and severity rating (High, Medium, Low).
8. **Save & Submit**: Export your completed checklist and bug report as a PDF, DOCX, or XLSX file.

### Learning Outcomes
- Understand Quality Assurance (QA) principles and manual test case design
- Write actionable bug reports with clear reproduction steps
- Assess defect severity and plan remediation steps

### Learning Resources
- [InternProven Guide: Manual Website Quality Assurance](https://developer.mozilla.org/en-US/docs/Learn/Cross_browser_testing)
- [Software Testing Fundamentals: Bug Report Writing](https://softwaretestingfundamentals.com/defect-report/)

### Downloadable Reference Templates
- `Website_QA_Checklist_and_Bug_Report_Template.xlsx` (Excel Spreadsheet QA Matrix)
- `Website_QA_Checklist_and_Bug_Report_Template.pdf` (Printable QA Checklist Document)

### Required Deliverables
- Completed testing checklist and bug report document (PDF, DOCX, or XLSX)
- Supporting screenshots of any identified defects
- Short testing summary note
- Signed declaration of originality",
                'estimated_hours' => '5–7 hours',
                'submission_type' => 'file_upload',
                'submission_config' => [
                    'stage' => 'Week 8 — Quality Assurance & Testing',
                    'team' => 'Software Engineering',
                    'requires_file' => true,
                    'requires_link' => false,
                    'optional_file' => false,
                    'optional_link' => true,
                    'accepted_file_types' => ['.pdf', '.docx', '.xlsx', '.csv'],
                    'accepted_link_types' => ['drive', 'docs'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'learning_resources' => [
                        ['title' => 'MDN: Cross-Browser Testing Guide', 'url' => 'https://developer.mozilla.org/en-US/docs/Learn/Cross_browser_testing', 'type' => 'guide'],
                        ['title' => 'Defect Report Writing Standard', 'url' => 'https://softwaretestingfundamentals.com/defect-report/', 'type' => 'reference'],
                    ],
                    'downloadable_templates' => [
                        ['filename' => 'Website_QA_Checklist_and_Bug_Report_Template.xlsx', 'title' => 'QA Checklist & Bug Matrix (XLSX)', 'size' => '32 KB'],
                        ['filename' => 'Website_QA_Checklist_and_Bug_Report_Template.pdf', 'title' => 'QA Checklist Document (PDF)', 'size' => '98 KB'],
                    ],
                ],
                'deliverables' => [
                    'Completed testing checklist and bug report document (PDF, DOCX, or XLSX)',
                    'Supporting screenshots of any identified bugs',
                    'Short testing summary note',
                    'Signed declaration of originality',
                ],
                'rubric' => [
                    ['criterion' => 'Test Case Coverage and Rigor', 'points' => 30, 'description' => 'Covers navigation, forms, responsive layouts, and cross-browser checks systematically.'],
                    ['criterion' => 'Correct Test Execution Across Features', 'points' => 25, 'description' => 'Documents observed outcomes accurately with clear Pass/Fail indications.'],
                    ['criterion' => 'Actionable Bug Documentation & Reproduction Steps', 'points' => 25, 'description' => 'Bugs are documented with clear reproduction steps, expected vs. actual outcomes, and severity.'],
                    ['criterion' => 'Report Clarity, Formatting, and Professionalism', 'points' => 20, 'description' => 'Document is formatted cleanly according to industry QA standards.'],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 09 — Fix Bugs and Prepare Documentation
            // =========================================================================
            [
                'id' => 'task_fe_09',
                'internship_id' => $internshipId,
                'task_number' => 9,
                'title' => 'Fix Bugs and Prepare Documentation',
                'short_description' => 'Resolve all bugs identified during testing, verify the fixes, and author a professional README.md with setup and architecture notes.',
                'background_context' => "Finding bugs in testing is only half the battle; now you must fix them. In this milestone, you will patch HTML, CSS, and JavaScript defects discovered in Assignment 08. Following verification, you will write a comprehensive `README.md` to ensure any engineer can clone, understand, and run your project.",
                'instructions' => "### Objective
Fix all reported issues in the codebase and write a comprehensive project `README.md` containing project summary, folder structure, features list, local setup steps, and bug resolution log.

### Supervisor Message
\"Now that you have logged defects in Assignment 08, fix them! Update your CSS, HTML, and JavaScript to resolve the bugs. Once verified, write a comprehensive `README.md` for the repository. A great README explains what the project does, how to set it up locally, the technologies used, and the resolved bug fixes.\"

### Why the Team Needs This Work
Code without documentation cannot be maintained by other developers. In an engineering team, technical handovers and clean README files are essential deliverables.

### Step-by-Step Instructions
1. **Review Bug Log**: Check the defects and edge cases documented in Assignment 08.
2. **Implement Fixes**: Correct HTML markup, CSS styling, and JavaScript logic to fix each defect.
3. **Verify Remediation**: Retest each affected page to confirm the defect is resolved and no regressions occurred.
4. **Draft Project README**: In the root of your project, author a professional `README.md` including:
   - Project Title & Overview (Himalayan Organic Teas Website)
   - Core Features & Page Directory
   - Tech Stack (Semantic HTML5, CSS3 Variables, Vanilla JavaScript)
   - Local Setup Instructions (e.g., Live Server or simple browser launch)
   - Bug Fix Log (Summary of resolved issues)
5. **Commit Fixes**: Make clear Git commits (e.g., `fix(form): correct email regex pattern`).
6. **Submit Package**: Push to GitHub or upload updated source ZIP alongside your README.

### Learning Outcomes
- Debug real frontend issues and perform regression retesting
- Author professional open-source standard technical documentation
- Write concise, meaningful Git commit messages

### Learning Resources
- [InternProven Guide: Writing a Professional Developer README](https://docs.github.com/en/repositories/managing-your-repositorys-settings-and-features/customizing-your-repository/about-readmes)
- [Markdown Guide: Basic Syntax](https://www.markdownguide.org/basic-syntax/)

### Downloadable Reference Templates
- `Technical_README_and_Fix_Summary_Template.md` (Standard Developer README Template)

### Required Deliverables
- Updated GitHub repository link OR source code ZIP
- Project `README.md` file (or PDF export)
- Short summary list of resolved bugs
- Signed declaration of originality",
                'estimated_hours' => '6–8 hours',
                'submission_type' => 'github_url',
                'submission_config' => [
                    'stage' => 'Week 8 — Debugging & Technical Documentation',
                    'team' => 'Software Engineering',
                    'requires_file' => false,
                    'requires_link' => false,
                    'optional_file' => true,
                    'optional_link' => true,
                    'accepted_file_types' => ['.zip', '.pdf', '.docx', '.md'],
                    'accepted_link_types' => ['github'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'learning_resources' => [
                        ['title' => 'GitHub README Standard Guide', 'url' => 'https://docs.github.com/en/repositories/managing-your-repositorys-settings-and-features/customizing-your-repository/about-readmes', 'type' => 'guide'],
                        ['title' => 'Markdown Syntax Reference', 'url' => 'https://www.markdownguide.org/basic-syntax/', 'type' => 'reference'],
                    ],
                    'downloadable_templates' => [
                        ['filename' => 'Technical_README_and_Fix_Summary_Template.md', 'title' => 'Developer README Template (Markdown)', 'size' => '18 KB'],
                    ],
                ],
                'deliverables' => [
                    'Updated GitHub repository URL OR source code ZIP',
                    'Project README.md documentation file',
                    'Short summary list of resolved bugs',
                    'Signed declaration of originality',
                ],
                'rubric' => [
                    ['criterion' => 'Effective Bug Resolution and Code Stability', 'points' => 35, 'description' => 'Identified defects have been completely resolved without creating layout or functional regressions.'],
                    ['criterion' => 'Retesting and Regression Verification', 'points' => 20, 'description' => 'Fixes have been verified across relevant viewport widths and browser environments.'],
                    ['criterion' => 'README Completeness, Setup Guide & Structure', 'points' => 30, 'description' => 'README contains clear project overview, feature summary, setup steps, and bug resolution log.'],
                    ['criterion' => 'Git Commit Quality and Code Organization', 'points' => 15, 'description' => 'Commit messages clearly describe patches; file structure is tidy and easy to navigate.'],
                ],
            ],

            // =========================================================================
            // ASSIGNMENT 10 — Final Website Delivery
            // =========================================================================
            [
                'id' => 'task_fe_10',
                'internship_id' => $internshipId,
                'task_number' => 10,
                'title' => 'Final Website Delivery',
                'short_description' => 'Deliver the completed, tested website package to your supervisor with final source repository, optional live demo link, and executive project report.',
                'background_context' => "This is the capstone milestone of your Web Development Internship. You have taken this project through every stage of the software development lifecycle: from initial client requirements and sitemaps, to wireframes, multi-page frontend coding, form validation, responsive adaptations, QA testing, and debugging. Now, you will package and hand over the completed website to your engineering supervisor.",
                'instructions' => "### Objective
Deliver the completed website handover package including source repository, optional live deployment link, executive project report (PDF), and supporting evidence showcasing all project phases.

### Supervisor Message
\"Congratulations on reaching the final milestone! You have taken this project from an initial client brief to a fully functional, responsive, and tested website. Assemble your final handover package as if delivering to the engineering director: your polished GitHub repository, optional live demonstration URL (Netlify/Vercel/GitHub Pages if deployed), comprehensive final project report in PDF, and full-resolution screenshots.\"

### Why the Team Needs This Work
This milestone simulates a formal agency project handover. It represents the capstone deliverable of your internship and will serve as your primary portfolio project for future employers.

### Step-by-Step Instructions
1. **Final Code Polish**: Verify clean indentation, valid HTML5, and absence of stray debug console logs.
2. **Review GitHub Repository**: Ensure the repository is public and contains the polished `README.md`.
3. **Optional Live Deployment**: (Optional) Deploy your static website to GitHub Pages, Netlify, or Vercel and obtain a live link. (Note: A live deployment is optional; local demonstrations and code archives are completely acceptable).
4. **Author Final Project Report (PDF)**:
   - Executive Summary (Client background and project scope)
   - Information Architecture & Sitemap summary
   - Key Features Showcase (Home, About, Products, Contact Form)
   - Quality Assurance & Testing summary
   - Engineering Reflections & Technical Competencies Gained
   - Project links (GitHub repository, optional live demo)
5. **Compile Evidence**: Include screenshots of all major sections in the report.
6. **Handover Submission**: Submit your GitHub URL, optional live URL, Final Report PDF, and signed declaration of originality.

### Learning Outcomes
- Execute an end-to-end software project handover to senior engineering leadership
- Package practical development achievements into a portfolio-ready case study
- Demonstrate professional engineering competencies across the full frontend lifecycle

### Learning Resources
- [InternProven Guide: Preparing an Engineering Project Handover Report](https://pages.github.com/)
- [GitHub Pages: Free Static Site Hosting Guide](https://pages.github.com/)

### Downloadable Reference Templates
- `Final_Project_Report_Template.docx` (Final Handover Report Template)

### Required Deliverables
- Public GitHub repository URL
- Optional live website demonstration URL
- Final Project Report (PDF)
- Key page screenshots
- Signed declaration of originality",
                'estimated_hours' => '8–10 hours',
                'submission_type' => 'github_url',
                'submission_config' => [
                    'stage' => 'Week 8 — Final Project Handover',
                    'team' => 'Software Engineering',
                    'requires_file' => true,
                    'requires_link' => true,
                    'optional_file' => false,
                    'optional_link' => false,
                    'accepted_file_types' => ['.pdf', '.docx'],
                    'accepted_link_types' => ['github', 'live'],
                    'passing_score' => 60,
                    'portfolio_eligible' => true,
                    'learning_resources' => [
                        ['title' => 'GitHub Pages Hosting Guide', 'url' => 'https://pages.github.com/', 'type' => 'guide'],
                        ['title' => 'Project Handover Guidelines', 'url' => 'https://developer.mozilla.org/en-US/docs/Learn/Getting_started_with_the_web', 'type' => 'reference'],
                    ],
                    'downloadable_templates' => [
                        ['filename' => 'Final_Project_Report_Template.docx', 'title' => 'Final Handover Report Template (DOCX)', 'size' => '54 KB'],
                    ],
                ],
                'deliverables' => [
                    'Public GitHub repository URL',
                    'Optional live website URL',
                    'Final Project Report (PDF)',
                    'Key page screenshots and reflection note',
                    'Signed declaration of originality',
                ],
                'rubric' => [
                    ['criterion' => 'Overall Functionality & Feature Completeness', 'points' => 25, 'description' => 'All 4 pages (Home, About, Products, Contact) function cohesively with interactive features.'],
                    ['criterion' => 'Responsive Design, Accessibility & Usability', 'points' => 20, 'description' => 'Flawless presentation on mobile, tablet, and desktop viewports with accessible navigation.'],
                    ['criterion' => 'Code Quality, Semantic Markup & Organization', 'points' => 20, 'description' => 'Clean HTML5 semantics, modular CSS with consistent variables, and unobtrusive JavaScript.'],
                    ['criterion' => 'QA Testing Rigor & Defect Resolution', 'points' => 15, 'description' => 'Demonstrates disciplined verification through testing checklists and documented bug fixes.'],
                    ['criterion' => 'Final Handover Documentation & Technical Report', 'points' => 10, 'description' => 'Comprehensive Final Report (PDF) detailing architecture, features, and outcomes.'],
                    ['criterion' => 'Professional Delivery & Presentation Standards', 'points' => 10, 'description' => 'Repository, documentation, and handover package conform to senior engineering standards.'],
                ],
            ],
        ];
    }
}
