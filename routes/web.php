<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes — Pathway Virtual Internship Platform
|--------------------------------------------------------------------------
*/

// Home & Student Portal routes
Route::get('/', function () {
    return Inertia::render('student/Dashboard');
})->name('home');

Route::get('/dashboard', function () {
    return Inertia::render('student/Dashboard');
})->name('dashboard');

Route::get('/explore', function () {
    return Inertia::render('student/ExploreInternships');
})->name('internships.explore');

Route::get('/internships/{slug?}', function ($slug = 'frontend-development-internship') {
    return Inertia::render('student/InternshipDetail', ['slug' => $slug]);
})->name('internships.show');

Route::get('/my-internships', function () {
    return Inertia::render('student/MyInternships');
})->name('internships.my');

Route::get('/tasks/{id?}', function ($id = 'task_fe_06') {
    return Inertia::render('student/TaskWorkspace', ['taskId' => $id]);
})->name('tasks.workspace');

Route::get('/submissions', function () {
    return Inertia::render('student/MySubmissions');
})->name('submissions.index');

Route::get('/submissions/{id}', function ($id = 'sub_1') {
    return Inertia::render('student/SubmissionDetailAndFeedback', ['id' => $id]);
})->name('submissions.show');

Route::get('/certificates', function () {
    return Inertia::render('student/Certificates');
})->name('certificates.index');

Route::get('/notifications', function () {
    return Inertia::render('student/Notifications');
})->name('notifications.index');

Route::get('/profile', function () {
    return Inertia::render('student/MyProfile');
})->name('profile.edit');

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
