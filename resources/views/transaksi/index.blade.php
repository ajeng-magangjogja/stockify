<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Data Transaksi | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen w-full px-5 py-7 md:ml-[255px] md:w-[calc(100%-255px)] md:px-10 lg:px-12 xl:px-16">

        <div class="mx-auto w-full max-w-[1450px]">

            {{-- Header --}}
            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[#a95778] md:text-3xl">
                        Data Transaksi
                    </h1>
                    <p class="mt-1 text-sm text-[#a68b98]">
                        Kelola transaksi barang masuk dan barang keluar Stockify.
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

            {{-- Riwayat Transaksi --}}
            <section class="w-full overflow-hidden rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm md:p-7">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-[#a95778]">
                            Riwayat Transaksi
                        </h2>
                        <p class="mt-1 text-xs text-[#b49aa6]">
                            Daftar transaksi barang masuk dan barang keluar.
                        </p>
                    </div>

                    {{-- Tambah Transaksi --}}
                    @if(in_array(auth()->user()->role, ['server', 'manager', 'staff']))
                        <a href="{{ route('transaksi.create') }}"
                            class="inline-flex items-center rounded-lg bg-[#bd6688] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#a95778] focus:outline-none focus:ring-4 focus:ring-pink-200">
                            + Tambah Transaksi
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
                <div class="w-full overflow-hidden rounded-xl">
    <table class="w-full table-fixed text-left text-[10px] text-[#806776] md:text-xs">

                        <thead class="bg-[#fdf0f5] text-[11px] uppercase tracking-wide text-[#a95778]">
                            <tr>
                                <th class="w-[5%] whitespace-nowrap px-2 py-3 text-center">No</th>
                                <th class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">Kode Transaksi</th>
                                <th class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">Nama Barang</th>
                                <th class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">Jenis Transaksi</th>
                                <th class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">Jumlah</th>
                                <th class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">Tanggal</th>
                                <th class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">Pengguna</th>
                                <td class="break-words px-1.5 py-3 md:px-2">
    {{ $transaksi->keterangan ?? '-' }}
</td>
                                <th class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">Status</th>
                                <th class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($transaksis as $transaksi)

                                <tr class="border-b border-[#f7eaf0] bg-white transition hover:bg-[#fff9fb]">

                                    <td class="w-[5%] whitespace-nowrap px-2 py-3 text-center">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3 font-medium text-[#765464]">
                                        {{ $transaksi->kode_transaksi }}
                                    </td>

                                    <td class="px-1.5 py-3 md:px-2 md:py-3">
                                        {{ $transaksi->produk->nama_produk ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">
                                        @if($transaksi->jenis_transaksi == 'masuk')
                                            <span class="rounded-full bg-green-50 px-3 py-1 text-[10px] font-semibold text-green-700">
                                                Barang Masuk
                                            </span>
                                        @else
                                            <span class="rounded-full bg-rose-50 px-3 py-1 text-[10px] font-semibold text-rose-600">
                                                Barang Keluar
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3 font-medium">
                                        {{ $transaksi->jumlah }}
                                    </td>

                                    <td class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">
                                        {{ $transaksi->tanggal_transaksi }}
                                    </td>

                                    <td class="px-1.5 py-3 md:px-2 md:py-3">
                                        {{ $transaksi->user->name ?? '-' }}
                                    </td>

                                    <td class="px-1.5 py-3 md:px-2 md:py-3">
                                        {{ $transaksi->keterangan ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">
                                        @if($transaksi->status == 'persiapan')
                                            <span class="rounded-full bg-amber-50 px-3 py-1 text-[10px] font-semibold text-amber-700">
                                                Persiapan
                                            </span>
                                        @elseif($transaksi->status == 'selesai')
                                            <span class="rounded-full bg-green-50 px-3 py-1 text-[10px] font-semibold text-green-700">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="rounded-full bg-gray-100 px-3 py-1 text-[10px] font-semibold text-gray-600">
                                                {{ ucfirst($transaksi->status) }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-1.5 py-3 md:px-2 md:py-3 text-center">

                                        @if(
                                            $transaksi->jenis_transaksi == 'keluar' &&
                                            $transaksi->status == 'persiapan'
                                        )

                                            @if(in_array(auth()->user()->role, ['server', 'manager', 'staff']))

                                                <form action="{{ route('transaksi.konfirmasi', $transaksi->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin mengonfirmasi transaksi ini?')">

                                                    @csrf

                                                    <button type="submit"
                                                        class="rounded-lg bg-[#bd6688] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#a95778]">
                                                        Konfirmasi
                                                    </button>
                                                </form>

                                            @else
                                                <span class="text-[10px] text-[#b49aa6]">
                                                    Menunggu konfirmasi
                                                </span>
                                            @endif

                                        @else
                                            <span class="text-[#b49aa6]">-</span>
                                        @endif

                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-10 text-center text-sm text-[#b49aa6]">
                                        Belum ada transaksi barang.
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

        </div>
    </main>

</body>
</html>
