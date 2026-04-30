<?php

namespace Database\Factories;

use App\Models\Funnel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Funnel>
 */
class FunnelFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->company().' Funnel';

        return [
            'user_id' => User::factory(),
            'name' => $name,
            'product_name' => fake()->words(2, true),
            'features' => [fake()->sentence(3), fake()->sentence(3)],
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(6)),
            'status' => 'draft',
            'headline' => fake()->sentence(6),
            'subheadline' => fake()->sentence(10),
            'description' => fake()->paragraph(),
            'style_template' => 'minimalist',
            'cta_label' => 'Book a demo',
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (): array => [
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}
