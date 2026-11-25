<?php

namespace App\Services;

use App\Support\CanonicalUrl;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IndexNowService
{
    private const MAX_URLS_PER_BATCH = 10000;

    public function isEnabled(): bool
    {
        return (bool) config('seo.indexnow.enabled', true) && !empty($this->getKey());
    }

    public function getKey(): string
    {
        return trim((string) config('seo.indexnow.key', ''));
    }

    public function getHost(): string
    {
        $host = trim((string) config('seo.indexnow.host', ''));
        if ($host !== '') {
            return $host;
        }

        return (string) (parse_url(CanonicalUrl::base(), PHP_URL_HOST) ?: 'internproven.in');
    }

    public function getEndpoint(): string
    {
        return trim((string) config('seo.indexnow.endpoint', 'https://api.indexnow.org/indexnow'));
    }

    public function getKeyLocation(): string
    {
        return 'https://' . $this->getHost() . '/' . $this->getKey() . '.txt';
    }

    /**
     * Filter and normalize a list of URLs to valid canonical HTTPS URLs on the configured host.
     *
     * @param array<int, string> $urls
     * @return array<int, string>
     */
    public function filterPublicUrls(array $urls): array
    {
        $host = strtolower($this->getHost());
        $filtered = [];

        foreach ($urls as $rawUrl) {
            $url = trim((string) $rawUrl);
            if ($url === '') {
                continue;
            }

            if (str_starts_with($url, '/')) {
                $url = 'https://' . $host . ($url === '/' ? '/' : '/' . ltrim($url, '/'));
            }

            $parts = parse_url($url);
            if (!$parts || empty($parts['scheme']) || empty($parts['host'])) {
                continue;
            }

            if (strtolower($parts['scheme']) !== 'https' || strtolower($parts['host']) !== $host) {
                continue;
            }

            // Strip any fragment before submitting
            $cleanUrl = preg_replace('/#.*$/', '', $url);
            if ($cleanUrl) {
                $filtered[$cleanUrl] = true;
            }
        }

        return array_keys($filtered);
    }

    /**
     * Build the exact JSON payload expected by the IndexNow API.
     *
     * @param array<int, string> $urls
     * @return array<string, mixed>
     */
    public function buildPayload(array $urls): array
    {
        return [
            'host' => $this->getHost(),
            'key' => $this->getKey(),
            'keyLocation' => $this->getKeyLocation(),
            'urlList' => array_values($urls),
        ];
    }

    /**
     * Submit one or more URLs to IndexNow in safe batches.
     *
     * @param array<int, string> $urls
     * @return array<string, mixed>
     */
    public function submitUrls(array $urls, bool $dryRun = false): array
    {
        $cleanUrls = $this->filterPublicUrls($urls);

        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'submitted_count' => 0,
                'urls' => $cleanUrls,
                'status_codes' => [],
                'errors' => ['IndexNow is disabled or missing an API key.'],
            ];
        }

        if (empty($cleanUrls)) {
            return [
                'success' => false,
                'submitted_count' => 0,
                'urls' => [],
                'status_codes' => [],
                'errors' => ['No valid public HTTPS URLs matched host ' . $this->getHost() . '.'],
            ];
        }

        if ($dryRun) {
            return [
                'success' => true,
                'dry_run' => true,
                'submitted_count' => count($cleanUrls),
                'urls' => $cleanUrls,
                'payload' => $this->buildPayload($cleanUrls),
                'status_codes' => [],
                'errors' => [],
            ];
        }

        $endpoint = $this->getEndpoint();
        $statusCodes = [];
        $errors = [];
        $submitted = 0;

        foreach (array_chunk($cleanUrls, self::MAX_URLS_PER_BATCH) as $batch) {
            $payload = $this->buildPayload($batch);
            try {
                $response = Http::timeout(10)
                    ->acceptJson()
                    ->asJson()
                    ->post($endpoint, $payload);

                $status = $response->status();
                $statusCodes[] = $status;

                if ($status >= 200 && $status < 300) {
                    $submitted += count($batch);
                } else {
                    $message = "IndexNow returned HTTP {$status}: " . $response->body();
                    $errors[] = $message;
                    Log::warning($message, ['host' => $this->getHost(), 'batch_size' => count($batch)]);
                }
            } catch (\Throwable $e) {
                $errors[] = $e->getMessage();
                Log::warning('IndexNow submission failed: ' . $e->getMessage(), [
                    'endpoint' => $endpoint,
                    'batch_size' => count($batch),
                ]);
            }
        }

        return [
            'success' => empty($errors) && $submitted > 0,
            'dry_run' => false,
            'submitted_count' => $submitted,
            'urls' => $cleanUrls,
            'status_codes' => $statusCodes,
            'errors' => $errors,
        ];
    }

    /**
     * Convenience wrapper for notifying IndexNow of a single URL update.
     */
    public function submitUrl(string $url, bool $dryRun = false): array
    {
        return $this->submitUrls([$url], $dryRun);
    }
}
