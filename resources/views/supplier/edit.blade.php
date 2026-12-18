<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Edit Supplier | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        <div class="mx-auto max-w-3xl">

            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-[#765746]">
                    Edit Supplier
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Ubah informasi pemasok barang Stockify.
                </p>
            </div>

            <section class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm md:p-7">

                <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label for="nama_supplier" class="mb-2 block text-sm font-semibold text-[#5F493D]">
                            Nama Supplier
                        </label>

                        <input type="text" id="nama_supplier" name="nama_supplier"
                            value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
                            placeholder="Masukkan nama supplier" required
                            class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                        @error('nama_supplier')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="nama_kontak" class="mb-2 block text-sm font-semibold text-[#5F493D]">
                            Nama Kontak
                        </label>

                        <input type="text" id="nama_kontak" name="nama_kontak"
                            value="{{ old('nama_kontak', $supplier->nama_kontak) }}"
                            placeholder="Masukkan nama kontak"
                            class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                        @error('nama_kontak')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="telepon" class="mb-2 block text-sm font-semibold text-[#5F493D]">
                            Telepon
                        </label>

                        <input type="text" id="telepon" name="telepon"
                            value="{{ old('telepon', $supplier->telepon) }}"
                            placeholder="Masukkan nomor telepon"
                            class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                        @error('telepon')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="email" class="mb-2 block text-sm font-semibold text-[#5F493D]">
                            Email
                        </label>

                        <input type="email" id="email" name="email"
                            value="{{ old('email', $supplier->email) }}"
                            placeholder="Contoh: supplier@email.com"
                            class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                        @error('email')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="alamat" class="mb-2 block text-sm font-semibold text-[#5F493D]">
                            Alamat
                        </label>

                        <textarea id="alamat" name="alamat" rows="4"
                            placeholder="Masukkan alamat supplier"
                            class="w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">{{ old('alamat', $supplier->alamat) }}</textarea>

                        @error('alamat')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 border-t border-[#EDE2D8] pt-5">

                        <a href="{{ route('supplier.index') }}"
                            class="rounded-lg border border-[#E8D5C4] px-5 py-2.5 text-xs font-medium text-[#8B6B56] transition hover:bg-[#FAF5EF]">
                            Batal
                        </a>

                        <button type="submit"
                            class="rounded-lg bg-[#8B6B56] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </section>
        </div>

        <footer class="py-8 text-center text-xs text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </footer>

    </main>

</body>
</html>