<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_disabled_demo_hides_button_and_blocks_requests(): void
    {
        config(['demo.user_id' => 0]);
        $this->get('/login')->assertOk()->assertDontSee('Try Demo');
        $this->post('/demo')->assertNotFound();
        $this->assertGuest();
    }

    public function test_button_logs_in_only_the_configured_demo_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $demo = User::factory()->create(['role' => 'demo']);
        config(['demo.user_id' => $demo->id]);

        $this->get('/login')->assertSee('Try Demo');
        $this->post('/demo', ['id' => $admin->id, 'role' => 'admin'])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('stockflow_demo', true);
        $this->assertAuthenticatedAs($demo);
        $this->get('/dashboard')->assertOk();
        $this->get('/products')->assertOk();
        $this->get('/transactions')->assertOk();
        $this->post('/products', [])->assertForbidden();
        $this->post('/stock', [])->assertForbidden();
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_account_cannot_be_used_as_demo(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        config(['demo.user_id' => $admin->id]);
        $this->post('/demo')->assertSessionHasErrors('demo');
        $this->assertGuest();
    }

    public function test_missing_account_cannot_start_demo(): void
    {
        config(['demo.user_id' => 9999]);
        $this->post('/demo')->assertSessionHasErrors('demo');
        $this->assertGuest();
    }

    public function test_turning_off_demo_ends_an_existing_demo_session(): void
    {
        $demo = User::factory()->create(['role' => 'demo']);
        config(['demo.user_id' => $demo->id]);
        $this->post('/demo')->assertRedirect(route('dashboard'));
        config(['demo.user_id' => 0]);
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_promoting_account_ends_public_session_before_any_write(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        config(['demo.user_id' => $user->id]);
        $this->actingAs($user)->withSession(['stockflow_demo' => true])
            ->post('/stock')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
