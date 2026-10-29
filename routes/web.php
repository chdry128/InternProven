<?php

use App\Http\Controllers\Admin\CertificateWorkflowController;
use App\Http\Controllers\Admin\ProgramManagementController;
use App\Http\Controllers\Admin\SubmissionReviewController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\InternshipController;
use App\Http\Controllers\Student\NotificationController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\SubmissionController;
use App\Http\Controllers\Student\TaskWorkspaceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Pathway Virtual Internship Platform
|--------------------------------------------------------------------------
*/

// Root URL entry point
Route::get('/', function (Request $request) {
    if ($user = $request->user()) {
        return $user->role === 'admin'
            ? redirect()->route('admin.programs.index')
            : redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

// Public Verifiable Credential Endpoint (Read-Only)
Route::get('/verify/{credentialId}', [CertificateController::class, 'verify'])->name('certificates.verify');

// Guest Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token?}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// Authenticated Session Actions
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])->name('verification.send');

    // Student Portal Protected Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Internships & Catalog
    Route::get('/explore', [InternshipController::class, 'explore'])->name('internships.explore');
    Route::get('/internships/{slug?}', [InternshipController::class, 'show'])->name('internships.show');
    Route::post('/internships/{id}/enroll', [InternshipController::class, 'enroll'])
        ->middleware('student')
        ->name('internships.enroll');
    Route::get('/my-internships', [InternshipController::class, 'myInternships'])->name('internships.my');

    // Tasks & Submissions
    Route::get('/tasks/{id?}', [TaskWorkspaceController::class, 'show'])->name('tasks.workspace');
    Route::post('/tasks/{id}/submit', [TaskWorkspaceController::class, 'submit'])
        ->middleware('student')
        ->name('tasks.submit');
    Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{id}', [SubmissionController::class, 'show'])->name('submissions.show');
    Route::get('/submissions/{id}/download', [SubmissionController::class, 'download'])->name('submissions.download');

    // Certificates
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');

    // Profile & Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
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

    // Submission Review Queue & Interactive Evaluation
    Route::get('/submissions', [SubmissionReviewController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{id}', [SubmissionReviewController::class, 'show'])->name('submissions.show');
    Route::post('/submissions/{id}/evaluate', [SubmissionReviewController::class, 'evaluate'])->name('submissions.evaluate');

    // Certificate Management
    Route::get('/certificates', [CertificateWorkflowController::class, 'index'])->name('certificates.index');
    Route::post('/certificates/issue', [CertificateWorkflowController::class, 'issue'])->name('certificates.issue');
    Route::delete('/certificates/{id}', [CertificateWorkflowController::class, 'destroy'])->name('certificates.destroy');
});
