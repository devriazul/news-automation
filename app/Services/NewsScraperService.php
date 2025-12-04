<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NewsScraperService
{
    public function syncNews(string $url)
    {
        $apiKey = Setting::where('key', 'openai_api_key')->value('value');

        if (!$apiKey) {
            throw new \Exception('OpenAI API Key not found in settings.');
        }

        // 1. Fetch HTML with User-Agent
        $response = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        ])->get($url);

        if ($response->failed()) {
            throw new \Exception('Failed to fetch URL: ' . $url . ' Status: ' . $response->status());
        }
        $html = $response->body();

        // 2. Clean HTML to reduce tokens
        // Ensure UTF-8 encoding and remove invalid characters
        $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

        // Remove scripts, styles, comments
        $html = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', "", $html);
        $html = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', "", $html);
        $html = preg_replace('/<!--(.*?)-->/s', "", $html);
        
        // Remove all attributes except href and src
        $html = preg_replace('/<([a-z]+)\s+(?:[^>]*?\s+)?(href|src)=([\'"][^\'"]*[\'"])(?:[^>]*?)>/i', '<$1 $2=$3>', $html);
        $html = preg_replace('/<([a-z]+)\s+(?!href|src)[^>]*>/i', '<$1>', $html);

        // Extract relevant tags
        preg_match_all('/<(h[1-6]|p|article|li|a|img)[^>]*>(.*?)<\/\1>|<img[^>]*>/is', $html, $matches);
        $cleanedHtml = implode("\n", array_slice($matches[0], 0, 1000)); // Reduced to 1000 tags
        
        // Truncate to ~25000 chars (safe for context)
        $cleanedHtml = mb_substr($cleanedHtml, 0, 25000, 'UTF-8');

        // 3. Prompt OpenAI
        $prompt = "Analyze the following HTML content from a news website ($url). 
        Extract the 20 latest news articles (from newest to oldest). 
        For each article, provide:
        - title
        - content (summary or full text if available, at least 2 paragraphs)
        - image_url (absolute URL, if relative prepend the base URL)
        - source_url (absolute URL of the article)
        - published_at (YYYY-MM-DD HH:MM:SS, estimate if not found)
        - category (e.g., Politics, Sports, Technology, Business, Entertainment, World)

        Return ONLY a valid JSON array of objects.
        HTML Content:
        $cleanedHtml";

        Log::info("Sending request to OpenAI for URL: $url");

        $response = Http::withToken($apiKey)->timeout(120)->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-3.5-turbo-16k',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful news scraper. Return only valid JSON.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.5,
        ]);

        if ($response->failed()) {
            Log::error('OpenAI API Error: ' . $response->body());
            throw new \Exception('Failed to communicate with OpenAI API: ' . $response->body());
        }

        $content = $response->json('choices.0.message.content');
        $content = str_replace(['```json', '```'], '', $content);
        
        Log::info("OpenAI Response: " . substr($content, 0, 500) . "...");

        $articles = json_decode($content, true);

        if (!is_array($articles)) {
            Log::error("Failed to parse JSON: $content");
            throw new \Exception('Failed to parse OpenAI response. See logs for details.');
        }

        $count = 0;
        foreach ($articles as $articleData) {
            if ($count >= 3) break; // Stop after adding 3 new articles
            if (empty($articleData['title'])) continue;

            // Check if article already exists to skip it and find older ones
            $exists = Article::where('title', $articleData['title'])->exists();
            if ($exists) {
                continue;
            }

            // Handle Category
            $categoryId = null;
            if (!empty($articleData['category'])) {
                $categoryName = ucfirst(strtolower($articleData['category']));
                $category = \App\Models\Category::firstOrCreate(
                    ['slug' => \Illuminate\Support\Str::slug($categoryName)],
                    ['name' => $categoryName]
                );
                $categoryId = $category->id;
            }

            // Handle Image Download
            $localImageUrl = null;
            if (!empty($articleData['image_url'])) {
                try {
                    // Fix relative URLs
                    if (!filter_var($articleData['image_url'], FILTER_VALIDATE_URL)) {
                        $articleData['image_url'] = rtrim($url, '/') . '/' . ltrim($articleData['image_url'], '/');
                    }

                    $imageContent = Http::withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    ])->get($articleData['image_url'])->body();
                    
                    if ($imageContent) {
                        $imageName = 'articles/' . \Illuminate\Support\Str::random(40) . '.jpg';
                        \Illuminate\Support\Facades\Storage::disk('public')->put($imageName, $imageContent);
                        $localImageUrl = asset('storage/' . $imageName);
                    }
                } catch (\Exception $e) {
                    Log::warning("Failed to download image for article: {$articleData['title']} - {$e->getMessage()}");
                    $localImageUrl = $articleData['image_url']; // Fallback to remote URL
                }
            }

            Article::create([
                'title' => $articleData['title'],
                'content' => $articleData['content'] ?? 'No content available.',
                'image_url' => $localImageUrl,
                'source_url' => $articleData['source_url'] ?? $url,
                'published_at' => $articleData['published_at'] ?? now(),
                'category_id' => $categoryId,
            ]);
            
            $count++;
        }

        return $count;
    }
}
