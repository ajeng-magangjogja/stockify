<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Tambah Atribut | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-8 md:ml-[255px] md:px-8 lg:px-10">

        <div class="mx-auto max-w-3xl">

            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-[#765746]">
                    Tambah Atribut Produk
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Tambahkan pilihan ukuran, warna, atau berat produk.
                </p>
            </div>

            <!-- Form -->
            <div class="rounded-2xl border border-[#EDE2D8] bg-white p-6 shadow-sm md:p-8">

                <h2 class="mb-6 text-base font-semibold text-[#765746]">
                    Form Atribut Baru
                </h2>

                @if($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
                        <ul class="list-inside list-disc space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('atribut-produk.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Jenis Atribut -->
                    <div>
                        <label for="jenis" class="mb-2 block text-sm font-medium">
                            Jenis Atribut
                        </label>

                        <select
                            name="jenis"
                            id="jenis"
                            required
                            class="w-full rounded-xl border border-[#EDE2D8] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]"
                        >
                            <option value="">Pilih jenis atribut</option>
                            <option value="ukuran" {{ old('jenis') == 'ukuran' ? 'selected' : '' }}>Ukuran</option>
                            <option value="warna" {{ old('jenis') == 'warna' ? 'selected' : '' }}>Warna</option>
                            <option value="berat" {{ old('jenis') == 'berat' ? 'selected' : '' }}>Berat</option>
                        </select>
                    </div>

                    <!-- Nama Atribut -->
                    <div>
                        <label for="nama_atribut" class="mb-2 block text-sm font-medium">
                            Nama Atribut
                        </label>

                        <input
                            type="text"
                            name="nama_atribut"
                            id="nama_atribut"
                            value="{{ old('nama_atribut') }}"
                            required
                            maxlength="100"
                            placeholder="Contoh: M, Merah, atau 500 gram"
                            class="w-full rounded-xl border border-[#EDE2D8] bg-[#FAF5EF] px-4 py-3 text-sm outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]"
                        >

                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Contoh ukuran: S, M, L. Contoh warna: Merah, Hitam.
                        </p>
                    </div>

                    <!-- Detail Berat -->
                    <div id="detailBerat" class="hidden space-y-5 rounded-xl border border-[#EDE2D8] bg-[#FAF5EF] p-4">

                        <p class="text-sm font-semibold text-[#765746]">
                            Detail Berat
                        </p>

                        <div>
                            <label for="nilai_berat" class="mb-2 block text-sm font-medium">
                                Nilai Berat
                            </label>

                            <input
                                type="number"
                                name="nilai_berat"
                                id="nilai_berat"
                                value="{{ old('nilai_berat') }}"
                                min="0.01"
                                step="0.01"
                                placeholder="Contoh: 500"
                                class="w-full rounded-xl border border-[#EDE2D8] bg-white px-4 py-3 text-sm outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]"
                            >
                        </div>

                        <div>
                            <label for="satuan" class="mb-2 block text-sm font-medium">
                                Satuan Berat
                            </label>

                            <select
                                name="satuan"
                                id="satuan"
                                class="w-full rounded-xl border border-[#EDE2D8] bg-white px-4 py-3 text-sm outline-none focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]"
                            >
                                <option value="">Pilih satuan</option>
                                <option value="gram" {{ old('satuan') == 'gram' ? 'selected' : '' }}>Gram</option>
                                <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="flex flex-wrap justify-end gap-3 border-t border-[#EDE2D8] pt-5">

                        <a href="{{ route('atribut-produk.index') }}"
                           class="rounded-xl border border-[#EDE2D8] px-5 py-2.5 text-sm font-medium text-[#765746] transition hover:bg-[#F3E9DF]">
                            Batal
                        </a>

                        <button type="submit"
                                class="rounded-xl bg-[#8B6B56] px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-[#765746]">
                            Simpan Atribut
                        </button>

                    </div>

                </form>
            </div>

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
