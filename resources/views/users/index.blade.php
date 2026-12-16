<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Manajemen Pengguna | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-8 md:ml-[255px] md:px-8 lg:px-10">

        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-[#765464]">Manajemen Pengguna</h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Kelola akun Admin, Manager, dan Staff Gudang.
                </p>
            </div>

            <div class="flex items-center gap-3">

                <!-- Dropdown akun -->
                <div class="relative">
                    <button id="userDropdownButton"
                        data-dropdown-toggle="userDropdown"
                        data-dropdown-placement="bottom-end"
                        class="flex items-center gap-2 rounded-xl border border-[#f0d6e1] bg-white px-4 py-2.5 text-sm font-medium text-[#765464] shadow-sm hover:bg-[#fff0f5]">
                        <span>👤</span>
                        <span>Pengguna</span>
                        <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>

                    <div id="userDropdown"
                        class="z-50 hidden w-72 rounded-xl border border-[#f0d6e1] bg-white shadow-lg">

                        <div class="border-b border-[#f5e4eb] px-4 py-3">
                            <p class="text-sm font-semibold text-[#765464]">
                                Ganti Akun
                            </p>
                            <p class="text-xs text-[#a68b98]">
                                Pilih akun untuk berganti pengguna
                            </p>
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
                                    <p class="px-3 pb-1 pt-2 text-xs font-semibold uppercase tracking-wide text-[#b58a9d]">
                                        {{ $label }}
                                    </p>

                                    @foreach($roleUsers[$role] as $account)
                                        <form action="{{ route('account.switch', $account->id) }}"
                                            method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm hover:bg-[#fff0f5] {{ auth()->id() === $account->id ? 'bg-[#fff0f5] font-semibold text-[#bd6688]' : 'text-[#765464]' }}">
                                                <span>{{ $account->name }}</span>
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

                <a href="{{ route('dashboard') }}"
                    class="rounded-xl border border-[#f0d6e1] bg-white px-4 py-2.5 text-sm font-medium text-[#765464] hover:bg-[#fff0f5]">
                    Kembali
                </a>

                <a href="{{ route('users.create') }}"
                    class="rounded-xl bg-[#bd6688] px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-[#a95778]">
                    + Tambah Pengguna
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-[#f0dce5] bg-white shadow-sm">
            <div class="border-b border-[#f5e4eb] px-6 py-4">
                <h2 class="text-base font-semibold text-[#765464]">Daftar Pengguna</h2>
                <p class="mt-1 text-xs text-[#a68b98]">Informasi akun pengguna Stockify.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#fff5f8] text-xs uppercase text-[#9b7889]">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Nama</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Tanggal Dibuat</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#f5e8ee]">
                        @forelse($users as $user)
                            <tr class="hover:bg-[#fffafd]">
                                <td class="whitespace-nowrap px-6 py-4">{{ $loop->iteration }}</td>
                                <td class="whitespace-nowrap px-6 py-4 font-medium">{{ $user->name }}</td>
                                <td class="whitespace-nowrap px-6 py-4">{{ $user->email }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    @php
                                        $roleColor = [
                                            'admin' => 'bg-pink-100 text-pink-700',
                                            'manager' => 'bg-blue-100 text-blue-700',
                                            'staff' => 'bg-amber-100 text-amber-700',
                                        ][$user->role] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $roleColor }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    {{ $user->created_at->format('d-m-Y') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('users.edit', $user->id) }}"
                                            class="rounded-lg bg-[#fff0f5] px-3 py-2 text-xs font-medium text-[#bd6688] hover:bg-[#f9dce7]">
                                            Edit
                                        </a>

                                        @if(auth()->id() !== $user->id)
                                            <form action="{{ route('users.destroy', $user->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-[#a68b98]">
                                    Belum ada data pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>
</html>
