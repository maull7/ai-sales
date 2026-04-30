<?php

namespace App\Services;

use App\Models\Funnel;
use App\Models\FunnelPage;
use App\Models\SalesPage;
use App\Models\User;
use Illuminate\Support\Str;

class FunnelService
{
    /**
     * @param array{product_name:string,features:array<int,string>,name:string,headline:string,subheadline:string|null,description:string|null,status:string,style_template:string,cta_label:string,ai_content_json?:string|null} $data
     */
    public function create(User $user, array $data): Funnel
    {
        $generatedContent = $this->extractGeneratedContent($data);

        // Auto-fill from AI if not provided
        $headline   = $data['headline']   ?? data_get($generatedContent, 'headline', $data['product_name']);
        $subheadline = $data['subheadline'] ?? data_get($generatedContent, 'subheadline', '');
        $ctaLabel   = $data['cta_label']  ?? data_get($generatedContent, 'cta_primary', data_get($generatedContent, 'CTA', 'Get Started'));
        $name       = $data['name']       ?? $data['product_name'];

        $funnel = $user->funnels()->create([
            'product_name'          => $data['product_name'],
            'features'              => $data['features'],
            'target_audience'       => $data['target_audience'] ?? null,
            'price'                 => $data['price'] ?? null,
            'unique_selling_points' => $data['unique_selling_points'] ?? null,
            'name'                  => $name,
            'slug'                  => Str::slug($name).'-'.Str::lower(Str::random(6)),
            'headline'              => $headline,
            'subheadline'           => $subheadline,
            'description'           => $data['description'] ?? null,
            'status'                => $data['status'],
            'style_template'        => $data['style_template'],
            'cta_label'             => $ctaLabel,
            'published_at'          => $data['status'] === 'published' ? now() : null,
        ]);

        $funnel->pages()->create([
            'title' => 'Landing Page',
            'slug' => 'landing-page',
            'position' => 1,
            'content' => [
                'hero_badge' => 'High-converting funnel',
                'hero_title' => $headline,
                'hero_subtitle' => $subheadline,
                'cta_label' => $ctaLabel,
                'style_template' => $data['style_template'],
                'benefits' => $data['features'],
                'generated' => $generatedContent,
            ],
        ]);

        $this->storeSalesPageRevision($funnel, $user, $data, $generatedContent);

        return $funnel->load(['pages', 'leads']);
    }

    /**
     * @param array{product_name:string,features:array<int,string>,name:string,headline:string,subheadline:string|null,description:string|null,status:string,style_template:string,cta_label:string,ai_content_json?:string|null} $data
     */
    public function update(Funnel $funnel, array $data): Funnel
    {
        $generatedContent = $this->extractGeneratedContent($data);

        $headline    = $data['headline']    ?? data_get($generatedContent, 'headline', $funnel->headline);
        $subheadline = $data['subheadline'] ?? data_get($generatedContent, 'subheadline', $funnel->subheadline);
        $ctaLabel    = $data['cta_label']   ?? data_get($generatedContent, 'cta_primary', data_get($generatedContent, 'CTA', $funnel->cta_label));

        $funnel->update([
            'product_name'          => $data['product_name'],
            'features'              => $data['features'],
            'target_audience'       => $data['target_audience'] ?? null,
            'price'                 => $data['price'] ?? null,
            'unique_selling_points' => $data['unique_selling_points'] ?? null,
            'name'                  => $data['name'] ?? $data['product_name'],
            'headline'              => $headline,
            'subheadline'           => $subheadline,
            'description'           => $data['description'] ?? null,
            'status'                => $data['status'],
            'style_template'        => $data['style_template'],
            'cta_label'             => $ctaLabel,
            'published_at'          => $data['status'] === 'published'
                ? ($funnel->published_at ?? now())
                : null,
        ]);

        $generatedContent = $this->extractGeneratedContent($data);

        $funnel->pages()->where('slug', 'landing-page')->update([
            'content' => [
                'hero_badge' => 'High-converting funnel',
                'hero_title' => $headline,
                'hero_subtitle' => $subheadline,
                'cta_label' => $ctaLabel,
                'style_template' => $data['style_template'],
                'benefits' => $data['features'],
                'generated' => $generatedContent,
            ],
        ]);

        $this->storeSalesPageRevision($funnel, $funnel->user, $data, $generatedContent);

        return $funnel->load(['pages', 'leads']);
    }

    /**
     * @return array{funnelCount:int,publishedCount:int,leadCount:int,conversionRate:float}
     */
    public function metricsFor(User $user): array
    {
        $funnelCount = $user->funnels()->count();
        $publishedCount = $user->funnels()->where('status', 'published')->count();
        $leadCount = $user->funnels()->withCount('leads')->get()->sum('leads_count');
        $conversionRate = $funnelCount > 0 ? round(($publishedCount / $funnelCount) * 100, 1) : 0.0;

        return compact('funnelCount', 'publishedCount', 'leadCount', 'conversionRate');
    }

    /**
     * @return array<int, Funnel>
     */
    public function recentFunnels(User $user): array
    {
        return $user->funnels()
            ->withCount('leads')
            ->latest()
            ->take(5)
            ->get()
            ->all();
    }

    /**
     * @param array{ai_content_json?:string|null} $data
     * @return array<string, mixed>|null
     */
    private function extractGeneratedContent(array $data): ?array
    {
        $raw = $data['ai_content_json'] ?? null;

        if (! is_string($raw) || trim($raw) === '') {
            return null;
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * @param array{
     *   product_name:string,
     *   features:array<int,string>,
     *   name:string,
     *   headline:string,
     *   subheadline:string|null,
     *   description:string|null,
     *   status:string,
     *   style_template:string,
     *   cta_label:string
     * } $data
     * @param array<string, mixed>|null $generatedContent
     */
    private function storeSalesPageRevision(Funnel $funnel, User $user, array $data, ?array $generatedContent): void
    {
        SalesPage::create([
            'user_id' => $user->id,
            'product_name' => $data['product_name'],
            'style_template' => $data['style_template'],
            'input_data' => array_merge($data, [
                'funnel_id' => $funnel->id,
            ]),
            'content_json' => $generatedContent ?? [
                'headline' => $data['headline'] ?? $data['product_name'],
                'subheadline' => $data['subheadline'] ?? '',
                'benefits' => $data['features'],
                'features' => $data['features'],
                'CTA' => $data['cta_label'] ?? 'Get Started',
            ],
        ]);
    }
}
