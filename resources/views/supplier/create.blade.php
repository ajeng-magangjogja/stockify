<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Tambah Supplier | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        <div class="mx-auto max-w-3xl">

            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-[#765746]">
                    Tambah Supplier
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Masukkan informasi supplier baru Stockify.
                </p>
            </div>

            <section class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm sm:p-7">

                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                        <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('supplier.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="nama_supplier" class="mb-2 block text-sm font-medium text-[#5F493D]">
                            Nama Supplier <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nama_supplier" name="nama_supplier"
                            value="{{ old('nama_supplier') }}"
                            placeholder="Masukkan nama supplier" required
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">
                    </div>

                    <div>
                        <label for="nama_kontak" class="mb-2 block text-sm font-medium text-[#5F493D]">
                            Nama Kontak
                        </label>
                        <input type="text" id="nama_kontak" name="nama_kontak"
                            value="{{ old('nama_kontak') }}"
                            placeholder="Masukkan nama kontak"
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">
                    </div>

                    <div>
                        <label for="telepon" class="mb-2 block text-sm font-medium text-[#5F493D]">
                            Telepon
                        </label>
                        <input type="text" id="telepon" name="telepon"
                            value="{{ old('telepon') }}"
                            placeholder="Masukkan nomor telepon"
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-[#5F493D]">
                            Email
                        </label>
                        <input type="email" id="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            class="block w-full rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">
                    </div>

                    <div>
                        <label for="alamat" class="mb-2 block text-sm font-medium text-[#5F493D]">
                            Alamat
                        </label>
                        <textarea id="alamat" name="alamat" rows="4"
                            placeholder="Masukkan alamat supplier"
                            class="block w-full resize-none rounded-lg border border-[#E8D5C4] bg-white p-3 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#B78B72]/20">{{ old('alamat') }}</textarea>
                    </div>

                    <div class="flex flex-wrap justify-end gap-3 border-t border-[#EDE2D8] pt-5">
                        <a href="{{ route('supplier.index') }}"
                            class="rounded-lg bg-[#E8D5C4] px-5 py-2.5 text-sm font-medium text-[#765746] transition hover:bg-[#DDC5B1]">
                            Batal
                        </a>

                        <button type="submit"
                            class="rounded-lg bg-[#8B6B56] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#B78B72]/30">
                            Simpan Supplier
                        </button>
                    </div>

                </form>
            </section>

        </div>
    </main>

</body>
</html>