<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Profil Pengguna | STOCKIFY</title>
</head>

<body class="min-h-screen overflow-x-hidden bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen w-full px-3 py-5 md:ml-[255px] md:w-[calc(100%-255px)] md:px-5 lg:px-8">

        <div class="mx-auto w-full max-w-[1450px]">

            <!-- HEADER -->
            <div class="mb-5 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <h1 class="text-lg font-semibold text-[#BD6688] sm:text-xl">
                        Profil Pengguna
                    </h1>
                    <p class="mt-1 text-[10px] text-[#a68b98] sm:text-xs">
                        Kelola informasi profil dan akun Stockify.
                    </p>
                </div>

                <!-- DROPDOWN AKUN -->
                <div class="relative shrink-0">
                    <button id="userDropdownButton"
                        data-dropdown-toggle="userDropdown"
                        data-dropdown-placement="bottom-end"
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-white px-2.5 py-2 text-[10px] font-semibold text-[#A95778] shadow-sm ring-1 ring-[#f0dce4] hover:bg-[#FCE4EC] sm:px-3 sm:text-xs">
                        👤 {{ ucfirst(auth()->user()->role) }}
                        <span>⌄</span>
                    </button>

                    <div id="userDropdown"
                        class="z-50 hidden max-h-[350px] w-56 overflow-y-auto rounded-xl border border-[#f0dce4] bg-white p-3 shadow-lg">

                        <p class="mb-2 text-xs font-semibold text-[#A95778]">
                            Daftar Akun Pengguna
                        </p>

                        @php
                            $roleUsers = \App\Models\User::orderBy('id')->get()->groupBy('role');
                        @endphp

                        @foreach([
                            'server' => 'Server',
                            'admin' => 'Admin',
                            'manager' => 'Manager',
                            'staff' => 'Staff'
                        ] as $role => $label)

                            <div class="border-b border-[#f5e5eb] py-2">
                                <p class="mb-1 text-[10px] font-semibold text-[#a68b98]">
                                    {{ $label }}
                                </p>

                                @forelse($roleUsers->get($role, collect()) as $account)
                                    <form action="{{ route('account.switch', $account->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Beralih ke akun {{ $account->name }}?')">
                                        @csrf

                                        <button type="submit"
                                            @disabled($account->id === auth()->id())
                                            class="mb-1 flex w-full items-center justify-between rounded-md px-2 py-2 text-left text-[11px]
                                            {{ $account->id === auth()->id()
                                                ? 'bg-[#FCE4EC] font-semibold text-[#A95778]'
                                                : 'text-[#765464] hover:bg-[#fff5f8]' }}">
                                            {{ $account->name }}
                                            {{ $account->id === auth()->id() ? '✓ Aktif' : '→' }}
                                        </button>
                                    </form>
                                @empty
                                    <p class="text-[10px] text-[#a68b98]">
                                        Belum ada akun.
                                    </p>
                                @endforelse
                            </div>
                        @endforeach

                        @if(in_array(auth()->user()->role, ['admin', 'server']))
                            <a href="{{ route('users.index') }}"
                                class="mt-2 block rounded-lg bg-[#BD6688] px-2 py-2 text-center text-[10px] font-semibold text-white hover:bg-[#a95778]">
                                Edit Manajemen Pengguna
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-[11px] text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <!-- DUA KOLOM SELALU BERDAMPINGAN -->
            <div class="grid w-full grid-cols-[minmax(0,1fr)_minmax(0,1fr)] items-stretch gap-2 sm:gap-4 lg:gap-5">

                <!-- KOLOM KIRI: FORM PROFIL -->
                <section class="min-w-0 rounded-xl border border-[#f3dce5] bg-white p-2 shadow-sm sm:rounded-2xl sm:p-4 lg:p-5">

                    <div class="mb-3 border-b border-[#f3dce5] pb-2">
                        <h2 class="text-[11px] font-semibold text-[#BD6688] sm:text-sm">
                            Informasi Profil
                        </h2>
                        <p class="mt-1 text-[9px] text-[#a68b98] sm:text-[11px]">
                            Perbarui informasi akun.
                        </p>
                    </div>

                    <form action="{{ route('profil.update') }}" method="POST" class="space-y-3 sm:space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="name" class="mb-1 block text-[9px] font-semibold sm:text-xs">
                                Nama Lengkap
                            </label>
                            <input type="text" id="name" name="name"
                                value="{{ old('name', $user->name) }}"
                                class="w-full min-w-0 rounded-lg border border-[#e8c5d4] bg-[#fffafd] p-2 text-[9px] text-[#765464] outline-none focus:border-[#BD6688] focus:ring-1 focus:ring-[#f5d1df] sm:p-2.5 sm:text-xs">
                            @error('name')
                                <p class="mt-1 text-[9px] text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-1 block text-[9px] font-semibold sm:text-xs">
                                Email
                            </label>
                            <input type="email" id="email" name="email"
                                value="{{ old('email', $user->email) }}"
                                class="w-full min-w-0 rounded-lg border border-[#e8c5d4] bg-[#fffafd] p-2 text-[9px] text-[#765464] outline-none focus:border-[#BD6688] focus:ring-1 focus:ring-[#f5d1df] sm:p-2.5 sm:text-xs">
                            @error('email')
                                <p class="mt-1 text-[9px] text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="border-t border-[#f3dce5] pt-2">
                            <h3 class="text-[10px] font-semibold text-[#BD6688] sm:text-xs">
                                Ubah Password
                            </h3>
                            <p class="mt-1 text-[9px] text-[#a68b98]">
                                Kosongkan jika tidak ingin mengganti.
                            </p>
                        </div>

                        <div>
                            <label for="password" class="mb-1 block text-[9px] font-semibold sm:text-xs">
                                Password Baru
                            </label>
                            <input type="password" id="password" name="password"
                                placeholder="Password baru"
                                class="w-full min-w-0 rounded-lg border border-[#e8c5d4] bg-[#fffafd] p-2 text-[9px] text-[#765464] outline-none focus:border-[#BD6688] focus:ring-1 focus:ring-[#f5d1df] sm:p-2.5 sm:text-xs">
                            @error('password')
                                <p class="mt-1 text-[9px] text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-1 block text-[9px] font-semibold sm:text-xs">
                                Konfirmasi Password
                            </label>
                            <input type="password" id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                class="w-full min-w-0 rounded-lg border border-[#e8c5d4] bg-[#fffafd] p-2 text-[9px] text-[#765464] outline-none focus:border-[#BD6688] focus:ring-1 focus:ring-[#f5d1df] sm:p-2.5 sm:text-xs">
                        </div>

                        <button type="submit"
                            class="w-full rounded-lg bg-[#BD6688] px-2 py-2 text-[9px] font-semibold text-white transition hover:bg-[#a95778] sm:text-xs">
                            Simpan Perubahan
                        </button>
                    </form>
                </section>

                <!-- KOLOM KANAN: DAFTAR AKUN -->
                <section class="min-w-0 rounded-xl border border-[#f3dce5] bg-white p-2 shadow-sm sm:rounded-2xl sm:p-4 lg:p-5">

                    <div class="mb-3 border-b border-[#f3dce5] pb-2">
                        <h2 class="text-[11px] font-semibold text-[#BD6688] sm:text-sm">
                            Daftar Akun Stockify
                        </h2>
                        <p class="mt-1 text-[9px] text-[#a68b98] sm:text-[11px]">
                            Informasi akun berdasarkan role.
                        </p>
                    </div>

                    @php
                        $roles = [
                            'server' => 'Server',
                            'admin' => 'Admin',
                            'manager' => 'Manager Gudang',
                            'staff' => 'Staff Gudang'
                        ];
                    @endphp

                    <div class="divide-y divide-[#f3dce5]">
                        @foreach($roles as $role => $label)
                            @php
                                $account = \App\Models\User::where('role', $role)->first();
                            @endphp

                            <div class="flex min-w-0 items-start gap-1.5 py-3 sm:gap-2">
                                <div class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#FCE4EC] text-[10px] sm:h-8 sm:w-8">
                                    👤
                                </div>

                                <div class="min-w-0 flex-1">
                                    <h3 class="mb-1 text-[10px] font-semibold text-[#BD6688] sm:text-xs">
                                        {{ $label }}
                                    </h3>

                                    @if($account)
                                        <p class="break-all text-[9px] leading-relaxed text-[#765464] sm:text-[11px]">
                                            {{ $account->email }}
                                        </p>
                                        <p class="mt-1 text-[9px] text-[#a68b98]">
                                            Password: Tidak ditampilkan
                                        </p>
                                    @else
                                        <p class="text-[9px] text-[#a68b98]">
                                            Akun belum tersedia.
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

            </div>
        </div>
    </main>

</body>
</html>
