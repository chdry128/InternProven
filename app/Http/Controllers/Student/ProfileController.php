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
            'bio' => 'nullable|string|max:2000',
            'contact_number' => 'nullable|string|max:30',
            'github_username' => 'nullable|string|max:100',
            'linkedin_url' => ['nullable', 'url', 'max:255', 'regex:/^https:\/\//'],
            'skills' => 'nullable|array',
        ]);

        if (isset($validated['name'])) {
            $validated['name'] = strip_tags($validated['name']);
        }
        if (isset($validated['bio'])) {
            $validated['bio'] = strip_tags($validated['bio']);
        }
        if (isset($validated['institution'])) {
            $validated['institution'] = strip_tags($validated['institution']);
        }
        if (isset($validated['degree'])) {
            $validated['degree'] = strip_tags($validated['degree']);
        }
        if (isset($validated['location'])) {
            $validated['location'] = strip_tags($validated['location']);
        }

        $user->update($validated);

        return back()->with('status', 'Profile details updated successfully in database!');
    }
}
