<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_is_redirected_to_the_login_page(): void
    {
        $response = $this->get('/role-test/donor-only');

        $response->assertRedirect(route('login'));
    }

    public function test_a_donor_may_reach_a_donor_only_route(): void
    {
        $donor = User::factory()->donor()->create();

        $this->actingAs($donor)->get('/role-test/donor-only')->assertOk();
    }

    public function test_a_requester_may_not_reach_a_donor_only_route(): void
    {
        $requester = User::factory()->create();

        $this->actingAs($requester)->get('/role-test/donor-only')->assertForbidden();
    }

    public function test_a_requester_may_not_reach_an_admin_only_route(): void
    {
        $requester = User::factory()->create();

        $this->actingAs($requester)->get('/role-test/admin-only')->assertForbidden();
    }

    public function test_an_admin_may_reach_every_role_protected_route(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/role-test/donor-only')->assertOk();
        $this->actingAs($admin)->get('/role-test/admin-only')->assertOk();
        $this->actingAs($admin)->get('/role-test/user-only')->assertOk();
    }

    public function test_a_donor_may_not_reach_an_admin_only_route(): void
    {
        $donor = User::factory()->donor()->create();

        $this->actingAs($donor)->get('/role-test/admin-only')->assertForbidden();
    }

    public function test_a_banned_user_is_forbidden(): void
    {
        $donor = User::factory()->donor()->create([
            'is_banned' => true,
            'banned_at' => now(),
        ]);

        $this->actingAs($donor)->get('/role-test/donor-only')->assertForbidden();
    }
}
