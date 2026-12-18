<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang | Stockify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">
    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen ml-[255px] p-8">
        <div class="mx-auto max-w-4xl">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-[#765746]">Tambah Barang</h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Masukkan informasi barang baru Stockify.
                </p>
            </div>

            <section class="rounded-2xl border border-[#EDE2D8] bg-white p-7 shadow-sm">

                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                        <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('produk.store') }}"
                    method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label for="kode_produk" class="mb-2 block text-sm font-medium text-[#5F493D]">
                                Kode Barang
                            </label>
                            <input type="text" id="kode_produk" name="kode_produk"
                                value="{{ old('kode_produk') }}"
                                placeholder="Contoh: A-801" required
                                class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                        </div>

                        <div>
                            <label for="nama_produk" class="mb-2 block text-sm font-medium text-[#5F493D]">
                                Nama Barang
                            </label>
                            <input type="text" id="nama_produk" name="nama_produk"
                                value="{{ old('nama_produk') }}"
                                placeholder="Masukkan nama barang" required
                                class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                        </div>

                        <div>
                            <label for="foto" class="block text-sm font-medium text-[#5F493D] mb-2">
                                Foto Produk
                            </label>

                            <input
                                type="file"
                                name="foto"
                                id="foto"
                                accept="image/*"
                                class="w-full rounded-lg border border-[#EDE2D8] bg-white p-3 text-sm text-[#5F493D]"
                            >

                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Format JPG, JPEG, PNG, atau WEBP.
                            </p>

                            @error('foto')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="kategori_id" class="mb-2 block text-sm font-medium text-[#5F493D]">
                                Kategori
                            </label>
                            <select id="kategori_id" name="kategori_id" required
                                class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                <option value="">Pilih Kategori</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}"
                                        {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="stok" class="mb-2 block text-sm font-medium text-[#5F493D]">
                                Stok
                            </label>
                            <input type="number" id="stok" name="stok"
                                value="{{ old('stok', 0) }}" min="0" required
                                class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                        </div>

                        <div>
                            <label for="stok_minimum" class="mb-2 block text-sm font-medium text-[#5F493D]">
                                Stok Minimum
                            </label>
                            <input type="number" id="stok_minimum" name="stok_minimum"
                                value="{{ old('stok_minimum', 5) }}" min="0" required
                                class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                        </div>

                        <div>
                            <label for="satuan" class="mb-2 block text-sm font-medium text-[#5F493D]">
                                Satuan
                            </label>
                            <input type="text" id="satuan" name="satuan"
                                value="{{ old('satuan') }}"
                                placeholder="Contoh: pcs, box, kg" required
                                class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                        </div>

                        <div>
                            <label for="harga" class="mb-2 block text-sm font-medium text-[#5F493D]">
                                Harga
                            </label>
                            <input type="number" id="harga" name="harga"
                                value="{{ old('harga') }}" min="0" step="0.01" required
                                class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                        </div>

                        <div>
                            <label for="ukuran" class="mb-2 block text-sm font-medium text-[#5F493D]">
                                Ukuran
                            </label>
                            <input type="text" id="ukuran" name="ukuran"
                                value="{{ old('ukuran') }}"
                                placeholder="Contoh: S, M, L, XL"
                                class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                        </div>

                        <div>
                            <label for="warna" class="mb-2 block text-sm font-medium text-[#5F493D]">
                                Warna
                            </label>
                            <input type="text" id="warna" name="warna"
                                value="{{ old('warna') }}"
                                placeholder="Contoh: Merah, Hitam, Putih"
                                class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                        </div>

                        <div>
                            <label for="berat" class="mb-2 block text-sm font-medium text-[#5F493D]">
                                Berat
                            </label>
                            <input type="number" id="berat" name="berat"
                                value="{{ old('berat') }}" min="0" step="0.01"
                                placeholder="Masukkan berat"
                                class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                        </div>

                    </div>

                    <div class="mt-7 flex justify-end gap-3 border-t border-[#EDE2D8] pt-5">
                        <a href="{{ route('produk.index') }}"
                           class="rounded-lg border border-[#E8D5C4] px-5 py-2.5 text-sm font-medium text-[#765746] transition hover:bg-[#FAF5EF]">
                            Batal
                        </a>

                        <button type="submit"
                            class="rounded-lg bg-[#8B6B56] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                            Simpan Barang
                        </button>
                    </div>

                </form>
            </section>
        </div>
    </main>
</body>
</html>