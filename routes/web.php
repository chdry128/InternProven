<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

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
Route::get('/login', function () {
    return Inertia::render('auth/SignIn');
})->name('login');

Route::get('/register', function () {
    return Inertia::render('auth/Registration');
})->name('register');

Route::get('/verify-email', function () {
    return Inertia::render('auth/EmailVerification');
})->name('verification.notice');

Route::get('/forgot-password', function () {
    return Inertia::render('auth/PasswordResetRequest');
})->name('password.request');

Route::get('/reset-password', function () {
    return Inertia::render('auth/PasswordResetConfirmation');
})->name('password.reset');

