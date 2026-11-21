<?php

use App\Http\Controllers\Admin\CertificateWorkflowController;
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
    Route::get('/verify/{credentialId}', [CertificateController::class, 'verify'])->middleware('throttle:60,1')->name('certificates.verify');
    Route::get('/verify-offer/{token}', [\App\Http\Controllers\Public\OfferLetterVerificationController::class, 'verify'])->middleware('throttle:60,1')->name('offer-letters.verify');
    Route::get('/internships/{slug}/syllabus', [InternshipController::class, 'downloadSyllabus'])->name('internships.syllabus');
    Route::get('/internships/{slug}', [InternshipController::class, 'show'])->name('internships.show');
    Route::get('/student/{slug}', [SkillPassportController::class, 'show'])->name('skill_passport.public');
    Route::get('/sitemap.xml', function () {
        $path = public_path('sitemap.xml');
        if (!file_exists($path)) {
            \Illuminate\Support\Facades\Artisan::call('sitemap:generate');
        }
        return response(file_get_contents($path), 200, [
            'Content-Type' => 'application/xml',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    })->name('sitemap');
    Route::get('/robots.txt', function () {
        $path = public_path('robots.txt');
        if (!file_exists($path)) {
            $content = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /dashboard\nDisallow: /my-internships\nDisallow: /tasks\nDisallow: /submissions\nDisallow: /notifications\nDisallow: /profile\nDisallow: /skill-passport/editor\nDisallow: /resume\n\nSitemap: " . url('/sitemap.xml') . "\n";
            file_put_contents($path, $content);
        }
        return response(file_get_contents($path), 200, [
            'Content-Type' => 'text/plain',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    })->name('robots');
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

    // Submission Review Queue & Interactive Evaluation
    Route::get('/submissions', [SubmissionReviewController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{id}', [SubmissionReviewController::class, 'show'])->name('submissions.show');
    Route::get('/submissions/{id}/download', [SubmissionReviewController::class, 'download'])->name('submissions.download');
    Route::post('/submissions/{id}/evaluate', [SubmissionReviewController::class, 'evaluate'])->name('submissions.evaluate');

    // Certificate Management
    Route::get('/certificates', [CertificateWorkflowController::class, 'index'])->name('certificates.index');
    Route::post('/certificates/issue', [CertificateWorkflowController::class, 'issue'])->name('certificates.issue');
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
});
