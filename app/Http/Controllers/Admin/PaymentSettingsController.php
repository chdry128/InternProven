<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PaymentSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PaymentSettingsController extends Controller
{
    /**
     * Display the global QR payment settings console.
     */
    public function index(): Response
    {
        $settings = PaymentSetting::getSettings();

        return Inertia::render('admin/PaymentSettings', [
            'settings' => [
                'id' => $settings->id,
                'paymentMethodEnabled' => (bool) $settings->payment_method_enabled,
                'merchantName' => $settings->merchant_name,
                'providerName' => $settings->provider_name,
                'accountInformation' => $settings->account_information,
                'qrImagePath' => $settings->qr_image_path,
                'qrImageUrl' => $settings->qr_image_url,
                'paymentInstructions' => $settings->payment_instructions,
                'updatedAt' => $settings->updated_at?->format('M d, Y h:i A'),
            ],
        ]);
    }

    /**
     * Update global payment settings and/or upload a new QR code image.
     */
    public function update(Request $request): RedirectResponse
    {
        $settings = PaymentSetting::getSettings();

        $validated = $request->validate([
            'merchant_name' => 'required|string|max:255',
            'provider_name' => 'required|string|max:255',
            'account_information' => 'nullable|string|max:255',
            'payment_instructions' => 'required|string|max:2000',
            'payment_method_enabled' => 'nullable|boolean',
            'qr_image' => 'nullable|file|mimes:png,jpg,jpeg,webp|max:5120',
        ]);

        $updateData = [
            'merchant_name' => strip_tags($validated['merchant_name']),
            'provider_name' => strip_tags($validated['provider_name']),
            'account_information' => isset($validated['account_information']) ? strip_tags($validated['account_information']) : null,
            'payment_instructions' => strip_tags($validated['payment_instructions']),
            'payment_method_enabled' => $request->boolean('payment_method_enabled'),
            'updated_by' => $request->user()->id,
        ];

        // Handle QR image upload if provided
        if ($request->hasFile('qr_image')) {
            $file = $request->file('qr_image');

            // Block script/executable extensions
            $blockedExtensions = ['php', 'phtml', 'exe', 'sh', 'bat', 'js', 'html', 'htm', 'py', 'cmd', 'vbs', 'dll'];
            $extension = strtolower($file->getClientOriginalExtension());
            if (in_array($extension, $blockedExtensions)) {
                abort(422, 'Invalid file format.');
            }

            // MIME check
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $actualMime = finfo_file($finfo, $file->path());
                finfo_close($finfo);

                if (!in_array($actualMime, ['image/png', 'image/jpeg', 'image/webp'])) {
                    abort(422, 'Uploaded file is not a valid image.');
                }
            }

            // Store on public disk
            $oldPath = $settings->qr_image_path;
            $newPath = $file->store('payment', 'public');
            $updateData['qr_image_path'] = $newPath;

            // Delete old file if existed and distinct
            if ($oldPath && $oldPath !== $newPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $settings->update($updateData);

        AuditLog::log('payment_settings.updated', 'payment_setting', $settings->id, [
            'merchant_name' => $settings->merchant_name,
            'provider_name' => $settings->provider_name,
            'enabled' => $settings->payment_method_enabled,
            'has_qr' => !empty($settings->qr_image_path),
        ], $request->user()->id);

        return redirect()->back()->with('success', 'Global payment settings and QR configuration updated successfully.');
    }
}

