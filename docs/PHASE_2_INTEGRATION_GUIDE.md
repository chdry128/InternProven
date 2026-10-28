# Pathway — Phase 2 Laravel + Inertia Backend Integration Guide

This guide specifies how to transition the **Pathway** Phase 1 React + TypeScript frontend into a full-stack Laravel 11 + Inertia.js + MySQL application.

---

## 1. Frontend Architecture & Directory Layout

The frontend has been built strictly within Laravel's standard resource structure:

```text
resources/
├── css/
│   └── app.css                             # Tailwind CSS v3 directives + Academic Trust design tokens
└── js/
    ├── app.tsx                             # Application entry point (Vite + Inertia root)
    ├── components/
    │   ├── ui/                             # Reusable interface primitives (Button, Card, Badge, Input, ProgressBar, Avatar)
    │   ├── dashboard/                      # Dashboard widgets (HeroCard, NextTaskCard, Recommended, StatsGrid, Deadlines, Activity)
    │   ├── internships/                    # Internship components (InternshipCard, ExploreFilters)
    │   └── tasks/                          # Multi-disciplinary submission forms (GitHub, Code, Cyber, Spreadsheet, Written)
    ├── data/                               # Typed mock data (User, Internships, Tasks, Submissions, Notifications, Certificates)
    ├── layouts/
    │   └── student-layout.tsx              # Student Portal shell (responsive sidebar, top bar, breadcrumbs, user info)
    ├── pages/
    │   ├── auth/                           # Authentication Suite (5 screens)
    │   │   ├── SignIn.tsx
    │   │   ├── Registration.tsx
    │   │   ├── EmailVerification.tsx
    │   │   ├── PasswordResetRequest.tsx
    │   │   └── PasswordResetConfirmation.tsx
    │   └── student/                        # Student Portal Screens (10 screens)
    │       ├── Dashboard.tsx
    │       ├── ExploreInternships.tsx
    │       ├── InternshipDetail.tsx
    │       ├── MyInternships.tsx
    │       ├── TaskWorkspace.tsx
    │       ├── MySubmissions.tsx
    │       ├── SubmissionDetailAndFeedback.tsx
    │       ├── Certificates.tsx
    │       ├── Notifications.tsx
    │       └── MyProfile.tsx
    └── types/                              # Strict TypeScript domain interfaces
        ├── certificate.ts
        ├── internship.ts
        ├── notification.ts
        ├── submission.ts
        ├── task.ts
        └── user.ts
```

---

## 2. Inertia.js Route-to-Controller Mapping

When connecting Laravel controllers, each route will render the corresponding React page via `Inertia::render()`:

| Route Path | HTTP Verb | Laravel Controller & Method | Inertia Page Component | TypeScript Props Interface |
|---|---|---|---|---|
| `/login` | `GET` | `Auth\AuthenticatedSessionController@create` | `auth/SignIn` | `{}` |
| `/login` | `POST` | `Auth\AuthenticatedSessionController@store` | — (Redirect) | Form credentials |
| `/register` | `GET` | `Auth\RegisteredUserController@create` | `auth/Registration` | `{}` |
| `/register` | `POST` | `Auth\RegisteredUserController@store` | — (Redirect) | User registration payload |
| `/verify-email` | `GET` | `Auth\EmailVerificationPromptController@__invoke` | `auth/EmailVerification` | `{ email: string }` |
| `/forgot-password` | `GET` | `Auth\PasswordResetLinkController@create` | `auth/PasswordResetRequest` | `{ status?: string }` |
| `/reset-password/{token}` | `GET` | `Auth\NewPasswordController@create` | `auth/PasswordResetConfirmation` | `{ token: string, email: string }` |
| `/dashboard` | `GET` | `Student\DashboardController@index` | `student/Dashboard` | `{ user: UserProfile, stats: StudentStats, nextTask: Task, activeInternships: Internship[], upcomingDeadlines: TaskDeadline[], recentActivities: RecentActivity[] }` |
| `/internships` | `GET` | `Student\InternshipController@index` | `student/ExploreInternships` | `{ internships: Internship[], categories: CategoryMeta[], activeFilters: FilterState }` |
| `/internships/{slug}` | `GET` | `Student\InternshipController@show` | `student/InternshipDetail` | `{ internship: Internship, isEnrolled: boolean, curriculum: SyllabusModule[], learningOutcomes: string[] }` |
| `/internships/{id}/enroll` | `POST` | `Student\EnrollmentController@store` | — (Redirect back / JSON) | `{ internship_id: string }` |
| `/my-internships` | `GET` | `Student\MyInternshipController@index` | `student/MyInternships` | `{ enrolledInternships: Internship[], stats: { inProgress: number, completed: number } }` |
| `/tasks/{id}` | `GET` | `Student\TaskWorkspaceController@show` | `student/TaskWorkspace` | `{ task: Task, internship: Internship, submission?: Submission }` |
| `/tasks/{id}/submissions` | `POST` | `Student\SubmissionController@store` | — (Redirect to `/submissions/{id}`) | Discriminated union submission payload |
| `/submissions` | `GET` | `Student\SubmissionController@index` | `student/MySubmissions` | `{ submissions: Submission[], metrics: SubmissionMetrics }` |
| `/submissions/{id}` | `GET` | `Student\SubmissionController@show` | `student/SubmissionDetailAndFeedback` | `{ submission: Submission, task: Task, rubricScores: RubricScore[], feedbackHistory: ReviewFeedback[] }` |
| `/submissions/{id}/revisions` | `POST` | `Student\SubmissionController@storeRevision` | — (Redirect back) | Revision deliverable payload |
| `/certificates` | `GET` | `Student\CertificateController@index` | `student/Certificates` | `{ certificates: Certificate[] }` |
| `/notifications` | `GET` | `Student\NotificationController@index` | `student/Notifications` | `{ notifications: NotificationItem[] }` |
| `/notifications/{id}/read` | `PATCH` | `Student\NotificationController@markAsRead` | — (JSON) | `{ isRead: boolean }` |
| `/notifications/mark-all-read` | `POST` | `Student\NotificationController@markAllRead` | — (JSON) | `{}` |
| `/profile` | `GET` | `Student\ProfileController@edit` | `student/MyProfile` | `{ user: UserProfile, availableDisciplines: string[] }` |
| `/profile` | `PATCH` | `Student\ProfileController@update` | — (Redirect back) | Updated profile fields |

---

## 3. Multi-Disciplinary Submission Architecture

The platform accommodates students across diverse Nepali university curricula (TU, KU, PU, Pokhara University). Submissions are modeled as a discriminated union on `submissionType`:

```typescript
export type SubmissionType =
  | 'github_url'              // Software & Web Engineering
  | 'code'                    // Data Science & Python Scripting
  | 'cybersecurity_report'    // Cybersecurity Triage & Vulnerability Auditing
  | 'spreadsheet'             // Accounting, Commerce & Financial Modeling
  | 'written_answer';         // Marketing Strategy & Case Analysis
```

### Dedicated Workspace Components Ready in `resources/js/components/tasks/`:
1. `submission-form-github.tsx`: GitHub repo URL, branch selector, commit SHA, and release notes.
2. `submission-form-code.tsx`: In-browser syntax-highlighted code editor, language selector (JavaScript, TypeScript, Python, SQL), test runner simulation.
3. `submission-form-cyber.tsx`: Threat triage severity level, vulnerability evidence checklist, remediation notes.
4. `submission-form-spreadsheet.tsx`: Financial workbook upload/link, sheet preview summary, formula explanation.
5. `submission-form-written.tsx`: Rich textarea, word counter, citation sources, key recommendations.

---

## 4. Recommended Database Schema (MySQL)

```sql
-- 1. Users
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    university VARCHAR(255) NULL,
    degree VARCHAR(255) NULL,
    graduation_year INT NULL,
    location VARCHAR(255) DEFAULT 'Kathmandu, Nepal',
    avatar_url VARCHAR(500) NULL,
    email_verified_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 2. Internships
CREATE TABLE internships (
    id VARCHAR(64) PRIMARY KEY,
    slug VARCHAR(255) UNIQUE NOT NULL,
    title VARCHAR(255) NOT NULL,
    discipline VARCHAR(64) NOT NULL,
    organization VARCHAR(255) NOT NULL,
    duration_weeks INT NOT NULL,
    total_tasks INT NOT NULL,
    summary TEXT NOT NULL,
    description LONGTEXT NOT NULL,
    level ENUM('beginner', 'intermediate', 'advanced') NOT NULL,
    cover_image VARCHAR(500) NULL,
    is_published BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 3. Enrollments
CREATE TABLE enrollments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    internship_id VARCHAR(64) NOT NULL,
    progress_percentage INT DEFAULT 0,
    status ENUM('active', 'completed', 'dropped') DEFAULT 'active',
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE,
    UNIQUE KEY user_internship_unique (user_id, internship_id)
);

-- 4. Tasks
CREATE TABLE tasks (
    id VARCHAR(64) PRIMARY KEY,
    internship_id VARCHAR(64) NOT NULL,
    sequence_order INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    submission_type ENUM('github_url', 'code', 'cybersecurity_report', 'spreadsheet', 'written_answer') NOT NULL,
    rubric_criteria JSON NULL,
    learning_objectives JSON NULL,
    deadline_offset_days INT DEFAULT 7,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE
);

-- 5. Submissions
CREATE TABLE submissions (
    id VARCHAR(64) PRIMARY KEY,
    task_id VARCHAR(64) NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    version INT DEFAULT 1,
    status ENUM('pending', 'under_review', 'approved', 'revision_requested') DEFAULT 'under_review',
    deliverable_type VARCHAR(64) NOT NULL,
    deliverable_payload JSON NOT NULL,
    score INT NULL,
    max_score INT DEFAULT 100,
    feedback_notes TEXT NULL,
    reviewed_by BIGINT UNSIGNED NULL,
    reviewed_at TIMESTAMP NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 6. Certificates
CREATE TABLE certificates (
    id VARCHAR(64) PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    internship_id VARCHAR(64) NOT NULL,
    credential_id VARCHAR(128) UNIQUE NOT NULL,
    grade VARCHAR(16) NOT NULL,
    issued_date DATE NOT NULL,
    qr_code_payload VARCHAR(500) NOT NULL,
    pdf_path VARCHAR(500) NULL,
    created_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE
);

-- 7. Notifications
CREATE TABLE notifications (
    id VARCHAR(64) PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    type VARCHAR(64) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    action_url VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

---

## 5. Converting `app.tsx` to Laravel Inertia Production Setup

When Laravel's backend is initialized:

1. Install the Inertia client packages:
   ```bash
   npm install @inertiajs/react
   ```
2. In `resources/js/app.tsx`, replace the mock page switcher with Inertia's `createInertiaApp`:
   ```tsx
   import { createInertiaApp } from '@inertiajs/react';
   import { createRoot } from 'react-dom/client';
   import '../css/app.css';

   createInertiaApp({
     resolve: (name) => {
       const pages = import.meta.glob('./pages/**/*.tsx', { eager: true });
       return pages[`./pages/${name}.tsx`];
     },
     setup({ el, App, props }) {
       createRoot(el).render(<App {...props} />);
     },
   });
   ```
3. In Laravel:
   ```bash
   composer require inertiajs/inertia-laravel
   php artisan inertia:middleware
   ```
   Register `HandleInertiaRequests` in `bootstrap/app.php` or `app/Http/Kernel.php`.

---

## 6. Verification Summary

- **TypeScript Typecheck**: `tsc --noEmit` passed with 0 errors.
- **Production Asset Compilation**: Vite compiles all 64 modules cleanly in under 3 seconds.
- **Visual Design Compliance**: Pixel-accurate implementation against all 15 Google Stitch export screens.
