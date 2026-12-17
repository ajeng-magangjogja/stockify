<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Kelola Stock Opname | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen w-full px-5 py-7 md:ml-[255px] md:w-[calc(100%-255px)] md:px-10 lg:px-12 xl:px-16">

        {{-- Header --}}
        <div class="mb-7 ml-50 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold text-[#bd6688]">
                    Kelola Stock Opname
                </h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Periksa dan konfirmasi hasil pemeriksaan stok barang.
                </p>
            </div>

        </div>

        {{-- Form Stock Opname --}}
        <div class="mx-auto w-full max-w-3xl">
            <div class="rounded-2xl border border-[#f3dce5] bg-white p-5 shadow-sm sm:p-7">

                <div class="mb-6 border-b border-[#f5e5eb] pb-4">
                    <h2 class="text-lg font-semibold text-[#bd6688]">
                        Formulir Pemeriksaan Stok
                    </h2>
                    <p class="mt-1 text-sm text-[#a68b98]">
                        Perbarui jumlah stok fisik dan lengkapi informasi pemeriksaan.
                    </p>
                </div>

                {{-- Pesan Error --}}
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

                    {{-- Kode Opname --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#765464]">
                            Kode Opname
                        </label>
                        <input type="text"
                            value="{{ $stockOpname->kode_opname }}"
                            readonly
                            class="block w-full rounded-xl border border-[#efd3df] bg-[#fdf5f8] p-3 text-sm text-[#9b7888]">
                    </div>

                    {{-- Nama Barang --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#765464]">
                            Nama Barang
                        </label>
                        <input type="text"
                            value="{{ $stockOpname->produk->nama_produk ?? '-' }}"
                            readonly
                            class="block w-full rounded-xl border border-[#efd3df] bg-[#fdf5f8] p-3 text-sm text-[#9b7888]">
                    </div>

                    {{-- Stok Sistem --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#765464]">
                            Stok Sistem
                        </label>
                        <input type="number"
                            value="{{ $stockOpname->stok_sistem }}"
                            readonly
                            class="block w-full rounded-xl border border-[#efd3df] bg-[#fdf5f8] p-3 text-sm text-[#9b7888]">
                    </div>

                    {{-- Stok Fisik --}}
                    <div>
                        <label for="stok_fisik"
                            class="mb-2 block text-sm font-medium text-[#765464]">
                            Stok Fisik
                        </label>
                        <input type="number" name="stok_fisik" id="stok_fisik"
                            value="{{ old('stok_fisik', $stockOpname->stok_fisik) }}"
                            min="0" required
                            class="block w-full rounded-xl border border-[#efd3df] bg-[#fffafd] p-3 text-sm text-[#57434c] focus:border-[#bd6688] focus:ring-[#bd6688]">
                        @error('stok_fisik')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal --}}
                    <div>
                        <label for="tanggal_opname"
                            class="mb-2 block text-sm font-medium text-[#765464]">
                            Tanggal Opname
                        </label>
                        <input type="date" name="tanggal_opname" id="tanggal_opname"
                            value="{{ old('tanggal_opname', $stockOpname->tanggal_opname) }}"
                            required
                            class="block w-full rounded-xl border border-[#efd3df] bg-[#fffafd] p-3 text-sm text-[#57434c] focus:border-[#bd6688] focus:ring-[#bd6688]">
                        @error('tanggal_opname')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <label for="keterangan"
                            class="mb-2 block text-sm font-medium text-[#765464]">
                            Keterangan
                        </label>
                        <textarea name="keterangan" id="keterangan" rows="3"
                            placeholder="Tambahkan keterangan pemeriksaan jika ada"
                            class="block w-full rounded-xl border border-[#efd3df] bg-[#fffafd] p-3 text-sm text-[#57434c] placeholder-[#c3aab5] focus:border-[#bd6688] focus:ring-[#bd6688]">{{ old('keterangan', $stockOpname->keterangan) }}</textarea>
                        @error('keterangan')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col gap-3 border-t border-[#f5e5eb] pt-5 sm:flex-row sm:justify-end">
                        <a href="{{ route('stock-opname.index') }}"
                            class="rounded-xl border border-[#efd3df] px-5 py-3 text-center text-sm font-medium text-[#9b7888] transition hover:bg-[#fff5f8]">
                            Batal
                        </a>

                        <button type="submit"
                            class="rounded-xl bg-[#bd6688] px-6 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-[#a95376] focus:outline-none focus:ring-4 focus:ring-[#f3d5e1]">
                            Simpan & Konfirmasi
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </main>

</body>
</html>
