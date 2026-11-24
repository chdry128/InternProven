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
            'currentYear' => $user->current_year ?? "Bachelor's — Year 3",
            'location' => $user->location ?? 'Kathmandu, Nepal',
            'country' => $user->country ?? 'Nepal',
            'countryCode' => $user->country_code ?? 'NP',
            'stateProvince' => $user->state_province ?? 'Bagmati',
            'city' => $user->city ?? 'Kathmandu',
            'bio' => $user->bio ?? '',
            'skills' => $user->skills ?? [],
            'contactNumber' => $user->contact_number,
            'whatsappNumber' => $user->whatsapp_number,
            'whatsappSameAsPhone' => (!empty($user->whatsapp_number) && $user->whatsapp_number === $user->contact_number),
            'whatsappMarketingConsent' => (bool) $user->whatsapp_marketing_consent,
            'whatsappMarketingConsentAt' => $user->whatsapp_marketing_consent_at?->format('M d, Y H:i'),
            'whatsappMarketingConsentVersion' => $user->whatsapp_marketing_consent_version,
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
            'current_year' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'country_code' => 'nullable|string|max:10',
            'state_province' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'bio' => 'nullable|string|max:2000',
            'contact_number' => 'nullable|string|max:50',
            'whatsapp_same_as_phone' => 'nullable|boolean',
            'whatsapp_number' => 'nullable|string|max:50',
            'whatsapp_marketing_consent' => 'nullable|boolean',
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
        if (isset($validated['current_year'])) {
            $validated['current_year'] = strip_tags($validated['current_year']);
        }
        if (isset($validated['country'])) {
            $validated['country'] = strip_tags($validated['country']);
        }
        if (isset($validated['state_province'])) {
            $validated['state_province'] = strip_tags($validated['state_province']);
        }
        if (isset($validated['city'])) {
            $validated['city'] = strip_tags($validated['city']);
        }

        // Phone & WhatsApp normalization
        $countryCode = $validated['country_code'] ?? $user->country_code ?? 'NP';
        if (!empty($validated['contact_number'])) {
            $validated['contact_number'] = $this->normalizePhoneNumber($validated['contact_number'], $countryCode);
        }

        $sameAsPhone = $request->boolean('whatsapp_same_as_phone');
        if ($sameAsPhone) {
            $validated['whatsapp_number'] = $validated['contact_number'] ?? $user->contact_number;
        } elseif (array_key_exists('whatsapp_number', $validated) && !empty($validated['whatsapp_number'])) {
            $validated['whatsapp_number'] = $this->normalizePhoneNumber($validated['whatsapp_number'], $countryCode);
        }

        // WhatsApp marketing consent lifecycle (Grant / Withdraw)
        if ($request->has('whatsapp_marketing_consent')) {
            $consent = $request->boolean('whatsapp_marketing_consent');
            if ($consent && !$user->whatsapp_marketing_consent) {
                $validated['whatsapp_marketing_consent'] = true;
                $validated['whatsapp_marketing_consent_at'] = now();
                $validated['whatsapp_marketing_consent_version'] = 'v1.0';
            } elseif (!$consent && $user->whatsapp_marketing_consent) {
                // Withdrawn consent
                $validated['whatsapp_marketing_consent'] = false;
                $validated['whatsapp_marketing_consent_at'] = null;
                $validated['whatsapp_marketing_consent_version'] = null;
            } else {
                $validated['whatsapp_marketing_consent'] = $consent;
            }
        }

        // Keep composite location string synchronized for legacy consumers
        $city = $validated['city'] ?? $user->city;
        $state = $validated['state_province'] ?? $user->state_province;
        $country = $validated['country'] ?? $user->country;
        $validated['location'] = implode(', ', array_filter([$city, $state, $country])) ?: ($user->location ?? 'Kathmandu, Nepal');

        $user->update($validated);

        return back()->with('status', 'Profile details updated successfully in database!');
    }

    /**
     * Normalize a phone number to standard E.164 format where possible.
     */
    protected function normalizePhoneNumber(?string $number, ?string $countryCode = null): ?string
    {
        if (empty($number)) {
            return null;
        }

        $trimmed = trim($number);
        if (str_starts_with($trimmed, '+')) {
            $digits = preg_replace('/[^\d]/', '', substr($trimmed, 1));
            return '+' . $digits;
        }

        $digits = preg_replace('/[^\d]/', '', $trimmed);
        if (empty($digits)) {
            return null;
        }

        if (($countryCode === 'NP' || strtolower($countryCode ?? '') === 'nepal') && strlen($digits) === 10 && (str_starts_with($digits, '98') || str_starts_with($digits, '97'))) {
            return '+977' . $digits;
        }

        if (($countryCode === 'IN' || strtolower($countryCode ?? '') === 'india') && strlen($digits) === 10 && in_array(substr($digits, 0, 1), ['6', '7', '8', '9'])) {
            return '+91' . $digits;
        }

        if (str_starts_with($digits, '00')) {
            return '+' . substr($digits, 2);
        }

        return '+' . $digits;
    }
}
