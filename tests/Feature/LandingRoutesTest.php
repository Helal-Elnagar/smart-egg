<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingRoutesTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_home_route_works(): void
    {
        $response = $this->get(route('landing.home'));
        $response->assertStatus(200);
        $response->assertSee('Welcome');
    }

    public function test_existing_page_route_works(): void
    {
        $response = $this->get(route('landing.page', ['slug' => 'about']));
        $response->assertStatus(200);
        $response->assertSee('About');
    }

    public function test_missing_page_returns_404(): void
    {
        $response = $this->get(route('landing.page', ['slug' => 'missing-page']));
        $response->assertStatus(404);
    }
}
