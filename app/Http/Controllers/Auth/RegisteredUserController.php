<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('auth/Registration');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'institution' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:255'],
            'current_year' => ['required', 'string', 'max:100'],
            'contact_number' => ['required', 'string', 'max:50'],
            'whatsapp_same_as_phone' => ['nullable', 'boolean'],
            'whatsapp_number' => ['nullable', 'string', 'max:50'],
            'country' => ['required', 'string', 'max:100'],
            'country_code' => ['nullable', 'string', 'max:10'],
            'state_province' => ['nullable', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'github_username' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'string', 'max:255'],
            'whatsapp_marketing_consent' => ['nullable', 'boolean'],
        ]);

        $country = trim($request->country);
        $countryCode = strtoupper(trim($request->country_code ?? ''));
        if (empty($countryCode)) {
            $countryCode = match (strtolower($country)) {
                'nepal' => 'NP',
                'india' => 'IN',
                'united states', 'usa', 'us' => 'US',
                'united kingdom', 'uk' => 'GB',
                'australia' => 'AU',
                'canada' => 'CA',
                default => 'NP',
            };
        }

        $normalizedPhone = $this->normalizePhoneNumber($request->contact_number, $countryCode);

        $sameAsPhone = $request->boolean('whatsapp_same_as_phone');
        if ($sameAsPhone) {
            $normalizedWhatsApp = $normalizedPhone;
        } else {
            $normalizedWhatsApp = !empty($request->whatsapp_number)
                ? $this->normalizePhoneNumber($request->whatsapp_number, $countryCode)
                : null;
        }

        $city = trim($request->city);
        $stateProvince = trim($request->state_province ?? '');
        $locationParts = array_filter([$city, $stateProvince, $country]);
        $location = implode(', ', $locationParts);

        $hasMarketingConsent = $request->boolean('whatsapp_marketing_consent');

        $user = User::create([
            'name' => strip_tags(trim($request->name)),
            'email' => strtolower(trim($request->email)),
            'password' => Hash::make($request->password),
            'role' => 'student', // Strictly enforced on server; never assign admin via registration
            'institution' => strip_tags(trim($request->institution)),
            'degree' => strip_tags(trim($request->degree)),
            'current_year' => strip_tags(trim($request->current_year)),
            'contact_number' => $normalizedPhone,
            'whatsapp_number' => $normalizedWhatsApp,
            'country' => $country,
            'country_code' => $countryCode,
            'state_province' => $stateProvince ?: null,
            'city' => $city,
            'location' => $location,
            'github_username' => $request->github_username ? strip_tags(trim($request->github_username)) : null,
            'linkedin_url' => $request->linkedin_url ? strip_tags(trim($request->linkedin_url)) : null,
            'whatsapp_marketing_consent' => $hasMarketingConsent,
            'whatsapp_marketing_consent_at' => $hasMarketingConsent ? now() : null,
            'whatsapp_marketing_consent_version' => $hasMarketingConsent ? 'v1.0' : null,
        ]);

        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Registration verification email failed: ' . $e->getMessage());
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('verification.notice');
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

        // Nepal (+977) default logic
        if (($countryCode === 'NP' || strtolower($countryCode ?? '') === 'nepal') && strlen($digits) === 10 && (str_starts_with($digits, '98') || str_starts_with($digits, '97'))) {
            return '+977' . $digits;
        }

        // India (+91) default logic
        if (($countryCode === 'IN' || strtolower($countryCode ?? '') === 'india') && strlen($digits) === 10 && in_array(substr($digits, 0, 1), ['6', '7', '8', '9'])) {
            return '+91' . $digits;
        }

        if (str_starts_with($digits, '00')) {
            return '+' . substr($digits, 2);
        }

        return '+' . $digits;
    }
}

