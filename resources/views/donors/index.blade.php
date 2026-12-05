<x-layouts.public title="Find a donor">
    {{-- Header --}}
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-12">
            <div class="max-w-2xl">
                <span class="section-eyebrow">Donor directory</span>
                <h1 class="font-display text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Find a donor near you
                </h1>
                <p class="mt-3 text-base leading-relaxed text-gray-600">
                    Search by blood group and location. Contact numbers stay private until a requester
                    accepts a donor's offer.
                </p>
            </div>
        </div>
    </section>

    <section class="container-page py-10">
        <div class="grid gap-8 lg:grid-cols-[320px_1fr]">

            {{-- Filters --}}
            <aside>
                <div class="card sticky top-24 card-body">
                    <div class="flex items-center justify-between">
                        <h2 class="flex items-center gap-2 text-sm font-bold text-gray-900">
                            <x-icon name="filter" class="h-4 w-4 text-brand-600" />
                            Filters
                        </h2>

                        @if (request()->hasAny(['blood_group', 'division_id', 'district_id', 'upazila_id', 'available', 'eligible', 'search']))
                            <a href="{{ route('donors.index') }}" class="text-xs font-medium text-brand-600 hover:text-brand-700">Clear all</a>
                        @endif
                    </div>

                    <form method="GET" action="{{ route('donors.index') }}" class="mt-4 space-y-4">
                        <div>
                            <label for="search" class="form-label">Name</label>
                            <input id="search" name="search" type="search" value="{{ $filters['search'] }}"
                                   class="form-input" placeholder="Search by name">
                        </div>

                        <div>
                            <label for="blood_group" class="form-label">Blood group</label>
                            <select id="blood_group" name="blood_group" class="form-select">
                                <option value="">All blood groups</option>
                                @foreach ($bloodGroups as $group)
                                    <option value="{{ $group }}" @selected($filters['blood_group'] === $group)>{{ $group }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="division_id" class="form-label">Division</label>
                            <select id="division_id" name="division_id" class="form-select">
                                <option value="">All divisions</option>
                                @foreach ($divisions as $division)
                                    <option value="{{ $division->id }}" @selected($filters['division_id'] === $division->id)>{{ $division->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="district_id" class="form-label">District</label>
                            <select id="district_id" name="district_id" class="form-select">
                                <option value="">All districts</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district->id }}" @selected($filters['district_id'] === $district->id)>{{ $district->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="upazila_id" class="form-label">Upazila</label>
                            <select id="upazila_id" name="upazila_id" class="form-select">
                                <option value="">All upazilas</option>
                                @foreach ($upazilas as $upazila)
                                    <option value="{{ $upazila->id }}" @selected($filters['upazila_id'] === $upazila->id)>{{ $upazila->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2.5 border-t border-gray-100 pt-4">
                            <label class="flex items-center gap-2.5 text-sm text-gray-700">
                                <input type="checkbox" name="available" value="1" @checked($filters['available'] === true)
                                       class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                                Currently available
                            </label>

                            <label class="flex items-center gap-2.5 text-sm text-gray-700">
                                <input type="checkbox" name="eligible" value="1" @checked($filters['eligible'] === true)
                                       class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                                Eligible to donate
                            </label>
                        </div>

                        <x-primary-button class="btn-primary w-full">
                            <x-icon name="search" class="h-4 w-4" />
                            Apply filters
                        </x-primary-button>
                    </form>
                </div>
            </aside>

            {{-- Results --}}
            <div>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm text-gray-600">
                        <span class="font-semibold text-gray-900">{{ $donors->total() }}</span>
                        {{ Str::plural('donor', $donors->total()) }} found
                        @if ($donors->currentPage() > 1)
                            &middot; page {{ $donors->currentPage() }}
                        @endif
                    </p>
                </div>

                <div class="mt-5 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse ($donors as $donor)
                        <div class="card card-hover card-body flex flex-col">
                            <div class="flex items-start justify-between gap-3">
                                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 font-display text-lg font-extrabold text-brand-700">
                                    {{ strtoupper(mb_substr($donor->name, 0, 1)) }}
                                </span>

                                <x-blood-group-badge :group="$donor->blood_group" />
                            </div>

                            <h3 class="mt-4 truncate text-base font-bold text-gray-900">{{ $donor->name }}</h3>

                            <p class="mt-1 flex items-center gap-1.5 truncate text-xs text-gray-500">
                                <x-icon name="map-pin" class="h-3.5 w-3.5 shrink-0" />
                                {{ $donor->district?->name ?? 'Location not set' }}{{ $donor->upazila ? ', '.$donor->upazila->name : '' }}
                            </p>

                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                <x-eligibility-badge :donor="$donor" :eligibility="$eligibility" size="sm" />

                                @if ($donor->is_available)
                                    <span class="badge-success">
                                        <x-icon name="check" class="h-3 w-3" />
                                        Available
                                    </span>
                                @else
                                    <span class="badge-neutral">Unavailable</span>
                                @endif
                            </div>

                            <div class="mt-auto pt-5">
                                @auth
                                    @if ($donor->phone && in_array($donor->id, $visibleDonorIds, true))
                                        <a href="tel:{{ $donor->phone }}"
                                           class="btn-secondary btn-sm w-full">
                                            <x-icon name="phone-call" class="h-4 w-4 text-brand-600" />
                                            {{ $donor->phone }}
                                        </a>
                                    @else
                                        <span class="btn-secondary btn-sm w-full cursor-not-allowed opacity-60">
                                            <x-icon name="eye-off" class="h-4 w-4" />
                                            Contact revealed after acceptance
                                        </span>
                                    @endif
                                @else
                                    <span class="btn-secondary btn-sm w-full cursor-not-allowed opacity-60">
                                        <x-icon name="eye-off" class="h-4 w-4" />
                                        Log in to see contact
                                    </span>
                                @endauth
                            </div>
                        </div>
                    @empty
                        <div class="card card-body col-span-full py-16 text-center">
                            <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                                <x-icon name="search" class="h-6 w-6" />
                            </span>
                            <h3 class="mt-4 text-base font-bold text-gray-900">No donors matched your filters</h3>
                            <p class="mx-auto mt-2 max-w-sm text-sm text-gray-600">
                                Try widening the location or clearing the blood group filter. New donors
                                register every day.
                            </p>
                            <a href="{{ route('donors.index') }}" class="btn-secondary btn-sm mt-6">Clear all filters</a>
                        </div>
                    @endforelse
                </div>

                @if ($donors->hasPages())
                    <div class="mt-8">
                        {{ $donors->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.public>
