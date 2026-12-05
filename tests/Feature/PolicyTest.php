<?php

namespace Tests\Feature;

use App\Models\BloodRequest;
use App\Models\RequestResponse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class PolicyTest extends TestCase
{
    use RefreshDatabase;

    private function makeRequest(?User $requester = null): BloodRequest
    {
        $this->seedLocations();

        $requester ??= User::factory()->create();

        return BloodRequest::create([
            'requester_id' => $requester->id,
            'patient_name' => 'Patient One',
            'blood_group' => 'O+',
            'units' => 2,
            'hospital' => 'Dhaka Medical College Hospital',
            'location' => 'Shahbagh, Dhaka',
            'urgency' => 'Urgent',
            'needed_by' => now()->addDays(3),
            'contact_number' => '+8801700000000',
            'status' => BloodRequest::STATUS_PENDING,
        ]);
    }

    public function test_a_guest_may_browse_requests_but_not_create_them(): void
    {
        $request = $this->makeRequest();

        $this->assertTrue(Gate::forUser(null)->allows('viewAny', BloodRequest::class));
        $this->assertTrue(Gate::forUser(null)->allows('view', $request));
        $this->assertFalse(Gate::forUser(null)->allows('create', BloodRequest::class));
    }

    public function test_the_requester_may_update_but_another_user_may_not(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $request = $this->makeRequest($owner);

        $this->assertTrue(Gate::forUser($owner)->allows('update', $request));
        $this->assertFalse(Gate::forUser($other)->allows('update', $request));
    }

    public function test_only_the_requester_or_an_admin_may_fulfill_a_request(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $request = $this->makeRequest($owner);

        $this->assertTrue(Gate::forUser($owner)->allows('fulfil', $request));
        $this->assertTrue(Gate::forUser($admin)->allows('fulfil', $request));
        $this->assertFalse(Gate::forUser($other)->allows('fulfil', $request));
    }

    public function test_only_an_admin_may_delete_a_request(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $request = $this->makeRequest($owner);

        $this->assertFalse(Gate::forUser($owner)->allows('delete', $request));
        $this->assertTrue(Gate::forUser($admin)->allows('delete', $request));
    }

    public function test_a_donor_may_respond_to_an_open_request_but_not_their_own(): void
    {
        $owner = User::factory()->create();
        $donor = User::factory()->donor()->create();

        $request = $this->makeRequest($owner);

        $this->assertTrue(Gate::forUser($donor)->allows('respond', $request));

        // The requester is not a donor, so they cannot respond to it.
        $this->assertFalse(Gate::forUser($owner)->allows('respond', $request));
    }

    public function test_a_donor_cannot_respond_to_a_fulfilled_request(): void
    {
        $owner = User::factory()->create();
        $donor = User::factory()->donor()->create();

        $request = $this->makeRequest($owner);
        $request->update(['status' => BloodRequest::STATUS_FULFILLED]);

        $this->assertFalse(Gate::forUser($donor)->allows('respond', $request));
    }

    public function test_only_the_requester_may_accept_a_donor_offer(): void
    {
        $owner = User::factory()->create();
        $donor = User::factory()->donor()->create();
        $stranger = User::factory()->create();

        $request = $this->makeRequest($owner);

        $response = RequestResponse::create([
            'blood_request_id' => $request->id,
            'donor_id' => $donor->id,
            'status' => RequestResponse::STATUS_OFFERED,
        ]);

        $this->assertTrue(Gate::forUser($owner)->allows('accept', $response));
        $this->assertFalse(Gate::forUser($stranger)->allows('accept', $response));
        $this->assertTrue(Gate::forUser($donor)->allows('withdraw', $response));
        $this->assertFalse(Gate::forUser($stranger)->allows('withdraw', $response));
    }

    public function test_only_an_admin_may_manage_users(): void
    {
        $admin = User::factory()->admin()->create();
        $donor = User::factory()->donor()->create();
        $target = User::factory()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($donor)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($admin)->allows('ban', $target));
        $this->assertFalse(Gate::forUser($donor)->allows('ban', $target));
    }

    public function test_an_admin_cannot_ban_their_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertFalse(Gate::forUser($admin)->allows('ban', $admin));
        $this->assertFalse(Gate::forUser($admin)->allows('delete', $admin));
    }

    public function test_only_an_admin_may_approve_donors(): void
    {
        $admin = User::factory()->admin()->create();
        $donor = User::factory()->pendingDonor()->create();
        $otherDonor = User::factory()->donor()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('approve', $donor));
        $this->assertFalse(Gate::forUser($otherDonor)->allows('approve', $donor));
        $this->assertFalse(Gate::forUser($admin)->allows('approve', $admin));
    }

    public function test_named_gates_reflect_the_role(): void
    {
        $admin = User::factory()->admin()->create();
        $donor = User::factory()->donor()->create();
        $requester = User::factory()->create();

        $gate = Gate::class;

        $this->assertTrue($gate::forUser($admin)->allows('manage-users'));
        $this->assertFalse($gate::forUser($donor)->allows('manage-users'));

        $this->assertTrue($gate::forUser($admin)->allows('moderate-requests'));
        $this->assertFalse($gate::forUser($requester)->allows('moderate-requests'));

        $this->assertTrue($gate::forUser($donor)->allows('act-as-donor'));
        $this->assertFalse($gate::forUser($requester)->allows('act-as-donor'));
    }
}
