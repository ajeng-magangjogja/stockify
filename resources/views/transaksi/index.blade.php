<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Data Transaksi | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen w-full px-5 py-7 md:ml-[255px] md:w-[calc(100%-255px)] md:px-10 lg:px-12 xl:px-16">

        <div class="mx-auto w-full max-w-[1450px]">

            {{-- Header --}}
            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[#a95778] md:text-3xl">
                        Data Transaksi
                    </h1>
                    <p class="mt-1 text-sm text-[#a68b98]">
                        Kelola transaksi barang masuk dan barang keluar Stockify.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </header>

            {{-- Riwayat Transaksi --}}
            <section class="w-full overflow-hidden rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm md:p-7">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-[#a95778]">
                            Riwayat Transaksi
                        </h2>
                        <p class="mt-1 text-xs text-[#b49aa6]">
                            Daftar transaksi barang masuk dan barang keluar.
                        </p>
                    </div>

                    {{-- Tambah Transaksi --}}
                    @if(in_array(auth()->user()->role, ['manager', 'staff']))
                        <a href="{{ route('transaksi.create') }}"
                            class="inline-flex items-center rounded-lg bg-[#bd6688] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#a95778] focus:outline-none focus:ring-4 focus:ring-pink-200">
                            + Tambah Transaksi
                        </a>
                    @endif
                </div>

                {{-- Notifikasi --}}
                @if(session('success'))
                    <div class="mb-5 flex items-center rounded-lg bg-green-50 p-4 text-sm text-green-700"
                        role="alert">
                        <span class="mr-2">✓</span>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Tabel --}}
                <div class="w-full overflow-hidden rounded-xl">
    <table class="w-full min-w-[1100px] table-fixed text-left text-[10px] text-[#806776] md:text-xs">

                        <thead class="bg-[#fdf0f5] text-[11px] uppercase tracking-wide text-[#a95778]">
                            <tr>
                                <thead class="bg-[#fdf0f5] text-[11px] uppercase tracking-wide text-[#a95778]">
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

                                <tr class="border-b border-[#f7eaf0] bg-white transition hover:bg-[#fff9fb]">

                                    <td class="px-1 py-3 text-center">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="break-all px-3 py-3 font-medium text-[#765464]">
                                        {{ $transaksi->kode_transaksi }}
                                    </td>

                                    <td class="whitespace-normal px-4 py-3">
                                        {{ $transaksi->produk->nama_produk ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">
                                        @if($transaksi->jenis_transaksi == 'masuk')
                                            <span class="rounded-full bg-green-50 px-3 py-1 text-[10px] font-semibold text-green-700">
                                                Barang Masuk
                                            </span>
                                        @else
                                            <span class="rounded-full bg-rose-50 px-3 py-1 text-[10px] font-semibold text-rose-600">
                                                Barang Keluar
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3 font-medium">
                                        {{ $transaksi->jumlah }}
                                    </td>

                                    <td class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">
                                        {{ $transaksi->tanggal_transaksi }}
                                    </td>

                                    <td class="px-1.5 py-3 md:px-2 md:py-3">
                                        {{ $transaksi->user->name ?? '-' }}
                                    </td>

                                    <td class="px-1.5 py-3 md:px-2 md:py-3">
                                        {{ $transaksi->keterangan ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-1.5 py-3 md:px-2 md:py-3">
                                        @if($transaksi->status == 'persiapan')
                                            <span class="rounded-full bg-amber-50 px-3 py-1 text-[10px] font-semibold text-amber-700">
                                                Persiapan
                                            </span>
                                        @elseif($transaksi->status == 'selesai')
                                            <span class="rounded-full bg-green-50 px-3 py-1 text-[10px] font-semibold text-green-700">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="rounded-full bg-gray-100 px-3 py-1 text-[10px] font-semibold text-gray-600">
                                                {{ ucfirst($transaksi->status) }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-1.5 py-3 md:px-2 md:py-3 text-center">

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
                                                        class="rounded-lg bg-[#bd6688] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#a95778]">
                                                        Konfirmasi
                                                    </button>
                                                </form>

                                            @else
                                                <span class="text-[10px] text-[#b49aa6]">
                                                    Menunggu konfirmasi
                                                </span>
                                            @endif

                                        @else
                                            <span class="text-[#b49aa6]">-</span>
                                        @endif

                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-10 text-center text-sm text-[#b49aa6]">
                                        Belum ada transaksi barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </section>

            {{-- Footer --}}
            <footer class="py-8 text-center text-xs text-[#b49aa6]">
                © 2026 STOCKIFY. All Rights Reserved. ♡
            </footer>

        </div>
    </main>

</body>
</html>
