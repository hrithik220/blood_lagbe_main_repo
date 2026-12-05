<x-layouts.public title="Donor profile">
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="section-eyebrow">Donor area</span>
                    <h1 class="font-display text-3xl font-extrabold tracking-tight text-gray-900">
                        Donor profile
                    </h1>
                    <p class="mt-2 text-sm text-gray-600">
                        This is what donors and requesters see when they match you with a request.
                    </p>
                </div>

                <x-eligibility-badge :donor="$donor" :eligibility="$eligibility" size="lg" />
            </div>
        </div>
    </section>

    <section class="container-page py-10">
        <form method="POST" action="{{ route('donor.profile.update') }}"
              x-data="locationPicker(@js($donor->district_id), @js($donor->division_id))"
              class="grid gap-6 lg:grid-cols-[1fr_320px]">
            @csrf
            @method('PUT')

            <div class="card card-body">
                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-400">Blood group</h2>

                <div class="mt-4 grid grid-cols-4 gap-2 sm:grid-cols-8">
                    @foreach ($bloodGroups as $group)
                        <label class="cursor-pointer">
                            <input type="radio" name="blood_group" value="{{ $group }}" class="peer sr-only"
                                   @checked(old('blood_group', $donor->blood_group) === $group)>
                            <span class="block rounded-xl border-2 border-gray-200 py-2.5 text-center text-sm font-bold text-gray-600 transition peer-checked:border-brand-600 peer-checked:bg-brand-600 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500 peer-focus-visible:ring-offset-2">
                                {{ $group }}
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('blood_group') <p class="form-error">{{ $message }}</p> @enderror

                <h2 class="mt-8 text-sm font-bold uppercase tracking-wider text-gray-400">Location</h2>

                <div class="mt-4 grid gap-5 sm:grid-cols-3">
                    <div>
                        <label for="division_id" class="form-label">Division <span class="text-brand-600">*</span></label>
                        <select id="division_id" x-model="divisionId" class="form-select">
                            <option value="">Select division</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division->id }}" @selected(old('division_id', $donor->division_id) == $division->id)>{{ $division->name }}</option>
                            @endforeach
                        </select>
                        @error('division_id') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="district_id" class="form-label">District <span class="text-brand-600">*</span></label>
                        <select id="district_id" name="district_id" x-model="districtId" class="form-select" :disabled="loading || !divisionId">
                            <option value="">Select district</option>
                            <template x-for="district in districts" :key="district.id">
                                <option :value="district.id" x-text="district.name"></option>
                            </template>
                        </select>
                        @error('district_id') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="upazila_id" class="form-label">Upazila</label>
                        <select id="upazila_id" name="upazila_id" x-model="upazilaId" class="form-select" :disabled="loading || !districtId">
                            <option value="">Select upazila</option>
                            <template x-for="upazila in upazilas" :key="upazila.id">
                                <option :value="upazila.id" x-text="upazila.name"></option>
                            </template>
                        </select>
                        @error('upazila_id') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <h2 class="mt-8 text-sm font-bold uppercase tracking-wider text-gray-400">Contact</h2>

                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="phone" class="form-label">Phone number <span class="text-brand-600">*</span></label>
                        <input id="phone" name="phone" type="tel" required
                               value="{{ old('phone', $donor->phone) }}"
                               class="form-input" placeholder="+8801700000000">
                        @error('phone') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="address" class="form-label">Address</label>
                        <input id="address" name="address" type="text"
                               value="{{ old('address', $donor->address) }}"
                               class="form-input" placeholder="House, road, area">
                        @error('address') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="last_donation_date" class="form-label">Last donation date</label>
                        <input id="last_donation_date" name="last_donation_date" type="date"
                               max="{{ now()->toDateString() }}"
                               value="{{ old('last_donation_date', $donor->last_donation_date?->toDateString()) }}"
                               class="form-input">
                        @error('last_donation_date') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <h2 class="mt-8 text-sm font-bold uppercase tracking-wider text-gray-400">Preferences</h2>

                <div class="mt-4 space-y-3">
                    <label class="flex items-start gap-3 rounded-xl border border-gray-200 p-4 transition hover:border-brand-300">
                        <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $donor->is_available))
                               class="mt-0.5 rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                        <span>
                            <span class="block text-sm font-semibold text-gray-900">I am available to donate</span>
                            <span class="mt-0.5 block text-xs text-gray-600">
                                Only available donors are shown in the donor directory.
                            </span>
                        </span>
                    </label>

                    <label class="flex items-start gap-3 rounded-xl border border-gray-200 p-4 transition hover:border-brand-300">
                        <input type="checkbox" name="phone_visible" value="1" @checked(old('phone_visible', $donor->phone_visible))
                               class="mt-0.5 rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                        <span>
                            <span class="block text-sm font-semibold text-gray-900">Allow a requester to call me after acceptance</span>
                            <span class="mt-0.5 block text-xs text-gray-600">
                                Your number is never shown in the donor directory. It is revealed to a
                                requester only after they accept your offer.
                            </span>
                        </span>
                    </label>
                </div>

                <div class="mt-8 flex justify-end border-t border-gray-100 pt-6">
                    <button type="submit" class="btn-primary">
                        <x-icon name="check" class="h-4 w-4" />
                        Save profile
                    </button>
                </div>
            </div>

            <aside class="space-y-4">
                <div class="card card-body">
                    <h2 class="text-sm font-bold text-gray-900">Availability</h2>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Toggle this when you are busy travelling, unwell, or simply not able to donate.
                    </p>

                    <form method="POST" action="{{ route('donor.availability') }}" class="mt-4">
                        @csrf
                        <button type="submit" class="btn {{ $donor->is_available ? 'btn-secondary' : 'btn-primary' }} w-full">
                            <span class="relative flex h-2 w-2">
                                @if ($donor->is_available)
                                    <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-emerald-500"></span>
                                    <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-600"></span>
                                @else
                                    <span class="relative inline-flex h-2 w-2 rounded-full bg-gray-400"></span>
                                @endif
                            </span>
                            {{ $donor->is_available ? 'Mark as unavailable' : 'Mark as available' }}
                        </button>
                    </form>
                </div>

                <div class="card card-body bg-gray-50/60">
                    <h2 class="text-sm font-bold text-gray-900">How matching works</h2>
                    <ul class="mt-3 space-y-2 text-sm text-gray-600">
                        <li class="flex gap-2">
                            <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                            Donors are matched by blood group, then by district and division.
                        </li>
                        <li class="flex gap-2">
                            <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                            Your location decides which requests you see.
                        </li>
                        <li class="flex gap-2">
                            <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                            An accurate location means faster matching.
                        </li>
                    </ul>
                </div>
            </aside>
        </form>
    </section>
</x-layouts.public>
