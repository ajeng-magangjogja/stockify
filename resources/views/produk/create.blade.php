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

            {{-- HEADER --}}
            <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold text-[#765746]">
                        Tambah Produk
                    </h1>
                    <p class="mt-1 text-sm text-[#A18B7D]">
                        Lengkapi informasi produk, ukuran, dan warna.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </div>

            <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="border-b border-[#EDE2D8] px-7 py-5">
                    <h2 class="text-base font-semibold text-[#765746]">
                        Informasi Produk Baru
                    </h2>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Masukkan identitas dan atribut produk.
                    </p>
                </div>

                <form action="{{ route('produk.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="p-7">

                    @csrf

                    {{-- ERROR --}}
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

                    {{-- IDENTITAS PRODUK --}}
                    <div class="mb-7">
                        <h3 class="mb-5 text-sm font-semibold text-[#765746]">
                            Identitas Produk
                        </h3>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label for="kode_produk" class="mb-2 block text-xs font-medium">
                                    Kode Produk <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="kode_produk"
                                       name="kode_produk"
                                       value="{{ old('kode_produk') }}"
                                       placeholder="Contoh: A-801"
                                       required
                                       class="w-full rounded-lg border border-[#E8D5C4] px-3.5 py-3 text-sm outline-none focus:border-[#B78B72]">
                            </div>

                            <div>
                                <label for="nama_produk" class="mb-2 block text-xs font-medium">
                                    Nama Produk <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="nama_produk"
                                       name="nama_produk"
                                       value="{{ old('nama_produk') }}"
                                       placeholder="Masukkan nama produk"
                                       required
                                       class="w-full rounded-lg border border-[#E8D5C4] px-3.5 py-3 text-sm outline-none focus:border-[#B78B72]">
                            </div>

                            <div>
                                <label for="kategori_id" class="mb-2 block text-xs font-medium">
                                    Kategori <span class="text-red-500">*</span>
                                </label>
                                <select id="kategori_id"
                                        name="kategori_id"
                                        required
                                        class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#B78B72]">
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
                                <label for="foto" class="mb-2 block text-xs font-medium">
                                    Foto Produk
                                </label>

                                <div class="flex items-center gap-2">
                                    <input type="file"
                                           name="foto"
                                           id="foto"
                                           accept="image/*"
                                           class="hidden">

                                    <label for="foto"
                                           class="inline-flex cursor-pointer items-center rounded-md bg-[#F3E9DF] px-3 py-2 text-xs font-semibold text-[#765746] hover:bg-[#E8D5C4]">
                                        Choose File
                                    </label>

                                    <span id="nama-file-foto"
                                          class="hidden max-w-[180px] truncate text-xs text-[#A18B7D]">
                                    </span>
                                </div>

                                <p class="mt-1.5 text-xs text-[#A18B7D]">
                                    Format JPG, JPEG, PNG, atau WEBP.
                                </p>
                            </div>

                        </div>
                    </div>

                    <div class="mb-7 border-t border-[#EDE2D8]"></div>

                    {{-- PERSEDIAAN PRODUK --}}
                    <div class="mb-7">
                        <h3 class="mb-5 text-sm font-semibold text-[#765746]">
                            Persediaan Produk
                        </h3>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label for="stok_minimum" class="mb-2 block text-xs font-medium">
                                    Stok Minimum <span class="text-red-500">*</span>
                                </label>
                                <input type="number"
                                       id="stok_minimum"
                                       name="stok_minimum"
                                       value="{{ old('stok_minimum', 5) }}"
                                       min="0"
                                       required
                                       class="w-full rounded-lg border border-[#E8D5C4] px-3.5 py-3 text-sm outline-none focus:border-[#B78B72]">
                            </div>

                            <div>
                                <label for="satuan" class="mb-2 block text-xs font-medium">
                                    Satuan <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="satuan"
                                       name="satuan"
                                       value="{{ old('satuan') }}"
                                       placeholder="Contoh: pcs, box, kg"
                                       required
                                       class="w-full rounded-lg border border-[#E8D5C4] px-3.5 py-3 text-sm outline-none focus:border-[#B78B72]">
                            </div>

                            <div>
                                <label for="harga" class="mb-2 block text-xs font-medium">
                                    Harga Default Produk <span class="text-red-500">*</span>
                                </label>
                                <input type="number"
                                       id="harga"
                                       name="harga"
                                       value="{{ old('harga') }}"
                                       min="0"
                                       step="0.01"
                                       placeholder="Masukkan harga"
                                       required
                                       class="w-full rounded-lg border border-[#E8D5C4] px-3.5 py-3 text-sm outline-none focus:border-[#B78B72]">

                                <p class="mt-1 text-xs text-[#A18B7D]">
                                    Harga ini digunakan sebagai harga awal seluruh kombinasi varian.
                                </p>
                            </div>

                        </div>
                    </div>

                    <div class="mb-7 border-t border-[#EDE2D8]"></div>

                    {{-- ATRIBUT UKURAN --}}
                    <div class="mb-7 rounded-xl border border-[#E8D5C4] bg-[#FFFCF9] p-5">

                        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-semibold text-[#765746]">
                                    Daftar Ukuran
                                </h3>
                                <p class="mt-1 text-xs text-[#A18B7D]">
                                    Tambahkan setiap ukuran dalam baris terpisah.
                                </p>
                            </div>

                            <button type="button"
                                    id="tambah-ukuran"
                                    class="rounded-lg bg-[#8B6B56] px-3 py-2 text-xs font-semibold text-white hover:bg-[#765746]">
                                + Tambah Ukuran
                            </button>
                        </div>

                        <div id="daftar-ukuran" class="space-y-3">

                            @php
                                $ukuranLama = old('ukuran', ['']);
                            @endphp

                            @foreach ($ukuranLama as $ukuran)
                                <div class="item-ukuran flex gap-2">
                                    <input type="text"
                                           name="ukuran[]"
                                           value="{{ $ukuran }}"
                                           placeholder="Contoh: 27"
                                           class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#B78B72]">

                                    <button type="button"
                                            class="hapus-ukuran rounded-lg px-3 text-xs font-semibold text-red-500 hover:bg-red-50">
                                        Hapus
                                    </button>
                                </div>
                            @endforeach

                        </div>
                    </div>

                    {{-- ATRIBUT WARNA --}}
                    <div class="mb-7 rounded-xl border border-[#E8D5C4] bg-[#FFFCF9] p-5">

                        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-semibold text-[#765746]">
                                    Daftar Warna
                                </h3>
                                <p class="mt-1 text-xs text-[#A18B7D]">
                                    Tambahkan setiap warna dalam baris terpisah.
                                </p>
                            </div>

                            <button type="button"
                                    id="tambah-warna"
                                    class="rounded-lg bg-[#8B6B56] px-3 py-2 text-xs font-semibold text-white hover:bg-[#765746]">
                                + Tambah Warna
                            </button>
                        </div>

                        <div id="daftar-warna" class="space-y-3">

                            @php
                                $warnaLama = old('warna', ['']);
                            @endphp

                            @foreach ($warnaLama as $warna)
                                <div class="item-warna flex gap-2">
                                    <input type="text"
                                           name="warna[]"
                                           value="{{ $warna }}"
                                           placeholder="Contoh: Hitam"
                                           class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#B78B72]">

                                    <button type="button"
                                            class="hapus-warna rounded-lg px-3 text-xs font-semibold text-red-500 hover:bg-red-50">
                                        Hapus
                                    </button>
                                </div>
                            @endforeach

                        </div>
                    </div>

                    <div class="mb-7 rounded-xl bg-[#F8F1EA] p-4 text-xs leading-6 text-[#8B6B56]">
                        <strong>Contoh kombinasi otomatis:</strong>
                        <p>
                            3 ukuran (27, 28, 29) × 2 warna (Hitam, Merah)
                            = 6 varian produk.
                        </p>
                        <p>
                            Stok awal setiap varian adalah 0 dan harga mengikuti harga default produk.
                        </p>
                    </div>

                    <div class="mb-7 border-t border-[#EDE2D8]"></div>

                    {{-- BERAT PRODUK --}}
                    <div class="mb-7">
                        <h3 class="mb-2 text-sm font-semibold text-[#765746]">
                            Informasi Berat
                        </h3>
                        <p class="mb-5 text-xs text-[#A18B7D]">
                            Berat produk bersifat opsional.
                        </p>

                        <div class="max-w-md">
                            <label for="berat" class="mb-2 block text-xs font-medium">
                                Berat Produk
                            </label>

                            <div class="flex gap-2">
                                <input type="number"
                                       id="berat"
                                       name="berat"
                                       value="{{ old('berat') }}"
                                       min="0"
                                       step="0.01"
                                       placeholder="Masukkan berat produk"
                                       class="min-w-0 flex-1 rounded-lg border border-[#E8D5C4] px-3.5 py-3 text-sm outline-none focus:border-[#B78B72]">

                                <select name="satuan_berat"
                                        class="w-28 rounded-lg border border-[#E8D5C4] bg-white px-3 py-3 text-sm outline-none focus:border-[#B78B72]">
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
                            </div>
                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="mt-8 flex justify-end gap-3 border-t border-[#EDE2D8] pt-6">

                        <a href="{{ route('produk.index') }}"
                           class="rounded-lg border border-[#E8D5C4] px-5 py-2.5 text-sm font-medium text-[#765746] hover:bg-[#FAF5EF]">
                            Batal
                        </a>

                        <button type="submit"
                                class="rounded-lg bg-[#8B6B56] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#765746]">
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

    {{-- SCRIPT --}}
    <script>
        // Menampilkan nama foto
        document.getElementById('foto').addEventListener('change', function () {
            const namaFile = document.getElementById('nama-file-foto');

            if (this.files.length > 0) {
                namaFile.textContent = this.files[0].name;
                namaFile.classList.remove('hidden');
            } else {
                namaFile.textContent = '';
                namaFile.classList.add('hidden');
            }
        });

        // Menambahkan ukuran
        const daftarUkuran = document.getElementById('daftar-ukuran');

        document.getElementById('tambah-ukuran').addEventListener('click', function () {
            daftarUkuran.insertAdjacentHTML('beforeend', `
                <div class="item-ukuran flex gap-2">
                    <input type="text"
                           name="ukuran[]"
                           placeholder="Contoh: 28"
                           class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#B78B72]">

                    <button type="button"
                            class="hapus-ukuran rounded-lg px-3 text-xs font-semibold text-red-500 hover:bg-red-50">
                        Hapus
                    </button>
                </div>
            `);
        });

        // Menambahkan warna
        const daftarWarna = document.getElementById('daftar-warna');

        document.getElementById('tambah-warna').addEventListener('click', function () {
            daftarWarna.insertAdjacentHTML('beforeend', `
                <div class="item-warna flex gap-2">
                    <input type="text"
                           name="warna[]"
                           placeholder="Contoh: Merah"
                           class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#B78B72]">

                    <button type="button"
                            class="hapus-warna rounded-lg px-3 text-xs font-semibold text-red-500 hover:bg-red-50">
                        Hapus
                    </button>
                </div>
            `);
        });

        // Menghapus ukuran dan warna
        document.addEventListener('click', function (event) {

            if (event.target.closest('.hapus-ukuran')) {
                const semua = daftarUkuran.querySelectorAll('.item-ukuran');

                if (semua.length > 1) {
                    event.target.closest('.item-ukuran').remove();
                }
            }

            if (event.target.closest('.hapus-warna')) {
                const semua = daftarWarna.querySelectorAll('.item-warna');

                if (semua.length > 1) {
                    event.target.closest('.item-warna').remove();
                }
            }

        });
    </script>

</body>
</html>
