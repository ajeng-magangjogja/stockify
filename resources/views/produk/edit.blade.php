<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Edit Barang | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        <header class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                    Edit Barang
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Perbarui informasi barang Stockify.
                </p>
            </div>
        </header>

        <section class="max-w-4xl rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm md:p-7">

            <div class="mb-6 border-b border-[#EDE2D8] pb-4">
                <h2 class="text-base font-bold text-[#765746]">Informasi Barang</h2>
                <p class="mt-1 text-xs text-[#A18B7D]">
                    Silakan perbarui data barang pada formulir berikut.
                </p>
            </div>

            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
                    <ul class="list-inside list-disc space-y-1">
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
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label for="kode_produk" class="mb-2 block text-sm font-semibold text-[#5F493D]">Kode Barang</label>
                        <input id="kode_produk" type="text" name="kode_produk"
                            value="{{ old('kode_produk', $produk->kode_produk) }}" required
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                    </div>

                    <div>
                        <label for="nama_produk" class="mb-2 block text-sm font-semibold text-[#5F493D]">Nama Barang</label>
                        <input id="nama_produk" type="text" name="nama_produk"
                            value="{{ old('nama_produk', $produk->nama_produk) }}" required
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                    </div>

                    <div>
                        <label for="foto" class="block text-sm font-medium text-[#5F493D] mb-2">
                            Foto Produk
                        </label>

                        @if($produk->foto)
                            <img
                                src="{{ asset('storage/' . $produk->foto) }}"
                                alt="Foto {{ $produk->nama_produk }}"
                                class="mb-3 h-28 w-28 rounded-lg object-cover border border-[#EDE2D8]"
                            >
                        @endif

                        <input
                            type="file"
                            name="foto"
                            id="foto"
                            accept="image/*"
                            class="w-full rounded-lg border border-[#EDE2D8] bg-white p-3 text-sm text-[#5F493D]"
                        >

                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Kosongkan jika tidak ingin mengganti foto.
                        </p>

                        @error('foto')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kategori_id" class="mb-2 block text-sm font-semibold text-[#5F493D]">Kategori</label>
                        <select id="kategori_id" name="kategori_id" required
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="stok" class="mb-2 block text-sm font-semibold text-[#5F493D]">Stok</label>
                        <input id="stok" type="number" name="stok" min="0"
                            value="{{ old('stok', $produk->stok) }}" required
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                    </div>

                    <div>
                        <label for="stok_minimum" class="mb-2 block text-sm font-semibold text-[#5F493D]">Stok Minimum</label>
                        <input id="stok_minimum" type="number" name="stok_minimum" min="0"
                            value="{{ old('stok_minimum', $produk->stok_minimum) }}" required
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                    </div>

                    <div>
                        <label for="satuan" class="mb-2 block text-sm font-semibold text-[#5F493D]">Satuan</label>
                        <input id="satuan" type="text" name="satuan"
                            value="{{ old('satuan', $produk->satuan) }}" required
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                    </div>

                    <div>
                        <label for="harga" class="mb-2 block text-sm font-semibold text-[#5F493D]">Harga</label>
                        <input id="harga" type="number" name="harga" min="0" step="0.01"
                            value="{{ old('harga', $produk->harga) }}" required
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                    </div>

                    <div>
                        <label for="ukuran" class="mb-2 block text-sm font-semibold text-[#5F493D]">Ukuran</label>
                        <input id="ukuran" type="text" name="ukuran"
                            value="{{ old('ukuran', $produk->ukuran) }}"
                            placeholder="Contoh: S, M, L, XL"
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                    </div>

                    <div>
                        <label for="warna" class="mb-2 block text-sm font-semibold text-[#5F493D]">Warna</label>
                        <input id="warna" type="text" name="warna"
                            value="{{ old('warna', $produk->warna) }}"
                            placeholder="Contoh: Merah, Hitam, Putih"
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                    </div>

                    <div>
                        <label for="berat" class="mb-2 block text-sm font-semibold text-[#5F493D]">Berat</label>
                        <input id="berat" type="number" name="berat" min="0" step="0.01"
                            value="{{ old('berat', $produk->berat) }}"
                            placeholder="Masukkan berat"
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                    </div>

                </div>

                <div class="mt-7 flex flex-wrap gap-3 border-t border-[#EDE2D8] pt-5">
                    <button type="submit"
                        class="rounded-lg bg-[#8B6B56] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('produk.index') }}"
                        class="rounded-lg border border-[#E8D5C4] bg-white px-6 py-3 text-sm font-semibold text-[#765746] transition hover:bg-[#FAF5EF]">
                        Batal
                    </a>
                </div>

            </form>
        </section>

        <footer class="py-8 text-center text-xs text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved. ♡
        </footer>

    </main>
</body>
</html>