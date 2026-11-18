<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebsiteAnalysisService
{
    /**
     * Safely fetch publicly accessible website data.
     */
    public function analyze(string $url): ?array
    {
        if (empty($url)) {
            return null;
        }

        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
            $url = 'https://' . $url;
        }

        try {
            $response = Http::timeout(6)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 (Compatible; B2BLeadEngine/1.0)',
                    'Accept' => 'text/html,application/xhtml+xml',
                ])
                ->get($url);

            if (!$response->successful()) {
                return null;
            }

            $html = $response->body();

            // Extract title
            $title = '';
            if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $matches)) {
                $title = trim(strip_tags($matches[1]));
            }

            // Extract meta description
            $description = '';
            if (preg_match('/<meta[^>]+name=["\']description["\'][^>]+content=["\'](.*?)["\']/is', $html, $matches)) {
                $description = trim(strip_tags($matches[1]));
            } elseif (preg_match('/<meta[^>]+content=["\'](.*?)["\'][^>]+name=["\']description["\']/is', $html, $matches)) {
                $description = trim(strip_tags($matches[1]));
            }

            // Clean body content for text snippet
            $cleanText = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $html);
            $cleanText = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', '', $cleanText);
            $cleanText = strip_tags($cleanText);
            $cleanText = preg_replace('/\s+/', ' ', $cleanText);
            $cleanText = trim(substr($cleanText, 0, 1000));

            return [
                'url' => $url,
                'title' => $title,
                'description' => $description,
                'text' => $cleanText,
            ];
        } catch (\Exception $e) {
            Log::info("Website analysis skipped for {$url}: " . $e->getMessage());
            return null;
        }
    }
}
