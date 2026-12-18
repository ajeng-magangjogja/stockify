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
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">Dashboard</h1>
                <p class="mt-1 text-sm text-[#A18B7D]">Ringkasan informasi persediaan barang Stockify.</p>
            </div>

            @include('partials.user-dropdown')
        </header>

        <section class="mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-[#8B6B56] to-[#B78B72] p-6 text-white shadow-lg shadow-[#E8D5C4] md:p-8">
            <h2 class="text-xl font-bold md:text-2xl">Halo 🌸</h2>
            <p class="mt-2 max-w-2xl text-sm leading-7 text-white/95">
                Selamat datang kembali di Stockify. Kelola persediaan barang dengan lebih mudah, cepat, dan efisien.
            </p>
        </section>

        <section class="mb-8">
            <h3 class="mb-4 text-lg font-bold text-[#765746]">Ringkasan Persediaan</h3>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['📦', 'Total kategori', $totalKategori],
                    ['🗂️', 'Total barang', number_format($totalBarang, 0, ',', '.')],
                    ['📥', 'Barang Masuk', number_format($totalMasuk, 0, ',', '.')],
                    ['📤', 'Barang Keluar', number_format($totalKeluar, 0, ',', '.')]
                ] as $item)
                    <article class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#F3E9DF] text-xl">
                            {{ $item[0] }}
                        </div>
                        <p class="text-sm text-[#A18B7D]">{{ $item[1] }}</p>
                        <p class="mt-1 text-2xl font-bold text-[#8B6B56]">{{ $item[2] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm xl:col-span-2 md:p-6">
                <h3 class="mb-5 text-base font-bold text-[#765746]">📦 Barang Terbaru</h3>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[480px] text-left text-sm text-[#5F493D]">
                        <thead class="bg-[#F3E9DF] text-xs uppercase tracking-wide text-[#765746]">
                            <tr>
                                <th scope="col" class="px-4 py-3">No</th>
                                <th scope="col" class="px-4 py-3">Nama Barang</th>
                                <th scope="col" class="px-4 py-3">Kategori</th>
                                <th scope="col" class="px-4 py-3">Stok</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($barangTerbaru as $index => $barang)
                                <tr class="border-b border-[#EDE2D8] bg-white hover:bg-[#FAF5EF]">
                                    <td class="px-4 py-3">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 font-medium text-[#5F493D]">{{ $barang->nama_produk }}</td>
                                    <td class="px-4 py-3">{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $barang->stok }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-sm text-[#A18B7D]">
                                        Belum ada data barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm md:p-6">
                <h3 class="mb-5 text-base font-bold text-[#765746]">⚠️ Stok Menipis</h3>

                <div class="flex items-center justify-between gap-3 border-b border-[#EDE2D8] py-4 text-sm">
                    <span>Belum ada data stok</span>
                    <span class="rounded-full bg-[#F3E9DF] px-3 py-1 text-xs font-semibold text-[#765746]">-</span>
                </div>

                <p class="mt-4 text-xs leading-6 text-[#A18B7D]">
                    Informasi stok menipis akan ditampilkan setelah data barang tersedia.
                </p>
            </div>
        </section>

        <footer class="py-8 text-center text-xs text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved. ♡
        </footer>
    </main>
</body>
</html>
