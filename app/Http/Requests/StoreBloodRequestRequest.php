<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBloodRequestRequest extends FormRequest
{
    /**
     * Any signed-in, non-banned user may publish a request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && ! $this->user()->isBanned();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'patient_name' => ['required', 'string', 'max:255'],
            'blood_group' => ['required', 'string', Rule::in(config('bloodlagbe.blood_groups'))],
            'units' => ['required', 'integer', 'min:1', 'max:20'],
            'hospital' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'urgency' => ['required', 'string', Rule::in(config('bloodlagbe.urgency_levels'))],
            'needed_by' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.now()->addYear()->toDateString()],
            'contact_number' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-()]{7,20}$/'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'contact_number.regex' => 'Please enter a valid contact number, for example +8801700000000.',
            'needed_by.after_or_equal' => 'The needed-by date cannot be in the past.',
            'needed_by.before_or_equal' => 'The needed-by date cannot be more than a year away.',
        ];
    }

    /**
     * The attributes to persist.
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        return $this->safe()->only([
            'patient_name',
            'blood_group',
            'units',
            'hospital',
            'location',
            'district_id',
            'urgency',
            'needed_by',
            'contact_number',
            'notes',
        ]);
    }
}
