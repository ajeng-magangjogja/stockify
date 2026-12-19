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

    <main class="min-h-screen ml-[255px] p-8">
        <div class="mx-auto max-w-4xl">

            {{-- Header --}}
            <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold text-[#765746]">
                        Tambah Produk
                    </h1>
                    <p class="mt-1 text-sm text-[#A18B7D]">
                        Lengkapi informasi produk baru untuk menambah data persediaan.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </div>

            <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                {{-- Form Header --}}
                <div class="border-b border-[#EDE2D8] px-7 py-5">
                    <h2 class="text-base font-semibold text-[#765746]">
                        Informasi Produk Baru
                    </h2>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Isi data produk sesuai informasi barang yang tersedia.
                    </p>
                </div>

                <form action="{{ route('produk.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="p-7">

                    @csrf

                    {{-- Error --}}
                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                            <p class="mb-2 font-semibold">
                                Periksa kembali data berikut:
                            </p>
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Identitas Produk --}}
                    <div class="mb-7">
                        <div class="mb-5 flex items-center gap-2">
                            <div class="rounded-lg bg-[#F3E9DF] p-2 text-[#8B6B56]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 7h-9"/>
                                    <path d="M14 17H5"/>
                                    <circle cx="17" cy="17" r="3"/>
                                    <circle cx="7" cy="7" r="3"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-[#765746]">
                                    Identitas Produk
                                </h3>
                                <p class="text-xs text-[#A18B7D]">
                                    Informasi dasar dan kategori produk.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label for="kode_produk" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                    Kode Produk <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="kode_produk" name="kode_produk"
                                       value="{{ old('kode_produk') }}"
                                       placeholder="Contoh: A-801" required
                                       class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                @error('kode_produk')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="nama_produk" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                    Nama Produk <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="nama_produk" name="nama_produk"
                                       value="{{ old('nama_produk') }}"
                                       placeholder="Masukkan nama produk" required
                                       class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                @error('nama_produk')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="kategori_id" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                    Kategori <span class="text-red-500">*</span>
                                </label>
                                <select id="kategori_id" name="kategori_id" required
                                        class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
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

                            <div>
                                <label for="foto" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                    Foto Produk
                                </label>
                                <input type="file" name="foto" id="foto" accept="image/*"
                                       class="w-full rounded-lg border border-[#EDE2D8] bg-white px-3 py-2.5 text-sm text-[#5F493D] file:mr-3 file:rounded-md file:border-0 file:bg-[#F3E9DF] file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-[#765746]">
                                <p class="mt-1.5 text-xs text-[#A18B7D]">
                                    Format JPG, JPEG, PNG, atau WEBP.
                                </p>
                                @error('foto')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <div class="mb-7 border-t border-[#EDE2D8]"></div>

                    {{-- Persediaan dan Harga --}}
                    <div class="mb-7">
                        <div class="mb-5 flex items-center gap-2">
                            <div class="rounded-lg bg-[#F3E9DF] p-2 text-[#8B6B56]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                                    <path d="m3 12 9 5 9-5"/>
                                    <path d="m3 16 9 5 9-5"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-[#765746]">
                                    Persediaan dan Harga
                                </h3>
                                <p class="text-xs text-[#A18B7D]">
                                    Atur jumlah stok dan informasi harga produk.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label for="stok" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                    Stok Awal <span class="text-red-500">*</span>
                                </label>
                                <input type="number" id="stok" name="stok"
                                       value="{{ old('stok', 0) }}" min="0" required
                                       class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                @error('stok')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="stok_minimum" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                    Stok Minimum <span class="text-red-500">*</span>
                                </label>
                                <input type="number" id="stok_minimum" name="stok_minimum"
                                       value="{{ old('stok_minimum', 5) }}" min="0" required
                                       class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                @error('stok_minimum')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="satuan" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                    Satuan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="satuan" name="satuan"
                                       value="{{ old('satuan') }}"
                                       placeholder="Contoh: pcs, box, kg" required
                                       class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                @error('satuan')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="harga" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                    Harga <span class="text-red-500">*</span>
                                </label>
                                <input type="number" id="harga" name="harga"
                                       value="{{ old('harga') }}" min="0" step="0.01" required
                                       placeholder="Masukkan harga produk"
                                       class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                @error('harga')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <div class="mb-7 border-t border-[#EDE2D8]"></div>

                    {{-- Atribut Produk --}}
                    <div>
                        <div class="mb-5 flex items-center gap-2">
                            <div class="rounded-lg bg-[#F3E9DF] p-2 text-[#8B6B56]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20.59 13.41 11 3.83V3H4v7h.83l9.58 9.59a2 2 0 0 0 2.83 0l3.35-3.35a2 2 0 0 0 0-2.83Z"/>
                                    <path d="M7.5 7.5h.01"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-[#765746]">
                                    Atribut Produk
                                </h3>
                                <p class="text-xs text-[#A18B7D]">
                                    Informasi tambahan mengenai karakteristik produk.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label for="ukuran" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                    Ukuran
                                </label>
                                <input type="text" id="ukuran" name="ukuran"
                                       value="{{ old('ukuran') }}"
                                       placeholder="Contoh: S, M, L, XL"
                                       class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                @error('ukuran')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="warna" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                    Warna
                                </label>
                                <input type="text" id="warna" name="warna"
                                       value="{{ old('warna') }}"
                                       placeholder="Contoh: Merah, Hitam, Putih"
                                       class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                @error('warna')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="berat" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                    Berat
                                </label>
                                <input type="number" id="berat" name="berat"
                                       value="{{ old('berat') }}" min="0" step="0.01"
                                       placeholder="Masukkan berat produk"
                                       class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                @error('berat')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="mt-8 flex justify-end gap-3 border-t border-[#EDE2D8] pt-6">
                        <a href="{{ route('produk.index') }}"
                           class="rounded-lg border border-[#E8D5C4] px-5 py-2.5 text-sm font-medium text-[#765746] transition hover:bg-[#FAF5EF]">
                            Batal
                        </a>

                        <button type="submit"
                                class="rounded-lg bg-[#8B6B56] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                            Simpan Produk
                        </button>
                    </div>

                </form>
            </section>

            <footer class="mt-7 pb-3 text-center text-xs text-[#A18B7D]">
                © 2026 STOCKIFY. All Rights Reserved.
            </footer>

        </div>
    </main>
</body>
</html>
