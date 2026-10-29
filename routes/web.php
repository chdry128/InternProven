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
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Pathway Virtual Internship Platform
|--------------------------------------------------------------------------
*/

// Home & Student Portal routes
Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Internships
Route::get('/explore', [InternshipController::class, 'explore'])->name('internships.explore');
Route::get('/internships/{slug?}', [InternshipController::class, 'show'])->name('internships.show');
Route::post('/internships/{id}/enroll', [InternshipController::class, 'enroll'])->name('internships.enroll');
Route::get('/my-internships', [InternshipController::class, 'myInternships'])->name('internships.my');

// Tasks & Submissions
Route::get('/tasks/{id?}', [TaskWorkspaceController::class, 'show'])->name('tasks.workspace');
Route::post('/tasks/{id}/submit', [TaskWorkspaceController::class, 'submit'])->name('tasks.submit');
Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
Route::get('/submissions/{id}', [SubmissionController::class, 'show'])->name('submissions.show');

// Certificates
Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
Route::get('/verify/{credentialId}', [CertificateController::class, 'verify'])->name('certificates.verify');

// Notifications
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');

// Profile & Settings
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

// Authentication routes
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

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
Route::get('/verify-email', EmailVerificationPromptController::class)->name('verification.notice');
Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])->name('verification.send');

// Admin Portal routes
Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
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

