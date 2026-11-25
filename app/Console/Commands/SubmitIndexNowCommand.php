<?php

namespace App\Console\Commands;

use App\Http\Controllers\Public\SeoController;
use App\Services\IndexNowService;
use Illuminate\Console\Command;

class SubmitIndexNowCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'indexnow:submit
        {--url=* : Specific URLs or paths to submit instead of full sitemap}
        {--dry-run : Validate URLs and print the IndexNow payload without sending}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notify IndexNow-compatible search engines (Bing, Yandex, Naver) of updated public URLs';

    /**
     * Execute the console command.
     */
    public function handle(IndexNowService $indexNow, SeoController $seoController): int
    {
        $urls = array_filter((array) $this->option('url'));

        if (empty($urls)) {
            $this->info('Collecting public URLs from XML sitemap generator...');
            $xml = $seoController->generateSitemapXml();
            $parsed = @simplexml_load_string($xml);
            if ($parsed !== false && isset($parsed->url)) {
                foreach ($parsed->url as $entry) {
                    $loc = trim((string) ($entry->loc ?? ''));
                    if ($loc !== '') {
                        $urls[] = $loc;
                    }
                }
            }
        }

        if (empty($urls)) {
            $this->warn('No URLs found to submit to IndexNow.');
            return Command::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $result = $indexNow->submitUrls($urls, $dryRun);

        if ($dryRun) {
            $this->info('IndexNow dry-run validated ' . ($result['submitted_count'] ?? 0) . ' URL(s).');
            $this->line(json_encode($result['payload'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            return ($result['success'] ?? false) ? Command::SUCCESS : Command::FAILURE;
        }

        if (!empty($result['errors'])) {
            foreach ($result['errors'] as $err) {
                $this->error($err);
            }
            return Command::FAILURE;
        }

        $codes = implode(', ', $result['status_codes'] ?? []);
        $this->info("Submitted {$result['submitted_count']} URL(s) to IndexNow (HTTP status: {$codes}).");

        return Command::SUCCESS;
    }
}
