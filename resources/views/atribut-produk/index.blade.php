<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Atribut Produk | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-8 md:ml-[255px] md:px-8 lg:px-10">

        <div class="mx-auto max-w-7xl">

            <!-- Header -->
            <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold text-[#765746]">
                        Atribut Produk
                    </h1>
                    <p class="mt-1 text-sm text-[#A18B7D]">
                        Kelola pilihan ukuran, warna, dan berat produk.
                    </p>
                </div>

                <a href="{{ route('atribut-produk.create') }}"
                   class="rounded-xl bg-[#8B6B56] px-5 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-[#765746]">
                    + Tambah Atribut
                </a>
            </div>

            <!-- Notifikasi -->
            @if(session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Ringkasan -->
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

                @foreach([
                    ['Ukuran', 'ukuran'],
                    ['Warna', 'warna'],
                    ['Berat', 'berat']
                ] as [$label, $jenis])

                    <div class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                        <p class="text-sm text-[#A18B7D]">{{ $label }}</p>
                        <p class="mt-2 text-2xl font-semibold text-[#765746]">
                            {{ $atributs->getCollection()->where('jenis', $jenis)->count() }}
                        </p>
                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Atribut pada halaman ini
                        </p>
                    </div>

                @endforeach

            </div>

            <!-- Tabel -->
            <div class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="border-b border-[#EDE2D8] px-6 py-5">
                    <h2 class="font-semibold text-[#765746]">
                        Daftar Atribut Produk
                    </h2>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Daftar pilihan atribut yang tersedia untuk produk.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-[#F3E9DF] text-xs uppercase tracking-wide text-[#765746]">
                            <tr>
                                <th class="px-6 py-4">No</th>
                                <th class="px-6 py-4">Jenis Atribut</th>
                                <th class="px-6 py-4">Nama Atribut</th>
                                <th class="px-6 py-4">Nilai Berat</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EDE2D8]">

                            @forelse($atributs as $atribut)
                                <tr class="transition hover:bg-[#FAF5EF]">

                                    <td class="px-6 py-4">
                                        {{ $atributs->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="rounded-lg bg-[#F3E9DF] px-3 py-1 text-xs font-medium capitalize text-[#765746]">
                                            {{ $atribut->jenis }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 font-medium text-[#765746]">
                                        {{ $atribut->nama_atribut }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($atribut->jenis === 'berat')
                                            {{ $atribut->nilai_berat }} {{ $atribut->satuan }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($atribut->aktif)
                                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('atribut-produk.edit', $atribut->id) }}"
                                               class="rounded-lg bg-[#E8D5C4] px-3 py-2 text-xs font-medium text-[#765746] hover:bg-[#DCC3AE]">
                                                Edit
                                            </a>

                                            @if($atribut->aktif)
                                                <form action="{{ route('atribut-produk.destroy', $atribut->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Nonaktifkan atribut ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-100">
                                                        Nonaktifkan
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <p class="font-medium text-[#765746]">
                                            Belum ada atribut produk.
                                        </p>
                                        <p class="mt-1 text-xs text-[#A18B7D]">
                                            Klik Tambah Atribut untuk membuat pilihan baru.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($atributs->hasPages())
                    <div class="border-t border-[#EDE2D8] px-6 py-4">
                        {{ $atributs->links() }}
                    </div>
                @endif

            </div>

        </div>
    </main>

</body>
</html>
