<?php

namespace App\Console\Commands;

use App\Http\Controllers\Public\SeoController;
use App\Services\IndexNowService;
use Illuminate\Console\Command;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate {--indexnow : Notify IndexNow search engines after regenerating the sitemap}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate public/sitemap.xml and public/robots.txt for search engine indexing';

    /**
     * Execute the console command.
     */
    public function handle(SeoController $seoController, IndexNowService $indexNow): int
    {
        $this->info('Generating XML sitemap and robots.txt...');

        // 1. Generate XML Sitemap
        $xml = $seoController->generateSitemapXml();
        $sitemapPath = public_path('sitemap.xml');
        file_put_contents($sitemapPath, $xml);
        $this->info("XML Sitemap written to {$sitemapPath} (" . strlen($xml) . ' bytes).');

        // 2. Generate robots.txt
        $robotsResponse = $seoController->robots();
        $robotsPath = public_path('robots.txt');
        file_put_contents($robotsPath, $robotsResponse->getContent());
        $this->info("robots.txt written to {$robotsPath}.");

        // 3. Optionally notify IndexNow endpoints
        if ($this->option('indexnow')) {
            $urls = [];
            $parsed = @simplexml_load_string($xml);
            if ($parsed !== false && isset($parsed->url)) {
                foreach ($parsed->url as $entry) {
                    $loc = trim((string) ($entry->loc ?? ''));
                    if ($loc !== '') {
                        $urls[] = $loc;
                    }
                }
            }

            $result = $indexNow->submitUrls($urls);
            if ($result['success'] ?? false) {
                $this->info('IndexNow notified for ' . ($result['submitted_count'] ?? 0) . ' URL(s).');
            } else {
                $this->warn('IndexNow notification skipped or failed: ' . implode('; ', $result['errors'] ?? []));
            }
        }

        return Command::SUCCESS;
    }
}
