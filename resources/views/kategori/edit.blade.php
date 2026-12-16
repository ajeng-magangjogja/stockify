<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | Stockify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#fff5f8] text-[#57434c]">
    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen ml-[255px] p-8">
        <div class="mx-auto max-w-3xl">

            <a href="{{ route('kategori.index') }}"
               class="mb-5 inline-flex items-center rounded-lg bg-[#fce4ec] px-4 py-2 text-sm font-medium text-[#a95778] hover:bg-[#f8d2df]">
                ← Kembali ke Data Kategori
            </a>

            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-[#bd6688]">
                    Edit Kategori
                </h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Ubah nama kategori barang Stockify.
                </p>
            </div>

            <section class="rounded-2xl border border-[#f3dce5] bg-white p-7 shadow-[0_4px_15px_rgba(190,110,145,0.08)]">

                <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label for="nama_kategori"
                               class="mb-2 block text-sm font-semibold text-[#57434c]">
                            Nama Kategori
                        </label>

                        <input
                            type="text"
                            id="nama_kategori"
                            name="nama_kategori"
                            value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                            placeholder="Masukkan nama kategori"
                            required
                            class="w-full rounded-lg border border-[#eccbd8] bg-white p-3 text-sm text-[#57434c] outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-[#fce4ec]"
                        >

                        @error('nama_kategori')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="mb-5">
    <label for="deskripsi"
        class="mb-2 block text-sm font-semibold text-[#57434c]">
        Deskripsi
    </label>

    <textarea
        id="deskripsi"
        name="deskripsi"
        rows="3"
        placeholder="Masukkan deskripsi kategori"
        class="w-full rounded-lg border border-[#eccbd8] bg-white p-3 text-sm text-[#57434c] outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-[#fce4ec]"
    >{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

    @error('deskripsi')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

                    <div class="flex justify-end gap-3 border-t border-[#f3dce5] pt-5">
                        <a href="{{ route('kategori.index') }}"
                           class="rounded-lg border border-[#eccbd8] px-5 py-2.5 text-sm font-medium text-[#a68b98] hover:bg-[#fff5f8]">
                            Batal
                        </a>

                        <button type="submit"
                            class="rounded-lg bg-[#bd6688] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#a95376] focus:ring-4 focus:ring-[#fce4ec]">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </section>
        </div>
    </main>
</body>
</html>
