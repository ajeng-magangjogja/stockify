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

    <main class="min-h-screen ml-[255px] p-7">
        <div class="mx-auto max-w-7xl">

            {{-- HEADER --}}
            <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-[#765746]">
                        Laporan Stockify
                    </h1>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Ringkasan persediaan, transaksi, dan aktivitas pengguna.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </header>

            {{-- 1. RINGKASAN STATISTIK --}}
            <div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-xl border border-[#EDE2D8] bg-white p-4 shadow-sm">
                    <div class="mb-2 flex items-center justify-between">
                        <p class="text-[11px] font-medium text-[#A18B7D]">
                            Total Barang Masuk
                        </p>
                        <div class="rounded-lg bg-[#F3E9DF] p-2 text-[#8B6B56]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 19V5"/>
                                <path d="m5 12 7-7 7 7"/>
                                <path d="M5 19h14"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-xl font-semibold text-[#765746]">
                        {{ number_format($totalMasuk) }}
                    </h2>
                    <p class="mt-1 text-[10px] text-[#A18B7D]">
                        Jumlah barang masuk
                    </p>
                </div>

                <div class="rounded-xl border border-[#EDE2D8] bg-white p-4 shadow-sm">
                    <div class="mb-2 flex items-center justify-between">
                        <p class="text-[11px] font-medium text-[#A18B7D]">
                            Total Barang Keluar
                        </p>
                        <div class="rounded-lg bg-[#F3E9DF] p-2 text-[#8B6B56]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 5v14"/>
                                <path d="m19 12-7 7-7-7"/>
                                <path d="M5 5h14"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-xl font-semibold text-[#765746]">
                        {{ number_format($totalKeluar) }}
                    </h2>
                    <p class="mt-1 text-[10px] text-[#A18B7D]">
                        Jumlah barang keluar
                    </p>
                </div>

                <div class="rounded-xl border border-[#EDE2D8] bg-white p-4 shadow-sm">
                    <div class="mb-2 flex items-center justify-between">
                        <p class="text-[11px] font-medium text-[#A18B7D]">
                            Total Jenis Barang
                        </p>
                        <div class="rounded-lg bg-[#F3E9DF] p-2 text-[#8B6B56]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                                <path d="m3 12 9 5 9-5"/>
                                <path d="m3 16 9 5 9-5"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-xl font-semibold text-[#765746]">
                        {{ number_format($totalProduk) }}
                    </h2>
                    <p class="mt-1 text-[10px] text-[#A18B7D]">
                        Jumlah jenis produk terdaftar
                    </p>
                </div>

            </div>

            {{-- 2. AUDIT LOG KHUSUS ADMIN --}}
            @if(auth()->user()->role === 'admin')
                <section class="mb-5 overflow-hidden rounded-xl border border-[#EDE2D8] bg-white shadow-sm">

                    <div class="border-b border-[#EDE2D8] px-5 py-4">
                        <h2 class="text-sm font-bold text-[#765746]">
                            Riwayat Aktivitas Pengguna
                        </h2>
                        <p class="mt-1 text-[11px] text-[#A18B7D]">
                            Catatan aktivitas Admin, Manager, dan Staff.
                        </p>
                    </div>

                    <div class="p-5">
                        <div class="overflow-x-auto rounded-lg border border-[#EDE2D8]">
                            <table class="w-full min-w-[700px] border-collapse text-left text-[11px]">

                                <thead class="bg-[#F3E9DF] text-[10px] uppercase tracking-wide text-[#765746]">
                                    <tr>
                                        <th class="w-[20%] px-3 py-3 font-semibold">Waktu</th>
                                        <th class="w-[16%] px-3 py-3 font-semibold">Pengguna</th>
                                        <th class="w-[12%] px-3 py-3 font-semibold">Role</th>
                                        <th class="w-[18%] px-3 py-3 font-semibold">Aktivitas</th>
                                        <th class="w-[34%] px-3 py-3 font-semibold">Deskripsi</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-[#EDE2D8]">
                                    @forelse($auditLogs as $log)
                                        <tr class="align-top transition hover:bg-[#FAF5EF]">
                                            <td class="whitespace-nowrap px-3 py-3">
                                                {{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '-' }}
                                            </td>
                                            <td class="px-3 py-3 font-medium text-[#765746]">
                                                {{ $log->user->name ?? 'Pengguna dihapus' }}
                                            </td>
                                            <td class="px-3 py-3">
                                                {{ $log->user ? ucfirst($log->user->role) : '-' }}
                                            </td>
                                            <td class="px-3 py-3">
                                                {{ $log->aktivitas }}
                                            </td>
                                            <td class="break-words px-3 py-3">
                                                {{ $log->deskripsi ?? '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-3 py-8 text-center text-[11px] text-[#A18B7D]">
                                                Belum ada riwayat aktivitas pengguna.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                        @if($auditLogs->hasPages())
                        <div class="mt-4 flex items-center justify-between border-t border-[#EDE2D8] pt-4">
                            @if ($auditLogs->onFirstPage())
                                <span style="background-color: #F3E9DF; color: #A18B7D; border: 1px solid #EDE2D8; opacity: 0.6;" class="cursor-not-allowed rounded-lg px-4 py-2 text-[11px] font-semibold">&laquo; Previous</span>
                            @else
                                <a href="{{ $auditLogs->withQueryString()->previousPageUrl() }}" style="background-color: #F3E9DF; color: #765746; border: 1px solid #E2D2C3;" class="rounded-lg px-4 py-2 text-[11px] font-semibold transition hover:opacity-80">&laquo; Previous</a>
                            @endif

                            @if ($auditLogs->hasMorePages())
                                <a href="{{ $auditLogs->withQueryString()->nextPageUrl() }}" style="background-color: #F3E9DF; color: #765746; border: 1px solid #E2D2C3;" class="rounded-lg px-4 py-2 text-[11px] font-semibold transition hover:opacity-80">Next &raquo;</a>
                            @else
                                <span style="background-color: #F3E9DF; color: #A18B7D; border: 1px solid #EDE2D8; opacity: 0.6;" class="cursor-not-allowed rounded-lg px-4 py-2 text-[11px] font-semibold">Next &raquo;</span>
                            @endif
                        </div>
                    @endif

                    </div>
                </section>
            @endif

            {{-- 3. RIWAYAT TRANSAKSI --}}
            <section class="mb-5 overflow-hidden rounded-xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDE2D8] px-5 py-4">
                    <div>
                        <h2 class="text-sm font-bold text-[#765746]">
                            Riwayat Transaksi
                        </h2>
                        <p class="mt-1 text-[11px] text-[#A18B7D]">
                            Daftar aktivitas barang masuk dan keluar.
                        </p>
                    </div>

                    <div class="flex items-center gap-2">

                        <a href="{{ route('laporan.export', request()->query()) }}"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-[#8B6B56] px-3 py-2 text-[10px] font-semibold text-white transition hover:bg-[#765746]">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3v12m-5-5 5 5 5-5"/>
                                <path d="M5 17v4h14v-4"/>
                            </svg>
                            Export Transaksi
                        </a>

                        <button id="filterButton"
                            data-dropdown-toggle="filterPopup"
                            data-dropdown-placement="bottom-end"
                            type="button"
                            class="rounded-lg border border-[#E8D5C4] bg-[#F3E9DF] p-2 text-[#765746] transition hover:bg-[#E8D5C4]"
                            aria-label="Filter tanggal">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path d="M16 3v4M8 3v4M3 11h18"/>
                            </svg>
                        </button>

                    </div>
                </div>

                {{-- FILTER TANGGAL --}}
                <div id="filterPopup" class="z-50 hidden w-64 rounded-xl border border-[#E8D5C4] bg-white p-4 shadow-lg">

                    <form action="{{ route('laporan.index') }}" method="GET" class="space-y-3">

                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#765F50]">
                                Tanggal Mulai
                            </label>
                            <input type="date" name="tanggal_mulai"
                                value="{{ $tanggalMulai }}"
                                class="w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] px-3 py-2 text-[11px] text-[#5F493D] outline-none focus:border-[#B78B72]">
                        </div>

                        <div>
                            <label class="mb-1 block text-[11px] font-medium text-[#765F50]">
                                Tanggal Akhir
                            </label>
                            <input type="date" name="tanggal_akhir"
                                value="{{ $tanggalAkhir }}"
                                class="w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] px-3 py-2 text-[11px] text-[#5F493D] outline-none focus:border-[#B78B72]">
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                class="flex-1 rounded-lg bg-[#8B6B56] px-3 py-2 text-[11px] font-medium text-white transition hover:bg-[#765746]">
                                Tampilkan
                            </button>
                            <a href="{{ route('laporan.index') }}"
                                class="flex-1 rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] px-3 py-2 text-center text-[11px] font-medium text-[#765F50] transition hover:bg-[#E8D5C4]">
                                Reset
                            </a>
                        </div>

                    </form>
                </div>

                <div class="p-5">
                    <div class="overflow-x-auto rounded-lg border border-[#EDE2D8]">
                        <table class="w-full min-w-[850px] border-collapse text-left text-[11px]">

                            <thead class="bg-[#F3E9DF] text-[10px] uppercase tracking-wide text-[#765746]">
                                <tr>
                                    <th class="w-[6%] px-3 py-3 font-semibold">No</th>
                                    <th class="w-[15%] px-3 py-3 font-semibold">Kode</th>
                                    <th class="w-[19%] px-3 py-3 font-semibold">Nama Barang</th>
                                    <th class="w-[12%] px-3 py-3 font-semibold">Jenis</th>
                                    <th class="w-[9%] px-3 py-3 font-semibold">Jumlah</th>
                                    <th class="w-[13%] px-3 py-3 font-semibold">Tanggal</th>
                                    <th class="w-[14%] px-3 py-3 font-semibold">Pengguna</th>
                                    <th class="w-[12%] px-3 py-3 font-semibold">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#EDE2D8]">
                                @forelse($transaksis as $transaksi)
                                    <tr class="align-top transition hover:bg-[#FAF5EF]">
                                        <td class="px-3 py-3">{{ $loop->iteration }}</td>
                                        <td class="px-3 py-3 font-medium text-[#765746]">
                                            {{ $transaksi->kode_transaksi }}
                                        </td>
                                        <td class="px-3 py-3">
                                            {{ $transaksi->produk->nama_produk ?? '-' }}
                                        </td>
                                        <td class="px-3 py-3">
                                            {{ ucfirst($transaksi->jenis_transaksi) }}
                                        </td>
                                        <td class="px-3 py-3">
                                            {{ $transaksi->jumlah }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3">
                                            {{ $transaksi->tanggal_transaksi ? date('d/m/Y', strtotime($transaksi->tanggal_transaksi)) : '-' }}
                                        </td>
                                        <td class="px-3 py-3">
                                            {{ $transaksi->user->name ?? '-' }}
                                        </td>
                                        <td class="px-3 py-3">
                                            @if($transaksi->status === 'dikonfirmasi' || $transaksi->status === 'selesai')
                                                <span class="inline-block rounded-full bg-[#E8F1E8] px-2 py-1 text-[9px] font-semibold text-[#527452]">
                                                    {{ ucfirst($transaksi->status) }}
                                                </span>
                                            @elseif($transaksi->status === 'ditolak')
                                                <span class="inline-block rounded-full bg-[#FCE8E6] px-2 py-1 text-[9px] font-semibold text-[#A34F45]">
                                                    {{ ucfirst($transaksi->status) }}
                                                </span>
                                            @else
                                                <span class="inline-block rounded-full bg-[#F3E9DF] px-2 py-1 text-[9px] font-semibold text-[#8B6B56]">
                                                    {{ ucfirst($transaksi->status) }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-3 py-8 text-center text-[11px] text-[#A18B7D]">
                                            Belum ada data transaksi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </section>

            {{-- 4. DAFTAR STOK MENIPIS --}}
            <section class="mb-5 overflow-hidden rounded-xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="border-b border-[#EDE2D8] px-5 py-4">
                    <h2 class="text-sm font-bold text-[#765746]">
                        Daftar Stok Menipis
                    </h2>
                    <p class="mt-1 text-[11px] text-[#A18B7D]">
                        Produk yang jumlah stoknya mencapai batas minimum.
                    </p>
                </div>

                <div class="p-5">
                    <div class="overflow-x-auto rounded-lg border border-[#EDE2D8]">
                        <table class="w-full min-w-[650px] border-collapse text-left text-[11px]">

                            <thead class="bg-[#F3E9DF] text-[10px] uppercase tracking-wide text-[#765746]">
                                <tr>
                                    <th class="w-[7%] px-3 py-3 font-semibold">No</th>
                                    <th class="w-[17%] px-3 py-3 font-semibold">Kode</th>
                                    <th class="w-[30%] px-3 py-3 font-semibold">Nama Barang</th>
                                    <th class="w-[14%] px-3 py-3 font-semibold">Stok</th>
                                    <th class="w-[16%] px-3 py-3 font-semibold">Minimum</th>
                                    <th class="w-[16%] px-3 py-3 font-semibold">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#EDE2D8]">
                                @forelse($stokMenipis as $produk)
                                    <tr class="transition hover:bg-[#FAF5EF]">
                                        <td class="px-3 py-3">{{ $loop->iteration }}</td>
                                        <td class="px-3 py-3 font-medium text-[#765746]">
                                            {{ $produk->kode_produk }}
                                        </td>
                                        <td class="px-3 py-3">
                                            {{ $produk->nama_produk }}
                                        </td>
                                        <td class="px-3 py-3">
                                            {{ $produk->stok }}
                                        </td>
                                        <td class="px-3 py-3">
                                            {{ $produk->stok_minimum }}
                                        </td>
                                        <td class="px-3 py-3">
                                            <span class="inline-block rounded-full bg-[#F3E9DF] px-2 py-1 text-[9px] font-semibold text-[#765746]">
                                                Menipis
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-3 py-8 text-center text-[11px] text-[#A18B7D]">
                                            Tidak ada barang dengan stok menipis.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </section>

            {{-- 5. DATA PRODUK --}}
            <section class="mb-6 overflow-hidden rounded-xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDE2D8] px-5 py-4">

                    <div>
                        <h2 class="text-sm font-bold text-[#765746]">
                            Data Produk
                        </h2>
                        <p class="mt-1 text-[11px] text-[#A18B7D]">
                            Daftar seluruh produk yang terdaftar di Stockify.
                        </p>
                        <span class="mt-2 inline-block rounded-lg bg-[#F3E9DF] px-3 py-1 text-[10px] font-medium text-[#765746]">
                            {{ $produks->count() }} Produk
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">

                        @if(in_array(auth()->user()->role, ['admin', 'manager']))
                            <a href="{{ route('laporan.export-produk') }}"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-[#8B6B56] px-3 py-2 text-[10px] font-semibold text-white transition hover:bg-[#765746]">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.7"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 3v12m-5-5 5 5 5-5"/>
                                    <path d="M5 17v4h14v-4"/>
                                </svg>
                                Export Produk
                            </a>
                        @endif

                        @if(auth()->user()->role === 'manager')
                            <form action="{{ route('produk.import-csv') }}"
                                method="POST" enctype="multipart/form-data"
                                class="flex flex-wrap items-center gap-2">
                                @csrf

                                <input type="file" name="file" id="produkCsvFile"
                                    accept=".csv,.txt" required class="sr-only">

                                <label for="produkCsvFile"
                                    class="cursor-pointer rounded-lg bg-[#8B6B56] px-3 py-2 text-[10px] font-semibold text-white transition hover:bg-[#765746]">
                                    Choose File
                                </label>

                                <span id="namaFileCsv" class="max-w-[120px] truncate text-[10px] text-[#A18B7D]"></span>

                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-[#E8D5C4] bg-[#F3E9DF] px-3 py-2 text-[10px] font-semibold text-[#765746] transition hover:bg-[#E8D5C4]">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.7"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 16V4m-5 5 5-5 5 5"/>
                                        <path d="M5 14v6h14v-6"/>
                                    </svg>
                                    Import CSV
                                </button>
                            </form>
                        @endif

                    </div>
                </div>

                <div class="p-5">
                    <div class="overflow-x-auto rounded-lg border border-[#EDE2D8]">
                        <table class="w-full min-w-[850px] border-collapse text-left text-[11px]">

                            <thead class="bg-[#F3E9DF] text-[10px] uppercase tracking-wide text-[#765746]">
                                <tr>
                                    <th class="whitespace-nowrap px-3 py-3 font-semibold">No</th>
                                    <th class="whitespace-nowrap px-3 py-3 font-semibold">Kode Barang</th>
                                    <th class="px-3 py-3 font-semibold">Nama Barang</th>
                                    <th class="px-3 py-3 font-semibold">Kategori</th>
                                    <th class="whitespace-nowrap px-3 py-3 font-semibold">Stok</th>
                                    <th class="whitespace-nowrap px-3 py-3 font-semibold">Satuan</th>
                                    <th class="whitespace-nowrap px-3 py-3 font-semibold">Harga</th>
                                    <th class="whitespace-nowrap px-3 py-3 font-semibold">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#EDE2D8]">
                                @forelse($produks as $produk)
                                    <tr class="transition hover:bg-[#FAF5EF]">
                                        <td class="whitespace-nowrap px-3 py-3">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3 font-medium text-[#765746]">
                                            {{ $produk->kode_produk }}
                                        </td>
                                        <td class="px-3 py-3">
                                            {{ $produk->nama_produk }}
                                        </td>
                                        <td class="px-3 py-3">
                                            {{ $produk->kategori->nama_kategori ?? '-' }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3">
                                            {{ $produk->stok }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3">
                                            {{ $produk->satuan }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3">
                                            Rp{{ number_format($produk->harga, 0, ',', '.') }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3">
                                            @if($produk->aktif)
                                                <span class="rounded-full bg-[#E8F1E8] px-2 py-1 text-[9px] font-semibold text-[#527452]">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="rounded-full bg-[#F3E9DF] px-2 py-1 text-[9px] font-semibold text-[#8B6B56]">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-3 py-8 text-center text-[11px] text-[#A18B7D]">
                                            Belum ada data produk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </section>

            <footer class="py-5 text-center text-[11px] text-[#A18B7D]">
                © 2026 STOCKIFY. All Rights Reserved.
            </footer>

        </div>
    </main>

    <script>
        const csvInput = document.getElementById('produkCsvFile');
        const csvName = document.getElementById('namaFileCsv');

        if (csvInput && csvName) {
            csvInput.addEventListener('change', function () {
                csvName.textContent = this.files.length > 0
                    ? this.files[0].name
                    : '';
            });
        }
    </script>

</body>
</html>
