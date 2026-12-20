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

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="mb-1 text-xs font-semibold uppercase tracking-[2px] text-[#B49A88]">
                    Management Overview
                </p>
                <h1 class="text-2xl font-bold text-[#765746] md:text-3xl">
                    Dashboard Manager
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Pantau dan kelola operasional persediaan Stockify.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        {{-- WELCOME --}}
        <section class="mb-8 rounded-2xl bg-gradient-to-r from-[#8B6B56] to-[#B78B72] p-6 text-white shadow-md md:p-8">
            <p class="mb-2 text-xs uppercase tracking-[2px] text-white/75">
                Manager Panel
            </p>

            <h2 class="text-2xl font-bold md:text-3xl">
                Halo, {{ auth()->user()->name }}!
            </h2>

            <p class="mt-3 text-sm leading-7 text-white/90">
                Selamat datang di dashboard Manager.
                Pantau transaksi, persediaan, dan aktivitas operasional gudang.
            </p>
        </section>

        {{-- RINGKASAN --}}
        <section class="mb-8">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-[#765746]">
                    Ringkasan Persediaan
                </h3>
                <p class="mt-1 text-xs text-[#A18B7D]">
                    Statistik barang dan transaksi hari ini.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <article class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#A18B7D]">Total Produk Aktif</p>
                    <p class="mt-2 text-2xl font-bold text-[#765746]">
                        {{ number_format($totalProduk, 0, ',', '.') }}
                    </p>
                </article>

                <article class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#A18B7D]">Transaksi Masuk Hari Ini</p>
                    <p class="mt-2 text-2xl font-bold text-[#765746]">
                        {{ number_format($transaksiMasukHariIni, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        {{ number_format($jumlahMasukHariIni, 0, ',', '.') }} unit
                    </p>
                </article>

                <article class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#A18B7D]">Transaksi Keluar Hari Ini</p>
                    <p class="mt-2 text-2xl font-bold text-[#765746]">
                        {{ number_format($transaksiKeluarHariIni, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        {{ number_format($jumlahKeluarHariIni, 0, ',', '.') }} unit
                    </p>
                </article>

                <article class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#A18B7D]">Stok Menipis</p>
                    <p class="mt-2 text-2xl font-bold text-[#765746]">
                        {{ $stokMenipis->count() }}
                    </p>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Produk perlu diperhatikan
                    </p>
                </article>

            </div>
        </section>

        {{-- STOK MENIPIS --}}
        <section class="mb-8 overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

            <div class="border-b border-[#EDE2D8] px-5 py-5">
                <h3 class="font-bold text-[#765746]">Peringatan Stok Menipis</h3>
                <p class="mt-1 text-xs text-[#A18B7D]">
                    Produk yang stoknya mencapai batas minimum.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[500px] text-left text-sm">
                    <thead class="bg-[#FAF5EF] text-xs uppercase text-[#8B6B56]">
                        <tr>
                            <th class="px-5 py-3">No</th>
                            <th class="px-5 py-3">Nama Produk</th>
                            <th class="px-5 py-3">Kategori</th>
                            <th class="px-5 py-3">Stok</th>
                            <th class="px-5 py-3">Stok Minimum</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($stokMenipis as $index => $produk)
                            <tr class="border-b border-[#F1E9E1]">
                                <td class="px-5 py-4">{{ $index + 1 }}</td>
                                <td class="px-5 py-4 font-semibold">
                                    {{ $produk->nama_produk }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $produk->kategori->nama_kategori ?? '-' }}
                                </td>
                                <td class="px-5 py-4 font-semibold text-red-600">
                                    {{ $produk->stok }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $produk->stok_minimum }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-[#A18B7D]">
                                    Tidak ada produk dengan stok menipis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- STOCK OPNAME MENUNGGU --}}
        <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

            <div class="border-b border-[#EDE2D8] px-5 py-5">
                <h3 class="font-bold text-[#765746]">
                    Stock Opname Menunggu Konfirmasi
                </h3>
                <p class="mt-1 text-xs text-[#A18B7D]">
                    Daftar pemeriksaan stok yang perlu ditindaklanjuti.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[500px] text-left text-sm">
                    <thead class="bg-[#FAF5EF] text-xs uppercase text-[#8B6B56]">
                        <tr>
                            <th class="px-5 py-3">No</th>
                            <th class="px-5 py-3">Kode Opname</th>
                            <th class="px-5 py-3">Produk</th>
                            <th class="px-5 py-3">Petugas</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($opnameMenunggu as $index => $opname)
                            <tr class="border-b border-[#F1E9E1]">
                                <td class="px-5 py-4">{{ $index + 1 }}</td>
                                <td class="px-5 py-4">{{ $opname->kode_opname }}</td>
                                <td class="px-5 py-4 font-semibold">
                                    {{ $opname->produk->nama_produk ?? '-' }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $opname->user->name ?? '-' }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $opname->tanggal_opname }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-lg bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                        Menunggu
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-[#A18B7D]">
                                    Tidak ada Stock Opname yang menunggu konfirmasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="py-8 text-center text-[11px] text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </footer>

    </main>
</body>
</html>
