<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Dashboard Manager | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen ml-[255px] p-7">

        {{-- HEADER --}}
        <header class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="mb-1 text-[10px] font-semibold uppercase tracking-[2px] text-[#B49A88]">
                    Management Overview
                </p>
                <h1 class="text-xl font-bold text-[#765746]">
                    Dashboard Manager
                </h1>
                <p class="mt-1 text-xs text-[#A18B7D]">
                    Pantau dan kelola operasional persediaan Stockify.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        {{-- WELCOME --}}
        <section class="mb-6 rounded-xl bg-gradient-to-r from-[#8B6B56] to-[#B78B72] p-5 text-white shadow-sm">
            <p class="mb-2 text-[10px] uppercase tracking-[2px] text-white/75">
                Manager Panel
            </p>

            <h2 class="text-xl font-bold">
                Halo, {{ auth()->user()->name }}!
            </h2>

            <p class="mt-2 text-xs leading-6 text-white/90">
                Selamat datang di dashboard Manager.
                Pantau transaksi, persediaan, dan aktivitas operasional gudang.
            </p>
        </section>

        {{-- RINGKASAN --}}
        <section class="mb-6">
            <div class="mb-3">
                <h3 class="text-base font-bold text-[#765746]">
                    Ringkasan Persediaan
                </h3>
                <p class="mt-1 text-[11px] text-[#A18B7D]">
                    Statistik barang dan transaksi hari ini.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

                {{-- TOTAL PRODUK --}}
                <article class="rounded-xl border border-[#EDE2D8] bg-white p-4 shadow-sm">
                    <div class="mb-3 flex items-center justify-between">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F3E9DF]">
                            <span class="text-lg">📦</span>
                        </div>
                        <span class="text-[9px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Produk
                        </span>
                    </div>
                    <p class="text-xs text-[#A18B7D]">Total Produk Aktif</p>
                    <p class="mt-1 text-xl font-bold text-[#765746]">
                        {{ number_format($totalProduk, 0, ',', '.') }}
                    </p>
                </article>

                {{-- BARANG MASUK --}}
                <article class="rounded-xl border border-[#EDE2D8] bg-white p-4 shadow-sm">
                    <div class="mb-3 flex items-center justify-between">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F3E9DF]">
                            <span class="text-lg">📥</span>
                        </div>
                        <span class="text-[9px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Masuk
                        </span>
                    </div>
                    <p class="text-xs text-[#A18B7D]">Transaksi Masuk Hari Ini</p>
                    <p class="mt-1 text-xl font-bold text-[#765746]">
                        {{ number_format($transaksiMasukHariIni, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-[10px] text-[#A18B7D]">
                        {{ number_format($jumlahMasukHariIni, 0, ',', '.') }} unit
                    </p>
                </article>

                {{-- BARANG KELUAR --}}
                <article class="rounded-xl border border-[#EDE2D8] bg-white p-4 shadow-sm">
                    <div class="mb-3 flex items-center justify-between">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F3E9DF]">
                            <span class="text-lg">📤</span>
                        </div>
                        <span class="text-[9px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Keluar
                        </span>
                    </div>
                    <p class="text-xs text-[#A18B7D]">Transaksi Keluar Hari Ini</p>
                    <p class="mt-1 text-xl font-bold text-[#765746]">
                        {{ number_format($transaksiKeluarHariIni, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-[10px] text-[#A18B7D]">
                        {{ number_format($jumlahKeluarHariIni, 0, ',', '.') }} unit
                    </p>
                </article>

                {{-- STOK MENIPIS --}}
                <article class="rounded-xl border border-[#EDE2D8] bg-white p-4 shadow-sm">
                    <div class="mb-3 flex items-center justify-between">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F3E9DF]">
                            <span class="text-lg">⚠️</span>
                        </div>
                        <span class="text-[9px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Peringatan
                        </span>
                    </div>
                    <p class="text-xs text-[#A18B7D]">Stok Menipis</p>
                    <p class="mt-1 text-xl font-bold text-[#765746]">
                        {{ $stokMenipis->count() }}
                    </p>
                    <p class="mt-1 text-[10px] text-[#A18B7D]">
                        Produk perlu diperhatikan
                    </p>
                </article>

            </div>
        </section>

        {{-- STOK MENIPIS --}}
        <section class="mb-6 overflow-hidden rounded-xl border border-[#EDE2D8] bg-white shadow-sm">

            <div class="border-b border-[#EDE2D8] px-5 py-4">
                <h3 class="text-sm font-bold text-[#765746]">
                    Peringatan Stok Menipis
                </h3>
                <p class="mt-1 text-[11px] text-[#A18B7D]">
                    Produk yang stoknya mencapai batas minimum.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[500px] text-left">
                    <thead class="bg-[#FAF5EF] text-[10px] font-bold uppercase tracking-wider text-[#8B6B56]">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama Produk</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Stok</th>
                            <th class="px-4 py-3">Stok Minimum</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($stokMenipis as $index => $produk)
                            <tr class="border-b border-[#F1E9E1] transition hover:bg-[#FAF5EF]">
                                <td class="px-4 py-3 text-[11px] text-[#A18B7D]">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-4 py-3 text-xs font-semibold text-[#765746]">
                                    {{ $produk->nama_produk }}
                                </td>
                                <td class="px-4 py-3 text-[11px] text-[#8B7769]">
                                    {{ $produk->kategori->nama_kategori ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-xs font-semibold text-red-600">
                                    {{ $produk->stok }}
                                </td>
                                <td class="px-4 py-3 text-[11px] text-[#8B7769]">
                                    {{ $produk->stok_minimum }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-xs text-[#A18B7D]">
                                    Tidak ada produk dengan stok menipis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- STOCK OPNAME MENUNGGU --}}
        <section class="overflow-hidden rounded-xl border border-[#EDE2D8] bg-white shadow-sm">

            <div class="border-b border-[#EDE2D8] px-5 py-4">
                <h3 class="text-sm font-bold text-[#765746]">
                    Stock Opname Menunggu Konfirmasi
                </h3>
                <p class="mt-1 text-[11px] text-[#A18B7D]">
                    Daftar pemeriksaan stok yang perlu ditindaklanjuti.
                </p>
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
                        @forelse($opnameMenunggu as $index => $opname)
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
                                    Tidak ada Stock Opname yang menunggu konfirmasi.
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
