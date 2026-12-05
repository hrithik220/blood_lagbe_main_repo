<?php

namespace Database\Seeders;

use App\Models\BloodRequest;
use App\Models\District;
use App\Models\RequestResponse;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeds blood requests across every status, plus a few donor responses so
 * the dashboards have something to show.
 */
class BloodRequestSeeder extends Seeder
{
    private const PATIENTS = [
        'Rashedul Islam', 'Shahnaz Parvin', 'Abdul Karim', 'Nasrin Sultana',
        'Mizanur Rahman', 'Rehana Khatun', 'Jahangir Alam', 'Shahana Parveen',
        'Anwar Hossain', 'Rokeya Begum', 'Sohel Rana', 'Morjina Khatun',
        'Alamgir Kabir', 'Shirin Akter', 'Habibur Rahman',
    ];

    private const HOSPITALS = [
        'Dhaka Medical College Hospital',
        'Square Hospital, Dhaka',
        'Apollo Hospital, Dhaka',
        'National Institute of Cardiovascular Diseases',
        'ICMU, Shahbagh',
        'Sir Salimullah Medical College Hospital',
        'Bangabandhu Sheikh Mujib Medical University',
        'Chittagong Medical College Hospital',
        'Sylhet Medical College Hospital',
        'Rajshahi General Hospital',
        'Cumilla Medical College Hospital',
        'Khulna Medical College Hospital',
    ];

    public function run(): void
    {
        $requesters = User::where('role', User::ROLE_USER)->get();
        $donors = User::where('role', User::ROLE_DONOR)->whereNotNull('district_id')->get();

        if ($requesters->isEmpty() || $donors->isEmpty()) {
            $this->command?->warn('No requesters or donors found. Run UserSeeder first.');

            return;
        }

        $districts = District::pluck('id')->values();
        $bloodGroups = config('bloodlagbe.blood_groups');
        $urgencies = config('bloodlagbe.urgency_levels');
        $statuses = config('bloodlagbe.statuses');

        $index = 0;

        foreach ($statuses as $status) {
            // Two requests per status, so every state is represented.
            foreach (range(1, 2) as $ignored) {
                $requester = $requesters[$index % $requesters->count()];
                $districtId = $districts[$index % $districts->count()];

                $neededBy = match ($status) {
                    BloodRequest::STATUS_EXPIRED => now()->subDays(random_int(3, 20)),
                    BloodRequest::STATUS_FULFILLED => now()->subDays(random_int(1, 10)),
                    BloodRequest::STATUS_CANCELLED => now()->addDays(random_int(-5, 10)),
                    default => now()->addDays(random_int(1, 14)),
                };

                $request = BloodRequest::updateOrCreate(
                    ['requester_id' => $requester->id, 'patient_name' => self::PATIENTS[$index % count(self::PATIENTS)]],
                    [
                        'blood_group' => $bloodGroups[$index % count($bloodGroups)],
                        'units' => random_int(1, 4),
                        'hospital' => self::HOSPITALS[$index % count(self::HOSPITALS)],
                        'location' => $requester->address ?? 'Dhaka',
                        'district_id' => $districtId,
                        'urgency' => $urgencies[$index % count($urgencies)],
                        'needed_by' => $neededBy,
                        'contact_number' => '+88017'.random_int(10000000, 99999999),
                        'notes' => $index % 3 === 0 ? 'The patient needs the transfusion within the day. Please contact before visiting.' : null,
                        'status' => $status,
                        'expires_at' => now()->addDays((int) config('bloodlagbe.expire_after_days', 1)),
                        'approved_at' => in_array($status, [BloodRequest::STATUS_APPROVED, BloodRequest::STATUS_FULFILLED], true) ? now()->subDays(2) : null,
                        'fulfilled_at' => $status === BloodRequest::STATUS_FULFILLED ? now()->subDays(1) : null,
                        'cancelled_at' => $status === BloodRequest::STATUS_CANCELLED ? now()->subDay() : null,
                    ]
                );

                $this->seedResponses($request, $donors, $status);
                $index++;
            }
        }
    }

    /**
     * Attach a couple of donor responses to a request.
     */
    private function seedResponses(BloodRequest $request, $donors, string $status): void
    {
        $matching = $donors->where('blood_group', $request->blood_group);

        if ($matching->isEmpty()) {
            $matching = $donors;
        }

        $responseStatus = match ($status) {
            BloodRequest::STATUS_FULFILLED => RequestResponse::STATUS_ACCEPTED,
            BloodRequest::STATUS_CANCELLED => RequestResponse::STATUS_DECLINED,
            default => RequestResponse::STATUS_OFFERED,
        };

        $donorsToUse = $matching->random(min(2, $matching->count()));

        foreach ($donorsToUse as $donor) {
            RequestResponse::updateOrCreate(
                ['blood_request_id' => $request->id, 'donor_id' => $donor->id],
                [
                    'status' => $responseStatus,
                    'message' => 'I can donate. Please let me know the ward and the visiting hours.',
                    'responded_at' => now()->subHours(random_int(2, 48)),
                    'accepted_at' => $responseStatus === RequestResponse::STATUS_ACCEPTED ? now()->subDay() : null,
                    'declined_at' => $responseStatus === RequestResponse::STATUS_DECLINED ? now()->subHours(12) : null,
                ]
            );
        }
    }
}
