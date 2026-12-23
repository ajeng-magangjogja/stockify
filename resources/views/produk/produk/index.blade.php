<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Data Produk | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        {{-- HEADER HALAMAN --}}
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="mb-1 text-xs font-semibold uppercase tracking-[2px] text-[#B49A88]">
                    Data Master
                </p>

                <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                    Data Produk
                </h1>

                <p class="mt-1 text-sm text-[#A18B7D]">
                    Kelola dan pantau seluruh persediaan produk Stockify.
                </p>

                {{-- TAB PRODUK --}}
                <div class="mt-4 flex flex-wrap items-center gap-2">

                    <a href="{{ route('produk.index', ['tab' => 'utama']) }}"
                       class="{{ ($tab ?? 'utama') === 'utama'
                            ? 'rounded-lg bg-[#8B6B56] px-4 py-2.5 text-xs font-semibold text-white shadow-sm'
                            : 'rounded-lg border border-[#DCCABD] bg-white px-4 py-2.5 text-xs font-semibold text-[#765746] transition hover:bg-[#F3E9DF]' }}">
                        Produk Utama
                    </a>

                    <a href="{{ route('produk.index', ['tab' => 'atribut']) }}"
                       class="{{ ($tab ?? 'utama') === 'atribut'
                            ? 'rounded-lg bg-[#8B6B56] px-4 py-2.5 text-xs font-semibold text-white shadow-sm'
                            : 'rounded-lg border border-[#DCCABD] bg-white px-4 py-2.5 text-xs font-semibold text-[#765746] transition hover:bg-[#F3E9DF]' }}">
                        Atribut Produk
                    </a>

                </div>
            </div>

            @include('partials.user-dropdown')
        </header>

        {{-- PESAN SUKSES --}}
        @if(session('success'))
            <div class="mb-5 rounded-xl border border-[#D9E8D9] bg-[#F1F7F0] px-4 py-3 text-sm text-[#557A55]">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ========================================= --}}
        {{-- TAB PRODUK UTAMA --}}
        {{-- ========================================= --}}

        @if(($tab ?? 'utama') === 'utama')

            <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                {{-- HEADER DAFTAR PRODUK --}}
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#EDE2D8] px-5 py-5 md:px-6">

                    <div>
                        <h2 class="text-base font-bold text-[#765746]">
                            Daftar Produk
                        </h2>

                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Informasi produk yang tersedia di Stockify.
                        </p>
                    </div>

                    @if(auth()->user()->role === 'manager')
                        <a href="{{ route('produk.create') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-[#8B6B56] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#765746]">

                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 5v14"/>
                                <path d="M5 12h14"/>
                            </svg>

                            Tambah Produk
                        </a>
                    @endif

                </div>

                <div class="p-5 md:p-6">

                    {{-- IMPORT DAN EXPORT --}}
                    @if(auth()->user()->role === 'manager')
                        <div class="mb-5 rounded-xl border border-[#EDE2D8] bg-[#FAF5EF] p-4">

                            <h3 class="mb-1 text-sm font-bold text-[#765746]">
                                Import dan Export Data Produk
                            </h3>

                            <p class="mb-3 text-xs text-[#A18B7D]">
                                Pilih file CSV untuk import atau unduh data produk.
                            </p>

                            <div class="flex flex-wrap items-center gap-2">

                                <form action="{{ route('produk.import-csv') }}"
                                      method="POST"
                                      enctype="multipart/form-data"
                                      class="flex flex-wrap items-center gap-2">

                                    @csrf

                                    <input type="file"
                                           id="fileProduk"
                                           name="file"
                                           accept=".csv,.txt"
                                           required
                                           class="hidden">

                                    <label for="fileProduk"
                                           class="cursor-pointer rounded-lg border border-[#DCCABD] bg-white px-4 py-2.5 text-xs font-semibold text-[#765746] transition hover:bg-[#F3E9DF]">
                                        Choose File
                                    </label>

                                    <span id="namaFileProduk"
                                          class="hidden max-w-[180px] truncate text-xs text-[#A18B7D]">
                                    </span>

                                    <button type="submit"
                                            class="rounded-lg bg-[#B78B72] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#8B6B56]">
                                        Import CSV
                                    </button>

                                </form>

                                <a href="{{ route('laporan.export-produk') }}"
                                   class="rounded-lg border border-[#DCCABD] bg-white px-4 py-2.5 text-xs font-semibold text-[#765746] transition hover:bg-[#F3E9DF]">
                                    Export CSV
                                </a>

                            </div>

                            @error('file')
                                <p class="mt-2 text-xs text-[#B96F60]">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>
                    @endif

                    {{-- TABEL PRODUK --}}
                    <div class="overflow-x-auto rounded-xl border border-[#EDE2D8]">

                        <table class="w-full min-w-[1100px] text-left text-xs text-[#765F50]">

                            <thead class="bg-[#F3E9DF] text-[10px] font-bold uppercase tracking-wider text-[#765746]">
                                <tr>
                                    <th class="whitespace-nowrap px-4 py-4">No</th>
                                    <th class="whitespace-nowrap px-4 py-4">Foto</th>
                                    <th class="whitespace-nowrap px-4 py-4">Kode Produk</th>
                                    <th class="whitespace-nowrap px-4 py-4">Nama Produk</th>
                                    <th class="whitespace-nowrap px-4 py-4">Kategori</th>
                                    <th class="whitespace-nowrap px-4 py-4">Stok</th>
                                    <th class="whitespace-nowrap px-4 py-4">Stok Minimum</th>
                                    <th class="whitespace-nowrap px-4 py-4">Satuan</th>
                                    <th class="whitespace-nowrap px-4 py-4">Harga Default</th>
                                    <th class="whitespace-nowrap px-4 py-4">Berat</th>

                                    @if(auth()->user()->role === 'manager')
                                        <th class="whitespace-nowrap px-4 py-4 text-center">
                                            Aksi
                                        </th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#F1E9E1] bg-white">

                                @forelse($produks as $produk)

                                    <tr class="align-top transition hover:bg-[#FAF5EF]">

                                        <td class="whitespace-nowrap px-4 py-4 text-[#A18B7D]">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-3">
                                            @if($produk->foto)
                                                <img src="{{ asset('storage/' . $produk->foto) }}"
                                                     alt="Foto {{ $produk->nama_produk }}"
                                                     class="h-12 w-12 rounded-xl border border-[#EDE2D8] object-cover">
                                            @else
                                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#A18B7D]">
                                                    -
                                                </div>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4 font-medium text-[#8B6B56]">
                                            {{ $produk->kode_produk }}
                                        </td>

                                        <td class="px-4 py-4 font-semibold text-[#765746]">
                                            {{ $produk->nama_produk }}
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4">
                                            {{ $produk->kategori->nama_kategori ?? '-' }}
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4">
                                            <span class="inline-flex rounded-lg bg-[#F3E9DF] px-3 py-1.5 font-bold text-[#765746]">
                                                {{ number_format($produk->stok, 0, ',', '.') }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4">
                                            <span class="inline-flex rounded-lg bg-[#FAF0E5] px-3 py-1.5 font-semibold text-[#A4774F]">
                                                {{ number_format($produk->stok_minimum, 0, ',', '.') }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4">
                                            {{ $produk->satuan }}
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4 font-medium text-[#765746]">
                                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4">
                                            @php
                                                $beratAktif = $produk->beratProduks
                                                    ->where('aktif', true);
                                            @endphp

                                            @forelse($beratAktif as $berat)
                                                <span class="mb-1 inline-flex rounded-lg bg-[#F3E9DF] px-2.5 py-1.5 text-[11px] font-semibold text-[#765746]">
                                                    {{ rtrim(rtrim(number_format((float) $berat->nilai_berat, 2, '.', ''), '0'), '.') }}
                                                    {{ $berat->satuan }}
                                                </span>
                                            @empty
                                                -
                                            @endforelse
                                        </td>

                                        @if(auth()->user()->role === 'manager')
                                            <td class="whitespace-nowrap px-4 py-4">
                                                <div class="flex items-center justify-center gap-2">

                                                    <a href="{{ route('produk.edit', $produk->id) }}"
                                                       class="rounded-lg bg-[#B78B72] px-3 py-2 text-[11px] font-semibold text-white transition hover:bg-[#8B6B56]">
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('produk.destroy', $produk->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus produk ini secara permanen?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="rounded-lg bg-[#B96F60] px-3 py-2 text-[11px] font-semibold text-white transition hover:bg-[#A2574B]">
                                                            Hapus
                                                        </button>

                                                    </form>

                                                </div>
                                            </td>
                                        @endif

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'manager' ? 11 : 10 }}"
                                            class="px-5 py-14 text-center text-sm text-[#A18B7D]">
                                            Belum ada data produk.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-4 text-[11px] text-[#A18B7D]">
                        Stok menunjukkan jumlah persediaan produk saat ini.
                        Stok minimum merupakan batas persediaan untuk memantau stok menipis.
                        Informasi berat menampilkan seluruh atribut berat produk yang berstatus aktif.
                        Produk yang sudah memiliki riwayat transaksi atau Stock Opname tidak dapat dihapus.
                    </div>

                </div>
            </section>

        {{-- ========================================= --}}
        {{-- TAB ATRIBUT PRODUK --}}
        {{-- ========================================= --}}

        @else

            {{-- RINGKASAN ATRIBUT --}}
            <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#A18B7D]">
                        Total Produk
                    </p>

                    <p class="mt-2 text-2xl font-bold text-[#765746]">
                        {{ $totalProduk }}
                    </p>

                    <p class="mt-1 text-[11px] text-[#A18B7D]">
                        Seluruh produk terdaftar
                    </p>
                </div>

                <div class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#A18B7D]">
                        Total Atribut
                    </p>

                    <p class="mt-2 text-2xl font-bold text-[#765746]">
                        {{ $totalAtribut }}
                    </p>

                    <p class="mt-1 text-[11px] text-[#A18B7D]">
                        Ukuran, warna, dan berat
                    </p>
                </div>

            </div>

            {{-- DAFTAR ATRIBUT --}}
            <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#EDE2D8] px-5 py-5 md:px-6">

                    <div>
                        <h2 class="text-base font-bold text-[#765746]">
                            Seluruh Atribut Produk
                        </h2>

                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Semua atribut dari seluruh produk Stockify.
                        </p>
                    </div>

                    <a href="{{ route('atribut-produk.export') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-[#8B6B56] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#765746]">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="15" height="15"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <path d="m7 10 5 5 5-5"/>
                            <path d="M12 15V3"/>
                        </svg>

                        Export CSV
                    </a>

                </div>

                <div class="p-5 md:p-6">

                    <div class="overflow-x-auto rounded-xl border border-[#EDE2D8]">

                        <table class="w-full min-w-[850px] text-left text-xs text-[#765F50]">

                            <thead class="bg-[#F3E9DF] text-[10px] font-bold uppercase tracking-wider text-[#765746]">
                                <tr>
                                    <th class="whitespace-nowrap px-4 py-4">No</th>
                                    <th class="whitespace-nowrap px-4 py-4">Kode Produk</th>
                                    <th class="whitespace-nowrap px-4 py-4">Nama Produk</th>
                                    <th class="whitespace-nowrap px-4 py-4">Jenis Atribut</th>
                                    <th class="whitespace-nowrap px-4 py-4">Nama Atribut</th>
                                    <th class="whitespace-nowrap px-4 py-4">Nilai</th>
                                    <th class="whitespace-nowrap px-4 py-4 text-center">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#F1E9E1] bg-white">

                                @forelse($atributs as $index => $atribut)

                                    <tr class="align-top transition hover:bg-[#FAF5EF]">

                                        <td class="whitespace-nowrap px-4 py-4 text-[#A18B7D]">
                                            {{ $atributs->firstItem() + $index }}
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4 font-medium text-[#8B6B56]">
                                            {{ $atribut['kode_produk'] }}
                                        </td>

                                        <td class="px-4 py-4 font-semibold text-[#765746]">
                                            {{ $atribut['produk'] }}
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4">
                                            @php
                                                $warnaJenis = [
                                                    'Ukuran' => 'bg-blue-50 text-blue-600',
                                                    'Warna' => 'bg-pink-50 text-pink-600',
                                                    'Berat' => 'bg-purple-50 text-purple-600',
                                                ];
                                            @endphp

                                            <span class="inline-flex rounded-lg px-2.5 py-1.5 text-[10px] font-semibold {{ $warnaJenis[$atribut['jenis']] ?? 'bg-gray-100 text-gray-600' }}">
                                                {{ $atribut['jenis'] }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4">
                                            {{ $atribut['nama_atribut'] }}
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4">
                                            {{ $atribut['nilai'] }}
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4 text-center">
                                            @if($atribut['aktif'])
                                                <span class="inline-flex rounded-lg bg-green-50 px-2.5 py-1.5 text-[10px] font-semibold text-green-600">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-lg bg-gray-100 px-2.5 py-1.5 text-[10px] font-semibold text-gray-500">
                                                    Tidak Aktif
                                                </span>
                                            @endif
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="px-5 py-14 text-center">

                                            <p class="text-sm font-semibold text-[#765746]">
                                                Belum ada atribut produk.
                                            </p>

                                            <p class="mt-1 text-xs text-[#A18B7D]">
                                                Atribut ukuran, warna, dan berat akan muncul di sini.
                                            </p>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

                {{-- PAGINATION --}}
                @if($atributs->hasPages())

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#EDE2D8] px-5 py-4">

                        @if($atributs->onFirstPage())
                            <span class="rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-2 text-xs text-[#B9A99D]">
                                Previous
                            </span>
                        @else
                            <a href="{{ $atributs->previousPageUrl() }}"
                               class="rounded-lg border border-[#DCC9B8] bg-[#FAF5EF] px-4 py-2 text-xs font-medium text-[#765746] transition hover:bg-[#8B6B56] hover:text-white">
                                Previous
                            </a>
                        @endif

                        <span class="text-xs text-[#8B7567]">
                            Halaman {{ $atributs->currentPage() }} dari {{ $atributs->lastPage() }}
                        </span>

                        @if($atributs->hasMorePages())
                            <a href="{{ $atributs->nextPageUrl() }}"
                               class="rounded-lg border border-[#DCC9B8] bg-[#FAF5EF] px-4 py-2 text-xs font-medium text-[#765746] transition hover:bg-[#8B6B56] hover:text-white">
                                Next
                            </a>
                        @else
                            <span class="rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-2 text-xs text-[#B9A99D]">
                                Next
                            </span>
                        @endif

                    </div>

                @endif

            </section>

        @endif

        {{-- FOOTER --}}
        <footer class="py-8 text-center text-[11px] tracking-wide text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </footer>

    </main>

    {{-- NAMA FILE CSV --}}
    <script>
        const inputFile = document.getElementById('fileProduk');
        const namaFile = document.getElementById('namaFileProduk');

        if (inputFile && namaFile) {
            inputFile.addEventListener('change', function () {
                if (this.files.length > 0) {
                    namaFile.textContent = this.files[0].name;
                    namaFile.classList.remove('hidden');
                } else {
                    namaFile.textContent = '';
                    namaFile.classList.add('hidden');
                }
            });
        }
    </script>

</body>
</html>
