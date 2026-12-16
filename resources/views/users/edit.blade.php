<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Edit Pengguna | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-8 md:ml-[255px] md:px-8 lg:px-10">

        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">Edit Pengguna</h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Perbarui informasi akun pengguna Stockify.
                </p>
            </div>

            <!-- Dropdown akun Flowbite -->
            <div class="relative">
                <button id="userDropdownButton"
                    data-dropdown-toggle="userDropdown"
                    data-dropdown-placement="bottom-end"
                    class="flex items-center gap-2 rounded-xl border border-[#f0d6e1] bg-white px-4 py-2.5 text-sm font-medium shadow-sm hover:bg-[#fff0f5]">
                    👤 Pengguna
                    <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                    </svg>
                </button>

                <div id="userDropdown"
                    class="z-50 hidden w-72 rounded-xl border border-[#f0d6e1] bg-white shadow-lg">

                    <div class="border-b border-[#f5e4eb] px-4 py-3">
                        <p class="text-sm font-semibold">Ganti Akun</p>
                        <p class="text-xs text-[#a68b98]">Pilih akun pengguna</p>
                    </div>

                    <div class="max-h-72 overflow-y-auto p-2">
                        @php
                            $roleUsers = \App\Models\User::orderBy('id')->get()->groupBy('role');
                        @endphp

                        @foreach([
                            'admin' => 'Admin',
                            'manager' => 'Manager',
                            'staff' => 'Staff'
                        ] as $role => $label)

                            @if(isset($roleUsers[$role]))
                                <p class="px-3 pb-1 pt-2 text-xs font-semibold uppercase text-[#b58a9d]">
                                    {{ $label }}
                                </p>

                                @foreach($roleUsers[$role] as $account)
                                    <form action="{{ route('account.switch', $account->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm hover:bg-[#fff0f5] {{ auth()->id() === $account->id ? 'bg-[#fff0f5] font-semibold text-[#bd6688]' : '' }}">
                                            {{ $account->name }}
                                            @if(auth()->id() === $account->id)
                                                <span class="text-xs">Aktif</span>
                                            @endif
                                        </button>
                                    </form>
                                @endforeach
                            @endif
                        @endforeach
                    </div>

                    @if(in_array(auth()->user()->role, ['admin']))
                        <div class="border-t border-[#f5e4eb] p-2">
                            <a href="{{ route('users.index') }}"
                                class="block rounded-lg px-3 py-2 text-sm font-medium text-[#bd6688] hover:bg-[#fff0f5]">
                                ⚙ Manajemen Pengguna
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="max-w-3xl rounded-2xl border border-[#f0dce5] bg-white p-6 shadow-sm md:p-8">

            <h2 class="mb-6 text-base font-semibold">Form Edit Pengguna</h2>

            @if($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium">Nama Lengkap</label>
                    <input type="text" id="name" name="name"
                        value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-xl border border-[#ead5df] bg-[#fffafd] px-4 py-3 text-sm outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-[#f4d5e1]"
                        placeholder="Masukkan nama lengkap">
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium">Email</label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-xl border border-[#ead5df] bg-[#fffafd] px-4 py-3 text-sm outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-[#f4d5e1]"
                        placeholder="contoh@email.com">
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium">Password Baru</label>
                    <input type="password" id="password" name="password"
                        class="w-full rounded-xl border border-[#ead5df] bg-[#fffafd] px-4 py-3 text-sm outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-[#f4d5e1]"
                        placeholder="Kosongkan jika tidak ingin mengganti password">
                    <p class="mt-1 text-xs text-[#a68b98]">
                        Password lama tetap digunakan jika kolom ini dikosongkan.
                    </p>
                </div>

                <div>
                    <label for="role" class="mb-2 block text-sm font-medium">Role Pengguna</label>
                    <select id="role" name="role" required
                        class="w-full rounded-xl border border-[#ead5df] bg-[#fffafd] px-4 py-3 text-sm outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-[#f4d5e1]">
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Manager</option>
                        <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff</option>
                    </select>
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-[#f5e4eb] pt-5">
                    <a href="{{ route('users.index') }}"
                        class="rounded-xl border border-[#ead5df] px-5 py-2.5 text-sm font-medium hover:bg-[#fff5f8]">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-xl bg-[#bd6688] px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-[#a95778]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </main>

</body>
</html>
