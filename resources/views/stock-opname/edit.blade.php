<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Kelola Stock Opname | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen w-full px-5 py-7 md:ml-[255px] md:w-[calc(100%-255px)] md:px-10 lg:px-12 xl:px-16">

        <div class="mb-7">
            <h1 class="text-2xl font-bold tracking-tight text-[#765746]">
                Kelola Stock Opname
            </h1>
            <p class="mt-1 text-sm text-[#A18B7D]">
                Periksa dan konfirmasi hasil pemeriksaan stok barang.
            </p>
        </div>

        <div class="mx-auto w-full max-w-3xl">
            <div class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm sm:p-7">

                <div class="mb-6 border-b border-[#EDE2D8] pb-4">
                    <h2 class="text-lg font-semibold text-[#765746]">
                        Formulir Pemeriksaan Stok
                    </h2>
                    <p class="mt-1 text-sm text-[#A18B7D]">
                        Perbarui jumlah stok fisik dan lengkapi informasi pemeriksaan.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <p class="mb-2 font-semibold">Data belum berhasil disimpan:</p>
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('stock-opname.update', $stockOpname->id) }}"
                    method="POST" class="space-y-5">

                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#5F493D]">
                            Kode Opname
                        </label>
                        <input type="text"
                            value="{{ $stockOpname->kode_opname }}"
                            readonly
                            class="block w-full rounded-xl border border-[#E8D5C4] bg-[#F3E9DF] p-3 text-sm text-[#8B6B56]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#5F493D]">
                            Nama Barang
                        </label>
                        <input type="text"
                            value="{{ $stockOpname->produk->nama_produk ?? '-' }}"
                            readonly
                            class="block w-full rounded-xl border border-[#E8D5C4] bg-[#F3E9DF] p-3 text-sm text-[#8B6B56]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#5F493D]">
                            Stok Sistem
                        </label>
                        <input type="number"
                            value="{{ $stockOpname->stok_sistem }}"
                            readonly
                            class="block w-full rounded-xl border border-[#E8D5C4] bg-[#F3E9DF] p-3 text-sm text-[#8B6B56]">
                    </div>

                    <div>
                        <label for="stok_fisik" class="mb-2 block text-sm font-medium text-[#5F493D]">
                            Stok Fisik
                        </label>
                        <input type="number" name="stok_fisik" id="stok_fisik"
                            value="{{ old('stok_fisik', $stockOpname->stok_fisik) }}"
                            min="0" required
                            class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] focus:border-[#B78B72] focus:ring-[#B78B72]">

                        @error('stok_fisik')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tanggal_opname" class="mb-2 block text-sm font-medium text-[#5F493D]">
                            Tanggal Opname
                        </label>
                        <input type="date" name="tanggal_opname" id="tanggal_opname"
                            value="{{ old('tanggal_opname', $stockOpname->tanggal_opname) }}"
                            required
                            class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] focus:border-[#B78B72] focus:ring-[#B78B72]">

                        @error('tanggal_opname')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="keterangan" class="mb-2 block text-sm font-medium text-[#5F493D]">
                            Keterangan
                        </label>
                        <textarea name="keterangan" id="keterangan" rows="3"
                            placeholder="Tambahkan keterangan pemeriksaan jika ada"
                            class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] p-3 text-sm text-[#5F493D] placeholder-[#A18B7D] focus:border-[#B78B72] focus:ring-[#B78B72]">{{ old('keterangan', $stockOpname->keterangan) }}</textarea>

                        @error('keterangan')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-3 border-t border-[#EDE2D8] pt-5 sm:flex-row sm:justify-end">

                        <a href="{{ route('stock-opname.index') }}"
                            class="rounded-xl border border-[#E8D5C4] px-5 py-3 text-center text-sm font-medium text-[#8B6B56] transition hover:bg-[#FAF5EF]">
                            Batal
                        </a>

                        <button type="submit"
                            class="rounded-xl bg-[#8B6B56] px-6 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                            Simpan & Konfirmasi
                        </button>

                    </div>

                </form>
            </div>
        </div>

        <footer class="py-8 text-center text-xs text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </footer>

    </main>

</body>
</html>