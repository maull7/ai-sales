<?php

namespace Database\Factories;

use App\Models\Funnel;
use App\Models\FunnelPage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<FunnelPage>
 */
class FunnelPageFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->words(2, true);

        return [
            'funnel_id' => Funnel::factory(),
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'position' => 1,
            'content' => [
                'hero_badge' => 'Conversion-ready funnel',
                'hero_title' => fake()->sentence(6),
                'hero_subtitle' => fake()->sentence(10),
                'cta_label' => 'Get started',
            ],
        ];
    }
}
