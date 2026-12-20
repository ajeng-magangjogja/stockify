<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Dashboard Admin | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        {{-- HEADER --}}
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="mb-1 text-xs font-semibold uppercase tracking-[2px] text-[#B49A88]">
                    Administrator
                </p>
                <h1 class="text-2xl font-bold text-[#765746] md:text-3xl">
                    Dashboard Admin
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Ringkasan persediaan dan aktivitas pengguna Stockify.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        {{-- WELCOME --}}
        <section class="relative mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-[#8B6B56] to-[#B78B72] p-6 text-white shadow-md md:p-8">
            <div class="relative z-10">
                <p class="mb-2 text-xs uppercase tracking-[2px] text-white/75">
                    Welcome Administrator
                </p>

                <h2 class="text-2xl font-bold md:text-3xl">
                    Halo, {{ auth()->user()->name }}!
                </h2>

                <p class="mt-3 max-w-xl text-sm leading-7 text-white/90">
                    Selamat datang di dashboard administrator.
                    Pantau keseluruhan persediaan, statistik transaksi,
                    dan aktivitas pengguna.
                </p>
            </div>

            <div class="pointer-events-none absolute -right-8 -top-12 h-48 w-48 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-2 -top-6 h-36 w-36 rounded-full border border-white/10"></div>
        </section>

        {{-- STATISTIK --}}
        <section class="mb-8">

            <div class="mb-4">
                <h3 class="text-lg font-bold text-[#765746]">
                    Ringkasan Persediaan
                </h3>
                <p class="mt-1 text-xs text-[#A18B7D]">
                    Statistik keseluruhan produk dan transaksi.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                {{-- TOTAL PRODUK --}}
                <article class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#8B6B56]">
                            <span class="text-xl">📦</span>
                        </div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Produk
                        </span>
                    </div>

                    <p class="text-sm text-[#A18B7D]">Total Produk Aktif</p>
                    <p class="mt-1 text-2xl font-bold text-[#765746]">
                        {{ number_format($totalProduk, 0, ',', '.') }}
                    </p>
                </article>

                {{-- BARANG MASUK --}}
                <article class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#8B6B56]">
                            <span class="text-xl">📥</span>
                        </div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Masuk
                        </span>
                    </div>

                    <p class="text-sm text-[#A18B7D]">Total Barang Masuk</p>
                    <p class="mt-1 text-2xl font-bold text-[#765746]">
                        {{ number_format($totalMasuk, 0, ',', '.') }}
                    </p>
                </article>

                {{-- BARANG KELUAR --}}
                <article class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#8B6B56]">
                            <span class="text-xl">📤</span>
                        </div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#B49A88]">
                            Keluar
                        </span>
                    </div>

                    <p class="text-sm text-[#A18B7D]">Total Barang Keluar</p>
                    <p class="mt-1 text-2xl font-bold text-[#765746]">
                        {{ number_format($totalKeluar, 0, ',', '.') }}
                    </p>
                </article>

            </div>
        </section>

        {{-- AUDIT LOG --}}
        <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDE2D8] px-5 py-5 md:px-6">
                <div>
                    <h3 class="text-base font-bold text-[#765746]">
                        Aktivitas Pengguna
                    </h3>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Lima aktivitas terakhir yang tercatat di sistem.
                    </p>
                </div>

                <a href="{{ route('audit-log.index') }}"
                   class="rounded-lg border border-[#E5D4C6] px-3 py-2 text-xs font-semibold text-[#8B6B56] transition hover:bg-[#F3E9DF]">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[550px] text-left text-sm">

                    <thead class="bg-[#FAF5EF] text-[10px] font-bold uppercase tracking-wider text-[#8B6B56]">
                        <tr>
                            <th class="px-5 py-3.5">No</th>
                            <th class="px-5 py-3.5">Pengguna</th>
                            <th class="px-5 py-3.5">Aktivitas</th>
                            <th class="px-5 py-3.5">Waktu</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($auditLogs as $index => $log)
                            <tr class="border-b border-[#F1E9E1] hover:bg-[#FAF5EF]">

                                <td class="px-5 py-4 text-xs text-[#A18B7D]">
                                    {{ $index + 1 }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-[#765746]">
                                    {{ $log->user->name ?? 'Pengguna' }}
                                </td>

                                <td class="px-5 py-4 text-xs text-[#8B7769]">
                                    {{ $log->aktivitas ?? $log->aksi ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-xs text-[#8B7769]">
                                    {{ $log->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-sm text-[#A18B7D]">
                                    Belum ada aktivitas pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </section>

        <footer class="py-8 text-center text-[11px] tracking-wide text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </footer>

    </main>

</body>
</html>
