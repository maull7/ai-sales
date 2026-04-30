<?php

namespace App\Services;

use App\Exceptions\RateLimitException;
use App\Models\SalesPage;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class AiSalesPageService
{
    private int $timeout;

    public function __construct()
    {
        $this->timeout = (int) config('ai.timeout', 30);
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function generateSalesPage(array $input, ?int $userId = null): SalesPage
    {
        $json = $this->generateContent($input);

        return SalesPage::create([
            'user_id'      => $userId,
            'product_name' => $input['product_name'] ?? null,
            'style_template' => $input['style_template'] ?? 'minimalist',
            'input_data'   => $input,
            'content_json' => $json,
        ]);
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function generateContent(array $input): array
    {
        $prompt = $this->buildPrompt($input);
        $raw    = $this->callWithFallback($prompt);
        return $this->parseJson($raw);
    }

    /**
     * @param  array<string, mixed>  $existingContent
     * @return array<string, mixed>
     */
    public function regenerateSection(array $existingContent, string $section, ?string $instruction = null): array
    {
        $section = match ($section) {
            'headline', 'subheadline', 'benefits', 'features', 'price', 'CTA',
            'testimonial', 'faq', 'social_proof', 'navbar', 'footer' => $section,
            default => throw new RuntimeException('Section is not supported.'),
        };

        $content = json_encode($existingContent, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        $extraInstruction = $instruction ? "Additional instruction: {$instruction}\n" : '';

        $prompt = <<<PROMPT
You are a senior direct-response copywriter.
Rewrite ONLY this section: {$section}
Return ONLY valid JSON with exactly one key: {$section}
Keep the same language and tone as the original.
{$extraInstruction}
Existing content:
{$content}
PROMPT;

        $raw = $this->callWithFallback($prompt);
        $json = $this->parseJson($raw);

        if (! array_key_exists($section, $json)) {
            throw new RuntimeException('AI response does not contain requested section.');
        }

        $existingContent[$section] = $json[$section];

        return $existingContent;
    }

    // -------------------------------------------------------------------------

    /**
     * Try Groq first; if it hits a rate-limit (429) or is unconfigured, fall back to Gemini.
     */
    private function callWithFallback(string $prompt): string
    {
        $groqKey = config('ai.groq.api_key', '');

        if ($groqKey !== '') {
            try {
                return $this->callGroq($prompt);
            } catch (\Throwable) {
                // fall through to Gemini on any error (timeout, rate limit, etc.)
            }
        }

        return $this->callGemini($prompt);
    }

    private function callGroq(string $prompt): string
    {
        try {
            $response = Http::withToken(config('ai.groq.api_key'))
                ->timeout($this->timeout)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model'    => 'llama-3.3-70b-versatile',
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                ]);

            if ($response->status() === 429) {
                throw new RateLimitException('Groq rate limit reached.');
            }

            $response->throw();

            return $response->json('choices.0.message.content', '');
        } catch (RateLimitException $e) {
            throw $e;
        } catch (ConnectionException $e) {
            throw new RuntimeException('Groq connection error: '.$e->getMessage(), 0, $e);
        } catch (RequestException $e) {
            throw new RuntimeException('Groq request failed: '.$e->getMessage(), 0, $e);
        }
    }

    private function callGemini(string $prompt): string
    {
        $model = 'gemini-2.0-flash';
        $url   = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=".config('ai.gemini.api_key');

        try {
            $response = Http::timeout($this->timeout)
                ->post($url, [
                    'contents' => [['parts' => [['text' => $prompt]]]],
                ])
                ->throw();

            return $response->json('candidates.0.content.parts.0.text', '');
        } catch (ConnectionException $e) {
            throw new RuntimeException('Gemini connection error: '.$e->getMessage(), 0, $e);
        } catch (RequestException $e) {
            throw new RuntimeException('Gemini request failed: '.$e->getMessage(), 0, $e);
        }
    }

    private function buildPrompt(array $input): string
    {
        $data = json_encode([
            'product_name'          => $input['product_name'] ?? '',
            'description'           => $input['description'] ?? '',
            'features'              => $input['features'] ?? [],
            'target_audience'       => $input['target_audience'] ?? '',
            'price'                 => $input['price'] ?? '',
            'unique_selling_points' => $input['unique_selling_points'] ?? [],
            'style_template'        => $input['style_template'] ?? 'minimalist',
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return <<<PROMPT
You are a senior direct-response copywriter. Convert the product data below into a complete, high-converting sales page in JSON format.

Return ONLY valid JSON with this exact structure:
{
  "navbar": {
    "brand": "Brand name",
    "links": ["Features", "Pricing", "Testimonials", "FAQ"]
  },
  "headline": "Main hero headline",
  "subheadline": "Supporting subheadline",
  "cta_primary": "Primary CTA button text",
  "benefits": ["benefit 1", "benefit 2", "benefit 3", "benefit 4", "benefit 5"],
  "features": [
    {"title": "Feature name", "description": "Short description", "icon": "⚡"},
    {"title": "Feature name", "description": "Short description", "icon": "🎯"}
  ],
  "social_proof": {
    "stat1": {"value": "10,000+", "label": "Happy customers"},
    "stat2": {"value": "98%", "label": "Satisfaction rate"},
    "stat3": {"value": "4.9/5", "label": "Average rating"}
  },
  "testimonials": [
    {"quote": "...", "name": "Full Name", "role": "Job Title, Company", "avatar": "FN"},
    {"quote": "...", "name": "Full Name", "role": "Job Title, Company", "avatar": "FN"}
  ],
  "price": {
    "amount": "Rp 299.000",
    "period": "/bulan",
    "original": "Rp 599.000",
    "badge": "Hemat 50%",
    "includes": ["item 1", "item 2", "item 3"]
  },
  "faq": [
    {"question": "...", "answer": "..."},
    {"question": "...", "answer": "..."},
    {"question": "...", "answer": "..."}
  ],
  "footer": {
    "tagline": "Short brand tagline",
    "links": ["Privacy Policy", "Terms of Service", "Contact"],
    "copyright": "© 2025 Brand Name. All rights reserved."
  },
  "CTA": "Final CTA button text",
  "testimonial": {"quote": "...", "name": "...", "role": "..."}
}

Use the same language as the product data (Indonesian if data is in Indonesian).
Make all content realistic, persuasive, and specific to the product.
If target_audience is provided, tailor all copy to that audience.
If price is provided, use it in the pricing section.
If unique_selling_points are provided, highlight them prominently in benefits and hero copy.

Product data:
{$data}
PROMPT;
    }

    /**
     * Strip markdown fences and decode JSON safely.
     *
     * @return array<string, mixed>
     * @throws RuntimeException
     */
    private function parseJson(string $raw): array
    {
        $clean = preg_replace('/^```(?:json)?\s*/i', '', trim($raw));
        $clean = preg_replace('/\s*```$/', '', $clean);

        $decoded = json_decode($clean, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            throw new RuntimeException('Failed to parse AI response as JSON: '.json_last_error_msg());
        }

        return $decoded;
    }
}
