<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDonorProfileRequest extends FormRequest
{
    /**
     * Donors and administrators may edit a donor profile.
     */
    public function authorize(): bool
    {
        return $this->user()?->isDonor() || $this->user()?->isAdmin();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'blood_group' => ['required', 'string', Rule::in(config('bloodlagbe.blood_groups'))],
            'division_id' => ['required', 'integer', 'exists:divisions,id'],
            'district_id' => ['required', 'integer', 'exists:districts,id'],
            'upazila_id' => ['nullable', 'integer', 'exists:upazilas,id'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-()]{7,20}$/'],
            'address' => ['nullable', 'string', 'max:500'],
            'last_donation_date' => ['nullable', 'date', 'before_or_equal:today'],
            'is_available' => ['nullable', 'boolean'],
            'phone_visible' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number, for example +8801700000000.',
            'last_donation_date.before_or_equal' => 'The last donation date cannot be in the future.',
        ];
    }

    /**
     * The attributes to persist, with the checkboxes normalised.
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        return [
            ...$this->safe()->only([
                'blood_group',
                'division_id',
                'district_id',
                'upazila_id',
                'phone',
                'address',
                'last_donation_date',
            ]),
            'is_available' => $this->boolean('is_available'),
            'phone_visible' => $this->boolean('phone_visible'),
        ];
    }
}
