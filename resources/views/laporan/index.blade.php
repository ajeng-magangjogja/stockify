<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Laporan | Stockify</title>
</head>

<body class="min-h-screen overflow-x-hidden bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen w-full px-4 py-6 md:ml-[255px] md:w-[calc(100%-255px)] md:px-8 lg:px-12">

        <div class="mx-auto w-full max-w-[1450px]">

            {{-- HEADER --}}
            <div class="mb-7 flex items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-semibold text-[#765746] md:text-2xl">
                        Laporan Stockify
                    </h1>
                    <p class="mt-1 text-xs text-[#A18B7D] md:text-sm">
                        Ringkasan dan riwayat aktivitas persediaan barang.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </div>

            {{-- RINGKASAN DAN GRAFIK --}}
            <div class="mb-6 grid grid-cols-1 items-stretch gap-4 lg:grid-cols-2">

                {{-- KOLOM KIRI --}}
                <div class="flex min-w-0 flex-col gap-4">

                    {{-- KARTU RINGKASAN --}}
                    <div class="grid grid-cols-2 gap-3">

                        <div class="rounded-2xl border border-[#EDE2D8] bg-white p-4 text-center shadow-sm">
                            <p class="mb-2 text-xs text-[#A18B7D]">
                                Total Barang Masuk
                            </p>
                            <h2 class="text-2xl font-semibold text-[#765746]">
                                {{ number_format($totalMasuk) }}
                            </h2>
                        </div>

                        <div class="rounded-2xl border border-[#EDE2D8] bg-white p-4 text-center shadow-sm">
                            <p class="mb-2 text-xs text-[#A18B7D]">
                                Total Barang Keluar
                            </p>
                            <h2 class="text-2xl font-semibold text-[#765746]">
                                {{ number_format($totalKeluar) }}
                            </h2>
                        </div>

                    </div>

                    {{-- TOTAL PRODUK --}}
                    <div class="rounded-2xl border border-[#EDE2D8] bg-white p-4 text-center shadow-sm">
                        <p class="mb-2 text-xs text-[#A18B7D]">
                            Total Jenis Barang
                        </p>
                        <h2 class="text-2xl font-semibold text-[#765746]">
                            {{ number_format($totalProduk) }}
                        </h2>
                    </div>

                    {{-- FILTER PERIODE --}}
                    <div class="flex flex-1 flex-col justify-center rounded-2xl border border-[#EDE2D8] bg-white p-4 shadow-sm">

                        <h2 class="mb-4 border-b border-[#EDE2D8] pb-3 text-sm font-semibold text-[#765746]">
                            Filter Periode Laporan
                        </h2>

                        <form action="{{ route('laporan.index') }}" method="GET">

                            <div class="grid grid-cols-2 gap-3">
                                <div class="min-w-0">
                                    <label class="mb-2 block text-xs font-medium text-[#765F50]">
                                        Tanggal Mulai
                                    </label>

                                    <input
                                        type="date"
                                        name="tanggal_mulai"
                                        value="{{ $tanggalMulai }}"
                                        class="w-full min-w-0 rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-2 py-2.5 text-xs text-[#5F493D] focus:border-[#B78B72] focus:ring-[#B78B72]"
                                    >
                                </div>

                                <div class="min-w-0">
                                    <label class="mb-2 block text-xs font-medium text-[#765F50]">
                                        Tanggal Akhir
                                    </label>

                                    <input
                                        type="date"
                                        name="tanggal_akhir"
                                        value="{{ $tanggalAkhir }}"
                                        class="w-full min-w-0 rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-2 py-2.5 text-xs text-[#5F493D] focus:border-[#B78B72] focus:ring-[#B78B72]"
                                    >
                                </div>
                            </div>

                            <div class="mt-4 flex justify-end gap-2">
                                <button
                                    type="submit"
                                    class="rounded-xl bg-[#8B6B56] px-4 py-2.5 text-xs font-medium text-white transition hover:bg-[#765746]"
                                >
                                    Tampilkan
                                </button>

                                <a
                                    href="{{ route('laporan.index') }}"
                                    class="rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-2.5 text-xs font-medium text-[#765F50] transition hover:bg-[#E8D5C4]"
                                >
                                    Reset
                                </a>
                            </div>

                        </form>
                    </div>
                </div>

                {{-- KOLOM KANAN: GRAFIK --}}
                <div class="min-w-0 rounded-2xl border border-[#EDE2D8] bg-white p-4 shadow-sm sm:p-5">

                    <h2 class="mb-4 border-b border-[#EDE2D8] pb-3 text-sm font-semibold text-[#765746]">
                        Grafik Barang Masuk dan Keluar
                    </h2>

                    <div class="relative h-[280px] w-full sm:h-[340px]">
                        <canvas id="grafikTransaksi"></canvas>
                    </div>

                </div>
            </div>

            {{-- RIWAYAT TRANSAKSI --}}
            <div class="mb-6 min-w-0 rounded-2xl border border-[#EDE2D8] bg-white p-4 shadow-sm sm:p-5">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                    <h2 class="text-sm font-semibold text-[#765746] sm:text-base">
                        Riwayat Transaksi
                    </h2>

                    <div class="flex shrink-0 items-center gap-2">

                        <a
                            href="{{ route('laporan.export', request()->query()) }}"
                            class="rounded-lg bg-[#8B6B56] px-3 py-2 text-xs font-medium text-white transition hover:bg-[#765746]"
                        >
                            📥 Excel
                        </a>

                        <a
                            href="{{ route('laporan.pdf', request()->query()) }}"
                            class="rounded-lg bg-[#8B6B56] px-3 py-2 text-xs font-medium text-white transition hover:bg-[#765746]"
                        >
                            📄 PDF
                        </a>

                        <button
                            id="filterButton"
                            data-dropdown-toggle="filterPopup"
                            data-dropdown-placement="bottom-end"
                            type="button"
                            class="rounded-lg border border-[#E8D5C4] bg-[#F3E9DF] px-3 py-2 text-xs text-[#765746] transition hover:bg-[#E8D5C4]"
                        >
                            📅
                        </button>

                    </div>
                </div>

                {{-- FILTER POPUP --}}
                <div
                    id="filterPopup"
                    class="z-50 hidden w-64 rounded-xl border border-[#E8D5C4] bg-white p-4 shadow-lg"
                >
                    <form action="{{ route('laporan.index') }}" method="GET" class="space-y-3">

                        <div>
                            <label class="mb-1 block text-xs font-medium text-[#765F50]">
                                Tanggal Mulai
                            </label>

                            <input
                                type="date"
                                name="tanggal_mulai"
                                value="{{ $tanggalMulai }}"
                                class="w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] px-3 py-2 text-xs text-[#5F493D] focus:border-[#B78B72] focus:ring-[#B78B72]"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-medium text-[#765F50]">
                                Tanggal Akhir
                            </label>

                            <input
                                type="date"
                                name="tanggal_akhir"
                                value="{{ $tanggalAkhir }}"
                                class="w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] px-3 py-2 text-xs text-[#5F493D] focus:border-[#B78B72] focus:ring-[#B78B72]"
                            >
                        </div>

                        <div class="flex gap-2">
                            <button
                                type="submit"
                                class="flex-1 rounded-lg bg-[#8B6B56] px-3 py-2 text-xs font-medium text-white hover:bg-[#765746]"
                            >
                                Tampilkan
                            </button>

                            <a
                                href="{{ route('laporan.index') }}"
                                class="flex-1 rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] px-3 py-2 text-center text-xs font-medium text-[#765F50]"
                            >
                                Reset
                            </a>
                        </div>

                    </form>
                </div>

                {{-- TABEL RIWAYAT --}}
                <div class="w-full overflow-x-auto rounded-xl border border-[#EDE2D8]">
                    <table class="w-full min-w-[850px] border-collapse text-left text-xs">

                        <thead class="bg-[#F3E9DF] text-[#765746]">
                            <tr>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">No</th>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">Kode Transaksi</th>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">Nama Barang</th>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">Jenis</th>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">Jumlah</th>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">Tanggal</th>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">Pengguna</th>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EDE2D8]">
                            @forelse($transaksis as $transaksi)
                                <tr class="transition hover:bg-[#FAF5EF]">

                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ $transaksi->kode_transaksi }}
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ $transaksi->produk->nama_produk ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ ucfirst($transaksi->jenis_transaksi) }}
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ $transaksi->jumlah }}
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ date('d/m/Y', strtotime($transaksi->tanggal_transaksi)) }}
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ $transaksi->user->name ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3">
                                        <span class="inline-block rounded-full bg-[#F3E9DF] px-2.5 py-1 text-[10px] font-semibold text-[#765746]">
                                            {{ ucfirst($transaksi->status) }}
                                        </span>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-3 py-8 text-center text-xs text-[#A18B7D]">
                                        Belum ada data transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

            {{-- DAFTAR STOK MENIPIS --}}
            <div class="min-w-0 rounded-2xl border border-[#EDE2D8] bg-white p-4 shadow-sm sm:p-5">

                <h2 class="mb-5 border-b border-[#EDE2D8] pb-3 text-sm font-semibold text-[#765746] sm:text-base">
                    ⚠️ Daftar Stok Menipis
                </h2>

                <div class="w-full overflow-x-auto rounded-xl border border-[#EDE2D8]">
                    <table class="w-full min-w-[650px] border-collapse text-left text-xs">

                        <thead class="bg-[#F3E9DF] text-[#765746]">
                            <tr>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">No</th>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">Kode Barang</th>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">Nama Barang</th>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">Stok Saat Ini</th>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">Stok Minimum</th>
                                <th class="whitespace-nowrap px-3 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EDE2D8]">
                            @forelse($stokMenipis as $produk)
                                <tr class="transition hover:bg-[#FAF5EF]">

                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ $produk->kode_produk }}
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ $produk->nama_produk }}
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ $produk->stok }}
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3">
                                        {{ $produk->stok_minimum }}
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3">
                                        <span class="inline-block rounded-full bg-[#F3E9DF] px-2.5 py-1 text-[10px] font-semibold text-[#765746]">
                                            Stok Menipis
                                        </span>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-8 text-center text-xs text-[#A18B7D]">
                                        Tidak ada barang dengan stok menipis.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </main>

    {{-- CHART.JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('grafikTransaksi');

        new Chart(ctx, {
            type: 'bar',

            data: {
                labels: ['Barang Masuk', 'Barang Keluar'],

                datasets: [{
                    label: 'Jumlah Barang',
                    data: [
                        @json($totalMasuk),
                        @json($totalKeluar)
                    ],
                    backgroundColor: [
                        '#B78B72',
                        '#8B6B56'
                    ],
                    borderRadius: 8,
                    barThickness: 45
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#A18B7D'
                        },
                        grid: {
                            color: '#EDE2D8'
                        }
                    },

                    x: {
                        ticks: {
                            color: '#765F50'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
