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
                                {{ $produk->nama_produk }} (Stok: {{ $produk->stok }})
                            </option>
                        @endforeach
                    </select>

                    @error('produk_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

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

                <div>
                    <label for="jumlah" class="mb-2 block text-xs font-semibold text-[#5F493D]">
                        Jumlah Barang <span class="text-red-500">*</span>
                    </label>

                    <input type="number" name="jumlah" id="jumlah"
                        min="1" value="{{ old('jumlah') }}"
                        placeholder="Masukkan jumlah barang" required
                        class="block w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B8A69A] focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">

                    @error('jumlah')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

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

</body>
</html>
