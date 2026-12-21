<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Tambah Transaksi | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                    Tambah Transaksi
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Catat transaksi barang masuk dan barang keluar.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        <section class="mx-auto max-w-3xl rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm md:p-7">

            <div class="mb-6 border-b border-[#EDE2D8] pb-4">
                <h2 class="text-base font-bold text-[#765746]">
                    Formulir Transaksi Barang
                </h2>
                <p class="mt-1 text-xs text-[#A18B7D]">
                    Lengkapi informasi transaksi berikut.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-xs text-red-700">
                    <p class="mb-2 font-semibold">Transaksi belum berhasil disimpan:</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-5">
                @csrf

                {{-- PRODUK --}}
                <div>
                    <label for="produk_id" class="mb-2 block text-xs font-semibold text-[#5F493D]">
                        Nama Barang <span class="text-red-500">*</span>
                    </label>

                    <select name="produk_id" id="produk_id" required
                        class="block w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">

                        <option value="">-- Pilih Barang --</option>

                        @foreach ($produks as $produk)
                            <option value="{{ $produk->id }}"
                                {{ old('produk_id') == $produk->id ? 'selected' : '' }}>
                                {{ $produk->nama_produk }}
                            </option>
                        @endforeach
                    </select>

                    @error('produk_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- VARIAN --}}
                <div>
                    <label for="variant_id" class="mb-2 block text-xs font-semibold text-[#5F493D]">
                        Varian Barang <span class="text-red-500">*</span>
                    </label>

                    <select name="variant_id" id="variant_id" required disabled
                        class="block w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20 disabled:bg-[#FAF5EF] disabled:text-[#B8A69A]">

                        <option value="">-- Pilih barang terlebih dahulu --</option>
                    </select>

                    <div id="variant-info"
                        class="mt-3 hidden rounded-lg border border-[#EDE2D8] bg-[#FAF5EF] p-4">

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-[11px] text-[#A18B7D]">Stok Varian</p>
                                <p id="variant-stock" class="mt-1 text-sm font-bold text-[#765746]">0</p>
                            </div>

                            <div>
                                <p class="text-[11px] text-[#A18B7D]">Harga Varian</p>
                                <p id="variant-price" class="mt-1 text-sm font-bold text-[#765746]">Rp0</p>
                            </div>
                        </div>
                    </div>

                    @error('variant_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- JENIS TRANSAKSI --}}
                <div>
                    <label for="jenis_transaksi" class="mb-2 block text-xs font-semibold text-[#5F493D]">
                        Jenis Transaksi <span class="text-red-500">*</span>
                    </label>

                    <select name="jenis_transaksi" id="jenis_transaksi" required
                        class="block w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">

                        <option value="">-- Pilih Jenis Transaksi --</option>

                        <option value="masuk" {{ old('jenis_transaksi') == 'masuk' ? 'selected' : '' }}>
                            Barang Masuk
                        </option>

                        <option value="keluar" {{ old('jenis_transaksi') == 'keluar' ? 'selected' : '' }}>
                            Barang Keluar
                        </option>
                    </select>

                    @error('jenis_transaksi')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- JUMLAH --}}
                <div>
                    <label for="jumlah" class="mb-2 block text-xs font-semibold text-[#5F493D]">
                        Jumlah Barang <span class="text-red-500">*</span>
                    </label>

                    <input type="number" name="jumlah" id="jumlah"
                        min="1" value="{{ old('jumlah') }}"
                        placeholder="Masukkan jumlah barang" required
                        class="block w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B8A69A] focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">

                    <p id="jumlah-hint" class="mt-1.5 text-[11px] text-[#A18B7D]">
                        Masukkan jumlah barang yang ditransaksikan.
                    </p>

                    @error('jumlah')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TANGGAL --}}
                <div>
                    <label for="tanggal_transaksi" class="mb-2 block text-xs font-semibold text-[#5F493D]">
                        Tanggal Transaksi <span class="text-red-500">*</span>
                    </label>

                    <input type="date" name="tanggal_transaksi" id="tanggal_transaksi"
                        value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required
                        class="block w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">

                    @error('tanggal_transaksi')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- KETERANGAN --}}
                <div>
                    <label for="keterangan" class="mb-2 block text-xs font-semibold text-[#5F493D]">
                        Keterangan
                    </label>

                    <textarea name="keterangan" id="keterangan" rows="4"
                        placeholder="Tambahkan keterangan jika ada"
                        class="block w-full resize-none rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B8A69A] focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TOMBOL --}}
                <div class="flex flex-wrap justify-end gap-3 border-t border-[#EDE2D8] pt-5">
                    <a href="{{ route('transaksi.index') }}"
                        class="rounded-lg border border-[#E8D5C4] px-5 py-2.5 text-xs font-semibold text-[#8B6B56] transition hover:bg-[#FAF5EF]">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-[#8B6B56] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                        Simpan Transaksi
                    </button>
                </div>

            </form>
        </section>

        <footer class="py-8 text-center text-xs text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </footer>

    </main>

    <script>
        const produkData = {{ Illuminate\Support\Js::from(
            $produks->mapWithKeys(function ($produk) {
                return [
                    $produk->id => $produk->variants->map(function ($variant) {
                        return [
                            'id' => $variant->id,
                            'kode' => $variant->kode_varian,
                            'warna' => $variant->warna,
                            'ukuran' => $variant->ukuran,
                            'stok' => $variant->stok,
                            'harga' => $variant->harga,
                        ];
                    })->values()->all()
                ];
            })->all()
        ) }};

        const produkSelect = document.getElementById('produk_id');
        const variantSelect = document.getElementById('variant_id');
        const jenisSelect = document.getElementById('jenis_transaksi');
        const jumlahInput = document.getElementById('jumlah');

        const variantInfo = document.getElementById('variant-info');
        const variantStock = document.getElementById('variant-stock');
        const variantPrice = document.getElementById('variant-price');
        const jumlahHint = document.getElementById('jumlah-hint');

        const oldVariantId = @json(old('variant_id'));

        function formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(value || 0);
        }

        function updateJumlahLimit() {
            const selectedOption = variantSelect.options[variantSelect.selectedIndex];
            const stok = selectedOption?.dataset.stok;

            if (jenisSelect.value === 'keluar' && stok !== undefined) {
                jumlahInput.max = stok;
                jumlahHint.textContent = 'Maksimal barang keluar: ' + stok + ' unit.';

                if (Number(jumlahInput.value) > Number(stok)) {
                    jumlahInput.value = stok;
                }
            } else {
                jumlahInput.removeAttribute('max');

                jumlahHint.textContent = jenisSelect.value === 'masuk'
                    ? 'Jumlah barang yang akan ditambahkan ke stok.'
                    : 'Masukkan jumlah barang yang ditransaksikan.';
            }
        }

        function updateVariantInfo() {
            const selectedOption = variantSelect.options[variantSelect.selectedIndex];

            if (!selectedOption || !selectedOption.value) {
                variantInfo.classList.add('hidden');
                return;
            }

            variantStock.textContent = selectedOption.dataset.stok + ' unit';
            variantPrice.textContent = formatRupiah(selectedOption.dataset.harga);

            variantInfo.classList.remove('hidden');
            updateJumlahLimit();
        }

        function loadVariants(selectedVariant = '') {
            const produkId = produkSelect.value;

            variantSelect.innerHTML = '';

            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = produkId
                ? '-- Pilih Varian --'
                : '-- Pilih barang terlebih dahulu --';

            variantSelect.appendChild(defaultOption);

            variantInfo.classList.add('hidden');

            if (!produkId || !produkData[produkId]) {
                variantSelect.disabled = true;
                updateJumlahLimit();
                return;
            }

            const variants = produkData[produkId];

            if (variants.length === 0) {
                defaultOption.textContent = '-- Produk belum memiliki varian --';
                variantSelect.disabled = true;
                updateJumlahLimit();
                return;
            }

            variantSelect.disabled = false;

            variants.forEach(function (variant) {
                const option = document.createElement('option');

                option.value = variant.id;

                const warna = variant.warna || 'Tanpa warna';
                const ukuran = variant.ukuran || 'Reguler';

                option.textContent =
                    variant.kode + ' | ' + warna + ' | ' + ukuran +
                    ' | Stok: ' + variant.stok;

                option.dataset.stok = variant.stok;
                option.dataset.harga = variant.harga || 0;

                if (String(variant.id) === String(selectedVariant)) {
                    option.selected = true;
                }

                variantSelect.appendChild(option);
            });

            updateVariantInfo();
        }

        produkSelect.addEventListener('change', function () {
            loadVariants();
        });

        variantSelect.addEventListener('change', function () {
            updateVariantInfo();
        });

        jenisSelect.addEventListener('change', function () {
            updateJumlahLimit();
        });

        // Memulihkan pilihan jika validasi sebelumnya gagal.
        loadVariants(oldVariantId);
    </script>

</body>
</html>