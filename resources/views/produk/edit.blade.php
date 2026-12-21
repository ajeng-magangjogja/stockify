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

        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="mb-1 text-xs font-semibold uppercase tracking-[2px] text-[#B49A88]">
                    Data Master / Produk
                </p>
                <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                    Edit Produk
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Perbarui informasi dan seluruh varian produk Stockify.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        <section class="max-w-5xl overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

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
                        Perbarui informasi utama dan detail varian produk.
                    </p>
                </div>
            </div>

            <div class="p-5 md:p-7">

                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <div class="mb-2 font-semibold">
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
                    <div class="mb-8">

                        <div class="mb-4 border-b border-[#F1E9E1] pb-3">
                            <h3 class="text-sm font-bold text-[#765746]">
                                Identitas Produk
                            </h3>
                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Informasi dasar produk yang terdaftar.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label for="kode_produk" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Kode Produk <span class="text-red-500">*</span>
                                </label>
                                <input id="kode_produk" type="text" name="kode_produk"
                                    value="{{ old('kode_produk', $produk->kode_produk) }}"
                                    required
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                            </div>

                            <div>
                                <label for="nama_produk" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Nama Produk <span class="text-red-500">*</span>
                                </label>
                                <input id="nama_produk" type="text" name="nama_produk"
                                    value="{{ old('nama_produk', $produk->nama_produk) }}"
                                    required
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                            </div>

                            <div>
                                <label for="kategori_id" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Kategori <span class="text-red-500">*</span>
                                </label>
                                <select id="kategori_id" name="kategori_id" required
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72]">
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
                                <label for="foto" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Foto Produk
                                </label>

                                @if($produk->foto)
                                    <div class="mb-3 flex items-center gap-3">
                                        <img src="{{ asset('storage/' . $produk->foto) }}"
                                            alt="Foto {{ $produk->nama_produk }}"
                                            class="h-12 w-12 rounded-lg border border-[#EDE2D8] object-cover">
                                        <div>
                                            <p class="text-[11px] font-semibold text-[#765746]">
                                                Foto Saat Ini
                                            </p>
                                            <p class="text-[10px] text-[#A18B7D]">
                                                Pilih foto baru jika ingin menggantinya.
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <p class="mb-3 text-[11px] text-[#A18B7D]">
                                        Belum ada foto produk.
                                    </p>
                                @endif

                                <input type="file" name="foto" id="foto"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="block w-full text-xs text-[#765746]
                                    file:mr-3 file:rounded-lg file:border-0
                                    file:bg-[#F3E9DF] file:px-3 file:py-2
                                    file:text-xs file:font-semibold file:text-[#765746]">

                                <p id="nama-file-foto" class="mt-2 text-[11px] text-[#A18B7D]">
                                    Kosongkan jika tidak ingin mengganti foto.
                                </p>

                                @error('foto')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- PERSEDIAAN --}}
                    <div class="mb-8">

                        <div class="mb-4 border-b border-[#F1E9E1] pb-3">
                            <h3 class="text-sm font-bold text-[#765746]">
                                Persediaan dan Harga
                            </h3>
                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Stok total dihitung otomatis dari seluruh varian.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Total Stok Saat Ini
                                </label>
                                <div class="rounded-xl border border-[#E8D5C4] bg-[#F3E9DF] px-4 py-3 text-sm font-bold text-[#765746]">
                                    {{ $produk->variants->sum('stok') }} {{ $produk->satuan }}
                                </div>
                                <p class="mt-1 text-[10px] text-[#A18B7D]">
                                    Ubah stok melalui bagian varian di bawah.
                                </p>
                            </div>

                            <div>
                                <label for="stok_minimum" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Stok Minimum <span class="text-red-500">*</span>
                                </label>
                                <input id="stok_minimum" type="number" name="stok_minimum"
                                    min="0" required
                                    value="{{ old('stok_minimum', $produk->stok_minimum) }}"
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72]">
                                @error('stok_minimum')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="satuan" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Satuan <span class="text-red-500">*</span>
                                </label>
                                <input id="satuan" type="text" name="satuan"
                                    value="{{ old('satuan', $produk->satuan) }}"
                                    placeholder="Contoh: pcs, unit, box"
                                    required
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72]">
                                @error('satuan')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="harga" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Harga Default Produk <span class="text-red-500">*</span>
                                </label>
                                <div class="flex overflow-hidden rounded-xl border border-[#E8D5C4] bg-[#FAF5EF]">
                                    <span class="flex items-center border-r border-[#E8D5C4] px-4 text-sm font-semibold text-[#8B6B56]">
                                        Rp
                                    </span>
                                    <input id="harga" type="number" name="harga"
                                        min="0" step="0.01"
                                        value="{{ old('harga', $produk->harga) }}"
                                        required
                                        class="block min-w-0 flex-1 bg-transparent px-4 py-3 text-sm outline-none">
                                </div>
                                @error('harga')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- VARIAN PRODUK --}}
                    <div class="mb-8">

                        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-[#F1E9E1] pb-3">
                            <div>
                                <h3 class="text-sm font-bold text-[#765746]">
                                    Varian Produk
                                </h3>
                                <p class="mt-1 text-xs text-[#A18B7D]">
                                    Atur kode, ukuran, warna, stok, dan harga setiap varian.
                                </p>
                            </div>

                            <button type="button" id="tambah-varian"
                                class="rounded-lg bg-[#8B6B56] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#765746]">
                                + Tambah Varian
                            </button>
                        </div>

                        <div id="daftar-varian" class="space-y-4">

                            @php
                                $variantsLama = old('variants', $produk->variants->map(function ($variant) {
                                    return [
                                        'id' => $variant->id,
                                        'kode_varian' => $variant->kode_varian,
                                        'ukuran' => $variant->ukuran,
                                        'warna' => $variant->warna,
                                        'stok' => $variant->stok,
                                        'harga' => $variant->harga,
                                    ];
                                })->toArray());
                            @endphp

                            @foreach($variantsLama as $index => $variant)
                                <div class="varian-card rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] p-4"
                                    data-index="{{ $index }}">

                                    <div class="mb-4 flex items-center justify-between">
                                        <h4 class="text-xs font-bold text-[#765746]">
                                            Varian <span class="nomor-varian">{{ $loop->iteration }}</span>
                                        </h4>

                                        <button type="button"
                                            class="hapus-varian rounded-lg px-3 py-1.5 text-[11px] font-semibold text-red-600 transition hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </div>

                                    @if(!empty($variant['id']))
                                        <input type="hidden"
                                            name="variants[{{ $index }}][id]"
                                            value="{{ $variant['id'] }}">
                                    @endif

                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">

                                        <div>
                                            <label class="mb-1.5 block text-[11px] font-semibold text-[#765746]">
                                                Kode Varian <span class="text-red-500">*</span>
                                            </label>
                                            <input type="text"
                                                name="variants[{{ $index }}][kode_varian]"
                                                value="{{ $variant['kode_varian'] ?? '' }}"
                                                required
                                                class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-xs outline-none focus:border-[#B78B72]">
                                        </div>

                                        <div>
                                            <label class="mb-1.5 block text-[11px] font-semibold text-[#765746]">
                                                Ukuran
                                            </label>
                                            <input type="text"
                                                name="variants[{{ $index }}][ukuran]"
                                                value="{{ $variant['ukuran'] ?? '' }}"
                                                placeholder="Contoh: S, M, L atau Reguler"
                                                class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-xs outline-none focus:border-[#B78B72]">
                                        </div>

                                        <div>
                                            <label class="mb-1.5 block text-[11px] font-semibold text-[#765746]">
                                                Warna
                                            </label>
                                            <input type="text"
                                                name="variants[{{ $index }}][warna]"
                                                value="{{ $variant['warna'] ?? '' }}"
                                                placeholder="Contoh: Hitam"
                                                class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-xs outline-none focus:border-[#B78B72]">
                                        </div>

                                        <div>
                                            <label class="mb-1.5 block text-[11px] font-semibold text-[#765746]">
                                                Stok <span class="text-red-500">*</span>
                                            </label>
                                            <input type="number"
                                                name="variants[{{ $index }}][stok]"
                                                value="{{ $variant['stok'] ?? 0 }}"
                                                min="0" required
                                                class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-xs outline-none focus:border-[#B78B72]">
                                        </div>

                                        <div>
                                            <label class="mb-1.5 block text-[11px] font-semibold text-[#765746]">
                                                Harga Varian <span class="text-red-500">*</span>
                                            </label>
                                            <input type="number"
                                                name="variants[{{ $index }}][harga]"
                                                value="{{ $variant['harga'] ?? 0 }}"
                                                min="0" step="0.01" required
                                                class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-xs outline-none focus:border-[#B78B72]">
                                        </div>

                                    </div>
                                </div>
                            @endforeach

                        </div>

                        <p class="mt-3 text-[11px] text-[#A18B7D]">
                            Minimal harus ada satu varian. Menghapus varian lalu menyimpan formulir akan menghapus varian tersebut dari database.
                        </p>

                        @error('variants')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- BERAT PRODUK --}}
                    <div class="mb-8">

                        <div class="mb-4 border-b border-[#F1E9E1] pb-3">
                            <h3 class="text-sm font-bold text-[#765746]">
                                Informasi Berat
                            </h3>
                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Berat tambahan untuk informasi produk.
                            </p>
                        </div>

                        @php
                            $beratAktif = $produk->beratProduks->firstWhere('aktif', true);
                        @endphp

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label for="berat" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Berat
                                </label>
                                <input id="berat" type="number" name="berat"
                                    min="0" step="0.01"
                                    value="{{ old('berat', $beratAktif?->nilai_berat) }}"
                                    placeholder="Masukkan berat"
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72]">
                                @error('berat')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="satuan_berat" class="mb-2 block text-xs font-semibold text-[#765746]">
                                    Satuan Berat
                                </label>
                                <select id="satuan_berat" name="satuan_berat"
                                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72]">
                                    <option value="gram" {{ old('satuan_berat', $beratAktif?->satuan ?? 'gram') == 'gram' ? 'selected' : '' }}>Gram</option>
                                    <option value="kg" {{ old('satuan_berat', $beratAktif?->satuan) == 'kg' ? 'selected' : '' }}>Kg</option>
                                    <option value="mg" {{ old('satuan_berat', $beratAktif?->satuan) == 'mg' ? 'selected' : '' }}>Mg</option>
                                </select>
                                @error('satuan_berat')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#EDE2D8] pt-6">

                        <a href="{{ route('produk.index') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-[#E8D5C4] bg-white px-5 py-3 text-xs font-semibold text-[#765746] transition hover:bg-[#FAF5EF]">
                            Kembali
                        </a>

                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#8B6B56] px-6 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-[#765746]">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>
            </div>
        </section>

        <footer class="py-8 text-center text-[11px] tracking-wide text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </footer>

    </main>

    <script>
        let nomorVarian = {{ count($variantsLama) }};

        const daftarVarian = document.getElementById('daftar-varian');
        const tombolTambah = document.getElementById('tambah-varian');

        function perbaruiNomorVarian() {
            const semuaVarian = daftarVarian.querySelectorAll('.varian-card');

            semuaVarian.forEach((card, index) => {
                card.querySelector('.nomor-varian').textContent = index + 1;
            });
        }

        tombolTambah.addEventListener('click', function () {
            const index = nomorVarian++;

            const card = document.createElement('div');

            card.className = 'varian-card rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] p-4';

            card.innerHTML = `
                <div class="mb-4 flex items-center justify-between">
                    <h4 class="text-xs font-bold text-[#765746]">
                        Varian <span class="nomor-varian"></span>
                    </h4>
                    <button type="button"
                        class="hapus-varian rounded-lg px-3 py-1.5 text-[11px] font-semibold text-red-600 hover:bg-red-50">
                        Hapus
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">

                    <div>
                        <label class="mb-1.5 block text-[11px] font-semibold text-[#765746]">
                            Kode Varian *
                        </label>
                        <input type="text"
                            name="variants[${index}][kode_varian]"
                            required
                            class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-xs outline-none">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-[11px] font-semibold text-[#765746]">
                            Ukuran
                        </label>
                        <input type="text"
                            name="variants[${index}][ukuran]"
                            placeholder="S, M, L atau Reguler"
                            class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-xs outline-none">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-[11px] font-semibold text-[#765746]">
                            Warna
                        </label>
                        <input type="text"
                            name="variants[${index}][warna]"
                            placeholder="Contoh: Hitam"
                            class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-xs outline-none">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-[11px] font-semibold text-[#765746]">
                            Stok *
                        </label>
                        <input type="number"
                            name="variants[${index}][stok]"
                            value="0" min="0" required
                            class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-xs outline-none">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-[11px] font-semibold text-[#765746]">
                            Harga Varian *
                        </label>
                        <input type="number"
                            name="variants[${index}][harga]"
                            value="0" min="0" step="0.01" required
                            class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3 py-2.5 text-xs outline-none">
                    </div>

                </div>
            `;

            daftarVarian.appendChild(card);
            perbaruiNomorVarian();
        });

        daftarVarian.addEventListener('click', function (event) {
            const tombolHapus = event.target.closest('.hapus-varian');

            if (!tombolHapus) return;

            const semuaVarian = daftarVarian.querySelectorAll('.varian-card');

            if (semuaVarian.length <= 1) {
                alert('Produk harus memiliki minimal satu varian.');
                return;
            }

            if (confirm('Hapus varian ini? Perubahan akan disimpan setelah formulir disimpan.')) {
                tombolHapus.closest('.varian-card').remove();
                perbaruiNomorVarian();
            }
        });

        document.getElementById('foto').addEventListener('change', function () {
            const namaFile = document.getElementById('nama-file-foto');

            if (this.files.length > 0) {
                namaFile.textContent = 'Foto baru: ' + this.files[0].name;
            } else {
                namaFile.textContent = 'Kosongkan jika tidak ingin mengganti foto.';
            }
        });

        perbaruiNomorVarian();
    </script>

</body>
</html>