<?php

namespace Database\Factories;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $division = Division::inRandomOrder()->first();
        $district = $division
            ? District::where('division_id', $division->id)->inRandomOrder()->first()
            : null;
        $upazila = $district
            ? Upazila::where('district_id', $district->id)->inRandomOrder()->first()
            : null;

        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => User::ROLE_USER,
            'is_banned' => false,
            'blood_group' => fake()->randomElement(config('bloodlagbe.blood_groups')),
            'division_id' => $division?->id,
            'district_id' => $district?->id,
            'upazila_id' => $upazila?->id,
            'phone' => '+8801'.fake()->numerify('#########'),
            'last_donation_date' => null,
            'is_available' => true,
            'phone_visible' => false,
            'is_approved' => true,
            'address' => fake()->streetAddress(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * A registered donor with a complete profile.
     */
    public function donor(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_DONOR,
            'is_approved' => true,
            'is_available' => true,
        ]);
    }

    /**
     * A donor who is waiting for administrative approval.
     */
    public function pendingDonor(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_DONOR,
            'is_approved' => false,
        ]);
    }

    /**
     * An administrator account.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_ADMIN,
            'is_approved' => true,
        ]);
    }

    /**
     * A donor who last donated inside the eligibility window.
     */
    public function recentlyDonated(int $daysAgo = 30): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_DONOR,
            'last_donation_date' => now()->subDays($daysAgo),
        ]);
    }

    /**
     * A donor who last donated long enough ago to be eligible again.
     */
    public function longSinceDonated(int $daysAgo = 200): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_DONOR,
            'last_donation_date' => now()->subDays($daysAgo),
        ]);
    }
}
