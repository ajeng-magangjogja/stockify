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

        {{-- HEADER --}}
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
            </div>

            @include('partials.user-dropdown')
        </header>

        {{-- DAFTAR PRODUK --}}
        <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

            {{-- JUDUL DAN TOMBOL --}}
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#EDE2D8] px-5 py-5 md:px-6">

                <div>
                    <h2 class="text-base font-bold text-[#765746]">
                        Daftar Produk
                    </h2>

                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Informasi seluruh produk yang terdaftar di Stockify.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">

                    {{-- DOWNLOAD CSV --}}
                    <a href="{{ route('produk.export-csv') }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-[#DCCABD] bg-white px-4 py-2.5 text-xs font-semibold text-[#765746] transition hover:bg-[#F3E9DF]">

                        <svg class="h-4 w-4" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <path d="m7 10 5 5 5-5"/>
                            <path d="M12 15V3"/>
                        </svg>

                        Download CSV
                    </a>

                    @if(auth()->user()->role === 'manager')

                        {{-- TAMBAH PRODUK --}}
                        <a href="{{ route('produk.create') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-[#8B6B56] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#765746]">

                            <svg class="h-4 w-4" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 5v14"/>
                                <path d="M5 12h14"/>
                            </svg>

                            Tambah Produk
                        </a>

                    @endif

                </div>
            </div>

            <div class="p-5 md:p-6">

                {{-- NOTIFIKASI BERHASIL --}}
                @if(session('success'))
                    <div class="mb-5 flex items-center gap-3 rounded-xl border border-[#D9E8D9] bg-[#F1F7F0] px-4 py-3 text-sm text-[#557A55]"
                         role="alert">

                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5"/>
                            <circle cx="12" cy="12" r="10"/>
                        </svg>

                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                {{-- IMPORT CSV KHUSUS MANAGER --}}
                @if(auth()->user()->role === 'manager')
                    <div class="mb-5 rounded-xl border border-[#EDE2D8] bg-[#FAF5EF] p-4">

                        <div class="mb-3">
                            <h3 class="text-sm font-bold text-[#765746]">
                                Import Data Produk
                            </h3>

                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Unggah file CSV untuk menambahkan beberapa produk sekaligus.
                            </p>
                        </div>

                        <form action="{{ route('produk.import-csv') }}"
                              method="POST"
                              enctype="multipart/form-data"
                              class="flex flex-wrap items-center gap-3">

                            @csrf

                            <input type="file"
                                   name="file"
                                   accept=".csv,.txt"
                                   required
                                   class="block w-full max-w-sm rounded-lg border border-[#E3D5C9] bg-white px-3 py-2 text-xs text-[#765746] file:mr-3 file:rounded-md file:border-0 file:bg-[#F3E9DF] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#765746]">

                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-lg bg-[#B78B72] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#8B6B56]">

                                <svg class="h-4 w-4" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <path d="m17 8-5-5-5 5"/>
                                    <path d="M12 3v12"/>
                                </svg>

                                Import CSV
                            </button>

                        </form>

                        @error('file')
                            <p class="mt-2 text-xs text-[#B96F60]">
                                {{ $message }}
                            </p>
                        @enderror

                        <p class="mt-3 text-[11px] text-[#A18B7D]">
                            Kolom wajib: kode_produk, nama_produk, kategori_id,
                            stok, stok_minimum, satuan, harga.
                        </p>
                    </div>
                @endif

                {{-- HASIL IMPORT --}}
                @if(session('import_errors') && count(session('import_errors')) > 0)
                    <div class="mb-5 rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] p-4">

                        <h3 class="mb-2 text-sm font-bold text-[#765746]">
                            Baris yang gagal diimpor
                        </h3>

                        <ul class="space-y-1 text-xs text-[#A2574B]">
                            @foreach(session('import_errors') as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif

                {{-- TABEL --}}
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
                                <th class="whitespace-nowrap px-4 py-4">Satuan</th>
                                <th class="whitespace-nowrap px-4 py-4">Harga</th>
                                <th class="whitespace-nowrap px-4 py-4">Ukuran</th>
                                <th class="whitespace-nowrap px-4 py-4">Warna</th>
                                <th class="whitespace-nowrap px-4 py-4">Berat</th>

                                @if(auth()->user()->role === 'manager')
                                    <th class="whitespace-nowrap px-4 py-4 text-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#F1E9E1] bg-white">

                            @forelse($produks as $produk)

                                <tr class="transition hover:bg-[#FAF5EF]">

                                    <td class="whitespace-nowrap px-4 py-4 text-[#A18B7D]">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3">
                                        @if($produk->foto)
                                            <img
                                                src="{{ asset('storage/' . $produk->foto) }}"
                                                alt="Foto {{ $produk->nama_produk }}"
                                                class="h-12 w-12 rounded-xl border border-[#EDE2D8] object-cover"
                                            >
                                        @else
                                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#A18B7D]">
                                                <svg class="h-6 w-6" viewBox="0 0 24 24"
                                                     fill="none" stroke="currentColor"
                                                     stroke-width="1.5" stroke-linecap="round"
                                                     stroke-linejoin="round">
                                                    <path d="m3 7 9-4 9 4-9 4-9-4Z"/>
                                                    <path d="M3 7v10l9 4 9-4V7"/>
                                                    <path d="M12 11v10"/>
                                                </svg>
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
                                        <span class="inline-flex rounded-lg bg-[#F3E9DF] px-2.5 py-1.5 font-semibold text-[#765746]">
                                            {{ $produk->stok }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4">
                                        {{ $produk->satuan }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 font-medium text-[#765746]">
                                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4">
                                        {{ $produk->ukuran ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4">
                                        {{ $produk->warna ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4">
                                        {{ $produk->berat ?? '-' }}
                                    </td>

                                    @if(auth()->user()->role === 'manager')
                                        <td class="whitespace-nowrap px-4 py-4">
                                            <div class="flex items-center justify-center gap-2">

                                                <a href="{{ route('produk.edit', $produk->id) }}"
                                                   class="inline-flex items-center gap-1.5 rounded-lg bg-[#B78B72] px-3 py-2 text-[11px] font-semibold text-white transition hover:bg-[#8B6B56]">

                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                                         fill="none" stroke="currentColor"
                                                         stroke-width="2" stroke-linecap="round"
                                                         stroke-linejoin="round">
                                                        <path d="M12 20h9"/>
                                                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                                    </svg>

                                                    Edit
                                                </a>

                                                <form action="{{ route('produk.destroy', $produk->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menonaktifkan produk {{ $produk->nama_produk }}? Produk tidak akan tampil lagi di daftar produk aktif.')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#B96F60] px-3 py-2 text-[11px] font-semibold text-white transition hover:bg-[#A2574B]">

                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                                             fill="none" stroke="currentColor"
                                                             stroke-width="2" stroke-linecap="round"
                                                             stroke-linejoin="round">
                                                            <path d="M3 6h18"/>
                                                            <path d="M8 6V4h8v2"/>
                                                            <path d="m19 6-1 14H6L5 6"/>
                                                        </svg>

                                                        Nonaktifkan
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    @endif

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="{{ auth()->user()->role === 'manager' ? 12 : 11 }}"
                                        class="px-5 py-14 text-center">

                                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#F3E9DF] text-[#A18B7D]">
                                            <svg class="h-7 w-7" viewBox="0 0 24 24"
                                                 fill="none" stroke="currentColor"
                                                 stroke-width="1.5" stroke-linecap="round"
                                                 stroke-linejoin="round">
                                                <path d="m3 7 9-4 9 4-9 4-9-4Z"/>
                                                <path d="M3 7v10l9 4 9-4V7"/>
                                                <path d="M12 11v10"/>
                                            </svg>
                                        </div>

                                        <p class="text-sm font-semibold text-[#765746]">
                                            Belum Ada Data Produk
                                        </p>

                                        <p class="mt-1 text-xs text-[#A18B7D]">
                                            Data produk yang terdaftar akan muncul di sini.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- KETERANGAN --}}
                <div class="mt-4 flex items-center gap-2 text-[11px] text-[#A18B7D]">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.7" stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 16v-4"/>
                        <path d="M12 8h.01"/>
                    </svg>

                    Produk yang dinonaktifkan tidak akan tampil di daftar produk aktif.
                </div>

            </div>
        </section>

        {{-- FOOTER --}}
        <footer class="py-8 text-center text-[11px] tracking-wide text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </footer>

    </main>

</body>
</html>
