# Pathway — Manual QR Payment & Admin Verification System: Implementation Plan

## Executive Summary
This document outlines the architectural plan for implementing the **Manual QR Payment and Admin Verification System** for the Pathway virtual internship platform. The system allows administrators to define per-internship enrollment fees in NPR (Nepalese Rupee), display a unified platform static QR code for payments, allow students to submit transaction references and payment receipts, and enforce that paid internships are unlocked only upon manual admin verification.

Existing student enrollments and free internships will remain unaffected, ensuring 100% backward compatibility and zero data disruption.

---

## 1. Existing Architecture & Codebase Audit Findings

### A. Internship & Curriculum Model
- **Model**: `App\Models\Internship` (primary key: `string` e.g., `int_fe_01`).
- **Current Columns**: `id`, `slug`, `title`, `discipline`, `level`, `total_tasks`, `estimated_duration`, `weekly_effort`, `description`, `learning_outcomes`, `prerequisites`, `instructor_name`, `instructor_title`, `instructor_organization`, `featured`, `is_featured`, `short_description`, `recommended`, `next_task_title`, `next_task_id`, `timestamps`.
- **Pricing Fields**: Currently none. All existing internships are effectively free.
- **Cache Hooks**: Model `booted()` clears cache tags `featured_internships`, `homepage_catalog_all`, and `homepage_catalog_{discipline}`.

### B. Enrollment Workflow
- **Model**: `App\Models\Enrollment` (foreign key `internship_id` string, `user_id` bigint).
- **Statuses**: `enum('status', ['enrolled', 'in_progress', 'completed'])->default('in_progress')`.
- **Current Behavior**: `InternshipController::enroll` executes `Enrollment::firstOrCreate(...)` with status `in_progress`.
- **Existing Records**: 26 active student enrollments exist in the database.
- **Gating Mechanism**: Task Workspace (`TaskWorkspaceController::show` and `submit`) strictly requires an `Enrollment` record. If no enrollment exists for `(user_id, internship_id)`, the user is redirected away with a warning.
- **Resume Builder Gating**: `User::hasAnyEnrollment()` checks `whereIn('status', ['enrolled', 'in_progress', 'completed'])`.

### C. Authentication & Role Middleware
- Middleware aliases: `auth`, `student`, `admin`, `enrolled`.
- Admin console under `/admin/*` protected by `['auth', 'admin']`.
- Student portal under `/dashboard`, `/explore`, `/tasks`, `/submissions`, `/certificates`, `/resume` protected by `student`.

### D. Settings Architecture
- Currently, only `skill_passport_settings` exists as a user-level settings table. No global platform configuration table exists.
- A dedicated `payment_settings` table is needed to store the platform-wide static QR code, merchant name, bank provider, account information, instructions, and toggle.

### E. File Storage & Private Downloads
- Deliverables are saved on the `'local'` disk under `storage/app/deliverables/` using randomized hash filenames.
- Deliverables are served strictly through authorized controller endpoints (`SubmissionController::download` and `SubmissionReviewController::download`) checking ownership or admin role.
- Payment screenshots will follow this exact private storage pattern (`storage/app/payment_screenshots/`) and be served only via authorized routes.
- The global QR code image will be stored on the `'public'` disk (`storage/app/public/payment/qr_code.png`) so it can be rendered on student checkout pages.

### F. Notifications & Audit Logging
- **Notifications**: `App\Models\Notification` with `id`, `user_id`, `type`, `title`, `message`, `is_read`, `link_path`, `action_text`.
- **Audit Logs**: `App\Models\AuditLog::log($action, $resourceType, $resourceId, $metadata, $userId)` logs administrative actions with IP and User-Agent.

---

## 2. Proposed Database Schema (Additive Migrations)

### A. Migration 1: Add Pricing to `internships` Table
- `enrollment_fee`: `decimal(10, 2)->default(0.00)`
- `currency`: `string(10)->default('NPR')`
- Existing internships will default to `0.00` NPR (Free).

### B. Migration 2: Create `payment_settings` Table
- `id`: bigIncrements
- `payment_method_enabled`: `boolean->default(true)`
- `merchant_name`: `string->nullable()`
- `provider_name`: `string->nullable()` (e.g. Fonepay, eSewa, Khalti, Nabil Bank)
- `account_information`: `string->nullable()` (Account Number / Merchant ID)
- `qr_image_path`: `string->nullable()`
- `payment_instructions`: `text->nullable()`
- `updated_by`: `foreignId('users')->nullable()`
- `timestamps`

### C. Migration 3: Create `payments` Table
- `id`: bigIncrements
- `payment_reference`: `string->unique()` (e.g., `PAY-2026-XXXXXX`)
- `user_id`: `foreignId('users')->constrained()->cascadeOnDelete()`
- `internship_id`: `string` (foreign key to `internships.id` cascadeOnDelete)
- `amount`: `decimal(10, 2)`
- `currency`: `string(10)->default('NPR')`
- `provider`: `string(50)->default('manual_qr')`
- `transaction_id`: `string->nullable()` (student submitted banking tx ID)
- `payment_date`: `date->nullable()` (student submitted payment date)
- `payment_screenshot_path`: `string->nullable()` (private path)
- `status`: `enum('status', ['pending', 'under_review', 'approved', 'rejected'])->default('pending')`
- `admin_note`: `text->nullable()` (rejection reason or verification note)
- `submitted_at`: `timestamp->nullable()`
- `verified_by`: `foreignId('users')->nullable()->constrained('users')->nullOnDelete()`
- `verified_at`: `timestamp->nullable()`
- `resubmission_history`: `json->nullable()`
- `timestamps`
- Compound indexes: `['user_id', 'internship_id']`, `['status', 'created_at']`, `['payment_reference']`.

---

## 3. Workflow & Business Logic Specifications

```mermaid
flowchart TD
    A["Student clicks Enroll on /internships/{slug}"] --> B{"Is student already enrolled?"}
    B -- Yes --> C["Redirect to /internships/{slug} (Grandfathered / Active)"]
    B -- No --> D{"Is internship free (fee == 0)?"}
    D -- Yes --> E["Immediate Enrollment: create Enrollment (status='in_progress')"]
    D -- No --> F{"Has existing pending/under_review payment?"}
    F -- Yes --> G["Retrieve existing Payment"]
    F -- No --> H["Create Payment: status='pending', amount=internship.fee"]
    G --> I["Redirect to /payments/checkout/{payment_reference}"]
    H --> I
    I --> J["Student views QR Code, Amount, Bank info & Instructions"]
    J --> K["Student transfers funds via Banking/Wallet app"]
    K --> L["Student submits Tx ID, Date, Screenshot"]
    L --> M["Payment status updated to 'under_review', files stored privately"]
    M --> N["Student notified of submission; Admin payment queue updated"]
    N --> O["Admin reviews at /admin/payments/{id}"]
    O --> P{"Admin Decision"}
    P -- Reject --> Q["Admin enters mandatory reason -> status='rejected' -> Student notified with resubmit link"]
    P -- Approve --> R["DB Transaction: Lock payment -> status='approved' -> create Enrollment -> notify student -> Audit Log"]
    R --> S["Student gains access to Task Workspace and Syllabus"]
```

### Key Business Rules:
1. **Server-Side Price Authority**: Frontend cannot modify or pass price. Amount is read strictly from `Internship::enrollment_fee`.
2. **Grandfathering Guarantee**: Students who already possess an enrollment record retain access immediately, even if an admin changes the fee from 0 to 999.
3. **Idempotent Approval**: Approval is wrapped in `DB::transaction()` with `lockForUpdate()`. If multiple approvals race, only the first executes; subsequent calls are no-ops.
4. **Resubmission Flow**: If a payment is rejected, the student can view the admin note and upload a new screenshot/tx ID, moving status back to `under_review`. Previous submissions are archived in `resubmission_history`.
5. **Private Screenshot Security**: Screenshots are stored in `storage/app/payment_screenshots/` with randomized filenames and served through authorized controller responses with MIME verification.

---

## 4. Files to Create and Modify

### New Files
1. `database/migrations/2026_11_14_000001_add_pricing_to_internships_table.php`
2. `database/migrations/2026_11_14_000002_create_payment_settings_table.php`
3. `database/migrations/2026_11_14_000003_create_payments_table.php`
4. `app/Models/Payment.php`
5. `app/Models/PaymentSetting.php`
6. `app/Services/PaymentService.php`
7. `app/Http/Controllers/Student/PaymentCheckoutController.php`
8. `app/Http/Controllers/Admin/PaymentSettingsController.php`
9. `app/Http/Controllers/Admin/PaymentVerificationController.php`
10. `resources/js/pages/student/PaymentCheckout.tsx`
11. `resources/js/pages/student/PaymentHistory.tsx`
12. `resources/js/pages/admin/PaymentVerificationQueue.tsx`
13. `resources/js/pages/admin/PaymentDetail.tsx`
14. `resources/js/pages/admin/PaymentSettings.tsx`
15. `resources/js/types/payment.ts`

### Files to Modify
1. `app/Models/Internship.php` — Add `enrollment_fee`, `currency` to fillable & casts; add `payments()` relation.
2. `app/Models/User.php` — Add `payments()` relation.
3. `app/Http/Controllers/Student/InternshipController.php` — Update `explore()`, `show()`, and `enroll()` for pricing and checkout routing.
4. `app/Http/Controllers/Admin/ProgramManagementController.php` — Update `store()` and `update()` to validate and persist `enrollment_fee` and `currency`.
5. `routes/web.php` — Register payment checkout, student payment history, admin payment review, and payment settings routes.
6. `resources/js/layouts/admin-layout.tsx` — Add "Payments" and "Payment Settings" navigation items.
7. `resources/js/layouts/student-layout.tsx` — Add "My Payments" navigation link.
8. `resources/js/lib/navigation.ts` — Add route map mappings for payment routes.
9. `resources/js/pages/student/InternshipDetail.tsx` — Display pricing badge (e.g., "Free" vs "NPR 999"), handle paid enrollment redirection.
10. `resources/js/pages/student/ExploreInternships.tsx` — Display price badges on catalog cards.
11. `resources/js/pages/admin/ProgramDetail.tsx` & `ProgramsList.tsx` — Add fee configuration inputs.
12. `tests/run_tests.php` — Append Section 47 comprehensive tests.

---

## 5. Security & Risk Mitigation
- **IDOR Protection**: `PaymentCheckoutController` and screenshot endpoints verify `payment->user_id === auth()->id() || auth()->user()->role === 'admin'`. Non-owners receive 403.
- **Task Gating**: Task workspace strictly validates that the student has an active `Enrollment`. Since paid enrollments are created only upon admin approval, unpaid students cannot access tasks via direct URL.
- **Rate Limiting**: Apply `throttle:10,1` on payment submission endpoints.
- **Upload Hardening**: Block script extensions (`.php`, `.exe`, `.bat`), enforce max 10MB, and validate image MIME types (`jpeg`, `png`, `webp`).

---

## 6. Comprehensive Test Plan
1. **Database & Schema Tests**:
   - `internships` table has `enrollment_fee` and `currency`. Defaults: `0.00` and `NPR`.
   - `payment_settings` table has singleton settings record.
   - `payments` table has required foreign keys, indexes, and unique reference.
2. **Workflow Tests**:
   - Free internship (`fee == 0`) enrolls immediately (status: `in_progress`).
   - Paid internship (`fee > 0`) creates pending payment and redirects to checkout.
   - Calling enroll repeatedly on a paid internship returns the same pending payment without duplicates.
   - Student submits transaction ID, date, and screenshot -> payment status becomes `under_review`.
   - Admin views payment review queue and statistics.
   - Admin approves payment -> `Enrollment` record is created, payment marked `approved`, notification created for student, audit log created.
   - Admin rejects payment with reason -> payment marked `rejected`, student notified.
   - Student can resubmit rejected payment with updated details.
3. **Security & Gating Tests**:
   - Unpaid student visiting `/tasks/{taskId}` is blocked.
   - Unpaid student calling `POST /tasks/{taskId}/submit` is blocked.
   - Student B attempting to view Student A's payment or screenshot gets HTTP 403.
   - Non-admin attempting to access `/admin/payments` gets redirected or HTTP 403.
4. **Regression Verification**:
   - All 1,296 existing regression tests must pass without modification.

