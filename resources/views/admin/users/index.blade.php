@php
    $selectClasses = 'appearance-none rounded-lg border border-yummy-border bg-white text-sm text-yummy-text transition-colors focus:border-yummy-primary focus:outline-none focus:ring-2 focus:ring-yummy-primary/20';
@endphp

<x-layouts.app title="Admin · Users">
    <x-admin.header active="users" />

    <form method="GET" action="{{ route('admin.users.index') }}" role="search" class="mb-4 flex flex-wrap gap-2.5">
        <div class="relative min-w-0 flex-1 basis-56 sm:max-w-sm">
            <x-ui.icon name="search"
                class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-yummy-muted" />

            <input type="search" name="search" value="{{ $search }}" placeholder="Search by name or email..."
                aria-label="Search users"
                class="w-full rounded-lg border border-yummy-border bg-white py-2.5 pl-10 pr-4 text-sm text-yummy-text transition-colors placeholder:text-yummy-muted focus:border-yummy-primary focus:outline-none focus:ring-2 focus:ring-yummy-primary/20" />
        </div>

        <label for="role-filter" class="sr-only">Filter by role</label>
        <div class="relative">
            <select id="role-filter" name="role" class="{{ $selectClasses }} w-full py-2.5 pl-3 pr-9">
                <option value="">All roles</option>
                @foreach (App\Enums\UserRole::cases() as $roleOption)
                    <option value="{{ $roleOption->value }}" @selected($role === $roleOption)>{{ $roleOption->label() }}</option>
                @endforeach
            </select>
            <x-ui.icon name="chevron-down" class="pointer-events-none absolute right-2.5 top-1/2 size-4 -translate-y-1/2 text-yummy-muted" />
        </div>

        <x-ui.button type="submit" variant="neutral">Filter</x-ui.button>
    </form>

    @if ($users->isEmpty())
        <section class="rounded-xl border border-yummy-border bg-white px-4 py-12 text-center shadow-card">
            <span class="inline-flex size-16 items-center justify-center rounded-full bg-[#FBF3EA] text-yummy-primary">
                <x-ui.icon name="search-x" class="size-7.5" />
            </span>

            <h2 class="mt-3 font-display text-[22px] font-bold text-yummy-text">No users found</h2>
            <p class="mt-1 text-sm text-yummy-muted">Nothing matches your filters. Try another search.</p>
            <x-ui.button :href="route('admin.users.index')" variant="neutral" class="mt-4">Clear filters</x-ui.button>
        </section>
    @else
        {{-- Desktop and tablet: table --}}
        <div class="hidden overflow-x-auto rounded-xl border border-yummy-border bg-white shadow-card md:block">
            <table class="w-full border-collapse text-sm">
                <caption class="sr-only">Users</caption>
                <thead>
                    <tr class="border-b border-yummy-border bg-[#FBFAF7] text-left text-xs font-bold uppercase tracking-wider text-yummy-muted">
                        <th scope="col" class="px-4 py-3">User</th>
                        <th scope="col" class="px-4 py-3">Role</th>
                        <th scope="col" class="px-4 py-3">Recipes</th>
                        <th scope="col" class="px-4 py-3">Joined</th>
                        <th scope="col" class="px-4 py-3">Change role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-yummy-border">
                    @foreach ($users as $user)
                        @php($isCurrentUser = $user->is(auth()->user()))
                        <tr class="transition-colors hover:bg-[#FDFBF8]">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <span aria-hidden="true" class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#FBF3EA] text-[13px] font-bold text-yummy-primary">{{ $user->initials() }}</span>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-yummy-text">
                                            {{ $user->name }}
                                            @if ($isCurrentUser)
                                                <span class="ml-1.5 rounded-full bg-[#FBF3EA] px-2.5 py-0.5 text-xs font-semibold text-yummy-primary">You</span>
                                            @endif
                                        </p>
                                        <p class="truncate text-[13px] text-yummy-muted">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3"><x-ui.badge type="role" :value="$user->role->label()" class="!py-1" /></td>
                            <td class="px-4 py-3">{{ $user->recipes_count }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-[13px] text-yummy-muted">{{ $user->created_at->format('M j, Y') }}</td>
                            <td class="px-4 py-3">
                                @if ($isCurrentUser)
                                    <p class="text-[13px] text-yummy-muted">You can't change your own role.</p>
                                @else
                                    <form method="POST" action="{{ route('admin.users.role.update', $user) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label for="role-{{ $user->id }}" class="sr-only">Role for {{ $user->name }}</label>
                                        <div class="relative">
                                            <select id="role-{{ $user->id }}" name="role" class="{{ $selectClasses }} w-full py-1.5 pl-2.5 pr-8 text-[13px]">
                                                @foreach (App\Enums\UserRole::cases() as $roleOption)
                                                    <option value="{{ $roleOption->value }}" @selected($user->role === $roleOption)>{{ $roleOption->label() }}</option>
                                                @endforeach
                                            </select>
                                            <x-ui.icon name="chevron-down" class="pointer-events-none absolute right-2.5 top-1/2 size-4 -translate-y-1/2 text-yummy-muted" />
                                        </div>
                                        <x-ui.button type="submit" variant="neutral" size="sm" icon="check">Save</x-ui.button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile: cards --}}
        <ul class="space-y-3 md:hidden" aria-label="Users">
            @foreach ($users as $user)
                @php($isCurrentUser = $user->is(auth()->user()))
                <li class="rounded-xl border border-yummy-border bg-white p-3.5 shadow-card">
                    <div class="flex items-center gap-3">
                        <span aria-hidden="true" class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#FBF3EA] text-[13px] font-bold text-yummy-primary">{{ $user->initials() }}</span>
                        <div class="min-w-0">
                            <p class="font-semibold text-yummy-text">
                                {{ $user->name }}
                                @if ($isCurrentUser)
                                    <span class="ml-1.5 rounded-full bg-[#FBF3EA] px-2.5 py-0.5 text-xs font-semibold text-yummy-primary">You</span>
                                @endif
                            </p>
                            <p class="truncate text-[13px] text-yummy-muted">{{ $user->email }}</p>
                        </div>
                    </div>

                    <dl class="my-2.5 grid grid-cols-[auto_1fr] items-center gap-x-3 gap-y-1 text-[13px]">
                        <dt class="text-yummy-muted">Role</dt>
                        <dd><x-ui.badge type="role" :value="$user->role->label()" class="!py-0.5" /></dd>
                        <dt class="text-yummy-muted">Recipes</dt>
                        <dd>{{ $user->recipes_count }}</dd>
                        <dt class="text-yummy-muted">Joined</dt>
                        <dd>{{ $user->created_at->format('M j, Y') }}</dd>
                    </dl>

                    <div class="border-t border-yummy-border pt-2.5">
                        @if ($isCurrentUser)
                            <p class="text-[13px] text-yummy-muted">You can't change your own role.</p>
                        @else
                            <form method="POST" action="{{ route('admin.users.role.update', $user) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="role-mobile-{{ $user->id }}" class="sr-only">Role for {{ $user->name }}</label>
                                <div class="relative min-w-0 flex-1">
                                    <select id="role-mobile-{{ $user->id }}" name="role" class="{{ $selectClasses }} w-full py-2 pl-2.5 pr-8">
                                        @foreach (App\Enums\UserRole::cases() as $roleOption)
                                            <option value="{{ $roleOption->value }}" @selected($user->role === $roleOption)>{{ $roleOption->label() }}</option>
                                        @endforeach
                                    </select>
                                    <x-ui.icon name="chevron-down" class="pointer-events-none absolute right-2.5 top-1/2 size-4 -translate-y-1/2 text-yummy-muted" />
                                </div>
                                <x-ui.button type="submit" variant="neutral" size="sm" icon="check">Save</x-ui.button>
                            </form>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-4 flex flex-col items-center gap-4 sm:flex-row sm:justify-between">
            <p class="text-sm text-yummy-muted">
                Showing {{ $users->firstItem() }}&ndash;{{ $users->lastItem() }} of {{ $users->total() }}
                {{ Str::plural('user', $users->total()) }}
            </p>

            <div>{{ $users->links() }}</div>
        </div>
    @endif
</x-layouts.app>
