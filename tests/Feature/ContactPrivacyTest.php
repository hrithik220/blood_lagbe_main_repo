<?php

namespace Tests\Feature;

use App\Models\BloodRequest;
use App\Models\RequestResponse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The phone number of a donor is private until a response is accepted.
 */
class ContactPrivacyTest extends TestCase
{
    use RefreshDatabase;

    private User $donor;

    private User $requester;

    private User $otherRequester;

    private BloodRequest $request;

    protected function setUp(): void
    {
        parent::setUp();

        $this->donor = $this->makeUser('donor@test.com', User::ROLE_DONOR, '+8801700000000');
        $this->requester = $this->makeUser('requester@test.com', User::ROLE_USER);
        $this->otherRequester = $this->makeUser('other@test.com', User::ROLE_USER);

        $this->request = BloodRequest::create([
            'requester_id' => $this->requester->id,
            'patient_name' => 'Test Patient',
            'blood_group' => 'O+',
            'units' => 2,
            'hospital' => 'Dhaka Medical College',
            'location' => 'Mirpur, Dhaka',
            'urgency' => 'Urgent',
            'status' => BloodRequest::STATUS_PENDING,
            'needed_by' => now()->addDays(3)->toDateString(),
            'contact_number' => '+8801700000000',
        ]);
    }

    private function makeUser(string $email, string $role, ?string $phone = null): User
    {
        return User::create([
            'name' => 'Test User',
            'email' => $email,
            'password' => bcrypt('password'),
            'role' => $role,
            'email_verified_at' => now(),
            'is_approved' => true,
            'is_banned' => false,
            'is_available' => $role === User::ROLE_DONOR,
            'phone_visible' => true,
            'blood_group' => $role === User::ROLE_DONOR ? 'O+' : null,
            'phone' => $phone,
        ]);
    }

    public function test_a_signed_in_viewer_cannot_see_the_phone_number_in_the_directory(): void
    {
        $this->actingAs($this->otherRequester);

        $response = $this->get('/donors');

        $response->assertOk();
        $response->assertDontSee($this->donor->phone);
    }

    public function test_a_guest_cannot_see_the_phone_number_in_the_directory(): void
    {
        $response = $this->get('/donors');

        $response->assertOk();
        $response->assertDontSee($this->donor->phone);
    }

    public function test_the_donor_can_see_their_own_phone_number(): void
    {
        $this->actingAs($this->donor);

        $this->get('/donors/'.$this->donor->id)->assertOk()->assertSee($this->donor->phone);
    }

    public function test_a_signed_in_viewer_cannot_see_the_phone_number_on_the_donor_profile(): void
    {
        $this->actingAs($this->otherRequester);

        $this->get('/donors/'.$this->donor->id)->assertOk()->assertDontSee($this->donor->phone);
    }

    public function test_the_phone_number_is_revealed_after_the_response_is_accepted(): void
    {
        RequestResponse::create([
            'blood_request_id' => $this->request->id,
            'donor_id' => $this->donor->id,
            'status' => RequestResponse::STATUS_ACCEPTED,
            'responded_at' => now(),
            'accepted_at' => now(),
        ]);

        // The requester of the accepted request may see the number.
        $this->actingAs($this->requester);
        $this->get('/donors/'.$this->donor->id)->assertOk()->assertSee($this->donor->phone);

        // So may the accepted donor.
        $this->actingAs($this->donor);
        $this->get('/donors/'.$this->donor->id)->assertOk()->assertSee($this->donor->phone);
    }

    public function test_an_unrelated_viewer_still_cannot_see_the_number_after_an_acceptance(): void
    {
        RequestResponse::create([
            'blood_request_id' => $this->request->id,
            'donor_id' => $this->donor->id,
            'status' => RequestResponse::STATUS_ACCEPTED,
            'responded_at' => now(),
            'accepted_at' => now(),
        ]);

        $this->actingAs($this->otherRequester);
        $this->get('/donors/'.$this->donor->id)->assertOk()->assertDontSee($this->donor->phone);
    }

    public function test_an_accepted_response_on_another_request_does_not_leak_the_number(): void
    {
        $otherRequest = BloodRequest::create([
            'requester_id' => $this->otherRequester->id,
            'patient_name' => 'Other Patient',
            'blood_group' => 'O+',
            'units' => 1,
            'hospital' => 'Dhaka Medical College',
            'location' => 'Mirpur, Dhaka',
            'urgency' => 'Normal',
            'status' => BloodRequest::STATUS_PENDING,
            'needed_by' => now()->addDays(3)->toDateString(),
            'contact_number' => '+8801700000000',
        ]);

        RequestResponse::create([
            'blood_request_id' => $otherRequest->id,
            'donor_id' => $this->donor->id,
            'status' => RequestResponse::STATUS_ACCEPTED,
            'responded_at' => now(),
            'accepted_at' => now(),
        ]);

        // The requester of the other request may see the donor's number,
        // because they accepted this donor's offer on their own request.
        $this->actingAs($this->otherRequester);
        $this->get('/donors/'.$this->donor->id)->assertOk()->assertSee($this->donor->phone);

        // The first requester, who did not accept anything, may not.
        $this->actingAs($this->requester);
        $this->get('/donors/'.$this->donor->id)->assertOk()->assertDontSee($this->donor->phone);
    }

    public function test_an_offered_but_not_accepted_response_keeps_the_number_hidden(): void
    {
        RequestResponse::create([
            'blood_request_id' => $this->request->id,
            'donor_id' => $this->donor->id,
            'status' => RequestResponse::STATUS_OFFERED,
            'responded_at' => now(),
        ]);

        $this->actingAs($this->requester);
        $this->get('/donors/'.$this->donor->id)->assertOk()->assertDontSee($this->donor->phone);
    }
}
