<x-layouts.public title="Manage users">
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-10">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 transition hover:text-brand-600">
                <x-icon name="chevron-right" class="h-4 w-4 rotate-180" />
                Back to admin panel
            </a>

            <h1 class="mt-3 font-display text-3xl font-extrabold tracking-tight text-gray-900">Manage users</h1>
            <p class="mt-2 text-sm text-gray-600">Ban or unban accounts, and approve or revoke donor registrations.</p>
        </div>
    </section>

    <section class="container-page py-10">
        <div class="card card-body mb-6">
            <form method="GET" action="{{ route('admin.users') }}" class="flex flex-wrap items-end gap-3">
                <div class="min-w-[16rem] flex-1">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" name="search" type="search" value="{{ $filters['search'] }}"
                           class="form-input" placeholder="Name or email address">
                </div>

                <div class="w-48">
                    <label for="role" class="form-label">Role</label>
                    <select id="role" name="role" class="form-select">
                        <option value="">All roles</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role }}" @selected($filters['role'] === $role)>{{ \App\Enums\Role::label($role) }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-primary">
                    <x-icon name="search" class="h-4 w-4" />
                    Filter
                </button>

                <a href="{{ route('admin.users') }}" class="btn-secondary">Clear</a>
            </form>
        </div>

        @if ($users->isEmpty())
            <div class="card card-body py-16 text-center">
                <x-icon name="users" class="mx-auto h-10 w-10 text-gray-300" />
                <h2 class="mt-4 text-base font-bold text-gray-900">No users matched</h2>
                <p class="mt-2 text-sm text-gray-600">Try a different search term or role.</p>
            </div>
        @else
            <div class="card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">User</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($users as $user)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-xs font-bold text-brand-700">
                                                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                                                <p class="truncate text-xs text-gray-500">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="badge {{ $user->isAdmin() ? 'bg-purple-100 text-purple-700' : ($user->isDonor() ? 'badge-brand' : 'badge-neutral') }}">
                                            {{ \App\Enums\Role::label($user->role) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $user->district?->name ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($user->isBanned())
                                            <span class="badge bg-red-100 text-red-700">Banned</span>
                                        @elseif ($user->isDonor() && ! $user->is_approved)
                                            <span class="badge-warning">Pending approval</span>
                                        @else
                                            <span class="badge-success">Active</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap items-center justify-end gap-1.5">
                                            @if ($user->isDonor() && ! $user->is_approved)
                                                <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                                                    @csrf
                                                    <button type="submit" class="btn-primary btn-sm">
                                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                                        Approve
                                                    </button>
                                                </form>
                                            @elseif ($user->isDonor() && $user->is_approved)
                                                <form method="POST" action="{{ route('admin.users.revoke-approval', $user) }}">
                                                    @csrf
                                                    <button type="submit" class="btn-secondary btn-sm">Revoke</button>
                                                </form>
                                            @endif

                                            @if ($user->id !== auth()->id())
                                                @if ($user->isBanned())
                                                    <form method="POST" action="{{ route('admin.users.unban', $user) }}">
                                                        @csrf
                                                        <button type="submit" class="btn-secondary btn-sm">
                                                            <x-icon name="check" class="h-3.5 w-3.5" />
                                                            Unban
                                                        </button>
                                                    </form>
                                                @else
                                                    <form method="POST" action="{{ route('admin.users.ban', $user) }}"
                                                          onsubmit="return confirm('Ban {{ $user->name }}? They will lose access to the platform.')">
                                                        @csrf
                                                        <button type="submit" class="btn-secondary btn-sm">
                                                            <x-icon name="trash-2" class="h-3.5 w-3.5" />
                                                            Ban
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($users->hasPages())
                <div class="mt-6">{{ $users->links() }}</div>
            @endif
        @endif
    </section>
</x-layouts.public>
