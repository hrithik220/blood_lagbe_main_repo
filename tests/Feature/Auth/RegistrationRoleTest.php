<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_registration_screen_offers_both_account_types(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
        $response->assertSee('Requester');
        $response->assertSee('Donor');
        $response->assertSee('name="role"', false);
    }

    public function test_a_visitor_may_register_as_a_requester(): void
    {
        $response = $this->post('/register', [
            'name' => 'Sadia Afrin',
            'email' => 'sadia@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'user',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'sadia@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_USER, $user->role);
        $this->assertTrue($user->isUser());
        $this->assertFalse($user->isDonor());
    }

    public function test_a_visitor_may_register_as_a_donor(): void
    {
        $response = $this->post('/register', [
            'name' => 'Rakibul Islam',
            'email' => 'rakib@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'donor',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'rakib@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_DONOR, $user->role);
        $this->assertTrue($user->isDonor());
    }

    public function test_the_account_type_is_required(): void
    {
        $response = $this->post('/register', [
            'name' => 'No Role',
            'email' => 'norole@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
    }

    public function test_the_admin_role_cannot_be_self_assigned(): void
    {
        $response = $this->post('/register', [
            'name' => 'Sneaky Admin',
            'email' => 'sneaky@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'admin',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'sneaky@example.com']);
    }

    public function test_a_known_email_cannot_be_registered_twice(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->post('/register', [
            'name' => 'Duplicate',
            'email' => 'taken@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'user',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
