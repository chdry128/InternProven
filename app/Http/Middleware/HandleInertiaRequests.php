<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ?: $request->session()->get('user'),
            ],
            'unreadNotificationsCount' => fn () => $request->user()
                ? \App\Models\Notification::where('user_id', $request->user()->id)->where('is_read', false)->count()
                : 0,
            'brand' => [
                'name' => config('branding.name', 'InternProven'),
                'tagline' => config('branding.tagline', 'Real Experience. Verified Skills.'),
                'domain' => config('branding.domain', 'https://internproven.in'),
                'support_email' => config('branding.support_email', 'support@internproven.in'),
                'contact_email' => config('branding.contact_email', 'contact@internproven.in'),
            ],
            'flash' => [
                'message' => fn () => $request->session()->get('message'),
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'status' => fn () => $request->session()->get('status'),
            ],
        ];
    }
}
