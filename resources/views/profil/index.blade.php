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
                <div class="ml-[170px] min-w-0">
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

            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-xs text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <!-- DUA KOLOM -->
            <div class="mx-auto grid min-h-[500px] w-full max-w-[900px] grid-cols-[minmax(0,1fr)_minmax(0,1fr)] items-stretch gap-3 sm:gap-4">

                <!-- KOLOM KIRI: FORM PROFIL -->
                <section class="min-w-0 rounded-xl border border-[#f3dce5] bg-white p-3 shadow-sm sm:rounded-2xl sm:p-5">

                    <div class="mb-5 border-b border-[#f3dce5] pb-3">
                        <h2 class="text-sm font-semibold text-[#BD6688] sm:text-base">
                            Informasi Profil
                        </h2>
                        <p class="mt-1 text-[11px] text-[#a68b98] sm:text-xs">
                            Perbarui informasi akun.
                        </p>
                    </div>

                    <form action="{{ route('profil.update') }}" method="POST" class="space-y-4 sm:space-y-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="name" class="mb-2 block text-xs font-semibold sm:text-sm">
                                Nama Lengkap
                            </label>

                            <input type="text" id="name" name="name"
                                value="{{ old('name', $user->name) }}"
                                class="w-full min-w-0 rounded-lg border border-[#e8c5d4] bg-[#fffafd] p-3 text-xs text-[#765464] outline-none focus:border-[#BD6688] focus:ring-1 focus:ring-[#f5d1df] sm:text-sm">

                            @error('name')
                                <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-2 block text-xs font-semibold sm:text-sm">
                                Email
                            </label>

                            <input type="email" id="email" name="email"
                                value="{{ old('email', $user->email) }}"
                                class="w-full min-w-0 rounded-lg border border-[#e8c5d4] bg-[#fffafd] p-3 text-xs text-[#765464] outline-none focus:border-[#BD6688] focus:ring-1 focus:ring-[#f5d1df] sm:text-sm">

                            @error('email')
                                <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="border-t border-[#f3dce5] pt-3">
                            <h3 class="text-xs font-semibold text-[#BD6688] sm:text-sm">
                                Ubah Password
                            </h3>
                            <p class="mt-1 text-[10px] text-[#a68b98] sm:text-xs">
                                Kosongkan jika tidak ingin mengganti.
                            </p>
                        </div>

                        
<div>
    <label for="password" class="mb-2 block text-xs font-semibold sm:text-sm">
        Password Baru
    </label>

    <div class="relative">
        <input type="password" id="password" name="password"
            placeholder="Password baru"
            class="w-full min-w-0 rounded-lg border border-[#e8c5d4] bg-[#fffafd] p-3 pr-12 text-xs text-[#765464] outline-none focus:border-[#BD6688] focus:ring-1 focus:ring-[#f5d1df] sm:text-sm">

        <button type="button" onclick="togglePassword('password', 'passwordIcon')"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-lg text-[#BD6688] hover:text-[#a95778]"
            title="Lihat password">
            <span id="passwordIcon">👁️</span>
        </button>
    </div>

    @error('password')
        <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p>
    @enderror
</div>


                       
<div>
    <label for="password_confirmation" class="mb-2 block text-xs font-semibold sm:text-sm">
        Konfirmasi Password
    </label>

    <div class="relative">
        <input type="password" id="password_confirmation"
            name="password_confirmation"
            placeholder="Ulangi password"
            class="w-full min-w-0 rounded-lg border border-[#e8c5d4] bg-[#fffafd] p-3 pr-12 text-xs text-[#765464] outline-none focus:border-[#BD6688] focus:ring-1 focus:ring-[#f5d1df] sm:text-sm">

        <button type="button"
            onclick="togglePassword('password_confirmation', 'confirmationIcon')"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-lg text-[#BD6688] hover:text-[#a95778]">
            <span id="confirmationIcon">👁️</span>
        </button>
    </div>
</div>


                        <button type="submit"
                            class="w-full rounded-lg bg-[#BD6688] px-3 py-3 text-xs font-semibold text-white transition hover:bg-[#a95778] sm:text-sm">
                            Simpan Perubahan
                        </button>
                    </form>
                </section>

                <!-- KOLOM KANAN: DAFTAR AKUN -->
                <section class="min-w-0 rounded-xl border border-[#f3dce5] bg-white p-3 shadow-sm sm:rounded-2xl sm:p-5">

                    <div class="mb-5 border-b border-[#f3dce5] pb-3">
                        <h2 class="text-sm font-semibold text-[#BD6688] sm:text-base">
                            Daftar Akun Stockify
                        </h2>
                        <p class="mt-1 text-[11px] text-[#a68b98] sm:text-xs">
                            Informasi akun berdasarkan role.
                        </p>
                    </div>

                    @php
                        $roles = [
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

                            <div class="flex min-w-0 items-start gap-3 py-4 sm:gap-4">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#FCE4EC] text-sm sm:h-11 sm:w-11 sm:text-base">
                                    👤
                                </div>

                                <div class="min-w-0 flex-1">
                                    <h3 class="mb-2 text-xs font-semibold text-[#BD6688] sm:text-sm">
                                        {{ $label }}
                                    </h3>

                                    @if($account)
                                        <p class="break-all text-xs leading-relaxed text-[#765464] sm:text-sm">
                                            {{ $account->email }}
                                        </p>

                                        <p class="mt-2 text-[10px] text-[#a68b98] sm:text-xs">
                                            Password: Tidak ditampilkan
                                        </p>
                                    @else
                                        <p class="text-xs text-[#a68b98]">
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


<script>
    function togglePassword(fieldId, iconId) {
        const password = document.getElementById(fieldId);
        const icon = document.getElementById(iconId);

        if (password.type === 'password') {
            password.type = 'text';
            icon.textContent = '🙈';
        } else {
            password.type = 'password';
            icon.textContent = '👁️';
        }
    }
</script>


</body>
</html>
