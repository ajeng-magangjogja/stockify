<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Atribut | STOCKIFY</title>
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
                        Edit Atribut Produk
                    </h1>
                    <p class="mt-1 text-sm text-[#A18B7D]">
                        Perbarui informasi atribut produk.
                    </p>
                </div>
            </header>

            {{-- Informasi Produk --}}
            <div class="mb-6 rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                <p class="text-xs text-[#A18B7D]">Produk terkait</p>
                <h2 class="mt-1 text-lg font-semibold text-[#765746]">
                    {{ $atribut->produk->nama_produk ?? 'Produk tidak ditemukan' }}
                </h2>
                <p class="mt-1 text-xs text-[#A18B7D]">
                    Kode Produk: {{ $atribut->produk->kode_produk ?? '-' }}
                </p>
            </div>

            <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="border-b border-[#EDE2D8] px-7 py-5">
                    <h2 class="text-base font-semibold text-[#765746]">
                        Informasi Atribut
                    </h2>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Sesuaikan jenis, nama, detail berat, dan status atribut.
                    </p>
                </div>

                <form action="{{ route('atribut-produk.update', $atribut->id) }}"
                      method="POST"
                      class="space-y-6 p-7">
                    @csrf
                    @method('PUT')

                    @if($errors->any())
                        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label for="jenis" class="mb-2 block text-xs font-medium text-[#5F493D]">
                            Jenis Atribut <span class="text-red-500">*</span>
                        </label>

                        <select name="jenis" id="jenis" required
                                class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                            <option value="ukuran" {{ old('jenis', $atribut->jenis) == 'ukuran' ? 'selected' : '' }}>Ukuran</option>
                            <option value="warna" {{ old('jenis', $atribut->jenis) == 'warna' ? 'selected' : '' }}>Warna</option>
                            <option value="berat" {{ old('jenis', $atribut->jenis) == 'berat' ? 'selected' : '' }}>Berat</option>
                        </select>

                        @error('jenis')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nama_atribut" class="mb-2 block text-xs font-medium text-[#5F493D]">
                            Nama Atribut <span class="text-red-500">*</span>
                        </label>

                        <input type="text" name="nama_atribut" id="nama_atribut"
                               value="{{ old('nama_atribut', $atribut->nama_atribut) }}"
                               required maxlength="100"
                               placeholder="Masukkan nama atribut"
                               class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                        @error('nama_atribut')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Detail Berat --}}
                    <div id="detailBerat"
                         class="hidden space-y-5 rounded-xl border border-[#EDE2D8] bg-[#FAF5EF] p-5">

                        <div>
                            <h3 class="text-sm font-semibold text-[#765746]">
                                Detail Berat
                            </h3>
                            <p class="mt-1 text-xs text-[#A18B7D]">
                                Isi nilai dan satuan jika jenis atribut adalah berat.
                            </p>
                        </div>

                        <div>
                            <label for="nilai_berat" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                Nilai Berat
                            </label>

                            <input type="number" name="nilai_berat" id="nilai_berat"
                                   value="{{ old('nilai_berat', $atribut->nilai_berat) }}"
                                   min="0.01" step="0.01"
                                   placeholder="Contoh: 500"
                                   class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">

                            @error('nilai_berat')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="satuan" class="mb-2 block text-xs font-medium text-[#5F493D]">
                                Satuan Berat
                            </label>

                            <select name="satuan" id="satuan"
                                    class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                                <option value="">Pilih satuan</option>
                                <option value="gram" {{ old('satuan', $atribut->satuan) == 'gram' ? 'selected' : '' }}>Gram</option>
                                <option value="kg" {{ old('satuan', $atribut->satuan) == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                            </select>

                            @error('satuan')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="aktif" class="mb-2 block text-xs font-medium text-[#5F493D]">
                            Status Atribut <span class="text-red-500">*</span>
                        </label>

                        <select name="aktif" id="aktif" required
                                class="w-full rounded-lg border border-[#E8D5C4] bg-white px-3.5 py-3 text-sm outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]">
                            <option value="1" {{ old('aktif', $atribut->aktif ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('aktif', $atribut->aktif ? '1' : '0') == '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>

                        @error('aktif')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 border-t border-[#EDE2D8] pt-6">
                        <a href="{{ route('atribut-produk.show', $atribut->produk_id) }}"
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

    <script>
        const jenis = document.getElementById('jenis');
        const detailBerat = document.getElementById('detailBerat');
        const nilaiBerat = document.getElementById('nilai_berat');
        const satuan = document.getElementById('satuan');

        function tampilkanDetailBerat() {
            const isBerat = jenis.value === 'berat';

            detailBerat.classList.toggle('hidden', !isBerat);
            nilaiBerat.required = isBerat;
            satuan.required = isBerat;
        }

        jenis.addEventListener('change', tampilkanDetailBerat);
        tampilkanDetailBerat();
    </script>
</body>
</html>
