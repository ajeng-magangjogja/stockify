<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Edit Produk | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        {{-- HEADER --}}
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="mb-1 text-xs font-semibold uppercase tracking-[2px] text-[#B49A88]">
                    Data Master / Produk
                </p>

                <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                    Edit Produk
                </h1>

                <p class="mt-1 text-sm text-[#A18B7D]">
                    Perbarui informasi dan detail produk Stockify.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        {{-- FORM EDIT --}}
        <section class="max-w-5xl overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

            {{-- JUDUL FORM --}}
            <div class="flex items-center gap-3 border-b border-[#EDE2D8] px-5 py-5 md:px-7">

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#8B6B56]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9"/>
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-base font-bold text-[#765746]">
                        Informasi Produk
                    </h2>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Perbarui informasi produk pada formulir berikut.
                    </p>
                </div>

            </div>

            <div class="p-5 md:p-7">

                {{-- ERROR VALIDASI --}}
                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                        <div class="mb-2 flex items-center gap-2 font-semibold">
                            <svg class="h-5 w-5" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 8v4"/>
                                <path d="M12 16h.01"/>
                            </svg>
                            Periksa kembali data berikut:
                        </div>

                        <ul class="list-inside list-disc space-y-1 text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('produk.update', $produk->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- IDENTITAS PRODUK --}}
                    <div class="mb-7">

                        <div class="mb-4 border-b border-[#F1E9E1] pb-3">
                            <h3 class="text-sm font-bold text-[#765746]">
                                Identitas Produk
                            </h3>
                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Informasi dasar produk yang terdaftar.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            {{-- KODE --}}
                            <div>
                                <label for="kode_produk" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Kode Produk <span class="text-red-500">*</span>
                                </label>

                                <input id="kode_produk" type="text" name="kode_produk"
                                    value="{{ old('kode_produk', $produk->kode_produk) }}" required
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B49A88] focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                                @error('kode_produk')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- NAMA --}}
                            <div>
                                <label for="nama_produk" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Nama Produk <span class="text-red-500">*</span>
                                </label>

                                <input id="nama_produk" type="text" name="nama_produk"
                                    value="{{ old('nama_produk', $produk->nama_produk) }}" required
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B49A88] focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                                @error('nama_produk')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- KATEGORI --}}
                            <div>
                                <label for="kategori_id" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Kategori <span class="text-red-500">*</span>
                                </label>

                                <select id="kategori_id" name="kategori_id" required
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                                    <option value="">Pilih Kategori</option>

                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}"
                                            {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('kategori_id')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- FOTO --}}
                            <div>
                                <label for="foto" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Foto Produk
                                </label>

                                @if($produk->foto)
                                    <div class="mb-3 flex items-center gap-3 rounded-xl border border-[#EDE2D8] bg-[#FAF5EF] p-3">
                                        <img
                                            src="{{ asset('storage/' . $produk->foto) }}"
                                            alt="Foto {{ $produk->nama_produk }}"
                                            class="h-20 w-20 rounded-xl border border-[#EDE2D8] object-cover"
                                        >

                                        <div>
                                            <p class="text-xs font-semibold text-[#765746]">
                                                Foto Saat Ini
                                            </p>
                                            <p class="mt-1 text-[11px] text-[#A18B7D]">
                                                Pilih foto baru jika ingin menggantinya.
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="mb-3 flex items-center gap-3 rounded-xl border border-dashed border-[#DCC9B8] bg-[#FAF5EF] p-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#8B6B56]">
                                            <svg class="h-6 w-6" viewBox="0 0 24 24"
                                                 fill="none" stroke="currentColor" stroke-width="1.6"
                                                 stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                                <path d="m21 15-5-5L5 21"/>
                                            </svg>
                                        </div>
                                        <p class="text-xs text-[#A18B7D]">
                                            Belum ada foto produk.
                                        </p>
                                    </div>
                                @endif

                                <input type="file" name="foto" id="foto" accept="image/*"
                                    class="block w-full cursor-pointer rounded-xl border border-[#E8D5C4] bg-white text-xs text-[#765746] file:mr-3 file:cursor-pointer file:border-0 file:bg-[#F3E9DF] file:px-4 file:py-3 file:text-xs file:font-semibold file:text-[#765746] hover:file:bg-[#E8D5C4]">

                                <p class="mt-2 text-[11px] text-[#A18B7D]">
                                    Kosongkan jika tidak ingin mengganti foto.
                                </p>

                                @error('foto')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- PERSEDIAAN DAN HARGA --}}
                    <div class="mb-7">

                        <div class="mb-4 border-b border-[#F1E9E1] pb-3">
                            <h3 class="text-sm font-bold text-[#765746]">
                                Persediaan dan Harga
                            </h3>
                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Perbarui jumlah stok dan informasi harga produk.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            {{-- STOK --}}
                            <div>
                                <label for="stok" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Stok <span class="text-red-500">*</span>
                                </label>

                                <input id="stok" type="number" name="stok" min="0"
                                    value="{{ old('stok', $produk->stok) }}" required
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                                @error('stok')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- STOK MINIMUM --}}
                            <div>
                                <label for="stok_minimum" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Stok Minimum <span class="text-red-500">*</span>
                                </label>

                                <input id="stok_minimum" type="number" name="stok_minimum" min="0"
                                    value="{{ old('stok_minimum', $produk->stok_minimum) }}" required
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                                @error('stok_minimum')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- SATUAN --}}
                            <div>
                                <label for="satuan" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Satuan <span class="text-red-500">*</span>
                                </label>

                                <input id="satuan" type="text" name="satuan"
                                    value="{{ old('satuan', $produk->satuan) }}" required
                                    placeholder="Contoh: pcs, unit, box"
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B49A88] focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                                @error('satuan')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- HARGA --}}
                            <div>
                                <label for="harga" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Harga <span class="text-red-500">*</span>
                                </label>

                                <div class="flex overflow-hidden rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] focus-within:border-[#B78B72] focus-within:ring-2 focus-within:ring-[#E8D5C4]">
                                    <span class="flex items-center border-r border-[#E8D5C4] px-4 text-sm font-semibold text-[#8B6B56]">
                                        Rp
                                    </span>

                                    <input id="harga" type="number" name="harga" min="0" step="0.01"
                                        value="{{ old('harga', $produk->harga) }}" required
                                        class="block min-w-0 flex-1 bg-transparent px-4 py-3 text-sm text-[#5F493D] outline-none">
                                </div>

                                @error('harga')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- ATRIBUT PRODUK --}}
                    <div class="mb-7">

                        <div class="mb-4 border-b border-[#F1E9E1] pb-3">
                            <h3 class="text-sm font-bold text-[#765746]">
                                Atribut Produk
                            </h3>
                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Informasi tambahan seperti ukuran, warna, dan berat.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            {{-- UKURAN --}}
                            <div>
                                <label for="ukuran" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Ukuran
                                </label>

                                <input id="ukuran" type="text" name="ukuran"
                                    value="{{ old('ukuran', $produk->ukuran) }}"
                                    placeholder="Contoh: S, M, L, XL"
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B49A88] focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                                @error('ukuran')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- WARNA --}}
                            <div>
                                <label for="warna" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Warna
                                </label>

                                <input id="warna" type="text" name="warna"
                                    value="{{ old('warna', $produk->warna) }}"
                                    placeholder="Contoh: Merah, Hitam, Putih"
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B49A88] focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                                @error('warna')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- BERAT --}}
                            <div>
                                <label for="berat" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Berat
                                </label>

                                <div class="flex overflow-hidden rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] focus-within:border-[#B78B72] focus-within:ring-2 focus-within:ring-[#E8D5C4]">
                                    <input id="berat" type="number" name="berat" min="0" step="0.01"
                                        value="{{ old('berat', $produk->berat) }}"
                                        placeholder="Masukkan berat"
                                        class="block min-w-0 flex-1 bg-transparent px-4 py-3 text-sm text-[#5F493D] outline-none">

                                    <span class="flex items-center border-l border-[#E8D5C4] px-4 text-xs text-[#8B6B56]">
                                        Satuan berat
                                    </span>
                                </div>

                                @error('berat')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#EDE2D8] pt-6">

                        <a href="{{ route('produk.index') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-[#E8D5C4] bg-white px-5 py-3 text-xs font-semibold text-[#765746] transition hover:bg-[#FAF5EF]">

                            <svg class="h-4 w-4" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6"/>
                            </svg>

                            Kembali
                        </a>

                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#8B6B56] px-6 py-3 text-xs font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-[#765746] hover:shadow-md">

                            <svg class="h-4 w-4" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>

                            Simpan Perubahan
                        </button>

                    </div>

                </form>
            </div>
        </section>

        {{-- FOOTER --}}
        <footer class="py-8 text-center text-[11px] tracking-wide text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </footer>

    </main>

</body>
</html>
