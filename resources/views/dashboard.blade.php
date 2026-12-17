<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Dashboard | STOCKIFY</title>
</head>
<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">
    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#a95778] md:text-3xl">Dashboard</h1>
                <p class="mt-1 text-sm text-[#a68b98]">Ringkasan informasi persediaan barang Stockify.</p>
            </div>

        @include('partials.user-dropdown')

            </div>
        </header>

        <section class="mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-[#d98eaa] to-[#edb5c9] p-6 text-white shadow-lg shadow-pink-100 md:p-8">
            <h2 class="text-xl font-bold md:text-2xl">Halo 🌸</h2>
            <p class="mt-2 max-w-2xl text-sm leading-7 text-white/95">
                Selamat datang kembali di Stockify. Kelola persediaan barang dengan lebih mudah, cepat, dan efisien.
            </p>
        </section>

        <section class="mb-8">
            <h3 class="mb-4 text-lg font-bold text-[#a95778]">Ringkasan Persediaan</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#fbe8ef] text-xl">📦</div>
                    <p class="text-sm text-[#a58b97]">Total kategori</p>
                    <p class="mt-1 text-2xl font-bold text-[#bd6f8e]">{{ $totalKategori }}</p>
                </article>

                <article class="rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#fbe8ef] text-xl">🗂️</div>
                    <p class="text-sm text-[#a58b97]">Total barang</p>
                    <p class="mt-1 text-2xl font-bold text-[#bd6f8e]">{{ number_format($totalBarang, 0, ',', '.') }}</p>
                </article>

                <article class="rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#fbe8ef] text-xl">📥</div>
                    <p class="text-sm text-[#a58b97]">Barang Masuk</p>
                    <p class="mt-1 text-2xl font-bold text-[#bd6f8e]">{{ number_format($totalMasuk, 0, ',', '.') }}</p>
                </article>

                <article class="rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#fbe8ef] text-xl">📤</div>
                    <p class="text-sm text-[#a58b97]">Barang Keluar</p>
                    <p class="mt-1 text-2xl font-bold text-[#bd6f8e]">{{ number_format($totalKeluar, 0, ',', '.') }}</p>
                </article>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="overflow-hidden rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm xl:col-span-2 md:p-6">
                <h3 class="mb-5 text-base font-bold text-[#a95778]">📦 Barang Terbaru</h3>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[480px] text-left text-sm text-[#806776]">
                        <thead class="bg-[#fdf0f5] text-xs uppercase tracking-wide text-[#a95778]">
                            <tr>
                                <th scope="col" class="px-4 py-3">No</th>
                                <th scope="col" class="px-4 py-3">Nama Barang</th>
                                <th scope="col" class="px-4 py-3">Kategori</th>
                                <th scope="col" class="px-4 py-3">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangTerbaru as $index => $barang)
                                <tr class="border-b border-[#f7eaf0] bg-white hover:bg-[#fff9fb]">
                                    <td class="px-4 py-3">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 font-medium text-[#765464]">{{ $barang->nama_produk }}</td>
                                    <td class="px-4 py-3">{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $barang->stok }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-sm text-[#b49aa6]">Belum ada data barang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm md:p-6">
                <h3 class="mb-5 text-base font-bold text-[#a95778]">⚠️ Stok Menipis</h3>
                <div class="flex items-center justify-between gap-3 border-b border-[#f7eaf0] py-4 text-sm">
                    <span>Belum ada data stok</span>
                    <span class="rounded-full bg-[#fbe0e8] px-3 py-1 text-xs font-semibold text-[#c05f82]">-</span>
                </div>
                <p class="mt-4 text-xs leading-6 text-[#b49aa6]">
                    Informasi stok menipis akan ditampilkan setelah data barang tersedia.
                </p>
            </div>
        </section>

        <footer class="py-8 text-center text-xs text-[#b49aa6]">
            © 2026 STOCKIFY. All Rights Reserved. ♡
        </footer>
    </main>
</body>
</html>
