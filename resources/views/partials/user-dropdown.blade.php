<div class="relative">
    <button id="userDropdownButton"
        data-dropdown-toggle="userDropdown"
        data-dropdown-placement="bottom-end"
        type="button"
        class="inline-flex items-center gap-2 rounded-xl border border-[#E8D5C4] bg-white px-4 py-3 text-sm font-semibold text-[#765746] shadow-sm transition hover:bg-[#FAF5EF] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">

        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F3E9DF]">👤</span>
        <span>{{ ucfirst(auth()->user()->role) }}</span>

        <svg class="h-3 w-3" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            fill="none" viewBox="0 0 10 6">
            <path stroke="currentColor" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="2"
                d="m1 1 4 4 4-4"/>
        </svg>
    </button>

    <div id="userDropdown"
        class="z-50 hidden w-72 divide-y divide-[#EDE2D8] rounded-xl border border-[#E8D5C4] bg-white shadow-xl">

        <div class="px-4 py-3">
            <p class="text-sm font-semibold text-[#765746]">
                Daftar Akun Pengguna
            </p>
            <p class="mt-1 truncate text-xs text-[#A18B7D]">
                {{ auth()->user()->name }}
            </p>
        </div>

        @php
            $roleUsers = \App\Models\User::orderBy('id')->get()->groupBy('role');
        @endphp

        <div class="max-h-80 overflow-y-auto p-2">
            @foreach (['admin' => 'Admin', 'manager' => 'Manager', 'staff' => 'Staff'] as $role => $label)
                <div class="border-b border-[#EDE2D8] px-2 py-2 last:border-0">
                    <p class="mb-2 text-[11px] font-bold uppercase tracking-wide text-[#A18B7D]">
                        {{ $label }}
                    </p>

                    @forelse ($roleUsers->get($role, collect()) as $account)
                        <form action="{{ route('account.switch', $account->id) }}"
                            method="POST"
                            onsubmit="return confirm('Beralih ke akun {{ $account->name }}?')">
                            @csrf

                            <button type="submit"
                                @if ($account->id === auth()->id()) disabled @endif
                                class="mb-1 flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-xs transition
                                {{ $account->id === auth()->id()
                                    ? 'bg-[#F3E9DF] font-semibold text-[#765746]'
                                    : 'text-[#5F493D] hover:bg-[#FAF5EF]' }}">

                                <span>{{ $account->name }}</span>

                                <span>
                                    {{ $account->id === auth()->id() ? '✓ Aktif' : '→' }}
                                </span>
                            </button>
                        </form>
                    @empty
                        <p class="px-3 py-1 text-xs text-[#A18B7D]">
                            Belum ada akun.
                        </p>
                    @endforelse
                </div>
            @endforeach
        </div>

        @if (auth()->user()->role === 'admin')
            <div class="p-3">
                <a href="{{ route('users.index') }}"
                    class="block rounded-lg bg-[#8B6B56] px-3 py-2.5 text-center text-xs font-semibold text-white transition hover:bg-[#765746]">
                    Edit Manajemen Pengguna
                </a>
            </div>
        @endif
    </div>
</div>
