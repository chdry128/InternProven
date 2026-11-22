<?php

namespace App\Console\Commands;

use App\Http\Controllers\Public\SeoController;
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
    protected $description = 'Generate public/sitemap.xml and public/robots.txt for search engine indexing';

    /**
     * Execute the console command.
     */
    public function handle(SeoController $seoController): int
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

        return Command::SUCCESS;
    }
}
