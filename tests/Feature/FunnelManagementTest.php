<?php

namespace Tests\Feature;

use App\Models\Funnel;
use App\Models\User;
use App\Services\AiSalesPageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FunnelManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_funnel(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('funnels.store'), [
            'product_name' => 'Sales AI Suite',
            'features' => ['Fast setup', 'Lead capture'],
            'name' => 'Main Funnel',
            'headline' => 'Scale your sales pipeline',
            'subheadline' => 'Capture more qualified leads',
            'description' => 'Premium funnel for B2B demo bookings',
            'status' => 'published',
            'style_template' => 'minimalist',
            'cta_label' => 'Book demo',
            'ai_content_json' => json_encode([
                'headline' => 'AI Headline',
                'CTA' => 'AI CTA',
                'benefits' => ['Benefit A'],
            ]),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('funnels', [
            'user_id' => $user->id,
            'name' => 'Main Funnel',
            'status' => 'published',
        ]);
        $this->assertDatabaseHas('sales_pages', [
            'user_id' => $user->id,
            'product_name' => 'Sales AI Suite',
            'style_template' => 'minimalist',
        ]);

        $funnel = Funnel::where('name', 'Main Funnel')->firstOrFail();
        $this->assertNotNull($funnel->pages()->first()?->content['generated'] ?? null);
    }

    public function test_public_route_can_capture_lead_for_published_funnel(): void
    {
        $user = User::factory()->create();
        $funnel = Funnel::factory()->for($user)->published()->create();

        $response = $this->post(route('funnels.public.leads.store', $funnel), [
            'name' => 'Lead Demo',
            'email' => 'lead@example.com',
            'phone' => '08123456789',
            'notes' => 'Interested in enterprise plan',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('leads', [
            'funnel_id' => $funnel->id,
            'email' => 'lead@example.com',
        ]);
    }

    public function test_user_cannot_view_other_users_funnel(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $funnel = Funnel::factory()->for($owner)->create();

        $response = $this->actingAs($other)->get(route('funnels.show', $funnel));

        $response->assertForbidden();
    }

    public function test_user_cannot_regenerate_other_users_funnel_section(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $funnel = Funnel::factory()->for($owner)->create();
        $funnel->pages()->create([
            'title' => 'Landing Page',
            'slug' => 'landing-page',
            'position' => 1,
            'content' => ['generated' => ['headline' => 'Old headline']],
        ]);

        $response = $this->actingAs($other)->postJson(route('funnels.regenerate-section', $funnel), [
            'section' => 'headline',
        ]);

        $response->assertForbidden();
    }

    public function test_regenerate_section_creates_sales_page_revision(): void
    {
        $user = User::factory()->create();
        $funnel = Funnel::factory()->for($user)->create([
            'product_name' => 'AI Product',
            'style_template' => 'minimalist',
        ]);
        $funnel->pages()->create([
            'title' => 'Landing Page',
            'slug' => 'landing-page',
            'position' => 1,
            'content' => ['generated' => ['headline' => 'Old headline', 'CTA' => 'Old CTA']],
        ]);

        $this->mock(AiSalesPageService::class, function ($mock): void {
            $mock->shouldReceive('regenerateSection')
                ->once()
                ->andReturn([
                    'headline' => 'New headline',
                    'CTA' => 'Old CTA',
                ]);
        });

        $response = $this->actingAs($user)->postJson(route('funnels.regenerate-section', $funnel), [
            'section' => 'headline',
            'instruction' => 'Buat lebih premium',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('sales_pages', [
            'user_id' => $user->id,
            'product_name' => 'AI Product',
        ]);
    }
}
