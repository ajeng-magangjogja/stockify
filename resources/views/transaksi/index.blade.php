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

    <main class="min-h-screen ml-[255px] p-7">

        <div class="mx-auto max-w-7xl">

            <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-[#765746]">
                        Data Transaksi
                    </h1>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Kelola transaksi barang masuk dan barang keluar Stockify.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </header>

            <section class="overflow-hidden rounded-xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDE2D8] px-5 py-4">
                    <div>
                        <h2 class="text-sm font-bold text-[#765746]">
                            Riwayat Transaksi
                        </h2>
                        <p class="mt-1 text-[11px] text-[#A18B7D]">
                            Daftar transaksi barang masuk dan barang keluar.
                        </p>
                    </div>

                    @if(in_array(auth()->user()->role, ['manager', 'staff']))
                        <a href="{{ route('transaksi.create') }}"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-[#8B6B56] px-3 py-2 text-[11px] font-semibold text-white transition hover:bg-[#765746]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>
                            Tambah Transaksi
                        </a>
                    @endif
                </div>

                @if(session('success'))
                    <div class="mx-5 mt-4 flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 p-3 text-[11px] text-green-700" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mx-5 mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-[11px] text-red-700" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="p-5">
                    <div class="overflow-x-auto rounded-lg border border-[#EDE2D8]">
                        <table class="w-full min-w-[1050px] text-left text-[11px] text-[#765F50]">

                            <thead class="bg-[#F3E9DF] text-[10px] uppercase tracking-wide text-[#765746]">
                                <tr>
                                    <th class="whitespace-nowrap px-3 py-3 text-center">No</th>
                                    <th class="whitespace-nowrap px-3 py-3">Kode Transaksi</th>
                                    <th class="whitespace-nowrap px-3 py-3">Nama Barang</th>
                                    <th class="whitespace-nowrap px-3 py-3">Jenis Transaksi</th>
                                    <th class="whitespace-nowrap px-3 py-3">Jumlah</th>
                                    <th class="whitespace-nowrap px-3 py-3">Tanggal</th>
                                    <th class="whitespace-nowrap px-3 py-3">Pengguna</th>
                                    <th class="whitespace-nowrap px-3 py-3">Keterangan</th>
                                    <th class="whitespace-nowrap px-3 py-3">Status</th>
                                    <th class="whitespace-nowrap px-3 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#EDE2D8]">
                                @forelse($transaksis as $transaksi)
                                    <tr class="bg-white transition hover:bg-[#FAF5EF]">

                                        <td class="whitespace-nowrap px-3 py-3 text-center text-[#A18B7D]">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3 font-semibold text-[#5F493D]">
                                            {{ $transaksi->kode_transaksi }}
                                        </td>

                                        <td class="px-3 py-3 font-medium">
                                            {{ $transaksi->produk->nama_produk ?? '-' }}
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3">
                                            @if($transaksi->jenis_transaksi == 'masuk')
                                                <span class="inline-flex rounded-full bg-green-50 px-2.5 py-1 text-[10px] font-semibold text-green-700">
                                                    Barang Masuk
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-full bg-[#F8E9E5] px-2.5 py-1 text-[10px] font-semibold text-[#A45B50]">
                                                    Barang Keluar
                                                </span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3 font-semibold">
                                            {{ $transaksi->jumlah }}
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3">
                                            {{ $transaksi->tanggal_transaksi }}
                                        </td>

                                        <td class="px-3 py-3">
                                            {{ $transaksi->user->name ?? '-' }}
                                        </td>

                                        <td class="max-w-[160px] px-3 py-3">
                                            <span class="line-clamp-2">
                                                {{ $transaksi->keterangan ?? '-' }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3">
                                            @if($transaksi->status == 'persiapan')
                                                <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-700">
                                                    Menunggu Konfirmasi
                                                </span>
                                            @elseif($transaksi->status == 'selesai')
                                                <span class="inline-flex rounded-full bg-green-50 px-2.5 py-1 text-[10px] font-semibold text-green-700">
                                                    Selesai
                                                </span>
                                            @elseif($transaksi->status == 'dikonfirmasi')
                                                <span class="inline-flex rounded-full bg-green-50 px-2.5 py-1 text-[10px] font-semibold text-green-700">
                                                    Dikonfirmasi
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-full bg-[#F3E9DF] px-2.5 py-1 text-[10px] font-semibold text-[#765746]">
                                                    {{ ucfirst($transaksi->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-3 py-3 text-center">
                                            @if($transaksi->status == 'persiapan')
                                                @if(auth()->user()->role === 'manager')
                                                    <form action="{{ route('transaksi.konfirmasi', $transaksi->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin mengonfirmasi transaksi ini?')">
                                                        @csrf
                                                        <button type="submit"
                                                            class="whitespace-nowrap rounded-md bg-[#8B6B56] px-2.5 py-1.5 text-[10px] font-semibold text-white transition hover:bg-[#765746]">
                                                            Konfirmasi
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="whitespace-nowrap text-[10px] text-[#A18B7D]">
                                                        Menunggu konfirmasi Manager
                                                    </span>
                                                @endif
                                            @else
                                                <span class="text-[#A18B7D]">-</span>
                                            @endif
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="10" class="px-4 py-10 text-center">
                                            <div class="flex flex-col items-center">
                                                <div class="mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-[#F3E9DF] text-[#A18B7D]">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 7h18v13H3z"/>
                                                        <path d="M16 20V4H8v16M3 11h18"/>
                                                    </svg>
                                                </div>
                                                <p class="text-xs font-semibold text-[#765746]">
                                                    Belum ada transaksi
                                                </p>
                                                <p class="mt-1 text-[11px] text-[#A18B7D]">
                                                    Riwayat transaksi barang akan ditampilkan di sini.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </section>

            <footer class="py-6 text-center text-[11px] text-[#A18B7D]">
                © 2026 STOCKIFY. All Rights Reserved.
            </footer>

        </div>
    </main>

</body>
</html>
