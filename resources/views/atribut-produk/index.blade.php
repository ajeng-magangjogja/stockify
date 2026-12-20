<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atribut Produk | STOCKIFY</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">
    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen ml-[255px] p-8">
        <div class="mx-auto max-w-7xl">

            <header class="mb-7 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold text-[#765746]">
                        Atribut Produk
                    </h1>
                    <p class="mt-1 text-sm text-[#A18B7D]">
                        Pilih produk untuk melihat dan mengelola atributnya.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </header>

            @if(session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- RINGKASAN --}}
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#A18B7D]">
                        Total Produk
                    </p>
                    <p class="mt-2 text-2xl font-semibold text-[#765746]">
                        {{ $totalProduk }}
                    </p>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Seluruh produk terdaftar
                    </p>
                </div>

                <div class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#A18B7D]">
                        Produk Memiliki Atribut
                    </p>
                    <p class="mt-2 text-2xl font-semibold text-[#765746]">
                        {{ $produkMemilikiAtribut }}
                    </p>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Produk dengan minimal satu atribut
                    </p>
                </div>

                <div class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#A18B7D]">
                        Total Atribut
                    </p>
                    <p class="mt-2 text-2xl font-semibold text-[#765746]">
                        {{ $totalAtribut }}
                    </p>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Ukuran, berat, dan warna
                    </p>
                </div>

            </div>

            {{-- DAFTAR PRODUK --}}
            <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="border-b border-[#EDE2D8] px-6 py-5">
                    <h2 class="text-base font-semibold text-[#765746]">
                        Daftar Produk
                    </h2>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Klik produk untuk melihat detail ukuran, warna, dan berat.
                    </p>
                </div>

                <div class="px-5 py-4">
                    <div class="overflow-x-auto">
                        <table class="w-full max-w-5xl mx-auto text-left text-xs text-[#765F50]">

                            <thead class="bg-[#F3E9DF] text-[11px] uppercase tracking-wide text-[#765746]">
                                <tr>
                                    <th class="px-3 py-2.5 font-semibold">No</th>
                                <th class="px-3 py-2.5 font-semibold">Kode Produk</th>
                                <th class="px-3 py-2.5 font-semibold">Nama Produk</th>
                                <th class="px-3 py-2.5 text-center font-semibold">Jumlah Atribut</th>
                                <th class="px-3 py-2.5 text-center font-semibold">Aksi</th>
                                </tr>
                            </thead>

                           
                            <tbody>
                                @forelse($produks as $produk)

                                    @php
                                        $jumlahAtribut =
                                            $produk->ukuran_produks_count +
                                            $produk->berat_produks_count +
                                            $produk->warna_produks_count;
                                    @endphp

                                    <tr class="border-b border-[#EDE2D8] transition hover:bg-[#FAF5EF]">

                                        <td class="whitespace-nowrap px-3 py-3">
                                            {{ $produks->firstItem() + $loop->index }}
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-3 font-medium">
                                            {{ $produk->kode_produk }}
                                        </td>

                                        <td class="px-3 py-3 font-medium text-[#5F493D]">
                                            {{ $produk->nama_produk }}
                                        </td>

                                        <td class="px-3 py-3 text-center">
                                            <span class="inline-flex rounded-full bg-[#F3E9DF] px-3 py-1.5 text-[11px] font-medium text-[#765746]">
                                                {{ $jumlahAtribut }} atribut
                                            </span>
                                        </td>

                                        <td class="px-3 py-3 text-center">
                                            <a href="{{ route('atribut-produk.show', $produk->id) }}"
                                            class="inline-flex items-center gap-1 rounded-lg bg-[#8B6B56] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#765746]">
                                                Lihat Atribut

                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    width="13" height="13"
                                                    viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M5 12h14"/>
                                                    <path d="m12 5 7 7-7 7"/>
                                                </svg>
                                            </a>
                                        </td>

                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="5" class="px-3 py-10 text-center">
                                            <p class="text-sm font-medium text-[#765746]">
                                                Belum ada produk.
                                            </p>
                                            <p class="mt-1 text-xs text-[#A18B7D]">
                                                Produk yang terdaftar akan muncul di sini.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>


                        </table>
                    </div>
                </div>

                @if($produks->hasPages())
                    <div class="border-t border-[#EDE2D8] px-6 py-4">
                        {{ $produks->links() }}
                    </div>
                @endif

            </section>

            <footer class="mt-7 pb-3 text-center text-xs text-[#A18B7D]">
                © 2026 STOCKIFY. All Rights Reserved.
            </footer>

        </div>
    </main>
</body>
</html>
