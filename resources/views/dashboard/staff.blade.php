<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Dashboard Staff | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen ml-[255px] p-7">

        {{-- HEADER --}}
        <header class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="mb-1 text-[10px] font-semibold uppercase tracking-[2px] text-[#B49A88]">
                    Staff Overview
                </p>
                <h1 class="text-xl font-bold text-[#765746]">
                    Dashboard Staff
                </h1>
                <p class="mt-1 text-xs text-[#A18B7D]">
                    Pantau tugas dan aktivitas operasional gudang.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        {{-- WELCOME --}}
        <section class="mb-6 rounded-xl bg-gradient-to-r from-[#8B6B56] to-[#B78B72] p-5 text-white shadow-sm">
            <p class="mb-2 text-[10px] uppercase tracking-[2px] text-white/75">
                Staff Panel
            </p>

            <h2 class="text-xl font-bold">
                Halo, {{ auth()->user()->name }}!
            </h2>

            <p class="mt-2 text-xs leading-6 text-white/90">
                Selamat datang di dashboard Staff.
                Kelola pencatatan transaksi dan pemeriksaan stok gudang.
            </p>
        </section>

        {{-- RINGKASAN TUGAS --}}
        <section class="mb-6">
            <div class="mb-3">
                <h3 class="text-base font-bold text-[#765746]">
                    Ringkasan Tugas
                </h3>
                <p class="mt-1 text-[11px] text-[#A18B7D]">
                    Aktivitas yang perlu diperhatikan.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                {{-- STOCK OPNAME --}}
                <article class="rounded-xl border border-[#EDE2D8] bg-white p-4 shadow-sm">
                    <div class="mb-3 flex items-center justify-between">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F3E9DF]">
                            <span class="text-lg">📋</span>
                        </div>
                        <span class="text-[9px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Pemeriksaan
                        </span>
                    </div>

                    <p class="text-xs text-[#A18B7D]">
                        Stock Opname Menunggu
                    </p>
                    <p class="mt-1 text-xl font-bold text-[#765746]">
                        {{ $tugasPemeriksaan->count() }}
                    </p>
                    <p class="mt-1 text-[10px] text-[#A18B7D]">
                        Data pemeriksaan stok
                    </p>
                </article>

                {{-- TRANSAKSI KELUAR --}}
                <article class="rounded-xl border border-[#EDE2D8] bg-white p-4 shadow-sm">
                    <div class="mb-3 flex items-center justify-between">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F3E9DF]">
                            <span class="text-lg">📤</span>
                        </div>
                        <span class="text-[9px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Transaksi
                        </span>
                    </div>

                    <p class="text-xs text-[#A18B7D]">
                        Transaksi Keluar Persiapan
                    </p>
                    <p class="mt-1 text-xl font-bold text-[#765746]">
                        {{ $tugasPenyiapan->count() }}
                    </p>
                    <p class="mt-1 text-[10px] text-[#A18B7D]">
                        Menunggu konfirmasi Manager
                    </p>
                </article>

            </div>
        </section>

        {{-- TUGAS STOCK OPNAME --}}
        <section class="mb-6 overflow-hidden rounded-xl border border-[#EDE2D8] bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDE2D8] px-5 py-4">
                <div>
                    <h3 class="text-sm font-bold text-[#765746]">
                        Tugas Pemeriksaan Stok
                    </h3>
                    <p class="mt-1 text-[11px] text-[#A18B7D]">
                        Daftar Stock Opname yang masih menunggu.
                    </p>
                </div>

                <a href="{{ route('stock-opname.create') }}"
                   class="rounded-lg bg-[#8B6B56] px-3 py-2 text-[11px] font-semibold text-white transition hover:bg-[#765746]">
                    + Tambah Pemeriksaan
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-left">
                    <thead class="bg-[#FAF5EF] text-[10px] font-bold uppercase tracking-wider text-[#8B6B56]">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Kode Opname</th>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Petugas</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tugasPemeriksaan as $index => $opname)
                            <tr class="border-b border-[#F1E9E1] transition hover:bg-[#FAF5EF]">
                                <td class="px-4 py-3 text-[11px] text-[#A18B7D]">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-4 py-3 text-[11px] text-[#8B7769]">
                                    {{ $opname->kode_opname }}
                                </td>
                                <td class="px-4 py-3 text-xs font-semibold text-[#765746]">
                                    {{ $opname->produk->nama_produk ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-[11px] text-[#8B7769]">
                                    {{ $opname->user->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-[11px] text-[#8B7769]">
                                    {{ $opname->tanggal_opname }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-md bg-amber-100 px-2.5 py-1 text-[10px] font-semibold text-amber-700">
                                        Menunggu
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-xs text-[#A18B7D]">
                                    Tidak ada tugas pemeriksaan stok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- TUGAS TRANSAKSI KELUAR --}}
        <section class="overflow-hidden rounded-xl border border-[#EDE2D8] bg-white shadow-sm">

            <div class="border-b border-[#EDE2D8] px-5 py-4">
                <h3 class="text-sm font-bold text-[#765746]">
                    Persiapan Transaksi Barang Keluar
                </h3>
                <p class="mt-1 text-[11px] text-[#A18B7D]">
                    Transaksi yang menunggu konfirmasi Manager.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-left">
                    <thead class="bg-[#FAF5EF] text-[10px] font-bold uppercase tracking-wider text-[#8B6B56]">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Kode Transaksi</th>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Jumlah</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tugasPenyiapan as $index => $transaksi)
                            <tr class="border-b border-[#F1E9E1] transition hover:bg-[#FAF5EF]">
                                <td class="px-4 py-3 text-[11px] text-[#A18B7D]">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-4 py-3 text-[11px] text-[#8B7769]">
                                    {{ $transaksi->kode_transaksi }}
                                </td>
                                <td class="px-4 py-3 text-xs font-semibold text-[#765746]">
                                    {{ $transaksi->produk->nama_produk ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-[11px] text-[#8B7769]">
                                    {{ $transaksi->jumlah }}
                                </td>
                                <td class="px-4 py-3 text-[11px] text-[#8B7769]">
                                    {{ $transaksi->tanggal_transaksi }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-md bg-amber-100 px-2.5 py-1 text-[10px] font-semibold text-amber-700">
                                        Persiapan
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-xs text-[#A18B7D]">
                                    Tidak ada transaksi yang perlu disiapkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="py-6 text-center text-[10px] tracking-wide text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </footer>

    </main>
</body>
</html>
