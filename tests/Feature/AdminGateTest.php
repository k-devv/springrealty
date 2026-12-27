<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminGateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['auth.admin_emails' => []]);
    }

    public function test_guests_are_sent_to_sign_in(): void
    {
        $this->get('/admin/properties')->assertRedirect(route('login'));
    }

    public function test_signed_in_non_admins_are_forbidden(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin/properties')->assertForbidden();
    }

    public function test_admins_can_enter_the_workspace(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get('/admin/properties')->assertOk()->assertSee('Properties');
    }

    public function test_admin_root_opens_the_development_workspace(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get('/admin')->assertRedirect('/admin/developments');
    }

    public function test_already_signed_in_admin_visiting_login_is_sent_to_developer_workspace(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get('/login')->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_password_login_lands_on_the_admin_workspace(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'password' => 'correct-password']);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'correct-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_sign_in_page_is_available_and_offers_google(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Continue with Google')
            ->assertSee('admin-theme=light', false);
    }
}
