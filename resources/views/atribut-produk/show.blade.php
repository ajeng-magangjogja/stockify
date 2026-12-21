<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Atribut Produk | STOCKIFY</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen ml-[255px] p-6">
        <div class="mx-auto max-w-7xl">

            {{-- HEADER --}}
            <header class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-semibold text-[#765746]">
                        Detail Atribut Produk
                    </h1>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Kelola ukuran, berat, dan warna produk.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </header>

            {{-- PESAN SUKSES --}}
            @if(session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-xs text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- INFORMASI PRODUK --}}
            <section class="mb-5 rounded-xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-xs text-[#A18B7D]">Nama Produk</p>

                        <h2 class="mt-1 text-lg font-semibold text-[#765746]">
                            {{ $produk->nama_produk }}
                        </h2>

                        <div class="mt-2 flex flex-wrap gap-x-6 gap-y-2 text-xs text-[#8B7567]">
                            <p>Kode: {{ $produk->kode_produk }}</p>
                            <p>Kategori: {{ $produk->kategori->nama_kategori ?? '-' }}</p>
                        </div>
                    </div>

                    <a href="{{ route('atribut-produk.index') }}"
                       class="rounded-lg border border-[#DCC9B8] px-4 py-2 text-xs font-medium text-[#765746] transition hover:bg-[#FAF5EF]">
                        Kembali
                    </a>
                </div>
            </section>

            {{-- RINGKASAN ATRIBUT --}}
            <div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-3">

                <div class="rounded-xl border border-[#EDE2D8] bg-white p-4 shadow-sm">
                    <p class="text-xs text-[#A18B7D]">Jumlah Ukuran Aktif</p>
                    <p class="mt-2 text-xl font-semibold text-[#8B6B56]">
                        {{ $produk->ukuranProduks->where('aktif', true)->count() }}
                    </p>
                </div>

                <div class="rounded-xl border border-[#EDE2D8] bg-white p-4 shadow-sm">
                    <p class="text-xs text-[#A18B7D]">Jumlah Berat Aktif</p>
                    <p class="mt-2 text-xl font-semibold text-[#8B6B56]">
                        {{ $produk->beratProduks->where('aktif', true)->count() }}
                    </p>
                </div>

                <div class="rounded-xl border border-[#EDE2D8] bg-white p-4 shadow-sm">
                    <p class="text-xs text-[#A18B7D]">Jumlah Warna Aktif</p>
                    <p class="mt-2 text-xl font-semibold text-[#8B6B56]">
                        {{ $produk->warnaProduks->where('aktif', true)->count() }}
                    </p>
                </div>

            </div>

            <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-2">

                {{-- TABEL UKURAN --}}
                <section class="min-w-0 overflow-hidden rounded-xl border border-[#EDE2D8] bg-white shadow-sm">

                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDE2D8] px-4 py-3">
                        <div>
                            <h2 class="text-sm font-semibold text-[#765746]">
                                Ukuran Produk
                            </h2>
                            <p class="mt-1 text-[11px] text-[#A18B7D]">
                                Contoh: Diameter, Panjang, atau Ukuran L.
                            </p>
                        </div>

                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('ukuran-produk.create', $produk->id) }}"
                               class="shrink-0 rounded-lg bg-[#8B6B56] px-3 py-2 text-xs font-medium text-white transition hover:bg-[#765746]">
                                + Tambah
                            </a>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[#F3E9DF] text-[#765746]">
                                <tr>
                                    <th class="whitespace-nowrap px-3 py-3">No</th>
                                    <th class="whitespace-nowrap px-3 py-3">Nama Ukuran</th>
                                    <th class="whitespace-nowrap px-3 py-3">Nilai</th>
                                    <th class="whitespace-nowrap px-3 py-3">Satuan</th>
                                    <th class="whitespace-nowrap px-3 py-3">Status</th>

                                    @if(auth()->user()->role === 'admin')
                                        <th class="whitespace-nowrap px-3 py-3 text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#EDE2D8]">
                                @forelse($produk->ukuranProduks as $index => $ukuran)
                                    <tr class="transition hover:bg-[#FAF5EF]">
                                        <td class="whitespace-nowrap px-3 py-3 text-[#8B7567]">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="px-3 py-3 font-medium text-[#765746]">
                                            {{ $ukuran->nama_ukuran }}
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3">
                                            {{ $ukuran->nilai_ukuran }}
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3">
                                            {{ $ukuran->satuan ?: '-' }}
                                        </td>

                                        <td class="px-3 py-3">
                                            @if($ukuran->aktif)
                                                <span class="rounded-full bg-green-50 px-2 py-1 text-[10px] font-medium text-green-700">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="rounded-full bg-gray-100 px-2 py-1 text-[10px] font-medium text-gray-600">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        @if(auth()->user()->role === 'admin')
                                            <td class="px-3 py-3">
                                                <div class="flex flex-col items-center gap-2">
                                                    <a href="{{ route('ukuran-produk.edit', $ukuran->id) }}"
                                                       class="text-xs font-medium text-[#8B6B56] hover:underline">
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('ukuran-produk.destroy', $ukuran->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus ukuran ini secara permanen?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="text-[10px] font-medium text-red-500 hover:underline">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}"
                                            class="px-3 py-7 text-center text-xs text-[#A18B7D]">
                                            Belum ada data ukuran produk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- TABEL BERAT --}}
                <section class="min-w-0 overflow-hidden rounded-xl border border-[#EDE2D8] bg-white shadow-sm">

                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDE2D8] px-4 py-3">
                        <div>
                            <h2 class="text-sm font-semibold text-[#765746]">
                                Berat Produk
                            </h2>
                            <p class="mt-1 text-[11px] text-[#A18B7D]">
                                Contoh: 500 gram atau 1.5 kg.
                            </p>
                        </div>

                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('berat-produk.create', $produk->id) }}"
                               class="shrink-0 rounded-lg bg-[#8B6B56] px-3 py-2 text-xs font-medium text-white transition hover:bg-[#765746]">
                                + Tambah
                            </a>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[#F3E9DF] text-[#765746]">
                                <tr>
                                    <th class="whitespace-nowrap px-3 py-3">No</th>
                                    <th class="whitespace-nowrap px-3 py-3">Berat</th>
                                    <th class="whitespace-nowrap px-3 py-3">Status</th>

                                    @if(auth()->user()->role === 'admin')
                                        <th class="whitespace-nowrap px-3 py-3 text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#EDE2D8]">
                                @forelse($produk->beratProduks as $index => $berat)
                                    <tr class="transition hover:bg-[#FAF5EF]">
                                        <td class="whitespace-nowrap px-3 py-3 text-[#8B7567]">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3 font-medium text-[#765746]">
                                            {{ rtrim(rtrim(number_format((float) $berat->nilai_berat, 2, '.', ''), '0'), '.') }}
                                            {{ $berat->satuan }}
                                        </td>

                                        <td class="px-3 py-3">
                                            @if($berat->aktif)
                                                <span class="rounded-full bg-green-50 px-2 py-1 text-[10px] font-medium text-green-700">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="rounded-full bg-gray-100 px-2 py-1 text-[10px] font-medium text-gray-600">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        @if(auth()->user()->role === 'admin')
                                            <td class="px-3 py-3">
                                                <div class="flex flex-col items-center gap-2">
                                                    <a href="{{ route('berat-produk.edit', $berat->id) }}"
                                                       class="text-xs font-medium text-[#8B6B56] hover:underline">
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('berat-produk.destroy', $berat->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus berat ini secara permanen?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="text-[10px] font-medium text-red-500 hover:underline">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'admin' ? 4 : 3 }}"
                                            class="px-3 py-7 text-center text-xs text-[#A18B7D]">
                                            Belum ada data berat produk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- TABEL WARNA --}}
                <section class="min-w-0 overflow-hidden rounded-xl border border-[#EDE2D8] bg-white shadow-sm">

                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDE2D8] px-4 py-3">
                        <div>
                            <h2 class="text-sm font-semibold text-[#765746]">
                                Warna Produk
                            </h2>
                            <p class="mt-1 text-[11px] text-[#A18B7D]">
                                Contoh: Gold, Silver, Hitam, dan Cokelat.
                            </p>
                        </div>

                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('warna-produk.create', $produk->id) }}"
                               class="shrink-0 rounded-lg bg-[#8B6B56] px-3 py-2 text-xs font-medium text-white transition hover:bg-[#765746]">
                                + Tambah
                            </a>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[#F3E9DF] text-[#765746]">
                                <tr>
                                    <th class="whitespace-nowrap px-3 py-3">No</th>
                                    <th class="whitespace-nowrap px-3 py-3">Nama Warna</th>
                                    <th class="whitespace-nowrap px-3 py-3">Kode Warna</th>
                                    <th class="whitespace-nowrap px-3 py-3">Status</th>

                                    @if(auth()->user()->role === 'admin')
                                        <th class="whitespace-nowrap px-3 py-3 text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#EDE2D8]">
                                @forelse($warnaProduks as $index => $warna)
                                    <tr class="transition hover:bg-[#FAF5EF]">
                                        <td class="whitespace-nowrap px-3 py-3 text-[#8B7567]">
                                            {{ $warnaProduks->firstItem() + $index }}
                                        </td>

                                        <td class="px-3 py-3 font-medium text-[#765746]">
                                            {{ $warna->nama_warna }}
                                        </td>

                                        <td class="px-3 py-3">
                                            @if($warna->kode_warna)
                                                <span class="inline-flex items-center gap-2">
                                                    <span class="h-4 w-4 rounded-full border border-gray-300"
                                                          style="background-color: {{ $warna->kode_warna }}">
                                                    </span>
                                                    {{ $warna->kode_warna }}
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td class="px-3 py-3">
                                            @if($warna->aktif)
                                                <span class="rounded-full bg-green-50 px-2 py-1 text-[10px] font-medium text-green-700">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="rounded-full bg-gray-100 px-2 py-1 text-[10px] font-medium text-gray-600">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        @if(auth()->user()->role === 'admin')
                                            <td class="px-3 py-3">
                                                <div class="flex flex-col items-center gap-2">
                                                    <a href="{{ route('warna-produk.edit', $warna->id) }}"
                                                       class="text-xs font-medium text-[#8B6B56] hover:underline">
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('warna-produk.destroy', $warna->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus warna ini secara permanen?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="text-[10px] font-medium text-red-500 hover:underline">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}"
                                            class="px-3 py-7 text-center text-xs text-[#A18B7D]">
                                            Belum ada data warna produk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION WARNA --}}
                    @if($warnaProduks->hasPages())
                        <div class="flex items-center justify-between border-t border-[#EDE2D8] px-4 py-3">

                            @if($warnaProduks->onFirstPage())
                                <span class="cursor-not-allowed rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] px-3 py-2 text-xs text-[#B9A99D]">
                                    Previous
                                </span>
                            @else
                                <a href="{{ $warnaProduks->previousPageUrl() }}"
                                   class="rounded-lg border border-[#DCC9B8] bg-[#FAF5EF] px-3 py-2 text-xs font-medium text-[#765746] transition hover:bg-[#8B6B56] hover:text-white">
                                    Previous
                                </a>
                            @endif

                            <span class="text-xs text-[#8B7567]">
                                Halaman {{ $warnaProduks->currentPage() }}
                                dari {{ $warnaProduks->lastPage() }}
                            </span>

                            @if($warnaProduks->hasMorePages())
                                <a href="{{ $warnaProduks->nextPageUrl() }}"
                                   class="rounded-lg border border-[#DCC9B8] bg-[#FAF5EF] px-3 py-2 text-xs font-medium text-[#765746] transition hover:bg-[#8B6B56] hover:text-white">
                                    Next
                                </a>
                            @else
                                <span class="cursor-not-allowed rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] px-3 py-2 text-xs text-[#B9A99D]">
                                    Next
                                </span>
                            @endif

                        </div>
                    @endif

                </section>

            </div>

            {{-- FOOTER --}}
            <footer class="mt-6 pb-3 text-center text-xs text-[#A18B7D]">
                © 2026 STOCKIFY. All Rights Reserved.
            </footer>

        </div>
    </main>

</body>
</html>
