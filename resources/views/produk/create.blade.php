<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | STOCKIFY</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        <div class="mx-auto max-w-5xl">

            {{-- HEADER --}}
            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="mb-1 text-xs font-semibold uppercase tracking-[2px] text-[#B49A88]">
                        Data Master / Produk
                    </p>
                    <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                        Tambah Produk
                    </h1>
                    <p class="mt-1 text-sm text-[#A18B7D]">
                        Tambahkan informasi produk baru ke Stockify.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </header>

            <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                {{-- JUDUL FORM --}}
                <div class="flex items-center gap-3 border-b border-[#EDE2D8] px-5 py-5 md:px-7">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F3E9DF] text-[#8B6B56]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.7"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14"/>
                            <path d="M5 12h14"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-[#765746]">
                            Informasi Produk Baru
                        </h2>
                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Masukkan identitas, persediaan, harga, dan berat produk.
                        </p>
                    </div>
                </div>

                <form action="{{ route('produk.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="p-5 md:p-7">

                    @csrf

                    {{-- ERROR --}}
                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            <p class="mb-2 font-semibold">
                                Periksa kembali data berikut:
                            </p>
                            <ul class="list-inside list-disc space-y-1 text-xs">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- IDENTITAS PRODUK --}}
                    <div class="mb-8">

                        <div class="mb-4 border-b border-[#F1E9E1] pb-3">
                            <h3 class="text-sm font-bold text-[#765746]">
                                Identitas Produk
                            </h3>
                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Informasi dasar produk yang akan didaftarkan.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            {{-- KODE PRODUK --}}
                            <div>
                                <label for="kode_produk" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Kode Produk <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="kode_produk"
                                       name="kode_produk"
                                       value="{{ old('kode_produk') }}"
                                       placeholder="Contoh: A-801"
                                       required
                                       class="w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                @error('kode_produk')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- NAMA PRODUK --}}
                            <div>
                                <label for="nama_produk" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Nama Produk <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="nama_produk"
                                       name="nama_produk"
                                       value="{{ old('nama_produk') }}"
                                       placeholder="Masukkan nama produk"
                                       required
                                       class="w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                @error('nama_produk')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- KATEGORI --}}
                            <div>
                                <label for="kategori_id" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Kategori <span class="text-red-500">*</span>
                                </label>
                                <select id="kategori_id"
                                        name="kategori_id"
                                        required
                                        class="w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72]">
                                    <option value="">Pilih Kategori</option>

                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}"
                                            {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori_id')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- FOTO PRODUK --}}
                            <div>
                                <label class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Foto Produk
                                </label>

                                <div class="flex flex-wrap items-center gap-3">

                                    <input
                                        type="file"
                                        name="foto"
                                        id="foto"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="hidden"
                                    >

                                    <label
                                        for="foto"
                                        class="inline-flex cursor-pointer items-center rounded-lg bg-[#F3E9DF] px-4 py-2 text-xs font-semibold text-[#765746] transition hover:bg-[#EDE2D8]"
                                    >
                                        Pilih Foto
                                    </label>

                                    <span id="nama-file-foto" class="text-[11px] text-[#A18B7D]">
                                        Belum ada foto dipilih
                                    </span>

                                </div>

                                <p class="mt-2 text-[11px] text-[#A18B7D]">
                                    Format JPG, JPEG, PNG, atau WEBP.
                                </p>

                                @error('foto')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- PERSEDIAAN DAN HARGA --}}
                    <div class="mb-8">

                        <div class="mb-4 border-b border-[#F1E9E1] pb-3">
                            <h3 class="text-sm font-bold text-[#765746]">
                                Persediaan dan Harga
                            </h3>
                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Tentukan stok awal dan harga produk.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            {{-- STOK --}}
                            <div>
                                <label for="stok" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Stok Awal <span class="text-red-500">*</span>
                                </label>
                                <input type="number"
                                       id="stok"
                                       name="stok"
                                       value="{{ old('stok', 0) }}"
                                       min="0"
                                       required
                                       placeholder="Masukkan stok awal"
                                       class="w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72]">
                                @error('stok')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- STOK MINIMUM --}}
                            <div>
                                <label for="stok_minimum" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Stok Minimum <span class="text-red-500">*</span>
                                </label>
                                <input type="number"
                                       id="stok_minimum"
                                       name="stok_minimum"
                                       value="{{ old('stok_minimum', 5) }}"
                                       min="0"
                                       required
                                       class="w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72]">
                                @error('stok_minimum')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- SATUAN --}}
                            <div>
                                <label for="satuan" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Satuan <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="satuan"
                                       name="satuan"
                                       value="{{ old('satuan') }}"
                                       placeholder="Contoh: pcs, box, kg"
                                       required
                                       class="w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72]">
                                @error('satuan')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- HARGA --}}
                            <div>
                                <label for="harga" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Harga Produk <span class="text-red-500">*</span>
                                </label>

                                <div class="flex overflow-hidden rounded-xl border border-[#E8D5C4] bg-[#FAF5EF]">
                                    <span class="flex items-center border-r border-[#E8D5C4] px-4 text-sm font-semibold text-[#8B6B56]">
                                        Rp
                                    </span>

                                    <input type="number"
                                           id="harga"
                                           name="harga"
                                           value="{{ old('harga') }}"
                                           min="0"
                                           step="0.01"
                                           placeholder="Masukkan harga"
                                           required
                                           class="block min-w-0 flex-1 bg-transparent px-4 py-3 text-sm outline-none">
                                </div>

                                @error('harga')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- BERAT PRODUK --}}
                    <div class="mb-8">

                        <div class="mb-4 border-b border-[#F1E9E1] pb-3">
                            <h3 class="text-sm font-bold text-[#765746]">
                                Informasi Berat
                            </h3>
                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Berat produk bersifat opsional.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            {{-- BERAT --}}
                            <div>
                                <label for="berat" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Berat Produk
                                </label>
                                <input type="number"
                                       id="berat"
                                       name="berat"
                                       value="{{ old('berat') }}"
                                       min="0"
                                       step="0.01"
                                       placeholder="Masukkan berat produk"
                                       class="w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72]">
                                @error('berat')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- SATUAN BERAT --}}
                            <div>
                                <label for="satuan_berat" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Satuan Berat
                                </label>
                                <select id="satuan_berat"
                                        name="satuan_berat"
                                        class="w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72]">
                                    <option value="gram" {{ old('satuan_berat', 'gram') == 'gram' ? 'selected' : '' }}>
                                        Gram
                                    </option>
                                    <option value="kg" {{ old('satuan_berat') == 'kg' ? 'selected' : '' }}>
                                        Kg
                                    </option>
                                    <option value="mg" {{ old('satuan_berat') == 'mg' ? 'selected' : '' }}>
                                        Mg
                                    </option>
                                </select>
                                @error('satuan_berat')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="flex items-center justify-end gap-3 border-t border-[#EDE2D8] pt-6">

                        <a href="{{ route('produk.index') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-[#E8D5C4] bg-white px-5 py-3 text-xs font-semibold text-[#765746] transition hover:bg-[#FAF5EF]">
                            Batal
                        </a>

                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#8B6B56] px-6 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-[#765746]">
                            Simpan Produk
                        </button>

                    </div>

                </form>
            </section>

            <footer class="py-8 text-center text-[11px] tracking-wide text-[#A18B7D]">
                © 2026 STOCKIFY. All Rights Reserved.
            </footer>

        </div>
    </main>

    {{-- SCRIPT FOTO --}}
    <script>
        const inputFoto = document.getElementById('foto');
        const namaFile = document.getElementById('nama-file-foto');

        if (inputFoto && namaFile) {
            inputFoto.addEventListener('change', function () {
                namaFile.textContent = this.files.length > 0
                    ? 'Foto dipilih: ' + this.files[0].name
                    : 'Belum ada foto dipilih';
            });
        }
    </script>

</body>
</html>
