<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\OfferLetterSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OfferLetterSettingsController extends Controller
{
    /**
     * Display the offer letter signatory and institutional settings form.
     */
    public function index(): Response
    {
        $settings = OfferLetterSetting::current();

        return Inertia::render('admin/OfferLetterSettings', [
            'settings' => [
                'id' => $settings->id,
                'issuerName' => $settings->issuer_name,
                'signatoryName' => $settings->signatory_name,
                'signatoryDesignation' => $settings->signatory_designation,
                'officialEmail' => $settings->official_email,
                'contactPhone' => $settings->contact_phone,
                'companyAddress' => $settings->company_address,
                'websiteUrl' => $settings->website_url,
                'updatedAt' => $settings->updated_at ? $settings->updated_at->format('M d, Y H:i') : null,
            ],
        ]);
    }

    /**
     * Update the institutional offer letter settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'issuer_name' => 'required|string|max:150',
            'signatory_name' => 'required|string|max:150',
            'signatory_designation' => 'required|string|max:150',
            'official_email' => 'required|email|max:150',
            'contact_phone' => 'nullable|string|max:50',
            'company_address' => 'required|string|max:255',
            'website_url' => 'required|url|max:255',
        ]);

        $settings = OfferLetterSetting::current();
        $settings->update([
            'issuer_name' => $validated['issuer_name'],
            'signatory_name' => $validated['signatory_name'],
            'signatory_designation' => $validated['signatory_designation'],
            'official_email' => $validated['official_email'],
            'contact_phone' => $validated['contact_phone'] ?? null,
            'company_address' => $validated['company_address'],
            'website_url' => $validated['website_url'],
            'updated_by' => $request->user()->id,
        ]);

        AuditLog::log('offer_letter_settings.updated', 'offer_letter_setting', $settings->id, [
            'admin_id' => $request->user()->id,
            'admin_name' => $request->user()->name,
            'settings' => $validated,
        ], $request->user()->id);

        return back()->with('success', 'Offer Letter institutional settings updated successfully.');
    }
}
