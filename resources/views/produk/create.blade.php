<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang | Stockify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-pink-50 text-gray-700">
    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen ml-[255px] p-8">
        <div class="max-w-4xl mx-auto">

            <a href="{{ route('produk.index') }}"
               class="inline-flex items-center gap-2 mb-5 rounded-lg bg-pink-100 px-4 py-2 text-sm font-medium text-pink-700 hover:bg-pink-200">
                ← Kembali ke Data Barang
            </a>

            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-pink-700">Tambah Barang</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Masukkan informasi barang baru Stockify.
                </p>
            </div>

            <section class="rounded-2xl bg-white p-7 shadow-sm border border-pink-100">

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

                <form action="{{ route('produk.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label for="kode_produk" class="mb-2 block text-sm font-medium text-gray-700">
                                Kode Barang
                            </label>
                            <input type="text" id="kode_produk" name="kode_produk"
                                value="{{ old('kode_produk') }}"
                                placeholder="Contoh: A-801" required
                                class="w-full rounded-lg border border-pink-200 bg-white p-3 text-sm focus:border-pink-500 focus:ring-pink-300">
                        </div>

                        <div>
                            <label for="nama_produk" class="mb-2 block text-sm font-medium text-gray-700">
                                Nama Barang
                            </label>
                            <input type="text" id="nama_produk" name="nama_produk"
                                value="{{ old('nama_produk') }}"
                                placeholder="Masukkan nama barang" required
                                class="w-full rounded-lg border border-pink-200 p-3 text-sm focus:border-pink-500 focus:ring-pink-300">
                        </div>

                        <div>
                            <label for="kategori_id" class="mb-2 block text-sm font-medium text-gray-700">
                                Kategori
                            </label>
                            <select id="kategori_id" name="kategori_id" required
                                class="w-full rounded-lg border border-pink-200 bg-white p-3 text-sm focus:border-pink-500 focus:ring-pink-300">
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
                            <label for="stok" class="mb-2 block text-sm font-medium text-gray-700">
                                Stok
                            </label>
                            <input type="number" id="stok" name="stok"
                                value="{{ old('stok', 0) }}" min="0" required
                                class="w-full rounded-lg border border-pink-200 p-3 text-sm focus:border-pink-500 focus:ring-pink-300">
                        </div>

                        <div>
                            <label for="stok_minimum" class="mb-2 block text-sm font-medium text-gray-700">
                                Stok Minimum
                            </label>
                            <input type="number" id="stok_minimum" name="stok_minimum"
                                value="{{ old('stok_minimum', 5) }}" min="0" required
                                class="w-full rounded-lg border border-pink-200 p-3 text-sm focus:border-pink-500 focus:ring-pink-300">
                        </div>

                        <div>
                            <label for="satuan" class="mb-2 block text-sm font-medium text-gray-700">
                                Satuan
                            </label>
                            <input type="text" id="satuan" name="satuan"
                                value="{{ old('satuan') }}"
                                placeholder="Contoh: pcs, box, kg" required
                                class="w-full rounded-lg border border-pink-200 p-3 text-sm focus:border-pink-500 focus:ring-pink-300">
                        </div>

                        <div>
                            <label for="harga" class="mb-2 block text-sm font-medium text-gray-700">
                                Harga
                            </label>
                            <input type="number" id="harga" name="harga"
                                value="{{ old('harga') }}" min="0" step="0.01" required
                                class="w-full rounded-lg border border-pink-200 p-3 text-sm focus:border-pink-500 focus:ring-pink-300">
                        </div>

                        <div>
                            <label for="ukuran" class="mb-2 block text-sm font-medium text-gray-700">
                                Ukuran
                            </label>
                            <input type="text" id="ukuran" name="ukuran"
                                value="{{ old('ukuran') }}"
                                placeholder="Contoh: S, M, L, XL"
                                class="w-full rounded-lg border border-pink-200 p-3 text-sm focus:border-pink-500 focus:ring-pink-300">
                        </div>

                        <div>
                            <label for="warna" class="mb-2 block text-sm font-medium text-gray-700">
                                Warna
                            </label>
                            <input type="text" id="warna" name="warna"
                                value="{{ old('warna') }}"
                                placeholder="Contoh: Merah, Hitam, Putih"
                                class="w-full rounded-lg border border-pink-200 p-3 text-sm focus:border-pink-500 focus:ring-pink-300">
                        </div>

                        <div>
                            <label for="berat" class="mb-2 block text-sm font-medium text-gray-700">
                                Berat
                            </label>
                            <input type="number" id="berat" name="berat"
                                value="{{ old('berat') }}" min="0" step="0.01"
                                placeholder="Masukkan berat"
                                class="w-full rounded-lg border border-pink-200 p-3 text-sm focus:border-pink-500 focus:ring-pink-300">
                        </div>

                    </div>

                    <div class="mt-7 flex justify-end gap-3 border-t border-pink-100 pt-5">
                        <a href="{{ route('produk.index') }}"
                           class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="submit"
                            class="rounded-lg bg-pink-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-pink-700 focus:ring-4 focus:ring-pink-200">
                            Simpan Barang
                        </button>
                    </div>

                </form>
            </section>
        </div>
    </main>
</body>
</html>
