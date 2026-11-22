# INTERNPROVEN — APPLICATION-WIDE ROUTE RESPONSIVENESS MATRIX

**Document ID:** `REL-20261122-ROUTE-MATRIX`  
**Execution Timestamp:** November 22, 2026  
**Target Environment:** Local Full-Stack Deployment (`http://127.0.0.1:8000`)  
**Target Platform:** [https://internproven.in/](https://internproven.in/)  
**Status Definition:**
- **Fixed:** Fully responsive, zero horizontal overflow (`delta = 0px`), zero raw unrendered icons, verified touch targets &ge; 44px, usable forms/tables/drawers.
- **Partial:** Minor visual constraint or non-blocking scrolling issue remaining.
- **Blocked:** Route inaccessible or broken due to backend permission/upstream failure.

---

## 1. Summary by Portal

| Portal / Module | Discovered Routes | Fixed | Partial | Blocked | Portal Pass Rate |
|:---|:---:|:---:|:---:|:---:|:---:|
| **Public & Guest Routes** | 9 | 9 | 0 | 0 | **100% Fixed** |
| **Student Portal Routes** | 11 | 11 | 0 | 0 | **100% Fixed** |
| **Admin & Evaluator Portal** | 10 | 10 | 0 | 0 | **100% Fixed** |
| **Total Platform** | **30** | **30** | **0** | **0** | **100% Fixed** |

---

## 2. Comprehensive Route Responsiveness Matrix

| Route Identifier | URL Path | Portal / Role | Responsive Architecture & Mobile Treatment | Mobile (320–430px) | Tablet (768px) | Desktop (1280px+) | Status |
|:---|:---|:---:|:---|:---:|:---:|:---:|:---:|
| `guest_home` | `/` | Guest | Slide-out public drawer, compact header logo on `< 640px`, hero badge containment, trust strip wrap, deferred below-the-fold cards | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `guest_explore_internships` | `/explore` | Guest | Stacked filter controls, full-width search input, responsive program cards with badge wrapping | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `guest_internship_detail` | `/internships/{slug}` | Guest | Breadcrumb title truncation, responsive hero card padding, syllabus download button &ge; 44px, curriculum milestone stack | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `guest_verify_certificate` | `/verify` | Guest | Responsive credential lookup form, QR card stacking, responsive verification status badge | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `guest_verify_offer_letter` | `/verify-offer-letter` | Guest | Privacy-protected query input, responsive status badge, noindex meta enforcement | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `guest_sign_in` | `/login` | Guest | Responsive brand panel, scaled card padding (`p-6 sm:p-10`), full-width form inputs, &ge; 44px submit button | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `guest_registration` | `/register` | Guest | Responsive form padding, password confirmation fields, stacked terms checkbox, full-width action button | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `guest_password_reset_request` | `/forgot-password` | Guest | Centered card, email input with &ge; 44px touch target, clear status flash messaging | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `guest_email_verification` | `/email/verify` | Guest | Informational card, resend verification button with rate-limiting indicator, clean sign-out action | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `student_dashboard` | `/dashboard` | Student | Top mobile app bar with hamburger trigger, quick notification pip, avatar shortcut, stacked progress card and upcoming deadlines | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `student_my_internships` | `/my-internships` | Student | Responsive card padding, full-width thumb-friendly `Continue Task` button, status tags wrap | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `student_task_workspace` | `/tasks/{id}` | Student | Truncated milestone switcher (`max-w-[160px] sm:max-w-xs`), `MarkdownContent` GFM renderer, stacked submission dropzones | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `student_my_submissions` | `/my-submissions` | Student | Controlled horizontal scroll table (`responsive-table-container`), review modal with `MarkdownContent` and `max-h-[90vh]` | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `student_submission_detail` | `/submissions/{id}` | Student | `MarkdownContent` for reviewer commentary and revision instructions, deliverable preview modal bounded to viewport | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `student_my_profile` | `/profile` | Student | Responsive avatar size (`w-14 h-14 sm:w-16 sm:h-16`), metadata word breaks, full-width form inputs | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `student_skill_passport_editor` | `/skill-passport/editor` | Student | Responsive live preview drawer, bio editor textarea, project links wrap, toggle switch ergonomics | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `student_resume_builder` | `/resume` | Student | Resume card grid with responsive column counts (`grid-cols-1 sm:grid-cols-2 lg:grid-cols-3`), template selector | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `student_certificates` | `/certificates` | Student | Certificate cards with verified badge, copy verification link action, credential preview modal with viewport constraint | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `student_payments` | `/payments/history` | Student | Controlled horizontal scroll table for transaction records, payment status chips | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `student_notifications` | `/notifications` | Student | Constrained title truncation (`truncate min-w-0`), word breaks on descriptions, 0px delta on 320px screens | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `admin_programs` | `/admin/programs` | Admin | Programs table in `responsive-table-container`, create program modal bounded with `modal-responsive-card` | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `admin_program_detail` | `/admin/programs/{id}` | Admin | Program curriculum manager, task editor modals with `max-h-[90vh] overflow-y-auto`, delete confirmation dialogs | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `admin_review_queue` | `/admin/submissions` | Admin | 3 tables (milestone progression, submission queue, student directory) wrapped in `responsive-table-container` | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `admin_review_detail` | `/admin/submissions/{id}` | Admin | `MarkdownContent` for task guidelines and evaluation rubrics, full-width feedback form, &ge; 44px grading buttons | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `admin_payment_verification` | `/admin/payments` | Admin | Payment verification table in `responsive-table-container`, status filters, inspect buttons | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `admin_payment_detail` | `/admin/payments/{id}` | Admin | Enlarged receipt screenshot modal with `max-h-[75vh]` object-contain, approve/reject workflow buttons | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `admin_certificates_ledger` | `/admin/certificates` | Admin | Credential registry table in `responsive-table-container`, issue certificate modal with viewport constraint | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `admin_offer_letters` | `/admin/offer-letters` | Admin | Responsive toolbar with flex-wrapping filter inputs, table in `responsive-table-container`, revocation modal | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `admin_settings_offer_letters` | `/admin/settings/offer-letters` | Admin | Institutional signatory configuration form, responsive text inputs and signatory upload controls | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |
| `admin_settings_payments` | `/admin/settings/payments` | Admin | Global QR code upload preview, bank account settings, student instructions textarea with full-width layout | **PASS** (0px delta) | **PASS** (0px delta) | **PASS** (0px delta) | **Fixed** |

---

## 3. Interactive Navigation Drawers Verification

| Portal Layout | Trigger Selector | Open Class | Close Class | Escape Key | Backdrop Blur Overlay | Body Scroll Lock | Status |
|:---|:---|:---:|:---:|:---:|:---:|:---:|:---:|
| **PublicLayout** | `button[aria-label="Toggle Public Navigation Menu"]` | `translate-x-0` | `-translate-x-full` | **YES** | `bg-slate-900/60` | `overflow: hidden` | **PASS** |
| **StudentLayout** | `button[aria-label="Toggle Navigation Menu"]` | `translate-x-0` | `-translate-x-full` | **YES** | `bg-slate-900/60` | `overflow: hidden` | **PASS** |
| **AdminLayout** | `button[aria-label="Toggle Admin Navigation Menu"]` | `translate-x-0` | `-translate-x-full` | **YES** | `bg-slate-900/60` | `overflow: hidden` | **PASS** |
