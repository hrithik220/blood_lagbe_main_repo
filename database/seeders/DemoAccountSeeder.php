<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds the five ready-to-use demo accounts.
 *
 * These accounts exist so that a reviewer can sign in without registering,
 * and so that the login page can advertise them. Every one of them uses the
 * same simple password.
 */
class DemoAccountSeeder extends Seeder
{
    /**
     * The password shared by every demo account.
     */
    public const DEMO_PASSWORD = 'password';

    /**
     * The demo accounts, in the order they appear on the login page.
     *
     * @var array<int, array<string, string>>
     */
    public const DEMO_ACCOUNTS = [
        [
            'email' => 'admin@bloodlagbe.test',
            'name' => 'Admin',
            'role' => User::ROLE_ADMIN,
            'description' => 'Full access: statistics, approvals, user and request moderation.',
        ],
        [
            'email' => 'donor@bloodlagbe.test',
            'name' => 'Donor',
            'role' => User::ROLE_DONOR,
            'description' => 'Donor profile, availability toggle, matching requests and donation history.',
        ],
        [
            'email' => 'donor2@bloodlagbe.test',
            'name' => 'Donor (second)',
            'role' => User::ROLE_DONOR,
            'description' => 'A second donor, based in Chattogram.',
        ],
        [
            'email' => 'requester@bloodlagbe.test',
            'name' => 'Requester',
            'role' => User::ROLE_USER,
            'description' => 'Publishes blood requests and manages the responses they receive.',
        ],
        [
            'email' => 'requester2@bloodlagbe.test',
            'name' => 'Requester (second)',
            'role' => User::ROLE_USER,
            'description' => 'A second requester, with their own set of requests.',
        ],
    ];

    public function run(): void
    {
        $dhaka = Division::where('slug', 'dhaka')->first();
        $chattogram = Division::where('slug', 'chattogram')->first();

        $districts = District::when(
            $dhaka,
            fn ($query) => $query->where('division_id', $dhaka->id)
        )->first();

        $chattogramDistrict = District::when(
            $chattogram,
            fn ($query) => $query->where('division_id', $chattogram->id)
        )->first();

        $upazila = $districts
            ? Upazila::where('district_id', $districts->id)->first()
            : null;

        // The admin and the first donor are based in Dhaka.
        $this->upsertDemoUser(
            self::DEMO_ACCOUNTS[0],
            $dhaka?->id,
            $districts?->id,
            $upazila?->id,
            ['O+', '+8801700000000', null],
        );

        $this->upsertDemoUser(
            self::DEMO_ACCOUNTS[1],
            $dhaka?->id,
            $districts?->id,
            $upazila?->id,
            ['A+', '+8801711111111', now()->subDays(200)],
        );

        // The second donor is based in Chattogram.
        $this->upsertDemoUser(
            self::DEMO_ACCOUNTS[2],
            $chattogram?->id,
            $chattogramDistrict?->id,
            null,
            ['O-', '+8801722222222', null],
        );

        // The requesters do not donate, so they have no blood group.
        $this->upsertDemoUser(
            self::DEMO_ACCOUNTS[3],
            $dhaka?->id,
            $districts?->id,
            $upazila?->id,
            [null, '+8801733333333', null],
        );

        $this->upsertDemoUser(
            self::DEMO_ACCOUNTS[4],
            $dhaka?->id,
            $districts?->id,
            $upazila?->id,
            [null, '+8801744444444', null],
        );
    }

    /**
     * Create or refresh a single demo account.
     *
     * @param  array<string, string>  $account
     * @param  array<int, string|null>  $profile  blood group, phone, last donation date
     */
    private function upsertDemoUser(
        array $account,
        ?int $divisionId,
        ?int $districtId,
        ?int $upazilaId,
        array $profile
    ): void {
        [$bloodGroup, $phone, $lastDonation] = $profile;

        User::updateOrCreate(
            ['email' => $account['email']],
            [
                'name' => $account['name'],
                'password' => Hash::make(self::DEMO_PASSWORD),
                'email_verified_at' => now(),
                'role' => $account['role'],
                'is_approved' => true,
                'is_banned' => false,
                'is_available' => $account['role'] === User::ROLE_DONOR,
                'phone_visible' => $account['role'] === User::ROLE_DONOR,
                'blood_group' => $bloodGroup,
                'division_id' => $divisionId,
                'district_id' => $districtId,
                'upazila_id' => $upazilaId,
                'phone' => $phone,
                'last_donation_date' => $lastDonation,
                'address' => 'Dhaka, Bangladesh',
            ]
        );
    }
}
