<?php

namespace Tests\Feature;

use App\Models\AdEvent;
use App\Models\Advertisement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdvertisementTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_advertisement_and_returns_generated_code(): void
    {
        Storage::fake('public');

        $response = $this->postJson('/api/advertisements', [
            'text' => 'Buy our product',
            'image' => UploadedFile::fake()->image('banner.jpg', 300, 250),
            'target_url' => 'https://example.com',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.text', 'Buy our product')
            ->assertJsonPath('data.impressions', 0)
            ->assertJsonPath('data.clicks', 0);

        $ad = Advertisement::sole();
        Storage::disk('public')->assertExists($ad->image_path);

        // The generated "combined advertisement code" is returned to the builder.
        $code = $response->json('data.code');
        $this->assertStringContainsString('ad-'.$ad->id, $code['index_html']);
        $this->assertStringContainsString('scripts.js', $code['index_html']);
        $this->assertStringContainsString("'impression'", $code['scripts_js']);
        $this->assertStringContainsString("'click'", $code['scripts_js']);
    }

    public function test_it_validates_input(): void
    {
        $this->postJson('/api/advertisements', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['text', 'image']);
    }

    public function test_it_tracks_impressions_and_clicks(): void
    {
        Storage::fake('public');
        $ad = Advertisement::create([
            'text' => 'Hello',
            'image_path' => 'ads/test.jpg',
        ]);

        $this->postJson("/api/advertisements/{$ad->id}/events/impression")->assertNoContent();
        $this->postJson("/api/advertisements/{$ad->id}/events/click")->assertNoContent();

        $this->assertDatabaseCount('ad_events', 2);
        $this->assertEquals(1, $ad->events()->where('type', AdEvent::TYPE_IMPRESSION)->count());
        $this->assertEquals(1, $ad->events()->where('type', AdEvent::TYPE_CLICK)->count());
    }

    public function test_it_rejects_unknown_event_types(): void
    {
        $ad = Advertisement::create(['text' => 'Hello', 'image_path' => 'ads/test.jpg']);

        $this->postJson("/api/advertisements/{$ad->id}/events/explode")
            ->assertStatus(422);
    }

    public function test_it_lists_advertisements_with_counts(): void
    {
        $ad = Advertisement::create(['text' => 'Hello', 'image_path' => 'ads/test.jpg']);
        $ad->events()->create(['type' => 'impression']);
        $ad->events()->create(['type' => 'impression']);
        $ad->events()->create(['type' => 'click']);

        $this->getJson('/api/advertisements')
            ->assertOk()
            ->assertJsonPath('data.0.impressions', 2)
            ->assertJsonPath('data.0.clicks', 1);
    }

    public function test_it_serves_the_ad_code_files(): void
    {
        $ad = Advertisement::create(['text' => 'Hello', 'image_path' => 'ads/test.jpg']);

        $this->get("/ads/{$ad->id}/index.html")
            ->assertOk()
            ->assertHeader('Content-Type', 'text/html; charset=UTF-8');

        $this->get("/ads/{$ad->id}/scripts.js")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/javascript');
    }

    public function test_dashboard_renders(): void
    {
        Advertisement::create(['text' => 'Dashboard ad', 'image_path' => 'ads/test.jpg']);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard ad')
            ->assertSee('Advertisement Dashboard');
    }
}
