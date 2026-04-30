<?php

namespace Database\Seeders;

use App\Models\Funnel;
use App\Models\FunnelPage;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;

class FunnelSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create([
            'name' => 'Sales Admin',
            'email' => 'admin@sales-ai.test',
        ]);

        $funnels = Funnel::factory()
            ->count(2)
            ->for($user)
            ->published()
            ->create();

        $funnels->each(function (Funnel $funnel): void {
            FunnelPage::factory()->for($funnel)->create([
                'position' => 1,
                'title' => 'Main Landing Page',
                'slug' => 'main-landing-page',
            ]);

            Lead::factory()->count(4)->for($funnel)->create();
        });
    }
}
