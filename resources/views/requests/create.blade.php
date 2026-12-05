@php
    $editing = isset($request);
    $action = $editing ? route('requests.update', $request) : route('requests.store');
@endphp

<x-layouts.public :title="$editing ? 'Edit request' : 'Request blood'">
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-12">
            <div class="max-w-2xl">
                <span class="section-eyebrow">{{ $editing ? 'Edit' : 'New request' }}</span>
                <h1 class="font-display text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    {{ $editing ? 'Edit your blood request' : 'Request blood' }}
                </h1>
                <p class="mt-3 text-base leading-relaxed text-gray-600">
                    {{ $editing
                        ? 'Update the details below. Donors who already responded will see the changes.'
                        : 'Fill in the details below and publish. Matching donors are notified as soon as it goes live.' }}
                </p>
            </div>
        </div>
    </section>

    <section class="container-page py-10">
        <div class="grid gap-8 lg:grid-cols-[1fr_320px]">
            <form method="POST" action="{{ $action }}"
                  x-data="locationPicker(@js($editing ? $request->district_id : null), @js($editing ? $request->requester?->division_id : null))"
                  class="card card-body">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-400">Patient details</h2>

                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="patient_name" class="form-label">Patient name <span class="text-brand-600">*</span></label>
                        <input id="patient_name" name="patient_name" type="text" required
                               value="{{ old('patient_name', $editing ? $request->patient_name : '') }}"
                               class="form-input" placeholder="Full name of the patient">
                        @error('patient_name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="blood_group" class="form-label">Blood group <span class="text-brand-600">*</span></label>
                        <select id="blood_group" name="blood_group" required class="form-select">
                            <option value="">Select blood group</option>
                            @foreach ($bloodGroups as $group)
                                <option value="{{ $group }}" @selected(old('blood_group', $editing ? $request->blood_group : '') === $group)>{{ $group }}</option>
                            @endforeach
                        </select>
                        @error('blood_group') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="units" class="form-label">Units needed <span class="text-brand-600">*</span></label>
                        <input id="units" name="units" type="number" min="1" max="20" required
                               value="{{ old('units', $editing ? $request->units : 1) }}"
                               class="form-input">
                        @error('units') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <h2 class="mt-8 text-sm font-bold uppercase tracking-wider text-gray-400">Where and when</h2>

                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="hospital" class="form-label">Hospital / centre <span class="text-brand-600">*</span></label>
                        <input id="hospital" name="hospital" type="text" required
                               value="{{ old('hospital', $editing ? $request->hospital : '') }}"
                               class="form-input" placeholder="e.g. Dhaka Medical College Hospital">
                        @error('hospital') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="location" class="form-label">Location <span class="text-brand-600">*</span></label>
                        <input id="location" name="location" type="text" required
                               value="{{ old('location', $editing ? $request->location : '') }}"
                               class="form-input" placeholder="Area, e.g. Shahbagh, Dhaka">
                        @error('location') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="division_id" class="form-label">Division</label>
                        <select id="division_id" x-model="divisionId" class="form-select">
                            <option value="">Select division</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division->id }}" @selected(old('division_id', $editing ? $request->requester?->division_id : null) == $division->id)>{{ $division->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="district_id" class="form-label">District</label>
                        <select id="district_id" name="district_id" x-model="districtId" class="form-select" :disabled="loading || !divisionId">
                            <option value="">@if ($editing && $request->district_id) Select district @else Select division first @endif</option>
                            <template x-for="district in districts" :key="district.id">
                                <option :value="district.id" x-text="district.name"></option>
                            </template>
                        </select>
                        @error('district_id') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="upazila_id" class="form-label">Upazila</label>
                        <select id="upazila_id" x-model="upazilaId" class="form-select" :disabled="loading || !districtId">
                            <option value="">Select upazila</option>
                            <template x-for="upazila in upazilas" :key="upazila.id">
                                <option :value="upazila.id" x-text="upazila.name"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label for="needed_by" class="form-label">Needed by <span class="text-brand-600">*</span></label>
                        <input id="needed_by" name="needed_by" type="date" required
                               min="{{ now()->toDateString() }}"
                               value="{{ old('needed_by', $editing ? $request->needed_by->toDateString() : now()->addDay()->toDateString()) }}"
                               class="form-input">
                        @error('needed_by') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="urgency" class="form-label">Urgency <span class="text-brand-600">*</span></label>
                        <select id="urgency" name="urgency" required class="form-select">
                            @foreach ($urgencyLevels as $level)
                                <option value="{{ $level }}" @selected(old('urgency', $editing ? $request->urgency : 'Normal') === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                        @error('urgency') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="contact_number" class="form-label">Contact number <span class="text-brand-600">*</span></label>
                        <input id="contact_number" name="contact_number" type="tel" required
                               value="{{ old('contact_number', $editing ? $request->contact_number : '') }}"
                               class="form-input" placeholder="+8801700000000">
                        @error('contact_number') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea id="notes" name="notes" rows="4"
                                  class="form-input"
                                  placeholder="Anything the donor should know, for example the ward or the type of surgery needed.">{{ old('notes', $editing ? $request->notes : '') }}</textarea>
                        @error('notes') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-8 flex flex-col gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">
                    <a href="{{ route('requests.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <x-icon name="check" class="h-4 w-4" />
                        {{ $editing ? 'Save changes' : 'Publish request' }}
                    </button>
                </div>
            </form>

            <aside class="space-y-4">
                <div class="card card-body">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-gray-900">
                        <x-icon name="shield-check" class="h-4 w-4 text-brand-600" />
                        How your details are used
                    </h2>
                    <ul class="mt-3 space-y-2.5 text-sm text-gray-600">
                        @foreach ([
                            'Only your name, hospital and blood group appear publicly.',
                            'Your contact number is shown only to donors you accept.',
                            'Other donors never see your phone number.',
                        ] as $point)
                            <li class="flex gap-2">
                                <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                                {{ $point }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card card-body bg-gray-50/60">
                    <h2 class="text-sm font-bold text-gray-900">Urgency guide</h2>
                    <dl class="mt-3 space-y-3 text-sm">
                        <div>
                            <dt><span class="badge bg-brand-600 text-white">Critical</span></dt>
                            <dd class="mt-1.5 text-gray-600">Needed within 24 hours. Shown at the top of every list.</dd>
                        </div>
                        <div>
                            <dt><span class="badge-warning">Urgent</span></dt>
                            <dd class="mt-1.5 text-gray-600">Needed within a few days.</dd>
                        </div>
                        <div>
                            <dt><span class="badge-neutral">Normal</span></dt>
                            <dd class="mt-1.5 text-gray-600">Planned procedures and routine needs.</dd>
                        </div>
                    </dl>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.public>
