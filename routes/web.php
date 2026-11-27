<?php

use App\Http\Controllers\Admin\CertificateWorkflowController;
use App\Http\Controllers\Admin\CurriculumVersioningController;
use App\Http\Controllers\Admin\PaymentSettingsController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\Admin\ProgramManagementController;
use App\Http\Controllers\Admin\SubmissionReviewController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SkillPassportController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\InternshipController;
use App\Http\Controllers\Student\NotificationController;
use App\Http\Controllers\Student\PasswordChangeController;
use App\Http\Controllers\Student\PaymentCheckoutController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\ResumeController;
use App\Http\Controllers\Student\SkillPassportEditorController;
use App\Http\Controllers\Student\SubmissionController;
use App\Http\Controllers\Student\TaskWorkspaceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Pathway Virtual Internship Platform
|--------------------------------------------------------------------------
*/

// Root URL entry point (Public Homepage)
Route::get('/', [HomeController::class, 'index'])->middleware('public')->name('home');

// Public Verifiable Credential & Internship Syllabus Endpoints (Read-Only)
Route::middleware('public')->group(function () {
    Route::get('/verify/{credentialId?}', [CertificateController::class, 'verify'])->middleware('throttle:certificate_verification')->name('certificates.verify');
    Route::get('/verify-offer/{token}', [\App\Http\Controllers\Public\OfferLetterVerificationController::class, 'verify'])->middleware('throttle:60,1')->name('offer-letters.verify');
    Route::get('/storage/payment-qr/{version?}', [\App\Http\Controllers\Admin\PaymentSettingsController::class, 'qrImage'])->where('version', '[A-Za-z0-9_-]+')->name('payments.qr');
    Route::get('/storage/certificate-signature/{version?}', [\App\Http\Controllers\Admin\CertificateWorkflowController::class, 'signatureImage'])->where('version', '[A-Za-z0-9_-]+')->name('certificates.signature');
    Route::get('/programs', [\App\Http\Controllers\Public\PublicPageController::class, 'programs'])->name('programs.index');
    Route::get('/internships/{slug}/syllabus', [InternshipController::class, 'downloadSyllabus'])->name('internships.syllabus');
    Route::get('/internships/{slug}', [InternshipController::class, 'show'])->name('internships.show');
    Route::get('/student/{slug}', [SkillPassportController::class, 'show'])->name('skill_passport.public');
    Route::get('/sitemap.xml', [\App\Http\Controllers\Public\SeoController::class, 'sitemap'])->name('sitemap');
    Route::get('/robots.txt', [\App\Http\Controllers\Public\SeoController::class, 'robots'])->name('robots');

    if ($indexNowKey = trim((string) config('seo.indexnow.key', ''))) {
        Route::get('/' . $indexNowKey . '.txt', [\App\Http\Controllers\Public\SeoController::class, 'indexNowKey'])->name('indexnow.key');
    }

    // Public Brand, Pedagogical, and Legal Pages
    Route::get('/about', [\App\Http\Controllers\Public\PublicPageController::class, 'about'])->name('about');
    Route::get('/mission', [\App\Http\Controllers\Public\PublicPageController::class, 'mission'])->name('mission');
    Route::get('/how-it-works', [\App\Http\Controllers\Public\PublicPageController::class, 'howItWorks'])->name('how-it-works');
    Route::get('/learning-approach', [\App\Http\Controllers\Public\PublicPageController::class, 'learningApproach'])->name('learning-approach');
    Route::get('/help', [\App\Http\Controllers\Public\PublicPageController::class, 'help'])->name('help');
    Route::get('/contact', [\App\Http\Controllers\Public\PublicPageController::class, 'help'])->name('contact');
    Route::get('/terms', [\App\Http\Controllers\Public\PublicPageController::class, 'terms'])->name('terms');
    Route::get('/privacy', [\App\Http\Controllers\Public\PublicPageController::class, 'privacy'])->name('privacy');
    Route::get('/refund-policy', [\App\Http\Controllers\Public\PublicPageController::class, 'refundPolicy'])->name('refund-policy');
    Route::get('/student-guidelines', [\App\Http\Controllers\Public\PublicPageController::class, 'studentGuidelines'])->name('student-guidelines');
    Route::get('/account-deletion', [\App\Http\Controllers\Public\PublicPageController::class, 'accountDeletion'])->name('account-deletion');
    Route::get('/data-deletion', [\App\Http\Controllers\Public\PublicPageController::class, 'accountDeletion'])->name('data-deletion');
});

// Guest Authentication routes
Route::middleware(['public', 'guest'])->group(function () {
    // Login routes — 5 POST attempts per minute
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1');

    // Registration routes — 10 POST attempts per minute (GET form unlimited)
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:10,1');

    // Password reset routes — 5 POST attempts per minute
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/reset-password/{token?}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store')->middleware('throttle:5,1');
});

// Public Verification Endpoint (Accessible with or without active session)
Route::get('/verify-email/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['public', 'signed', 'throttle:6,1'])
    ->name('verification.verify');

// Authenticated Session Actions & Shared Routes (accessible by student owner OR admin)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware(['throttle:6,1'])
        ->name('verification.send');
    Route::patch('/password', [PasswordChangeController::class, 'update'])->name('password.update');

    // Dual-Role Routes (In-controller IDOR check authorizes either submission owner or admin)
    // Kept under 'auth' only — NOT in 'student' group — per approval & integration tests
    Route::get('/submissions/{id}', [SubmissionController::class, 'show'])->name('submissions.show');
    Route::get('/submissions/{id}/download', [SubmissionController::class, 'download'])->name('submissions.download');
    Route::get('/offer-letters/{id}/download', [\App\Http\Controllers\Student\OfferLetterController::class, 'download'])->name('offer-letters.download');
});

// Student Portal Protected Routes (Strict Student Role Required + Verified Email)
Route::middleware(['student', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Internships & Catalog
    Route::get('/explore', [InternshipController::class, 'explore'])->name('internships.explore');
    Route::post('/internships/{id}/enroll', [InternshipController::class, 'enroll'])->name('internships.enroll');
    Route::get('/my-internships', [InternshipController::class, 'myInternships'])->name('internships.my');

    // Tasks & Submissions
    Route::get('/tasks/templates/{filename}', [TaskWorkspaceController::class, 'downloadTemplate'])->name('tasks.template.download');
    Route::get('/tasks/{id?}', [TaskWorkspaceController::class, 'show'])->name('tasks.workspace');
    Route::post('/tasks/{id}/submit', [TaskWorkspaceController::class, 'submit'])->middleware('throttle:10,1')->name('tasks.submit');
    Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');

    // Certificates
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{id}/download', [CertificateController::class, 'download'])->name('certificates.download');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Profile & Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Skill Passport Private Editor
    Route::get('/skill-passport/editor', [SkillPassportEditorController::class, 'index'])->name('skill_passport.editor');
    Route::patch('/skill-passport/editor', [SkillPassportEditorController::class, 'update'])->name('skill_passport.editor.update');
    Route::post('/skill-passport/editor/slug/validate', [SkillPassportEditorController::class, 'validateSlug'])->name('skill_passport.editor.slug.validate');
    Route::post('/skill-passport/editor/toggle', [SkillPassportEditorController::class, 'toggle'])->name('skill_passport.editor.toggle');

    // Payments & QR Checkout
    Route::get('/payments', [PaymentCheckoutController::class, 'history'])->name('payments.history');
    Route::get('/payments/checkout', [PaymentCheckoutController::class, 'latestCheckout'])->name('payments.checkout.latest');
    Route::get('/payments/checkout/{paymentReference}', [PaymentCheckoutController::class, 'checkout'])->name('payments.checkout');
    Route::post('/payments/checkout/{paymentReference}', [PaymentCheckoutController::class, 'submit'])->middleware('throttle:10,1')->name('payments.submit');
    Route::get('/payments/{paymentReference}/screenshot', [PaymentCheckoutController::class, 'downloadScreenshot'])->name('payments.screenshot');

    // Resume Builder "locked" page — shown when student has no active enrollments
    Route::get('/resume/locked', function () {
        if (auth()->user()?->hasAnyEnrollment()) {
            return redirect()->route('resume.index');
        }
        return Inertia\Inertia::render('student/ResumeLocked');
    })->name('resume.locked');

    // Student Support Tickets
    Route::get('/support', [\App\Http\Controllers\Student\SupportTicketController::class, 'index'])->name('student.support.index');
    Route::get('/support/create', [\App\Http\Controllers\Student\SupportTicketController::class, 'create'])->name('student.support.create');
    Route::post('/support', [\App\Http\Controllers\Student\SupportTicketController::class, 'store'])->middleware('throttle:10,1')->name('student.support.store');
    Route::get('/support/{id}', [\App\Http\Controllers\Student\SupportTicketController::class, 'show'])->name('student.support.show');
    Route::post('/support/{id}/reply', [\App\Http\Controllers\Student\SupportTicketController::class, 'reply'])->middleware('throttle:20,1')->name('student.support.reply');
});

// Resume Builder — requires student role + active enrollment
Route::middleware(['student', 'enrolled'])->prefix('resume')->name('resume.')->group(function () {
    Route::get('/', [ResumeController::class, 'index'])->name('index');
    Route::get('/create', [ResumeController::class, 'create'])->name('create');
    Route::post('/', [ResumeController::class, 'store'])->middleware('throttle:5,1')->name('store');
    Route::get('/auto-fill-preview', [ResumeController::class, 'previewAutoFill'])->name('auto-fill-preview');
    Route::post('/validate-template', [ResumeController::class, 'validateTemplate'])->name('validate-template');
    Route::get('/{resume}/edit', [ResumeController::class, 'edit'])->name('edit');
    Route::get('/{resume}', [ResumeController::class, 'show'])->name('show');
    Route::patch('/{resume}', [ResumeController::class, 'update'])->name('update');
    Route::delete('/{resume}', [ResumeController::class, 'destroy'])->name('destroy');
    Route::post('/{resume}/auto-fill', [ResumeController::class, 'autoFill'])->name('auto-fill');
    Route::post('/{resume}/photo', [ResumeController::class, 'uploadPhoto'])->name('photo.upload');
    Route::delete('/{resume}/photo', [ResumeController::class, 'deletePhoto'])->name('photo.delete');
    Route::get('/{resume}/photo', [ResumeController::class, 'showPhoto'])->name('photo.show');
    Route::get('/{resume}/download', [ResumeController::class, 'download'])->name('download');
});

// Admin Portal Routes (Strict Server-Side Auth & Admin Role Required)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Program & Curriculum Management
    Route::get('/', [ProgramManagementController::class, 'index'])->name('dashboard');
    Route::get('/programs', [ProgramManagementController::class, 'index'])->name('programs.index');
    Route::post('/programs', [ProgramManagementController::class, 'store'])->name('programs.store');
    Route::get('/programs/{id}', [ProgramManagementController::class, 'show'])->name('programs.show');
    Route::patch('/programs/{id}', [ProgramManagementController::class, 'update'])->name('programs.update');
    Route::post('/programs/{id}/tasks', [ProgramManagementController::class, 'storeTask'])->name('programs.tasks.store');
    Route::patch('/tasks/{taskId}', [ProgramManagementController::class, 'updateTask'])->name('tasks.update');
    Route::delete('/tasks/{taskId}', [ProgramManagementController::class, 'destroyTask'])->name('tasks.destroy');

    // Curriculum Versioning Management
    Route::get('/programs/{internshipId}/versions', [CurriculumVersioningController::class, 'index'])->name('programs.versions.index');
    Route::post('/programs/{internshipId}/versions/draft', [CurriculumVersioningController::class, 'createDraft'])->name('programs.versions.draft.create');
    Route::get('/programs/{internshipId}/versions/{versionId}', [CurriculumVersioningController::class, 'show'])->name('programs.versions.show');
    Route::patch('/programs/{internshipId}/versions/{versionId}', [CurriculumVersioningController::class, 'updateDraft'])->name('programs.versions.update');
    Route::post('/programs/{internshipId}/versions/{versionId}/publish', [CurriculumVersioningController::class, 'publish'])->name('programs.versions.publish');
    Route::post('/programs/{internshipId}/versions/{versionId}/toggle-enrollment', [CurriculumVersioningController::class, 'toggleEnrollment'])->name('programs.versions.toggle-enrollment');
    Route::post('/programs/{internshipId}/versions/{versionId}/tasks', [CurriculumVersioningController::class, 'addTask'])->name('programs.versions.tasks.add');
    Route::patch('/programs/{internshipId}/versions/{versionId}/tasks/{taskId}', [CurriculumVersioningController::class, 'updateTask'])->name('programs.versions.tasks.update');
    Route::delete('/programs/{internshipId}/versions/{versionId}/tasks/{taskId}', [CurriculumVersioningController::class, 'deleteTask'])->name('programs.versions.tasks.delete');
    Route::post('/programs/{internshipId}/versions/{versionId}/tasks/reorder', [CurriculumVersioningController::class, 'reorderTasks'])->name('programs.versions.tasks.reorder');
    Route::post('/programs/{internshipId}/versions/diff', [CurriculumVersioningController::class, 'migrationPreview'])->name('programs.versions.diff');

    // Submission Review Queue & Interactive Evaluation
    Route::get('/submissions', [SubmissionReviewController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{id}', [SubmissionReviewController::class, 'show'])->name('submissions.show');
    Route::get('/submissions/{id}/download', [SubmissionReviewController::class, 'download'])->name('submissions.download');
    Route::post('/submissions/{id}/evaluate', [SubmissionReviewController::class, 'evaluate'])->name('submissions.evaluate');

    // Certificate Management & Global Design Settings
    Route::get('/certificates', [CertificateWorkflowController::class, 'index'])->name('certificates.index');
    Route::post('/certificates/issue', [CertificateWorkflowController::class, 'issue'])->name('certificates.issue');
    Route::post('/certificates/settings', [CertificateWorkflowController::class, 'updateSettings'])->name('certificates.settings.update');
    Route::delete('/certificates/settings/signature', [CertificateWorkflowController::class, 'deleteSignature'])->name('certificates.signature.delete');
    Route::get('/certificates/sample-preview', [CertificateWorkflowController::class, 'samplePdf'])->name('certificates.sample-pdf');
    Route::get('/certificates/{id}/download', [CertificateWorkflowController::class, 'download'])->name('certificates.download');
    Route::delete('/certificates/{id}', [CertificateWorkflowController::class, 'destroy'])->name('certificates.destroy');

    // Payment Verification Queue & Inspection
    Route::get('/payments', [PaymentVerificationController::class, 'index'])->name('payments.index');
    Route::get('/payments/{id}', [PaymentVerificationController::class, 'show'])->name('payments.show');
    Route::post('/payments/{id}/approve', [PaymentVerificationController::class, 'approve'])->name('payments.approve');
    Route::post('/payments/{id}/reject', [PaymentVerificationController::class, 'reject'])->name('payments.reject');
    Route::get('/payments/{id}/screenshot', [PaymentVerificationController::class, 'screenshot'])->name('payments.screenshot');

    // Payment Settings (Global QR Code & Instructions)
    Route::get('/settings/payments', [PaymentSettingsController::class, 'index'])->name('settings.payments');
    Route::post('/settings/payments', [PaymentSettingsController::class, 'update'])->name('settings.payments.update');

    // Offer Letter Management & Verification Control
    Route::get('/offer-letters', [\App\Http\Controllers\Admin\AdminOfferLetterController::class, 'index'])->name('offer-letters.index');
    Route::get('/offer-letters/{id}/download', [\App\Http\Controllers\Admin\AdminOfferLetterController::class, 'download'])->name('offer-letters.download');
    Route::post('/offer-letters/{id}/revoke', [\App\Http\Controllers\Admin\AdminOfferLetterController::class, 'revoke'])->name('offer-letters.revoke');
    Route::post('/offer-letters/{id}/resend', [\App\Http\Controllers\Admin\AdminOfferLetterController::class, 'resend'])->name('offer-letters.resend');

    // Offer Letter Institutional & Signatory Settings
    Route::get('/settings/offer-letters', [\App\Http\Controllers\Admin\OfferLetterSettingsController::class, 'index'])->name('settings.offer-letters');
    Route::post('/settings/offer-letters', [\App\Http\Controllers\Admin\OfferLetterSettingsController::class, 'update'])->name('settings.offer-letters.update');

    // Support Ticket Inbox & Resolution Desk
    Route::get('/support', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'index'])->name('support.index');
    Route::get('/support/{id}', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'show'])->name('support.show');
    Route::post('/support/{id}/reply', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'reply'])->name('support.reply');
    Route::patch('/support/{id}/status', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'updateStatus'])->name('support.status.update');
});
