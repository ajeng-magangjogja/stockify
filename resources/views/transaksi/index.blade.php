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

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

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

        <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm md:p-6">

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
                        class="inline-flex items-center gap-2 rounded-lg bg-[#8B6B56] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        Tambah Transaksi
                    </a>
                @endif
            </div>

            @if(session('success'))
                <div class="mb-5 flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 p-3.5 text-xs text-green-700" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto rounded-xl border border-[#EDE2D8]">
                <table class="w-full min-w-[1100px] text-left text-xs text-[#765F50]">

                    <thead class="bg-[#F3E9DF] text-[11px] uppercase tracking-wide text-[#765746]">
                        <tr>
                            <th class="whitespace-nowrap px-3 py-3.5 text-center">No</th>
                            <th class="whitespace-nowrap px-3 py-3.5">Kode Transaksi</th>
                            <th class="whitespace-nowrap px-3 py-3.5">Nama Barang</th>
                            <th class="whitespace-nowrap px-3 py-3.5">Jenis Transaksi</th>
                            <th class="whitespace-nowrap px-3 py-3.5">Jumlah</th>
                            <th class="whitespace-nowrap px-3 py-3.5">Tanggal</th>
                            <th class="whitespace-nowrap px-3 py-3.5">Pengguna</th>
                            <th class="whitespace-nowrap px-3 py-3.5">Keterangan</th>
                            <th class="whitespace-nowrap px-3 py-3.5">Status</th>
                            <th class="whitespace-nowrap px-3 py-3.5 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EDE2D8]">
                        @forelse($transaksis as $transaksi)
                            <tr class="bg-white transition hover:bg-[#FAF5EF]">

                                <td class="whitespace-nowrap px-3 py-3.5 text-center text-[#A18B7D]">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5 font-semibold text-[#5F493D]">
                                    {{ $transaksi->kode_transaksi }}
                                </td>

                                <td class="px-3 py-3.5 font-medium">
                                    {{ $transaksi->produk->nama_produk ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5">
                                    @if($transaksi->jenis_transaksi == 'masuk')
                                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1.5 text-[10px] font-semibold text-green-700">
                                            Barang Masuk
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-[#F8E9E5] px-3 py-1.5 text-[10px] font-semibold text-[#A45B50]">
                                            Barang Keluar
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5 font-semibold">
                                    {{ $transaksi->jumlah }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5">
                                    {{ $transaksi->tanggal_transaksi }}
                                </td>

                                <td class="px-3 py-3.5">
                                    {{ $transaksi->user->name ?? '-' }}
                                </td>

                                <td class="max-w-[180px] px-3 py-3.5">
                                    <span class="line-clamp-2">
                                        {{ $transaksi->keterangan ?? '-' }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5">
                                    @if($transaksi->status == 'persiapan')
                                        <span class="inline-flex rounded-full bg-amber-50 px-3 py-1.5 text-[10px] font-semibold text-amber-700">
                                            Persiapan
                                        </span>
                                    @elseif($transaksi->status == 'selesai')
                                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1.5 text-[10px] font-semibold text-green-700">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-[#F3E9DF] px-3 py-1.5 text-[10px] font-semibold text-[#765746]">
                                            {{ ucfirst($transaksi->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-3 py-3.5 text-center">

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
                                                    class="whitespace-nowrap rounded-lg bg-[#8B6B56] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#765746]">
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
                                <td colspan="10" class="px-4 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#F3E9DF] text-[#A18B7D]">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 7h18v13H3z"/>
                                                <path d="M16 20V4H8v16M3 11h18"/>
                                            </svg>
                                        </div>
                                        <p class="text-sm font-semibold text-[#765746]">
                                            Belum ada transaksi
                                        </p>
                                        <p class="mt-1 text-xs text-[#A18B7D]">
                                            Riwayat transaksi barang akan ditampilkan di sini.
                                        </p>
                                    </div>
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

    </main>

</body>
</html>
