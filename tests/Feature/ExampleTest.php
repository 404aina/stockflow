<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    // Test 1: Homepage redirects to dashboard
    public function test_homepage_redirects_to_dashboard(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('dashboard'));
    }

    // Test 2: Dashboard loads successfully
    public function test_dashboard_loads_successfully(): void
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(200);
    }
}