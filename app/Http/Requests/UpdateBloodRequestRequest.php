<?php

namespace App\Http\Requests;

use App\Models\BloodRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBloodRequestRequest extends FormRequest
{
    /**
     * The requester who owns the request, or an administrator.
     */
    public function authorize(): bool
    {
        $request = $this->route('blood_request');

        return $request instanceof BloodRequest
            && $this->user()->can('update', $request);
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
            'needed_by' => ['required', 'date', 'after_or_equal:today'],
            'contact_number' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-()]{7,20}$/'],
            'notes' => ['nullable', 'string', 'max:2000'],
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
