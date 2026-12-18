<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>User | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="ml-[255px] min-h-screen px-8 py-8">

        <!-- Header -->
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-2xl font-semibold text-[#765746]">
                    Manajemen Pengguna
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Kelola akun Admin, Manager, dan Staff Gudang.
                </p>
            </div>

            <!-- Dropdown Pengguna -->
            <div class="relative">
                <button id="userDropdownButton"
                    data-dropdown-toggle="userDropdown"
                    data-dropdown-placement="bottom-end"
                    class="flex items-center gap-2 rounded-xl border border-[#EDE2D8] bg-white px-4 py-2.5 text-sm font-medium text-[#765746] shadow-sm transition hover:bg-[#F3E9DF]">

                    👤 Pengguna

                    <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2"
                            d="m1 1 4 4 4-4"/>
                    </svg>
                </button>

                <div id="userDropdown"
                    class="z-50 hidden w-72 rounded-xl border border-[#EDE2D8] bg-white shadow-lg">

                    <div class="border-b border-[#EDE2D8] px-4 py-3">
                        <p class="text-sm font-semibold text-[#765746]">
                            Ganti Akun
                        </p>
                        <p class="text-xs text-[#A18B7D]">
                            Pilih akun pengguna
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

                                <p class="px-3 pb-1 pt-2 text-xs font-semibold uppercase text-[#A18B7D]">
                                    {{ $label }}
                                </p>

                                @foreach($roleUsers[$role] as $account)

                                    <form action="{{ route('account.switch', $account->id) }}" method="POST">
                                        @csrf

                                        <button type="submit"
                                            class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm text-[#5F493D] transition hover:bg-[#F3E9DF] {{ auth()->id() === $account->id ? 'bg-[#F3E9DF] font-semibold text-[#765746]' : '' }}">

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

                    <div class="border-t border-[#EDE2D8] p-2">
                        <a href="{{ route('user.index') }}"
                            class="block rounded-lg px-3 py-2 text-sm font-medium text-[#765746] hover:bg-[#F3E9DF]">
                            ⚙ Manajemen Pengguna
                        </a>
                    </div>

                </div>
            </div>

        </div>

        <!-- Notifikasi Berhasil -->
        @if(session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <!-- Notifikasi Error -->
        @if(session('error'))
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <!-- Tabel Pengguna -->
        <div class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

            <div class="border-b border-[#EDE2D8] px-6 py-4">
                <h2 class="text-base font-semibold text-[#765746]">
                    Daftar Pengguna
                </h2>
                <p class="mt-1 text-xs text-[#A18B7D]">
                    Informasi akun pengguna Stockify.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-[#F3E9DF] text-xs uppercase text-[#8B6B56]">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Nama</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Tanggal Dibuat</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EDE2D8]">

                        @forelse($users as $user)

                            <tr class="transition hover:bg-[#FAF5EF]">

                                <td class="whitespace-nowrap px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 font-medium text-[#5F493D]">
                                    {{ $user->name }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-[#765746]">
                                    {{ $user->email }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">

                                    @php
                                        $roleColor = [
                                            'admin' => 'bg-[#E8D5C4] text-[#765746]',
                                            'manager' => 'bg-[#E5E0D5] text-[#6D6657]',
                                            'staff' => 'bg-[#F3E9DF] text-[#8B6B56]',
                                        ][$user->role] ?? 'bg-gray-100 text-gray-700';
                                    @endphp

                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $roleColor }}">
                                        {{ ucfirst($user->role) }}
                                    </span>

                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-[#765746]">
                                    {{ $user->created_at->format('d-m-Y') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('users.edit', $user->id) }}"
                                            class="rounded-lg bg-[#F3E9DF] px-3 py-2 text-xs font-medium text-[#765746] transition hover:bg-[#E8D5C4]">
                                            Edit
                                        </a>

                                        @if(auth()->id() !== $user->id)

                                            <form action="{{ route('users.destroy', $user->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-100">
                                                    Hapus
                                                </button>

                                            </form>

                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-[#A18B7D]">
                                    Belum ada data pengguna.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tombol Tambah Pengguna di Bawah Tabel -->
        <div class="mt-6 flex justify-end">
            <a href="{{ route('users.create') }}"
                class="rounded-xl bg-[#8B6B56] px-5 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-[#765746]">
                + Tambah Pengguna
            </a>
        </div>

    </main>

</body>
</html>
