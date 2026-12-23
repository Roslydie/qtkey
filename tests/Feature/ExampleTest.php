<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_the_sitemap_contains_only_indexable_pages(): void
    {
        config(['app.url' => 'https://quicktireandkey.com']);

        $response = $this->get('/sitemap.xml');

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>https://quicktireandkey.com/</loc>', false)
            ->assertSee('<loc>https://quicktireandkey.com/keys</loc>', false)
            ->assertDontSee('/privacy', false)
            ->assertDontSee('/terms', false)
            ->assertDontSee('/car-key-programming', false);

        $this->assertSame(2, substr_count($response->getContent(), '<url>'));
    }

    public function test_unknown_pages_return_a_noindex_not_found_response(): void
    {
        $response = $this->get('/this-page-does-not-exist');

        $response->assertNotFound()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertDontSee('<link rel="canonical"', false);
    }

    public function test_legacy_keys_url_redirects_to_the_canonical_page(): void
    {
        $this->get('/keys.html')
            ->assertRedirect('/keys')
            ->assertStatus(301);
    }

    public function test_page_metadata_uses_the_canonical_domain(): void
    {
        config(['app.url' => 'https://quicktireandkey.com']);

        $response = $this->get('/keys');

        $response->assertOk()
            ->assertSee('<title>Car Keys While You Wait | Quick Tire &amp; Key, Southwest Philadelphia</title>', false)
            ->assertSee('<link rel="canonical" href="https://quicktireandkey.com/keys">', false)
            ->assertSee('og:image:width" content="1200"', false)
            ->assertSee('og:image:height" content="630"', false);
    }
}
