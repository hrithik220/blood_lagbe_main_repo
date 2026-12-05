<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoAccountSeeder;
use Database\Seeders\LocationSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The demo accounts that the README advertises must exist and must work.
 */
class DemoAccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LocationSeeder::class);
        $this->seed(UserSeeder::class);
        $this->seed(DemoAccountSeeder::class);
    }

    public function test_the_five_demo_accounts_exist(): void
    {
        foreach (DemoAccountSeeder::DEMO_ACCOUNTS as $account) {
            $this->assertDatabaseHas('users', [
                'email' => $account['email'],
                'role' => $account['role'],
            ]);
        }
    }

    public function test_the_demo_accounts_have_the_expected_roles(): void
    {
        $roles = User::whereIn('email', array_column(DemoAccountSeeder::DEMO_ACCOUNTS, 'email'))
            ->pluck('role')
            ->all();

        $this->assertContains('admin', $roles);
        $this->assertSame(2, count(array_filter($roles, fn ($role) => $role === 'donor')));
        $this->assertSame(2, count(array_filter($roles, fn ($role) => $role === 'user')));
    }

    /**
     * @dataProvider demoEmails
     */
    public function test_a_demo_account_can_sign_in(string $email): void
    {
        $response = $this->post('/login', [
            'email' => $email,
            'password' => DemoAccountSeeder::DEMO_PASSWORD,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    /**
     * @return array<string, array<int, string>>
     */
    public static function demoEmails(): array
    {
        $cases = [];

        foreach (DemoAccountSeeder::DEMO_ACCOUNTS as $account) {
            $cases[$account['email']] = [$account['email']];
        }

        return $cases;
    }

    public function test_the_demo_accounts_reach_their_own_dashboard(): void
    {
        $admin = User::where('email', 'admin@bloodlagbe.test')->firstOrFail();
        $this->actingAs($admin);
        $this->get('/admin')->assertOk();

        $donor = User::where('email', 'donor@bloodlagbe.test')->firstOrFail();
        $this->actingAs($donor);
        $this->get('/donor')->assertOk();

        $requester = User::where('email', 'requester@bloodlagbe.test')->firstOrFail();
        $this->actingAs($requester);
        $this->get('/my-requests')->assertOk();
    }

    public function test_the_login_page_shows_the_demo_credentials(): void
    {
        $response = $this->get('/login');

        $response->assertOk();

        foreach (DemoAccountSeeder::DEMO_ACCOUNTS as $account) {
            $response->assertSee($account['email']);
        }

        $response->assertSee(DemoAccountSeeder::DEMO_PASSWORD);
    }

    public function test_the_seeder_is_skipped_when_users_already_exist(): void
    {
        $before = User::count();

        $this->artisan('db:seed-if-empty', ['--force' => true])->assertSuccessful();

        $this->assertSame($before, User::count());
    }
}
