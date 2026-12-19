<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Dashboard | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        {{-- HEADER --}}
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="mb-1 text-xs font-semibold uppercase tracking-[2px] text-[#B49A88]">
                    Overview
                </p>
                <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                    Dashboard
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Ringkasan informasi persediaan barang Stockify.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        {{-- WELCOME BANNER --}}
        <section class="relative mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-[#8B6B56] to-[#B78B72] p-6 text-white shadow-md shadow-[#E8D5C4]/60 md:p-8">

            <div class="relative z-10 max-w-2xl">
                <p class="mb-2 text-xs font-medium uppercase tracking-[2px] text-white/75">
                    Welcome to Stockify
                </p>

                <h2 class="text-2xl font-bold md:text-3xl">
                    Halo, {{ auth()->user()->name ?? 'Pengguna' }}!
                </h2>

                <p class="mt-3 text-sm leading-7 text-white/90">
                    Selamat datang kembali di Stockify. Pantau dan kelola persediaan barang dengan lebih mudah, cepat, dan efisien.
                </p>
            </div>

            {{-- DEKORASI --}}
            <div class="pointer-events-none absolute -right-8 -top-12 h-48 w-48 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-2 -top-6 h-36 w-36 rounded-full border border-white/10"></div>

            <svg class="pointer-events-none absolute bottom-5 right-8 h-24 w-24 text-white/15 md:right-14 md:h-32 md:w-32"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="m3 7 9-4 9 4-9 4-9-4Z"/>
                <path d="M3 7v10l9 4 9-4V7"/>
                <path d="M12 11v10"/>
            </svg>
        </section>

        {{-- STATISTIK --}}
        <section class="mb-8">

            <div class="mb-4">
                <h3 class="text-lg font-bold text-[#765746]">
                    Ringkasan Persediaan
                </h3>
                <p class="mt-1 text-xs text-[#A18B7D]">
                    Informasi keseluruhan data persediaan barang.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- TOTAL KATEGORI --}}
                <article class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#8B6B56]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 7h18v14H3z"/>
                                <path d="M3 7l2-4h14l2 4"/>
                                <path d="M9 11h6"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Kategori
                        </span>
                    </div>
                    <p class="text-sm text-[#A18B7D]">Total Kategori</p>
                    <p class="mt-1 text-2xl font-bold text-[#765746]">
                        {{ number_format($totalKategori, 0, ',', '.') }}
                    </p>
                </article>

                {{-- TOTAL BARANG --}}
                <article class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#8B6B56]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m3 7 9-4 9 4-9 4-9-4Z"/>
                                <path d="M3 7v10l9 4 9-4V7"/>
                                <path d="M12 11v10"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Produk
                        </span>
                    </div>
                    <p class="text-sm text-[#A18B7D]">Total Barang</p>
                    <p class="mt-1 text-2xl font-bold text-[#765746]">
                        {{ number_format($totalBarang, 0, ',', '.') }}
                    </p>
                </article>

                {{-- BARANG MASUK --}}
                <article class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#8B6B56]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 16V4"/>
                                <path d="m7 9 5-5 5 5"/>
                                <path d="M4 16v4h16v-4"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Masuk
                        </span>
                    </div>
                    <p class="text-sm text-[#A18B7D]">Barang Masuk</p>
                    <p class="mt-1 text-2xl font-bold text-[#765746]">
                        {{ number_format($totalMasuk, 0, ',', '.') }}
                    </p>
                </article>

                {{-- BARANG KELUAR --}}
                <article class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#8B6B56]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 4v12"/>
                                <path d="m7 11 5 5 5-5"/>
                                <path d="M4 16v4h16v-4"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Keluar
                        </span>
                    </div>
                    <p class="text-sm text-[#A18B7D]">Barang Keluar</p>
                    <p class="mt-1 text-2xl font-bold text-[#765746]">
                        {{ number_format($totalKeluar, 0, ',', '.') }}
                    </p>
                </article>

            </div>
        </section>

        {{-- TABEL DAN STOK MENIPIS --}}
        <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">

            {{-- BARANG TERBARU --}}
            <div class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm xl:col-span-2">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDE2D8] px-5 py-5 md:px-6">
                    <div>
                        <h3 class="text-base font-bold text-[#765746]">
                            Barang Terbaru
                        </h3>
                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Daftar barang yang terakhir ditambahkan.
                        </p>
                    </div>

                    <a href="{{ route('produk.index') }}"
                       class="rounded-lg border border-[#E5D4C6] px-3 py-2 text-xs font-semibold text-[#8B6B56] transition hover:bg-[#F3E9DF]">
                        Lihat Semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[480px] text-left text-sm text-[#5F493D]">

                        <thead class="bg-[#FAF5EF] text-[10px] font-bold uppercase tracking-wider text-[#8B6B56]">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">No</th>
                                <th scope="col" class="px-5 py-3.5">Nama Barang</th>
                                <th scope="col" class="px-5 py-3.5">Kategori</th>
                                <th scope="col" class="px-5 py-3.5">Stok</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($barangTerbaru as $index => $barang)
                                <tr class="border-b border-[#F1E9E1] transition hover:bg-[#FAF5EF]">
                                    <td class="px-5 py-4 text-xs text-[#A18B7D]">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-5 py-4 font-semibold text-[#765746]">
                                        {{ $barang->nama_produk }}
                                    </td>

                                    <td class="px-5 py-4 text-xs text-[#8B7769]">
                                        {{ $barang->kategori->nama_kategori ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-lg bg-[#F3E9DF] px-2.5 py-1 text-xs font-semibold text-[#765746]">
                                            {{ $barang->stok }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center">
                                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#F3E9DF] text-[#A18B7D]">
                                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m3 7 9-4 9 4-9 4-9-4Z"/>
                                                <path d="M3 7v10l9 4 9-4V7"/>
                                                <path d="M12 11v10"/>
                                            </svg>
                                        </div>
                                        <p class="text-sm font-medium text-[#765746]">
                                            Belum ada data barang
                                        </p>
                                        <p class="mt-1 text-xs text-[#A18B7D]">
                                            Data barang akan ditampilkan di sini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

            {{-- STOK MENIPIS --}}
            <div class="rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="border-b border-[#EDE2D8] px-5 py-5 md:px-6">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#8B6B56]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 9v4"/>
                                <path d="M12 17h.01"/>
                                <path d="M10.3 3.9 2.5 17.4A2 2 0 0 0 4.2 20h15.6a2 2 0 0 0 1.7-2.6L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-base font-bold text-[#765746]">
                                Stok Menipis
                            </h3>
                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Pantau persediaan barang.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="px-5 py-8 md:px-6">
                    <div class="flex flex-col items-center justify-center py-5 text-center">
                        <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#F3E9DF] text-[#A18B7D]">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m3 7 9-4 9 4-9 4-9-4Z"/>
                                <path d="M3 7v10l9 4 9-4V7"/>
                                <path d="M12 11v10"/>
                            </svg>
                        </div>

                        <p class="text-sm font-semibold text-[#765746]">
                            Belum ada informasi stok
                        </p>

                        <p class="mt-2 max-w-[220px] text-xs leading-6 text-[#A18B7D]">
                            Informasi barang dengan stok menipis akan ditampilkan di bagian ini.
                        </p>
                    </div>
                </div>

            </div>
        </section>

        {{-- FOOTER --}}
        <footer class="py-8 text-center text-[11px] tracking-wide text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </footer>

    </main>

</body>
</html>
