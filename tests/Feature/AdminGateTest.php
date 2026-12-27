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

    public function test_admin_root_opens_the_property_workspace(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get('/admin')->assertRedirect('/admin/properties');
    }

    public function test_sign_in_page_is_available_and_offers_google(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Continue with Google')
            ->assertSee('admin-theme=light', false);
    }
}
