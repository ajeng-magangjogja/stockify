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

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        <div class="mx-auto max-w-7xl">

            {{-- HEADER HALAMAN --}}
            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="mb-1 text-xs font-semibold uppercase tracking-[2px] text-[#B49A88]">
                        Data Master
                    </p>

                    <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                        Atribut Produk
                    </h1>

                    <p class="mt-1 text-sm text-[#A18B7D]">
                        Lihat seluruh atribut ukuran, warna, dan berat setiap produk.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </header>


            {{-- RINGKASAN --}}
            <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#A18B7D]">
                        Total Produk
                    </p>

                    <p class="mt-2 text-2xl font-bold text-[#765746]">
                        {{ $totalProduk }}
                    </p>

                    <p class="mt-1 text-[11px] text-[#A18B7D]">
                        Seluruh produk terdaftar
                    </p>
                </div>

                <div class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#A18B7D]">
                        Produk Memiliki Atribut
                    </p>

                    <p class="mt-2 text-2xl font-bold text-[#765746]">
                        {{ $produkMemilikiAtribut }}
                    </p>

                    <p class="mt-1 text-[11px] text-[#A18B7D]">
                        Produk dengan atribut terdaftar
                    </p>
                </div>

                <div class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#A18B7D]">
                        Total Atribut
                    </p>

                    <p class="mt-2 text-2xl font-bold text-[#765746]">
                        {{ $totalAtribut }}
                    </p>

                    <p class="mt-1 text-[11px] text-[#A18B7D]">
                        Ukuran, warna, dan berat
                    </p>
                </div>

            </div>


            {{-- DAFTAR PRODUK --}}
            <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                {{-- HEADER TABEL --}}
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#EDE2D8] px-5 py-5 md:px-6">

                    <div>
                        <h2 class="text-base font-bold text-[#765746]">
                            Daftar Atribut Produk
                        </h2>

                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Pilih produk untuk melihat detail atributnya.
                        </p>
                    </div>

                    <a href="{{ route('atribut-produk.export') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-[#8B6B56] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#765746]">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="15"
                             height="15"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <path d="m7 10 5 5 5-5"/>
                            <path d="M12 15V3"/>
                        </svg>

                        Export CSV
                    </a>

                </div>


                {{-- TABEL PRODUK --}}
                <div class="p-5 md:p-6">

                    <div class="overflow-x-auto rounded-xl border border-[#EDE2D8]">

                        <table class="w-full min-w-[850px] text-left text-xs text-[#765F50]">

                            <thead class="bg-[#F3E9DF] text-[10px] font-bold uppercase tracking-wider text-[#765746]">
                                <tr>
                                    <th class="whitespace-nowrap px-4 py-4">No</th>
                                    <th class="whitespace-nowrap px-4 py-4">Kode Produk</th>
                                    <th class="whitespace-nowrap px-4 py-4">Nama Produk</th>
                                    <th class="whitespace-nowrap px-4 py-4 text-center">Ukuran</th>
                                    <th class="whitespace-nowrap px-4 py-4 text-center">Warna</th>
                                    <th class="whitespace-nowrap px-4 py-4 text-center">Berat</th>
                                    <th class="whitespace-nowrap px-4 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#F1E9E1] bg-white">

                                @forelse($produks as $index => $produk)

                                    <tr class="align-middle transition hover:bg-[#FAF5EF]">

                                        <td class="whitespace-nowrap px-4 py-4 text-[#A18B7D]">
                                            {{ $produks->firstItem() + $index }}
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4 font-medium text-[#8B6B56]">
                                            {{ $produk->kode_produk }}
                                        </td>

                                        <td class="px-4 py-4 font-semibold text-[#765746]">
                                            {{ $produk->nama_produk }}
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4 text-center">
                                            <span class="inline-flex min-w-8 justify-center rounded-lg bg-blue-50 px-2.5 py-1.5 text-[10px] font-semibold text-blue-600">
                                                {{ $produk->ukuran_produks_count }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4 text-center">
                                            <span class="inline-flex min-w-8 justify-center rounded-lg bg-pink-50 px-2.5 py-1.5 text-[10px] font-semibold text-pink-600">
                                                {{ $produk->warna_produks_count }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4 text-center">
                                            <span class="inline-flex min-w-8 justify-center rounded-lg bg-purple-50 px-2.5 py-1.5 text-[10px] font-semibold text-purple-600">
                                                {{ $produk->berat_produks_count }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4 text-center">

                                            <a href="{{ route('atribut-produk.show', $produk->id) }}"
                                               class="inline-flex items-center gap-1.5 rounded-lg bg-[#8B6B56] px-3 py-2 text-[10px] font-semibold text-white transition hover:bg-[#765746]">

                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     width="13"
                                                     height="13"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="2"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round">
                                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>

                                                Lihat Atribut
                                            </a>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="px-5 py-14 text-center">
                                            <p class="text-sm font-semibold text-[#765746]">
                                                Belum ada produk.
                                            </p>

                                            <p class="mt-1 text-xs text-[#A18B7D]">
                                                Produk yang terdaftar akan muncul di halaman ini.
                                            </p>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>


                {{-- PAGINATION --}}
                @if($produks->hasPages())

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#EDE2D8] px-5 py-4">

                        @if($produks->onFirstPage())
                            <span class="rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-2 text-xs text-[#B9A99D]">
                                Previous
                            </span>
                        @else
                            <a href="{{ $produks->previousPageUrl() }}"
                               class="rounded-lg border border-[#DCC9B8] bg-[#FAF5EF] px-4 py-2 text-xs font-medium text-[#765746] transition hover:bg-[#8B6B56] hover:text-white">
                                Previous
                            </a>
                        @endif

                        <span class="text-xs text-[#8B7567]">
                            Halaman {{ $produks->currentPage() }} dari {{ $produks->lastPage() }}
                        </span>

                        @if($produks->hasMorePages())
                            <a href="{{ $produks->nextPageUrl() }}"
                               class="rounded-lg border border-[#DCC9B8] bg-[#FAF5EF] px-4 py-2 text-xs font-medium text-[#765746] transition hover:bg-[#8B6B56] hover:text-white">
                                Next
                            </a>
                        @else
                            <span class="rounded-lg border border-[#E8D5C4] bg-[#FAF5EF] px-4 py-2 text-xs text-[#B9A99D]">
                                Next
                            </span>
                        @endif

                    </div>

                @endif

            </section>


            {{-- FOOTER --}}
            <footer class="py-8 text-center text-[11px] tracking-wide text-[#A18B7D]">
                © 2026 STOCKIFY. All Rights Reserved.
            </footer>

        </div>

    </main>

</body>
</html>
