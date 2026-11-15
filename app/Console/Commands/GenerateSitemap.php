<?php

namespace App\Console\Commands;

use App\Models\Certificate;
use App\Models\Internship;
use App\Models\SkillPassportSetting;
use Illuminate\Console\Command;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate public/sitemap.xml for SEO search engine indexing';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $urls = [];

        // 1. Public Homepage
        $urls[] = [
            'loc' => url('/'),
            'lastmod' => now()->toDateString(),
            'changefreq' => 'daily',
            'priority' => '1.0',
        ];

        // 2. Published Internships
        $internships = Internship::whereNotNull('slug')->get();
        foreach ($internships as $internship) {
            $urls[] = [
                'loc' => url("/internships/{$internship->slug}"),
                'lastmod' => $internship->updated_at ? $internship->updated_at->toDateString() : now()->toDateString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        // 3. Enabled Public Skill Passports
        $passports = SkillPassportSetting::where('public_profile_enabled', true)
            ->whereNotNull('public_slug')
            ->get();
        foreach ($passports as $passport) {
            $urls[] = [
                'loc' => url("/student/{$passport->public_slug}"),
                'lastmod' => $passport->updated_at ? $passport->updated_at->toDateString() : now()->toDateString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        }

        // 4. Valid Certificates (if <= 100 to prevent oversized sitemaps)
        $certCount = Certificate::count();
        if ($certCount <= 100) {
            $certificates = Certificate::all();
            foreach ($certificates as $cert) {
                $urls[] = [
                    'loc' => url("/verify/{$cert->credential_id}"),
                    'lastmod' => $cert->updated_at ? $cert->updated_at->toDateString() : now()->toDateString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.5',
                ];
            }
        }

        // Compile XML
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($urls as $u) {
            $xml .= '  <url>' . PHP_EOL;
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . '</loc>' . PHP_EOL;
            $xml .= '    <lastmod>' . $u['lastmod'] . '</lastmod>' . PHP_EOL;
            $xml .= '    <changefreq>' . $u['changefreq'] . '</changefreq>' . PHP_EOL;
            $xml .= '    <priority>' . $u['priority'] . '</priority>' . PHP_EOL;
            $xml .= '  </url>' . PHP_EOL;
        }

        $xml .= '</urlset>' . PHP_EOL;

        $targetPath = public_path('sitemap.xml');
        file_put_contents($targetPath, $xml);

        $this->info("Sitemap generated successfully at {$targetPath} with " . count($urls) . ' URLs.');

        return Command::SUCCESS;
    }
}

