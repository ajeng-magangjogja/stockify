<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Data Supplier | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        {{-- Header --}}
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#a95778] md:text-3xl">
                    Data Supplier
                </h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Kelola informasi pemasok barang Stockify.
                </p>
            </div>

            {{-- Dropdown Pengguna --}}
            <div class="relative">
                <button id="userDropdownButton"
                    data-dropdown-toggle="userDropdown"
                    data-dropdown-placement="bottom-end"
                    type="button"
                    class="inline-flex items-center gap-2 rounded-xl border border-[#f2dce5] bg-white px-4 py-3 text-sm font-semibold text-[#a95778] shadow-sm transition hover:bg-[#fff0f5] focus:outline-none focus:ring-4 focus:ring-[#f5dce6]">

                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#fce4ec]">
                        👤
                    </span>

                    {{ ucfirst(auth()->user()->role) }}
                    <span>⌄</span>
                </button>

                <div id="userDropdown"
                    class="z-50 hidden w-72 divide-y divide-[#f5e5eb] rounded-xl border border-[#f2dce5] bg-white shadow-xl">

                    <div class="px-4 py-3">
                        <p class="text-sm font-semibold text-[#a95778]">
                            Daftar Akun Pengguna
                        </p>
                        <p class="mt-1 truncate text-xs text-[#a68b98]">
                            {{ auth()->user()->name }}
                        </p>
                    </div>

                    @php
                        $roleUsers = \App\Models\User::orderBy('id')
                            ->get()
                            ->groupBy('role');
                    @endphp

                    <div class="max-h-80 overflow-y-auto p-2">
                        @foreach([
                            'server' => 'Server',
                            'admin' => 'Admin',
                            'manager' => 'Manager',
                            'staff' => 'Staff'
                        ] as $role => $label)

                            <div class="border-b border-[#f7eaf0] px-2 py-2 last:border-0">

                                <p class="mb-2 text-[11px] font-bold uppercase tracking-wide text-[#b18b9d]">
                                    {{ $label }}
                                </p>

                                @forelse($roleUsers->get($role, collect()) as $account)

                                    <form action="{{ route('account.switch', $account->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Beralih ke akun {{ $account->name }}?')">

                                        @csrf

                                        <button type="submit"
                                            @disabled($account->id === auth()->id())
                                            class="mb-1 flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-xs transition
                                            {{ $account->id === auth()->id() ? 'bg-[#fce4ec] font-semibold text-[#a95778]' : 'text-[#765464] hover:bg-[#fff3f7]' }}">

                                            <span>{{ $account->name }}</span>

                                            <span>
                                                {{ $account->id === auth()->id() ? '✓ Aktif' : '→' }}
                                            </span>
                                        </button>
                                    </form>

                                @empty
                                    <p class="px-3 py-1 text-xs text-[#b49aa6]">
                                        Belum ada akun.
                                    </p>
                                @endforelse

                            </div>
                        @endforeach
                    </div>

                    @if(in_array(auth()->user()->role, ['admin', 'server']))
                        <div class="p-3">
                            <a href="{{ route('users.index') }}"
                                class="block rounded-lg bg-[#bd6688] px-3 py-2.5 text-center text-xs font-semibold text-white transition hover:bg-[#a95778]">
                                Edit Manajemen Pengguna
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </header>

        {{-- Daftar Supplier --}}
        <section class="overflow-hidden rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm md:p-6">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-[#a95778]">
                        Daftar Supplier
                    </h2>
                    <p class="mt-1 text-xs text-[#b49aa6]">
                        Informasi seluruh pemasok barang yang terdaftar.
                    </p>
                </div>

                {{-- Tambah Supplier --}}
                @if(in_array(auth()->user()->role, ['server', 'admin']))
                    <a href="{{ route('supplier.create') }}"
                        class="inline-flex items-center rounded-lg bg-[#bd6688] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#a95778] focus:outline-none focus:ring-4 focus:ring-pink-200">
                        + Tambah Supplier
                    </a>
                @endif
            </div>

            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="mb-5 flex items-center rounded-lg bg-green-50 p-4 text-sm text-green-700"
                    role="alert">
                    <span class="mr-2">✓</span>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-xs text-[#806776]">

                    <thead class="bg-[#fdf0f5] text-[11px] uppercase tracking-wide text-[#a95778]">
                        <tr>
                            <th class="whitespace-nowrap px-3 py-3">No</th>
                            <th class="whitespace-nowrap px-3 py-3">Nama Supplier</th>
                            <th class="whitespace-nowrap px-3 py-3">Nama Kontak</th>
                            <th class="whitespace-nowrap px-3 py-3">Telepon</th>
                            <th class="whitespace-nowrap px-3 py-3">Email</th>
                            <th class="whitespace-nowrap px-3 py-3">Alamat</th>

                            @if(in_array(auth()->user()->role, ['server', 'admin']))
                                <th class="whitespace-nowrap px-3 py-3 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($suppliers as $supplier)

                            <tr class="border-b border-[#f7eaf0] bg-white transition hover:bg-[#fff9fb]">

                                <td class="whitespace-nowrap px-3 py-3">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-3 py-3 font-medium text-[#765464]">
                                    {{ $supplier->nama_supplier }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ $supplier->nama_kontak ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3">
                                    {{ $supplier->telepon ?? '-' }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ $supplier->email ?? '-' }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ $supplier->alamat ?? '-' }}
                                </td>

                                @if(in_array(auth()->user()->role, ['server', 'admin']))
                                    <td class="px-3 py-3">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('supplier.edit', $supplier->id) }}"
                                                class="rounded-lg bg-[#d99ab2] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#c47c99]">
                                                Edit
                                            </a>

                                            <form action="{{ route('supplier.destroy', $supplier->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="rounded-lg bg-[#dc6b7d] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#c95469]">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                @endif

                            </tr>

                        @empty
                            <tr>
                                <td colspan="{{ in_array(auth()->user()->role, ['server', 'admin']) ? 7 : 6 }}"
                                    class="px-4 py-10 text-center text-sm text-[#b49aa6]">
                                    Belum ada data supplier.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="py-8 text-center text-xs text-[#b49aa6]">
            © 2026 STOCKIFY. All Rights Reserved. ♡
        </footer>

    </main>

</body>
</html>
