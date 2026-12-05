<?php

namespace Tests\Feature;

use App\Models\BloodRequest;
use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Confirms that every main page of the application renders without an error
 * for the role that is allowed to see it, and that the role boundaries hold.
 */
class PageSmokeTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $donor;

    private User $requester;

    private BloodRequest $bloodRequest;

    protected function setUp(): void
    {
        parent::setUp();

        $division = Division::create(['name' => 'Dhaka', 'slug' => 'dhaka']);
        $district = District::create([
            'division_id' => $division->id,
            'name' => 'Dhaka',
            'slug' => 'dhaka',
        ]);
        $upazila = Upazila::create([
            'district_id' => $district->id,
            'name' => 'Mirpur',
            'slug' => 'mirpur',
        ]);

        $this->admin = $this->makeUser('admin@test.com', User::ROLE_ADMIN, $district->id, $upazila->id);
        $this->donor = $this->makeUser('donor@test.com', User::ROLE_DONOR, $district->id, $upazila->id, 'O+');
        $this->requester = $this->makeUser('requester@test.com', User::ROLE_USER, $district->id, $upazila->id);

        $this->bloodRequest = BloodRequest::create([
            'requester_id' => $this->requester->id,
            'patient_name' => 'Test Patient',
            'blood_group' => 'O+',
            'units' => 2,
            'hospital' => 'Dhaka Medical College',
            'location' => 'Mirpur, Dhaka',
            'division_id' => $division->id,
            'district_id' => $district->id,
            'upazila_id' => $upazila->id,
            'contact_number' => '+8801700000000',
            'urgency' => 'Urgent',
            'status' => BloodRequest::STATUS_PENDING,
            'needed_by' => now()->addDays(3)->toDateString(),
            'notes' => 'A test request.',
        ]);
    }

    private function makeUser(string $email, string $role, ?int $districtId = null, ?int $upazilaId = null, ?string $bloodGroup = null): User
    {
        return User::create([
            'name' => 'Test '.ucfirst($role),
            'email' => $email,
            'password' => bcrypt('password'),
            'role' => $role,
            'email_verified_at' => now(),
            'is_approved' => true,
            'is_banned' => false,
            'is_available' => $role === User::ROLE_DONOR,
            'blood_group' => $bloodGroup,
            'division_id' => $districtId,
            'district_id' => $districtId,
            'upazila_id' => $upazilaId,
            'phone' => '+8801700000000',
        ]);
    }

    public static function publicPages(): array
    {
        return [
            'home' => ['/'],
            'about' => ['/about'],
            'donation tips' => ['/donation-tips'],
            'contact' => ['/contact'],
            'login' => ['/login'],
            'register' => ['/register'],
            'forgot password' => ['/forgot-password'],
            'donor search' => ['/donors'],
            'request index' => ['/requests'],
            'health' => ['/health'],
        ];
    }

    /**
     * @dataProvider publicPages
     */
    public function test_public_pages_render(string $path): void
    {
        $this->get($path)->assertOk();
    }

    public function test_guest_is_redirected_from_the_role_dashboards(): void
    {
        foreach (['/dashboard', '/donor', '/my-requests', '/admin'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
    }

    public function test_donor_dashboard_pages_render(): void
    {
        $this->actingAs($this->donor);

        $this->get('/donor')->assertOk();
        $this->get('/donor/requests')->assertOk();
        $this->get('/donor/history')->assertOk();
        $this->get('/donor/profile')->assertOk();
    }

    public function test_requester_dashboard_pages_render(): void
    {
        $this->actingAs($this->requester);

        $this->get('/my-requests')->assertOk();
        $this->get('/requests/create')->assertOk();
        $this->get('/requests/'.$this->bloodRequest->id)->assertOk();
        $this->get('/notifications')->assertOk();
    }

    public function test_admin_dashboard_pages_render(): void
    {
        $this->actingAs($this->admin);

        $this->get('/admin')->assertOk();
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/requests')->assertOk();
    }

    public function test_a_donor_cannot_open_the_admin_dashboard(): void
    {
        $this->actingAs($this->donor);

        $this->get('/admin')->assertForbidden();
    }

    public function test_a_requester_cannot_open_the_donor_dashboard(): void
    {
        $this->actingAs($this->requester);

        $this->get('/donor')->assertForbidden();
    }

    public function test_a_donor_cannot_edit_a_request_they_do_not_own(): void
    {
        $this->actingAs($this->donor);

        $this->get('/requests/'.$this->bloodRequest->id.'/edit')->assertForbidden();
    }

    public function test_the_request_owner_can_open_the_edit_form(): void
    {
        $this->actingAs($this->requester);

        $this->get('/requests/'.$this->bloodRequest->id.'/edit')->assertOk();
    }

    public function test_the_health_endpoint_reports_a_healthy_service(): void
    {
        $this->getJson('/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('database', 'ok');
    }

    public function test_the_location_api_returns_the_nested_bangladesh_data(): void
    {
        $divisions = $this->getJson('/api/locations/divisions')->assertOk()->json('divisions');
        $this->assertNotEmpty($divisions);

        $districts = $this->getJson('/api/locations/districts?division_id='.$divisions[0]['id'])->assertOk()->json('districts');
        $this->assertNotEmpty($districts);

        $upazilas = $this->getJson('/api/locations/upazilas?district_id='.$districts[0]['id'])->assertOk()->json('upazilas');
        $this->assertNotEmpty($upazilas);
    }
}
