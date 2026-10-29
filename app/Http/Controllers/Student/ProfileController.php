<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display student profile and settings.
     */
    public function edit(Request $request): Response
    {
        $user = $request->user() ?: User::where('role', 'student')->first();

        $profile = [
            'id' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatarInitials' => collect(explode(' ', $user->name))->map(fn ($n) => $n[0] ?? '')->take(2)->implode(''),
            'role' => $user->role,
            'institution' => $user->institution ?? 'Tribhuvan University (TU)',
            'degree' => $user->degree ?? 'Bachelor of Business Administration (BBA)',
            'location' => $user->location ?? 'Kathmandu, Nepal',
            'bio' => $user->bio ?? '',
            'skills' => $user->skills ?? ['HTML5 & CSS3', 'JavaScript', 'Tailwind CSS', 'Financial Accounting', 'Market Research', 'Git & GitHub'],
            'joinedDate' => $user->created_at?->format('F Y') ?? 'August 2026',
            'contactNumber' => $user->contact_number ?? '+977 9841234567',
            'githubUsername' => $user->github_username ?? 'abhaysharma-tu',
            'linkedinUrl' => $user->linkedin_url ?? 'https://linkedin.com/in/abhaysharma-nepal',
        ];

        return Inertia::render('student/MyProfile', [
            'profile' => $profile,
            'status' => session('status'),
        ]);
    }

    /**
     * Update student profile fields.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user() ?: User::where('role', 'student')->first();

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'degree' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'skills' => ['nullable', 'array'],
            'github_username' => ['nullable', 'string'],
            'linkedin_url' => ['nullable', 'string'],
        ]);

        $user->update(array_filter($validated));

        return back()->with('status', 'Profile details updated successfully in database!');
    }
}

