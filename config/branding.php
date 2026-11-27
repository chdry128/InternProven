<?php

return [
    /*
    |--------------------------------------------------------------------------
    | InternProven Brand Configuration
    |--------------------------------------------------------------------------
    | Centralized source of truth for platform identity, metadata, and styling.
    */

    'name' => 'InternProven',
    'tagline' => 'Real Experience. Verified Skills.',
    'domain' => env('APP_URL', 'https://internproven.in'),
    'support_email' => 'support@internproven.in',
    'contact_email' => 'contact@internproven.in',

    'issuer' => [
        'name' => 'InternProven',
        'registry_name' => 'INTERNPROVEN ACADEMIC & PROFESSIONAL REGISTRY',
        'authority_title' => 'InternProven Directorate of Academic & Industry Certification',
        'description' => 'Real Experience. Verified Skills. Practical Virtual Internships.',
        'website' => env('APP_URL', 'https://internproven.in'),
        'credential_prefix' => 'IP',
    ],

    'colors' => [
        'navy' => '#142B4A',
        'evergreen' => '#187A63',
        'mint' => '#2ED3B7',
        'background' => '#F5F7FA',
        'surface' => '#FFFFFF',
        'text_primary' => '#172B43',
        'text_secondary' => '#64748B',
        'border' => '#E2E8F0',
    ],

    'assets' => [
        'logo' => '/images/branding/brand-mark.png',
        'logo_white' => '/images/branding/brand-mark-white.png',
        'icon' => '/images/branding/brand-mark.png',
        'monochrome' => '/images/branding/brand-mark.png',
        'mark_png' => '/images/branding/brand-mark.png',
        'mark_white_png' => '/images/branding/brand-mark-white.png',
        'icon_256_png' => '/images/branding/brand-icon-256.png',
        'favicon_svg' => '/favicon.svg',
        'favicon_ico' => '/favicon.ico',
        'og_image' => '/og-image.png',
    ],

    'seo' => [
        'default_title' => 'InternProven — Real Experience. Verified Skills.',
        'default_description' => 'InternProven helps students gain practical internship experience, complete real-world projects, earn verified certificates and build professional portfolios.',
        'og_image' => '/og-image.png',
        'twitter_handle' => '@internproven',
    ],
];
