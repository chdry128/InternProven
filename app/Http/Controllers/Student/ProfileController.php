<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the student profile and settings page.
     */
    public function edit(Request $request): Response
    {
        $user = $request->user();

        $profile = [
            'id' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'institution' => $user->institution ?? 'Tribhuvan University',
            'degree' => $user->degree ?? 'Bachelor of Business Administration',
            'location' => $user->location ?? 'Kathmandu, Nepal',
            'bio' => $user->bio ?? '',
            'skills' => $user->skills ?? [],
            'contactNumber' => $user->contact_number,
            'githubUsername' => $user->github_username,
            'linkedinUrl' => $user->linkedin_url,
            'avatarInitials' => collect(explode(' ', $user->name))->map(fn ($n) => $n[0] ?? '')->take(2)->implode(''),
        ];

        return Inertia::render('student/MyProfile', [
            'user' => $profile,
        ]);
    }

    /**
     * Update the student profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'institution' => 'nullable|string|max:255',
            'degree' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'contact_number' => 'nullable|string|max:30',
            'github_username' => 'nullable|string|max:100',
            'linkedin_url' => 'nullable|string|max:255',
            'skills' => 'nullable|array',
        ]);

        $user->update($validated);

        return back()->with('status', 'Profile details updated successfully in database!');
    }
}
