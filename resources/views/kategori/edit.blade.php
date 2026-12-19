<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | STOCKIFY</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">
    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen ml-[255px] p-8">
        <div class="mx-auto max-w-4xl">

            <header class="mb-7 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold text-[#765746]">
                        Edit Kategori
                    </h1>
                    <p class="mt-1 text-sm text-[#A18B7D]">
                        Perbarui informasi kategori produk Stockify.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </header>

            <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="border-b border-[#EDE2D8] px-7 py-5">
                    <h2 class="text-base font-semibold text-[#765746]">
                        Informasi Kategori
                    </h2>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Ubah nama atau deskripsi kategori di bawah ini.
                    </p>
                </div>

                <form action="{{ route('kategori.update', $kategori->id) }}"
                      method="POST"
                      class="p-7">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label for="nama_kategori"
                               class="mb-2 block text-xs font-medium text-[#5F493D]">
                            Nama Kategori <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               id="nama_kategori"
                               name="nama_kategori"
                               value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                               placeholder="Masukkan nama kategori"
                               required
                               class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                        @error('nama_kategori')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-7">
                        <label for="deskripsi"
                               class="mb-2 block text-xs font-medium text-[#5F493D]">
                            Deskripsi
                        </label>

                        <textarea id="deskripsi"
                                  name="deskripsi"
                                  rows="4"
                                  placeholder="Masukkan deskripsi kategori"
                                  class="w-full resize-y rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 border-t border-[#EDE2D8] pt-6">
                        <a href="{{ route('kategori.index') }}"
                           class="rounded-lg border border-[#E8D5C4] px-5 py-2.5 text-sm font-medium text-[#765746] transition hover:bg-[#FAF5EF]">
                            Batal
                        </a>

                        <button type="submit"
                                class="rounded-lg bg-[#8B6B56] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>

            <footer class="mt-7 pb-3 text-center text-xs text-[#A18B7D]">
                © 2026 STOCKIFY. All Rights Reserved.
            </footer>
        </div>
    </main>
</body>
</html>
