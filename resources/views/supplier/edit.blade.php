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

        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                    Edit Supplier
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Perbarui informasi pemasok barang Stockify.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        <section class="mx-auto max-w-3xl rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm md:p-7">

            <div class="mb-6 border-b border-[#EDE2D8] pb-4">
                <h2 class="text-base font-bold text-[#765746]">
                    Informasi Supplier
                </h2>
                <p class="mt-1 text-xs text-[#A18B7D]">
                    Ubah informasi pada kolom yang diperlukan.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-xs text-red-600">
                    <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('supplier.update', $supplier->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama_supplier" class="mb-2 block text-xs font-semibold text-[#5F493D]">
                        Nama Supplier <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_supplier" name="nama_supplier"
                        value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
                        placeholder="Masukkan nama supplier" required
                        class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B8A69A] focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">

                    @error('nama_supplier')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama_kontak" class="mb-2 block text-xs font-semibold text-[#5F493D]">
                        Nama Kontak
                    </label>
                    <input type="text" id="nama_kontak" name="nama_kontak"
                        value="{{ old('nama_kontak', $supplier->nama_kontak) }}"
                        placeholder="Masukkan nama kontak"
                        class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B8A69A] focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">

                    @error('nama_kontak')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="telepon" class="mb-2 block text-xs font-semibold text-[#5F493D]">
                        Nomor Telepon
                    </label>
                    <input type="text" id="telepon" name="telepon"
                        value="{{ old('telepon', $supplier->telepon) }}"
                        placeholder="Masukkan nomor telepon"
                        class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B8A69A] focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">

                    @error('telepon')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-xs font-semibold text-[#5F493D]">
                        Email
                    </label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email', $supplier->email) }}"
                        placeholder="Contoh: supplier@email.com"
                        class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B8A69A] focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">

                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="alamat" class="mb-2 block text-xs font-semibold text-[#5F493D]">
                        Alamat Supplier
                    </label>
                    <textarea id="alamat" name="alamat" rows="4"
                        placeholder="Masukkan alamat lengkap supplier"
                        class="w-full resize-none rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B8A69A] focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">{{ old('alamat', $supplier->alamat) }}</textarea>

                    @error('alamat')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-[#EDE2D8] pt-5">
                    <a href="{{ route('supplier.index') }}"
                        class="rounded-lg border border-[#E8D5C4] px-5 py-2.5 text-xs font-semibold text-[#8B6B56] transition hover:bg-[#FAF5EF]">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-[#8B6B56] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                        Simpan Perubahan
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
