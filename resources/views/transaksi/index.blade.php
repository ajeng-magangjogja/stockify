<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Data Transaksi | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen w-full px-5 py-7 md:ml-[255px] md:w-[calc(100%-255px)] md:px-10 lg:px-12 xl:px-16">

        <div class="mx-auto w-full max-w-[1450px]">

            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                        Data Transaksi
                    </h1>
                    <p class="mt-1 text-sm text-[#A18B7D]">
                        Kelola transaksi barang masuk dan barang keluar Stockify.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </header>

            <section class="w-full overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm md:p-7">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-[#765746]">
                            Riwayat Transaksi
                        </h2>
                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Daftar transaksi barang masuk dan barang keluar.
                        </p>
                    </div>

                    @if(in_array(auth()->user()->role, ['manager', 'staff']))
                        <a href="{{ route('transaksi.create') }}"
                            class="inline-flex items-center rounded-lg bg-[#8B6B56] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                            + Tambah Transaksi
                        </a>
                    @endif
                </div>

                @if(session('success'))
                    <div class="mb-5 flex items-center rounded-lg bg-green-50 p-4 text-sm text-green-700" role="alert">
                        <span class="mr-2">✓</span>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="w-full overflow-x-auto rounded-xl">
                    <table class="w-full min-w-[1100px] table-fixed text-left text-[10px] text-[#765F50] md:text-xs">

                        <thead class="bg-[#F3E9DF] text-[11px] uppercase tracking-wide text-[#765746]">
                            <tr>
                                <th class="w-[3%] px-1 py-3 text-center">No</th>
                                <th class="w-[16%] px-3 py-3">Kode Transaksi</th>
                                <th class="w-[15%] px-4 py-3">Nama Barang</th>
                                <th class="w-[13%] px-3 py-3">Jenis Transaksi</th>
                                <th class="w-[7%] px-3 py-3">Jumlah</th>
                                <th class="w-[10%] px-3 py-3">Tanggal</th>
                                <th class="w-[10%] px-3 py-3">Pengguna</th>
                                <th class="w-[10%] px-3 py-3">Keterangan</th>
                                <th class="w-[8%] px-3 py-3">Status</th>
                                <th class="w-[7%] px-3 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($transaksis as $transaksi)

                                <tr class="border-b border-[#EDE2D8] bg-white transition hover:bg-[#FAF5EF]">

                                    <td class="px-1 py-3 text-center">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="break-all px-3 py-3 font-medium text-[#5F493D]">
                                        {{ $transaksi->kode_transaksi }}
                                    </td>

                                    <td class="whitespace-normal px-4 py-3">
                                        {{ $transaksi->produk->nama_produk ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-1.5 py-3 md:px-2">
                                        @if($transaksi->jenis_transaksi == 'masuk')
                                            <span class="rounded-full bg-green-50 px-3 py-1 text-[10px] font-semibold text-green-700">
                                                Barang Masuk
                                            </span>
                                        @else
                                            <span class="rounded-full bg-[#F8E9E5] px-3 py-1 text-[10px] font-semibold text-[#A45B50]">
                                                Barang Keluar
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-1.5 py-3 font-medium md:px-2">
                                        {{ $transaksi->jumlah }}
                                    </td>

                                    <td class="whitespace-nowrap px-1.5 py-3 md:px-2">
                                        {{ $transaksi->tanggal_transaksi }}
                                    </td>

                                    <td class="px-1.5 py-3 md:px-2">
                                        {{ $transaksi->user->name ?? '-' }}
                                    </td>

                                    <td class="px-1.5 py-3 md:px-2">
                                        {{ $transaksi->keterangan ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-1.5 py-3 md:px-2">
                                        @if($transaksi->status == 'persiapan')
                                            <span class="rounded-full bg-amber-50 px-3 py-1 text-[10px] font-semibold text-amber-700">
                                                Persiapan
                                            </span>
                                        @elseif($transaksi->status == 'selesai')
                                            <span class="rounded-full bg-green-50 px-3 py-1 text-[10px] font-semibold text-green-700">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="rounded-full bg-[#F3E9DF] px-3 py-1 text-[10px] font-semibold text-[#765746]">
                                                {{ ucfirst($transaksi->status) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-1.5 py-3 text-center md:px-2">

                                        @if(
                                            $transaksi->jenis_transaksi == 'keluar' &&
                                            $transaksi->status == 'persiapan'
                                        )

                                            @if(in_array(auth()->user()->role, ['manager', 'staff']))

                                                <form action="{{ route('transaksi.konfirmasi', $transaksi->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin mengonfirmasi transaksi ini?')">

                                                    @csrf

                                                    <button type="submit"
                                                        class="rounded-lg bg-[#8B6B56] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#765746]">
                                                        Konfirmasi
                                                    </button>
                                                </form>

                                            @else
                                                <span class="text-[10px] text-[#A18B7D]">
                                                    Menunggu konfirmasi
                                                </span>
                                            @endif

                                        @else
                                            <span class="text-[#A18B7D]">-</span>
                                        @endif

                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-10 text-center text-sm text-[#A18B7D]">
                                        Belum ada transaksi barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </section>

            <footer class="py-8 text-center text-xs text-[#A18B7D]">
                © 2026 STOCKIFY. All Rights Reserved.
            </footer>

        </div>
    </main>

</body>
</html>