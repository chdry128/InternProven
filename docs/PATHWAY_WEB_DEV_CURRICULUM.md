# PATHWAY — WEB DEVELOPMENT INTERNSHIP CURRICULUM

## 1. Program Overview

- **Internship:** Web Development Internship
- **Program ID:** `int_fe_01`
- **Slug:** `frontend-development-internship`
- **Duration:** 8 Weeks (24 Milestones, 3 Milestones per Week)
- **Level:** Beginner to Intermediate
- **Weekly Commitment:** 8–10 hours / week
- **Delivery Model:** Online Virtual Internship (Company Simulation)
- **Host Company Simulation:** GreenLeaf Business Solutions
- **Primary Tech Stack:** HTML5, CSS3, JavaScript (ES6+), PHP 8.x, MySQL, Git, GitHub, VS Code, XAMPP, Browser DevTools

---

## 2. Weekly Curriculum Structure & Detailed Specifications

### WEEK 1 — Company Onboarding and Web Foundations

#### WD-01: Welcome to the Development Team (Web Foundations)
- **ID:** `task_fe_01` | **Task Number:** 1 | **Estimated Hours:** 4–5 hours
- **Submission Type:** `written_answer` (In-platform Executive Brief)
- **Scenario:** You have joined GreenLeaf Business Solutions as a Junior Web Development Intern. GreenLeaf is a sustainable business consultancy offering energy audits, carbon accounting, and eco-certifications to enterprise clients. Your supervisor has prepared this initial orientation to introduce our software development lifecycle, code review standards, and the roadmap for the client portal you will build.
- **Objectives:**
  - Understand junior web developer responsibilities and team workflows.
  - Review Git feature branch and pull request expectations.
  - Formulate concrete 8-week personal learning milestones.
- **Deliverables:**
  - Completed Onboarding Questionnaire responses.
  - Personal Engineering Introduction & 8-Week Goals statement.
- **100-Point Evaluation Rubric:**
  - *Requirements & Role Understanding* (30 pts): Thorough comprehension of junior developer duties and team responsibilities.
  - *Development Lifecycle Comprehension* (25 pts): Accurately outlines feature branching, PR reviews, and code quality expectations.
  - *Quality & Organization* (20 pts): High standard of written communication with clear headings and engineering terminology.
  - *Goal Setting & Actionability* (15 pts): Concrete, realistic 8-week learning milestones aligned with full-stack engineering.
  - *Professional Presentation* (10 pts): Well-formatted, legible responses adhering to workplace communication standards.

#### WD-02: Understanding the Client Requirements
- **ID:** `task_fe_04` | **Task Number:** 2 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `file_upload` (Requirements Document in PDF or DOCX)
- **Scenario:** GreenLeaf requires a modern web platform to showcase consulting services, capture enterprise inquiries, provide client case studies, and manage incoming leads through an administrative back-office. Before writing any code, your supervisor requires a structured requirements analysis to prevent scope creep.
- **Objectives:**
  - Deconstruct the GreenLeaf client brief into functional and non-functional requirements.
  - Define user personas for enterprise sustainability officers, small business managers, and internal consultants.
  - Produce a formal Software Requirements Specification (SRS) document.
- **Deliverables:**
  - Requirements Analysis Document (PDF/DOCX) covering all 5 core modules.
  - User Persona & Feature Matrix.
- **100-Point Evaluation Rubric:**
  - *Requirements Completeness* (30 pts): Thoroughly covers all public, client-facing, and administrative modules.
  - *Functional vs Non-Functional Separation* (25 pts): Clearly distinguishes system features from performance, security, and responsive criteria.
  - *User Personas & Use Cases* (20 pts): Realistic user profiles with clear interaction goals and pain points.
  - *Technical Feasibility & Scope* (15 pts): Requirements are actionable, unambiguous, and appropriate for an 8-week timeline.
  - *Document Formatting & Polish* (10 pts): Clean typography, section numbering, and executive summary formatting.

#### WD-03: Web Development Environment Setup
- **ID:** `task_fe_06` | **Task Number:** 3 | **Estimated Hours:** 5–6 hours
- **Submission Type:** `github_url` (Public GitHub Repository URL)
- **Scenario:** A reliable local development environment is essential for professional engineering. Your supervisor has instructed you to install and verify the engineering tools used across our team: VS Code, XAMPP (Apache, PHP, MySQL), and Git with GitHub for version control.
- **Objectives:**
  - Configure and verify local Apache, PHP 8.x, and MySQL services in XAMPP.
  - Initialize local Git repository with appropriate `.gitignore` and initial project skeleton.
  - Create remote GitHub repository and push initial commit with verification documentation.
- **Deliverables:**
  - Public GitHub Repository URL with initial project skeleton.
  - Environment Setup Verification Checklist and terminal screenshots.
  - README.md detailing installed runtime versions and setup steps.
- **100-Point Evaluation Rubric:**
  - *Environment Verification* (30 pts): Apache, PHP, and MySQL confirmed running and accessible on local machine.
  - *Repository Configuration & Git Standards* (25 pts): Initialized repository with sensible `.gitignore`, clean commit message, and main branch.
  - *Toolchain Comprehension* (20 pts): Clear understanding of each tool's role in full-stack web engineering.
  - *Directory Organization* (15 pts): Structured project root with separated folders for css, js, images, and includes.
  - *Documentation & Verification Evidence* (10 pts): Clear README setup instructions and verification evidence.

---

### WEEK 2 — UI/UX Planning and Frontend Foundations

#### WD-04: Create the Website Sitemap and Page Structure
- **ID:** `task_wd_04` | **Task Number:** 4 | **Estimated Hours:** 4–5 hours
- **Submission Type:** `file_upload` (Sitemap Diagram in PDF or PNG)
- **Scenario:** Before laying down HTML markup, our UI/UX team maps the complete information architecture. A structured sitemap ensures enterprise visitors can effortlessly discover consulting services, review case studies, submit audit inquiries, and access portal accounts.
- **Objectives:**
  - Map top-level navigation routes (Home, About Us, Services, Case Studies, Contact, Portal Login).
  - Define nested sub-pages for specific audit categories and administrative views.
  - Establish clear conversion paths and call-to-action (CTA) hierarchies.
- **Deliverables:**
  - Visual Sitemap Diagram (PDF or PNG).
  - Information Architecture & Navigation Rationale Memo.
- **100-Point Evaluation Rubric:**
  - *Information Architecture Quality* (30 pts): Logical, intuitive page hierarchy without dead ends or orphaned pages.
  - *Requirements Coverage* (25 pts): Accounts for all client specifications identified in the requirements phase.
  - *Navigation User Flows* (20 pts): Clear paths from discovery to conversion and administrative operations.
  - *Explanatory Clarity* (15 pts): Concise explanation of each page objective and target audience.
  - *Diagram Presentation* (10 pts): Clean, readable visual formatting adhering to industry diagramming standards.

#### WD-05: Design the Client Website Wireframes
- **ID:** `task_wd_05` | **Task Number:** 5 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Wireframe File in PDF or Image bundle)
- **Scenario:** Wireframing bridges the gap between written requirements and code. Your supervisor has requested low-fidelity wireframes for the Homepage, Services Catalog, and Contact Form for both Desktop (1200px+) and Mobile (375px) viewports before frontend coding begins.
- **Objectives:**
  - Design low-fidelity desktop wireframes prioritizing content hierarchy and whitespace.
  - Design mobile wireframes with single-column reflow and thumb-friendly touch targets.
  - Plan visual priority for key GreenLeaf CTAs and sustainability metrics.
- **Deliverables:**
  - Desktop & Mobile Wireframes (PDF or PNG bundle).
  - UX Design Decisions & Responsive Strategy notes.
- **100-Point Evaluation Rubric:**
  - *Layout Hierarchy & Usability* (30 pts): Clear visual priority, structured sections, and intuitive content flow.
  - *Responsive Adaptation* (25 pts): Thoughtful mobile adaptations with touch-friendly elements and single-column reflow.
  - *Client Requirements Alignment* (20 pts): All required GreenLeaf business sections accurately represented.
  - *Design Rationale* (15 pts): Well-reasoned explanations for section ordering, CTAs, and layout choices.
  - *Document Quality* (10 pts): Clean, high-resolution wireframe presentation with clear labels.

#### WD-06: Build the Initial HTML Page Structure
- **ID:** `task_wd_06` | **Task Number:** 6 | **Estimated Hours:** 5–6 hours
- **Submission Type:** `github_url` (Public GitHub Repository URL)
- **Scenario:** With wireframes approved, it is time to write code! Clean, semantic HTML is the foundation of accessible, SEO-friendly, and maintainable web applications. Div-heavy markup ('div soup') is forbidden on our engineering team.
- **Objectives:**
  - Build multi-page HTML5 skeleton: `index.html`, `about.html`, `services.html`, `contact.html`, and `login.html`.
  - Employ HTML5 semantic elements (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<aside>`, `<footer>`).
  - Configure standard document `<head>` with viewport meta tag and SEO title/description.
- **Deliverables:**
  - GitHub Repository URL with completed HTML5 pages.
  - Semantic HTML source files with valid document outlines.
  - Browser screenshots of initial unstyled markup.
- **100-Point Evaluation Rubric:**
  - *Semantic HTML Hierarchy* (30 pts): Proper use of header, nav, main, section, article, footer; absence of div-soup.
  - *Multi-page File Organization* (25 pts): Clean directory structure with functional relative links between all pages.
  - *Accessibility Foundation* (20 pts): Logical heading levels, language attributes, and descriptive image alt tags.
  - *Metadata & Document Setup* (15 pts): Viewport meta tags, clean titles, and standard DOCTYPE definitions.
  - *Git Commit Quality* (10 pts): Frequent, atomic commits documenting development progress.

---

### WEEK 3 — Frontend Development: HTML and CSS

#### WD-07: Develop the Website Navigation and Header
- **ID:** `task_wd_07` | **Task Number:** 7 | **Estimated Hours:** 5–6 hours
- **Submission Type:** `github_url`
- **Scenario:** Navigation is the backbone of user experience. GreenLeaf needs a header that looks polished on desktop screens, highlights the current active page, and seamlessly collapses into an accessible mobile layout on compact screens.
- **Objectives:**
  - Build a reusable header using CSS Flexbox for alignment.
  - Implement active page indicators with `aria-current="page"`.
  - Structure mobile header layout with hamburger button and hidden drawer menu.
  - Ensure accessible keyboard tab focus rings.
- **Deliverables:**
  - GitHub Repository URL with modular header code.
  - Desktop (1200px) and mobile (375px) screenshots.
  - Technical commentary detailing Flexbox alignment and mobile toggle layout.
- **100-Point Evaluation Rubric:**
  - *Layout & Alignment* (30 pts): Clean Flexbox implementation with proper logo, navigation, and CTA alignment.
  - *Mobile Navigation Architecture* (25 pts): Responsive layout with appropriate mobile navigation styling.
  - *Accessibility & Focus States* (20 pts): Visible focus rings and semantic aria-current indicators.
  - *Code Modularization* (15 pts): Well-commented, organized CSS rules avoiding global style contamination.
  - *Commit History & Evidence* (10 pts): Clean commits and clear visual evidence across viewports.

#### WD-08: Build the Homepage Layout Using CSS
- **ID:** `task_wd_08` | **Task Number:** 8 | **Estimated Hours:** 6–8 hours
- **Submission Type:** `github_url`
- **Scenario:** The homepage is GreenLeaf's digital storefront. Your engineering supervisor has provided the brand guidelines: modern green and earth-tone palette (`#1b4332`, `#2d6a4f`, `#d8f3dc`), clean sans-serif typography, generous whitespace, and responsive card grids.
- **Objectives:**
  - Establish centralized CSS custom properties (design tokens) for colors, fonts, and spacing.
  - Style Hero section with value proposition and dual CTAs.
  - Build services showcase using CSS Grid (`repeat(auto-fit, minmax(280px, 1fr))`).
  - Style impact metrics counter banner, testimonials, and 4-column footer.
- **Deliverables:**
  - GitHub Repository URL with styled homepage.
  - Full-page desktop screenshots of rendered homepage.
  - Technical explanation of CSS custom properties and Grid layout.
- **100-Point Evaluation Rubric:**
  - *CSS Grid & Flexbox Execution* (30 pts): Idiomatic use of modern CSS Grid for cards and Flexbox for linear components.
  - *Brand Consistency & Styling* (25 pts): Cohesive color palette, typography hierarchy, and consistent padding/margins.
  - *CSS Custom Properties* (20 pts): Centralized design tokens for colors, spacing, and font sizes.
  - *Micro-interactions & Polish* (15 pts): Smooth CSS transitions on interactive elements without layout jumps.
  - *Code Cleanliness* (10 pts): Modular naming conventions with zero unnecessary `!important` flags.

#### WD-09: Implement Responsive Design for Mobile and Desktop
- **ID:** `task_wd_09` | **Task Number:** 9 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `github_url`
- **Scenario:** Over 55% of GreenLeaf's prospective corporate clients review our website on mobile devices and tablets. Your supervisor requires a mobile-first responsive audit to eliminate horizontal overflow, unreadable text, and cramped touch targets across all target breakpoints.
- **Objectives:**
  - Implement standard media query breakpoints (Mobile `<640px`, Tablet `640px-1024px`, Desktop `>1024px`).
  - Implement fluid images (`max-width: 100%`) and responsive typography scaling.
  - Ensure zero horizontal scrollbars from 320px to 2560px viewports.
  - Verify touch targets meet minimum 44x44px mobile touch standards.
- **Deliverables:**
  - GitHub Repository URL with responsive CSS.
  - Screenshots across Mobile (375px), Tablet (768px), and Desktop (1280px).
  - Responsive testing and overflow troubleshooting report.
- **100-Point Evaluation Rubric:**
  - *Fluidity & Breakpoint Execution* (30 pts): Smooth transitions across all screen sizes with zero horizontal scrolling.
  - *Mobile Usability* (25 pts): Touch-friendly buttons, readable typography, and sensible single-column stacking.
  - *Tablet & Desktop Adaptation* (20 pts): Effective utilization of wider screens without stretched line lengths.
  - *Testing Thoroughness* (15 pts): Clear evidence of testing across specified device dimensions.
  - *Code Organization* (10 pts): Logical placement of media queries and clean maintainable CSS rules.

---

### WEEK 4 — JavaScript and Interactive Features

#### WD-10: Add Interactive Website Components
- **ID:** `task_wd_10` | **Task Number:** 10 | **Estimated Hours:** 5–6 hours
- **Submission Type:** `github_url`
- **Scenario:** Modern websites require engaging, accessible interactivity. To maintain high performance and avoid framework bloat, GreenLeaf utilizes clean vanilla JavaScript for client-side behaviors.
- **Objectives:**
  - Implement mobile navigation drawer toggle with `aria-expanded` state tracking and Escape key handler.
  - Build an interactive FAQ accordion component for sustainability audit questions.
  - Implement a smooth scroll-to-top button appearing when scrolled past 300px.
- **Deliverables:**
  - GitHub Repository URL with interactive JavaScript components.
  - Screenshots or screen capture of menu, accordion, and scroll button.
  - Technical explanation of DOM events and accessibility states.
- **100-Point Evaluation Rubric:**
  - *Interactive Functionality* (30 pts): Navigation toggle and FAQ accordion operate smoothly without console errors.
  - *DOM Manipulation Quality* (25 pts): Efficient use of `addEventListener`, `querySelector`, and `classList` toggle.
  - *Keyboard & Accessibility States* (20 pts): Proper updating of ARIA attributes (`aria-expanded`) and keyboard support.
  - *Code Architecture* (15 pts): Clean, modular JavaScript structure avoiding global namespace pollution.
  - *Documentation & Commits* (10 pts): Well-commented code explaining interactive logic and event flows.

#### WD-11: Develop and Validate the Contact Form
- **ID:** `task_wd_11` | **Task Number:** 11 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `github_url`
- **Scenario:** The contact form is GreenLeaf's primary lead generation funnel. Incomplete or invalid submissions waste engineering and consulting hours. Your supervisor has assigned you to implement robust client-side validation that guides users in real time.
- **Objectives:**
  - Construct comprehensive consultation inquiry form (Name, Company, Work Email, Phone, Service, Budget, Message).
  - Implement real-time validation for required fields, RFC email pattern, phone format, and message length.
  - Display helpful inline error messages dynamically below invalid fields.
  - Prevent invalid submissions (`event.preventDefault()`) and display clear feedback.
- **Deliverables:**
  - GitHub Repository URL with form validation script.
  - Screenshots showing invalid error states and valid form states.
  - Validation rules specification explaining regex patterns and feedback logic.
- **100-Point Evaluation Rubric:**
  - *Validation Completeness* (30 pts): Rigorous checking of all required fields, email format, phone, and message length.
  - *User Feedback & Error UX* (25 pts): Clear, helpful inline error messages with appropriate visual cues.
  - *Form Submission Control* (20 pts): Effectively suppresses invalid submission and provides clean success confirmation.
  - *JavaScript Code Quality* (15 pts): Modular validation helper functions, event debouncing or blur triggers.
  - *Documentation & Commits* (10 pts): Clear explanation of validation rules and regular expressions used.

#### WD-12: Implement Dynamic Content and User Interactions
- **ID:** `task_wd_12` | **Task Number:** 12 | **Estimated Hours:** 5–6 hours
- **Submission Type:** `github_url`
- **Scenario:** GreenLeaf offers multiple specialized services across Energy Auditing, Waste Management, Carbon Offsetting, and Green Building Compliance. Clients need to filter and search through offerings dynamically without page reloads.
- **Objectives:**
  - Model service catalog data as structured JavaScript objects.
  - Render services dynamically into the DOM using template literals.
  - Implement category filter buttons and live text search input.
  - Handle zero-result states with an illustrated, friendly empty state.
- **Deliverables:**
  - GitHub Repository URL with dynamic catalog script and filter UI.
  - Screenshots illustrating category filtering, search queries, and empty state.
  - Technical explanation of data structures and DOM rendering strategy.
- **100-Point Evaluation Rubric:**
  - *Filtering & Search Functionality* (30 pts): Instant category filtering and text search operating without lag or bugs.
  - *Dynamic DOM Rendering* (25 pts): Clean template literal or DOM node creation from underlying data structures.
  - *Empty State & Edge Case Handling* (20 pts): Helpful, friendly empty state when zero results match filter criteria.
  - *Code Structure & Performance* (15 pts): Clear separation of data, filter logic, and UI rendering functions.
  - *Documentation & Commits* (10 pts): Well-documented technical explanation and atomic commit logs.

---

### WEEK 5 — Backend Development and Database

#### WD-13: Understand Server-Side Development and HTTP
- **ID:** `task_wd_13` | **Task Number:** 13 | **Estimated Hours:** 4–6 hours
- **Submission Type:** `github_url`
- **Scenario:** Frontend applications cannot safely process payments, store customer records, or manage sensitive data alone. Transitioning to full-stack engineering requires mastering server-side execution, HTTP headers, request methods, and PHP runtime behavior.
- **Objectives:**
  - Explore client-server architecture and Apache request routing in XAMPP.
  - Differentiate between HTTP GET and POST request methods.
  - Build a standalone PHP endpoint emitting structured JSON responses with proper headers and status codes.
- **Deliverables:**
  - GitHub Repository URL with PHP endpoint script.
  - DevTools Network screenshots demonstrating request, headers, and response.
  - Technical report explaining client-side vs server-side processing.
- **100-Point Evaluation Rubric:**
  - *HTTP Lifecycle Comprehension* (30 pts): Accurate explanation of request/response headers, status codes, and HTTP verbs.
  - *PHP Endpoint Implementation* (25 pts): Working PHP script that processes parameters and outputs valid JSON responses.
  - *GET vs POST Handling* (20 pts): Correct understanding of idempotency, parameter exposure, and body payloads.
  - *Evidence & Network Inspection* (15 pts): Clear screenshots of Network tab inspecting headers and payload data.
  - *Technical Writing Quality* (10 pts): Professional software engineering explanations and clean formatting.

#### WD-14: Design the Database for the Client Website
- **ID:** `task_wd_14` | **Task Number:** 14 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (SQL File & ER Diagram)
- **Scenario:** Data persistence requires thoughtful schema design. GreenLeaf needs to store customer inquiries, service catalog items, user accounts, and audit status logs with referential integrity, appropriate data types, and primary keys.
- **Objectives:**
  - Design normalized relational tables: `users`, `services`, and `inquiries`.
  - Define primary keys, foreign key constraints (`ON DELETE CASCADE` / `SET NULL`), and unique indexes.
  - Author clean DDL script (`schema.sql`) and create visual ER diagram.
- **Deliverables:**
  - Executable SQL Schema File (`schema.sql`).
  - Entity-Relationship (ER) Diagram (PDF or PNG).
  - Database Design & Normalization Memo.
- **100-Point Evaluation Rubric:**
  - *Schema Normalization & Design* (30 pts): Clean relational architecture with proper primary and foreign keys adhering to 3NF.
  - *Data Types & Constraints* (25 pts): Appropriate type selection, NOT NULL constraints, default values, and unique constraints.
  - *SQL DDL Executability* (20 pts): Flawless script execution in MySQL without syntax errors or foreign key ordering issues.
  - *ER Diagram Accuracy* (15 pts): Clear visual representation of 1-to-many relationships and cardinality.
  - *Documentation & Rationale* (10 pts): Thorough explanation of table structures and indexing strategies.

#### WD-15: Develop Backend Contact Form Processing
- **ID:** `task_wd_15` | **Task Number:** 15 | **Estimated Hours:** 6–8 hours
- **Submission Type:** `github_url`
- **Scenario:** Client-side validation can be bypassed by anyone with developer tools. The backend must enforce absolute data validation and secure database operations. SQL injection vulnerabilities can destroy an enterprise, making parameterized PDO queries mandatory.
- **Objectives:**
  - Establish a secure PHP PDO database connection with exception error handling.
  - Implement server-side validation and sanitization for incoming POST inquiry data.
  - Execute parameterized queries using prepared statements to prevent SQL injection.
  - Verify records inserted accurately into the MySQL database.
- **Deliverables:**
  - GitHub Repository URL with PHP backend code and db connection module.
  - Database screenshots showing saved records in MySQL/phpMyAdmin.
  - Security write-up explaining prepared statements and SQL injection prevention.
- **100-Point Evaluation Rubric:**
  - *PDO Database Integration* (30 pts): Correct PDO connection configuration, exception handling, and resource safety.
  - *SQL Injection Prevention* (25 pts): 100% parameter binding; strict avoidance of raw string concatenation in queries.
  - *Server-Side Validation* (20 pts): Comprehensive field verification, sanitization, and invalid payload rejection.
  - *Persistence Verification* (15 pts): Clear evidence of successfully inserted records in the MySQL database.
  - *Code Organization & Security* (10 pts): Clean, modular PHP scripts with secure configuration separation.

---

### WEEK 6 — Full-Stack Integration

#### WD-16: Connect Frontend with Backend Services
- **ID:** `task_wd_16` | **Task Number:** 16 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `github_url`
- **Scenario:** Modern web applications provide seamless interactions without full-page reloads. Your supervisor has tasked you with connecting the GreenLeaf contact form to the PHP processing endpoint using asynchronous `fetch()`, displaying interactive loading states, and handling server responses gracefully.
- **Objectives:**
  - Transmit form data asynchronously using JavaScript `fetch()` API.
  - Display dynamic loading spinner and disable submit button while request is in flight.
  - Handle JSON responses, display confirmation banners, and reset input fields.
  - Present specific backend validation errors and handle network failures gracefully.
- **Deliverables:**
  - GitHub Repository URL with integrated full-stack contact flow.
  - Screenshots demonstrating asynchronous submission, loading states, and error alerts.
  - Technical integration summary documenting API contracts and error handling.
- **100-Point Evaluation Rubric:**
  - *Asynchronous Integration* (30 pts): Flawless AJAX/Fetch implementation transmitting data without full page reload.
  - *Response & State Handling* (25 pts): Smooth loading indicators, button disablement, and clear success/error UI states.
  - *Backend JSON Contract* (20 pts): Standardized JSON response payload structure.
  - *Error Resilience* (15 pts): Graceful recovery from HTTP 400/500 errors and network disconnects.
  - *Documentation & Commits* (10 pts): Clear integration documentation and clean git commit logs.

#### WD-17: Implement User Registration and Login
- **ID:** `task_wd_17` | **Task Number:** 17 | **Estimated Hours:** 6–8 hours
- **Submission Type:** `github_url`
- **Scenario:** GreenLeaf clients and staff require secure account access. Password security is paramount: plain text passwords or weak hashes (MD5/SHA1) are unacceptable. Your supervisor requires modern password hashing with `password_hash()`, secure session cookies, and safe session termination.
- **Objectives:**
  - Build registration form enforcing password strength and unique email checking.
  - Hash passwords using native PHP `password_hash($password, PASSWORD_BCRYPT)`.
  - Authenticate logins using `password_verify()` and regenerate session IDs on login.
  - Implement secure logout and create an authentication guard protecting restricted routes.
- **Deliverables:**
  - GitHub Repository URL with complete authentication scripts and SQL table.
  - Screenshots of registration, hashed passwords in MySQL, login session, and logout.
  - Security memo explaining BCRYPT algorithms, salting, and session hijacking defenses.
- **100-Point Evaluation Rubric:**
  - *Password Hashing & Security* (30 pts): Proper use of `password_hash` with BCRYPT and `password_verify`; zero plaintext exposure.
  - *Session Management & Lifecycle* (25 pts): Secure session initialization, variable handling, and thorough session destruction on logout.
  - *Registration & Login UX* (20 pts): Clear forms with helpful validation and friendly error messages on failed credentials.
  - *Access Control Guard* (15 pts): Unauthenticated visitors are prevented from opening protected pages.
  - *Documentation & Code Hygiene* (10 pts): Well-commented security explanations and clean modular code.

#### WD-18: Develop the Admin Content Management Module
- **ID:** `task_wd_18` | **Task Number:** 18 | **Estimated Hours:** 6–8 hours
- **Submission Type:** `github_url`
- **Scenario:** Capturing client leads is only half the battle; GreenLeaf consultants need an intuitive back-office dashboard to triage incoming inquiries, update consultation status ('New', 'Contacted', 'Proposal Sent', 'Closed'), and manage client records securely.
- **Objectives:**
  - Build protected administrative dashboard restricted strictly to authenticated `admin` accounts.
  - Display incoming inquiries in a responsive table with status badges and action buttons.
  - Implement complete CRUD operations: View details, Update status/notes, and Delete with confirmation modal.
  - Enforce server-side authorization and parameterized queries for all operations.
- **Deliverables:**
  - GitHub Repository URL with admin dashboard code and queries.
  - Screenshots of the admin interface, status update form, and delete flow.
  - Technical explanation of role-based access control and CRUD query design.
- **100-Point Evaluation Rubric:**
  - *CRUD Operations Completeness* (30 pts): Full Create, Read, Update, and Delete functionality operating reliably.
  - *Role-Based Access Control* (25 pts): Strict server-side verification blocking non-admin users and guests.
  - *Dashboard UI & Data Presentation* (20 pts): Clean, readable tabular layout with clear status pills and action buttons.
  - *Data Integrity & Validation* (15 pts): Parameterized queries for updates/deletes and safe confirmation flows.
  - *Documentation & Git Quality* (10 pts): Clear write-up of administrative architecture and structured commits.

---

### WEEK 7 — Testing, Debugging and Deployment

#### WD-19: Perform Functional and Responsive Testing
- **ID:** `task_wd_19` | **Task Number:** 19 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Test Report in PDF or DOCX)
- **Scenario:** Software quality differentiates amateur projects from enterprise systems. Before deployment, our QA standards require rigorous testing across all user pathways: navigation, form submissions, validation edge cases, session timeouts, and responsive breakpoints.
- **Objectives:**
  - Author a structured QA Test Matrix with at least 15 test cases covering functional, security, and responsive criteria.
  - Execute test cases across Chrome, Firefox, and Edge browsers and multiple viewports.
  - Document expected vs actual outcomes and create a defect log.
- **Deliverables:**
  - Comprehensive QA Test Report (PDF/DOCX) with completed matrix.
  - Visual evidence and screenshots illustrating test executions.
  - Defect Log detailing any bugs uncovered during test execution.
- **100-Point Evaluation Rubric:**
  - *Test Coverage & Depth* (30 pts): Covers all core features, edge cases, authorization boundaries, and viewports.
  - *Test Plan Structure* (25 pts): Clear test case descriptions, step-by-step reproduction, and expected vs actual outcomes.
  - *Cross-Browser & Multi-Device Testing* (20 pts): Verification across multiple browser engines and mobile/desktop viewports.
  - *Defect Reporting Quality* (15 pts): Actionable defect descriptions with severity levels and steps to reproduce.
  - *Professional Document Layout* (10 pts): Well-formatted, legible test document suitable for an engineering team.

#### WD-20: Identify and Fix Website Bugs
- **ID:** `task_wd_20` | **Task Number:** 20 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `file_upload` (Bug Triage & Resolution Report)
- **Scenario:** Testing naturally uncovers defects. Professional developers take pride in systematic debugging: isolating the root cause, creating a reproducible test case, implementing a clean fix, and verifying that no regressions are introduced.
- **Objectives:**
  - Identify at least five (5) meaningful bugs across frontend, validation, auth, or database operations.
  - Document severity, reproduction steps, and root cause analysis for each defect.
  - Implement and verify code fixes with targeted, descriptive Git commits.
- **Deliverables:**
  - Bug Triage & Resolution Report (PDF/DOCX) detailing 5 resolved defects.
  - GitHub Repository Link with individual bug fix commit history.
  - Before-and-After visual evidence demonstrating the fixes.
- **100-Point Evaluation Rubric:**
  - *Root Cause Diagnosis* (30 pts): Accurate technical explanation of why each defect occurred in code.
  - *Resolution Effectiveness* (25 pts): Clean, robust code modifications that solve issues without introducing regressions.
  - *Commit Quality & Traceability* (20 pts): Clear, targeted git commit messages for each bug fix.
  - *Before-and-After Verification* (15 pts): Compelling visual or log evidence proving the bug was resolved.
  - *Report Presentation* (10 pts): Well-structured engineering bug report following industry triage conventions.

#### WD-21: Deploy the Website to a Test Environment
- **ID:** `task_wd_21` | **Task Number:** 21 | **Estimated Hours:** 6–8 hours
- **Submission Type:** `github_url` (Live Staging URL & Repository)
- **Scenario:** A project running only on localhost cannot serve clients. Your supervisor has approved staging deployment to an accessible online hosting environment (e.g., InfinityFree, Render, 000webhost, Railway, or GitHub Pages + hosted backend) so stakeholders can test live.
- **Objectives:**
  - Prepare configuration and separate database secrets from public repositories.
  - Export local MySQL schema and import into remote database host.
  - Deploy frontend assets and PHP backend files to staging server over HTTPS.
  - Conduct smoke test verifying homepage, service catalog, contact form, and admin login on the live URL.
- **Deliverables:**
  - Live Public Website URL accessible over HTTPS.
  - GitHub Repository URL with production-ready branch.
  - Deployment Documentation detailing setup, migration, and smoke tests.
- **100-Point Evaluation Rubric:**
  - *Live Site Functionality* (30 pts): Publicly accessible website with working styling, images, and database operations.
  - *Deployment Process & Documentation* (25 pts): Clear step-by-step documentation enabling reproducible deployment.
  - *Configuration Security* (20 pts): Proper environment configuration avoiding exposed credentials in public repo.
  - *Live Smoke Testing* (15 pts): Verified functionality of key user journeys on the live production URL.
  - *Documentation Quality* (10 pts): Well-written guide with URLs, provider details, and server requirements.

---

### WEEK 8 — Final Delivery and Professional Handover

#### WD-22: Conduct a Basic Security and Performance Review
- **ID:** `task_wd_22` | **Task Number:** 22 | **Estimated Hours:** 5–6 hours
- **Submission Type:** `file_upload` (Security & Performance Audit Report)
- **Scenario:** Before final client handover, GreenLeaf requires an engineering security and performance review. We must ensure our application protects customer privacy, prevents common web attacks (XSS, SQLi, CSRF), and achieves fast load times on mobile networks.
- **Objectives:**
  - Audit defenses against SQL injection, Cross-Site Scripting (XSS), and Broken Access Control.
  - Run Google Lighthouse audits on core pages recording Performance, Accessibility, Best Practices, and SEO.
  - Apply optimizations: image compression (WebP), asset minification, and browser caching.
- **Deliverables:**
  - Security & Performance Audit Report (PDF/DOCX) with Lighthouse scores.
  - OWASP Security Checklist showing verification of core defenses.
  - Optimization Evidence demonstrating before-and-after improvements.
- **100-Point Evaluation Rubric:**
  - *Security Vulnerability Analysis* (30 pts): Rigorous inspection of SQL injection, XSS escaping, and credential handling.
  - *Lighthouse Performance Evaluation* (25 pts): Comprehensive audit scores with actionable optimization analysis.
  - *Practical Optimizations* (20 pts): Real evidence of asset compression, image optimization, or script efficiency gains.
  - *Remediation Plan* (15 pts): Clear technical recommendations for ongoing maintenance and security hardening.
  - *Report Structure* (10 pts): Professional engineering audit format with executive summary and metric charts.

#### WD-23: Prepare Technical Documentation and Project Handover
- **ID:** `task_wd_23` | **Task Number:** 23 | **Estimated Hours:** 5–7 hours
- **Submission Type:** `github_url` (GitHub Repository with README)
- **Scenario:** Code without documentation is a liability. For GreenLeaf's internal engineering team to maintain, extend, and deploy this application in the future, your supervisor requires a complete project handover package including an exemplary README.
- **Objectives:**
  - Author an enterprise-grade `README.md` with architectural diagrams, prerequisites, XAMPP setup, and database migration guide.
  - Create a database Data Dictionary documenting all tables, fields, types, and constraints.
  - Provide a Developer Handover Memo outlining architectural decisions and maintenance recommendations.
- **Deliverables:**
  - GitHub Repository Link featuring comprehensive README.md.
  - Complete Database Setup Script and Table Reference documentation.
  - Developer Handover Memo explaining design patterns and recommendations.
- **100-Point Evaluation Rubric:**
  - *README Completeness & Utility* (30 pts): Another developer can clone, configure, and run the project using only the README.
  - *Architecture & Directory Documentation* (25 pts): Clear structural mapping of frontend, backend, assets, and database files.
  - *Setup & Configuration Instructions* (20 pts): Explicit, foolproof local environment setup and database import guide.
  - *Codebase Internal Documentation* (15 pts): Meaningful docstrings, function comments, and parameter explanations.
  - *Presentation & Markdown Formatting* (10 pts): Impeccable GitHub Flavored Markdown with badges, tables, and code blocks.

#### WD-24: Final Project Demonstration and Internship Review
- **ID:** `task_wd_24` | **Task Number:** 24 | **Estimated Hours:** 6–8 hours
- **Submission Type:** `github_url` (Capstone Submission & Reflection)
- **Scenario:** Congratulations on reaching the final milestone of your 8-week internship! Today you present the completed GreenLeaf Business Solutions web platform to the technical directors. This capstone evaluation synthesizes everything you have designed, coded, tested, and deployed throughout the program.
- **Objectives:**
  - Verify complete live web application and public GitHub repository readiness.
  - Author Final Internship Project Report covering executive summary, tech architecture, feature walkthrough, QA metrics, and deployment.
  - Complete a reflective engineering self-evaluation detailing technical hurdles, problem-solving strategies, and career growth.
- **Deliverables:**
  - Live Deployed Website URL and Public GitHub Repository URL.
  - Final Comprehensive Project Report (PDF or DOCX).
  - Engineering Reflection & Skills Summary articulating technical growth.
- **100-Point Evaluation Rubric:**
  - *Project Completeness & Quality* (30 pts): Fully realized full-stack application meeting all GreenLeaf business specifications.
  - *Technical Architecture & Execution* (25 pts): Robust integration of HTML5, CSS3, JavaScript, PHP, and MySQL.
  - *Report Depth & Professionalism* (20 pts): Thorough documentation of features, testing, deployment, and architecture.
  - *Reflective Evaluation & Growth* (15 pts): Insightful reflection on engineering challenges, debugging victories, and lessons learned.
  - *Final Presentation Polish* (10 pts): Flawless presentation, working URLs, and exemplary repository organization.

