<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds the bulk demo data: around thirty donors spread across the
 * divisions, and a handful of additional requesters.
 *
 * The five ready-to-use demo logins live in DemoAccountSeeder.
 */
class UserSeeder extends Seeder
{
    /** Realistic Bangladeshi names, cycled through when building donors. */
    private const NAMES = [
        'Rakibul Islam', 'Nusrat Jahan', 'Tanvir Ahmed', 'Farhana Akter', 'Imran Hossain',
        'Sadia Islam', 'Mehedi Hasan', 'Tahmina Sultana', 'Shahriar Kabir', 'Ruma Khatun',
        'Sabbir Ahmed', 'Nabila Chowdhury', 'Jashim Uddin', 'Tania Akter', 'Rubel Mia',
        'Sumaiya Yasmin', 'Kamrul Hasan', 'Rehana Begum', 'Mizanur Rahman', 'Fahmida Sultana',
        'Arif Chowdhury', 'Maliha Tabassum', 'Sohel Rana', 'Sharmeen Akter', 'Nayeem Mahmud',
        'Priyanka Paul', 'Habibur Rahman', 'Ayesha Siddiqua', 'Mizan Chowdhury', 'Rina Khatun',
        'Shafiq Alam', 'Nusrat Jahan Mim', 'Anwar Hossain', 'Trisha Sarkar', 'Morshed Alam',
        'Jannatul Ferdous', 'Redwan Chowdhury', 'Sadia Afrin', 'Alamgir Hossain', 'Moumita Roy',
    ];

    private const STREETS = [
        'House 12, Road 5, Banani', 'Flat B3, House 7, Mirpur 12', 'House 44, Nilkhet Road',
        'House 9, Block C, Bashundhara Residential', 'House 21, Kazi Nazrul Islam Road',
        'House 3, Golden Street, Agrabad', 'House 18, Shaheed Syed Nazrul Islam Sarani',
        'House 56, Zindabazar', 'House 30, Station Road', 'House 8, Old Railway Line',
    ];

    private const HOSPITALS = [
        'Dhaka Medical College Hospital', 'Square Hospital, Dhaka', 'Apollo Hospital, Dhaka',
        'National Institute of Cardiovascular Diseases', 'ICMU, Shahbagh',
        'Sir Salimullah Medical College Hospital', 'Bangabandhu Sheikh Mujib Medical University',
        'Chittagong Medical College Hospital', 'Sylhet Medical College Hospital',
        'Rajshahi General Hospital', 'Cumilla Medical College Hospital', 'Khulna Medical College Hospital',
    ];

    public function run(): void
    {
        $districts = District::with('division')->get();

        if ($districts->isEmpty()) {
            $this->command?->warn('No districts found. Run the LocationSeeder first.');

            return;
        }

        $this->seedRequesters();
        $this->seedDonors($districts);
    }

    private function seedRequesters(): void
    {
        $requesters = [
            ['Sadia Afrin', 'sadia.requester@bloodlagbe.test'],
            ['Imran Hossain', 'imran.requester@bloodlagbe.test'],
            ['Tanvir Ahmed', 'tanvir.requester@bloodlagbe.test'],
            ['Farhana Akter', 'farhana.requester@bloodlagbe.test'],
            ['Mizanur Rahman', 'mizan.requester@bloodlagbe.test'],
        ];

        foreach ($requesters as [$name, $email]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'role' => User::ROLE_USER,
                    'is_approved' => true,
                    'is_available' => false,
                    'phone' => '+88017'.fake()->numerify('########'),
                    'address' => fake()->randomElement(self::STREETS),
                ]
            );
        }
    }

    private function seedDonors($districts): void
    {
        // Spread the donors across every division, weighted so that the
        // densely populated ones carry more donors.
        $bloodGroups = config('bloodlagbe.blood_groups');

        // Group the districts by division, then round-robin through the
        // divisions so every one of the eight is represented.
        $byDivision = $districts->groupBy('division_id');

        $round = 0;
        $index = 0;

        while ($index < 30) {
            $addedThisRound = 0;

            foreach ($byDivision as $divisionDistricts) {
                if ($index >= 30) {
                    break;
                }

                // Take the n-th district of this division on this round.
                $district = $divisionDistricts->get($round % $divisionDistricts->count());

                if (! $district) {
                    continue;
                }

                $upazilas = $district->upazilas()->get();

                $name = self::NAMES[$index % count(self::NAMES)];
                $email = 'donor'.($index + 1).'@bloodlagbe.test';

                // Roughly a third of donors last donated recently, so the
                // seeded data shows both eligible and ineligible states.
                $lastDonation = match (true) {
                    $index % 3 === 0 => now()->subDays(fake()->numberBetween(20, 100)),
                    $index % 3 === 1 => now()->subDays(fake()->numberBetween(130, 400)),
                    default => null,
                };

                User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => Hash::make('password'),
                        'email_verified_at' => now(),
                        'role' => User::ROLE_DONOR,
                        'is_approved' => true,
                        'is_available' => $index % 7 !== 0,
                        'phone_visible' => $index % 2 === 0,
                        'blood_group' => $bloodGroups[$index % count($bloodGroups)],
                        'division_id' => $district->division_id,
                        'district_id' => $district->id,
                        'upazila_id' => $upazilas->isNotEmpty()
                            ? $upazilas[$index % $upazilas->count()]->id
                            : null,
                        'phone' => '+8801'.fake()->numerify('#########'),
                        'last_donation_date' => $lastDonation,
                        'address' => fake()->randomElement(self::STREETS),
                    ]
                );

                $index++;
                $addedThisRound++;
            }

            if ($addedThisRound === 0) {
                break;
            }

            $round++;
        }
    }
}
