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

    <main class="mx-auto min-h-screen w-full max-w-7xl px-5 py-8 md:px-8 lg:px-10">

        <!-- Header -->
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-[#765464]">
                    Manajemen Pengguna
                </h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Kelola akun Admin, Manager, dan Staff Gudang.
                </p>
            </div>

            <a href="{{ route('users.create') }}"
                class="rounded-xl bg-[#bd6688] px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-[#a95778]">
                + Tambah Pengguna
            </a>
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
        <div class="overflow-hidden rounded-2xl border border-[#f0dce5] bg-white shadow-sm">

            <div class="border-b border-[#f5e4eb] px-6 py-4">
                <h2 class="text-base font-semibold text-[#765464]">
                    Daftar Pengguna
                </h2>
                <p class="mt-1 text-xs text-[#a68b98]">
                    Informasi akun pengguna Stockify.
                </p>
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

                                <td class="whitespace-nowrap px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 font-medium">
                                    {{ $user->name }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    {{ $user->email }}
                                </td>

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

        <!-- Tombol Kembali -->
        <div class="mt-6">
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center rounded-xl border border-[#f0d6e1] bg-white px-4 py-2.5 text-sm font-medium text-[#765464] hover:bg-[#fff0f5]">
                ← Kembali
            </a>
        </div>

    </main>

</body>
</html>
