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
                        Kelola pilihan ukuran, warna, dan berat produk.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </header>

            @if(session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Ringkasan --}}
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

                @foreach([
                    ['Ukuran', 'ukuran'],
                    ['Warna', 'warna'],
                    ['Berat', 'berat']
                ] as [$label, $jenis])

                    <div class="rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                        <p class="text-xs font-medium text-[#A18B7D]">
                            Total Atribut {{ $label }}
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-[#765746]">
                            {{ $atributs->getCollection()->where('jenis', $jenis)->count() }}
                        </p>

                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Data pada halaman ini
                        </p>
                    </div>

                @endforeach

            </div>

            {{-- Tabel --}}
            <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDE2D8] px-6 py-5">
                    <div>
                        <h2 class="text-base font-semibold text-[#765746]">
                            Daftar Atribut Produk
                        </h2>
                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Pilihan atribut yang tersedia untuk produk.
                        </p>
                    </div>

                    @if(auth()->user()->role === 'manager')
                        <a href="{{ route('atribut-produk.create') }}"
                           class="inline-flex items-center gap-2 rounded-lg bg-[#8B6B56] px-4 py-2.5 text-xs font-medium text-white transition hover:bg-[#765746]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>
                            Tambah Atribut
                        </a>
                    @endif
                </div>

                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[750px] text-left text-xs text-[#765F50]">

                            <thead class="bg-[#F3E9DF] text-[11px] uppercase tracking-wide text-[#765746]">
                                <tr>
                                    <th class="px-4 py-3 font-semibold">No</th>
                                    <th class="px-4 py-3 font-semibold">Jenis Atribut</th>
                                    <th class="px-4 py-3 font-semibold">Nama Atribut</th>
                                    <th class="px-4 py-3 font-semibold">Nilai Berat</th>
                                    <th class="px-4 py-3 font-semibold">Status</th>

                                    @if(auth()->user()->role === 'manager')
                                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($atributs as $atribut)
                                    <tr class="border-b border-[#EDE2D8] transition hover:bg-[#FAF5EF]">

                                        <td class="whitespace-nowrap px-4 py-3.5">
                                            {{ $atributs->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-4 py-3.5">
                                            <span class="inline-flex rounded-md bg-[#F3E9DF] px-3 py-1.5 text-[11px] font-medium capitalize text-[#765746]">
                                                {{ $atribut->jenis }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-3.5 font-medium text-[#5F493D]">
                                            {{ $atribut->nama_atribut }}
                                        </td>

                                        <td class="px-4 py-3.5">
                                            @if($atribut->jenis === 'berat')
                                                {{ $atribut->nilai_berat }} {{ $atribut->satuan }}
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td class="px-4 py-3.5">
                                            @if($atribut->aktif)
                                                <span class="rounded-full bg-green-50 px-3 py-1.5 text-[11px] font-medium text-green-700">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="rounded-full bg-red-50 px-3 py-1.5 text-[11px] font-medium text-red-700">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        @if(auth()->user()->role === 'manager')
                                            <td class="px-4 py-3.5">
                                                <div class="flex items-center justify-center gap-2">

                                                    <a href="{{ route('atribut-produk.edit', $atribut->id) }}"
                                                       class="rounded-md bg-[#B78B72] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#8B6B56]">
                                                        Edit
                                                    </a>

                                                    @if($atribut->aktif)
                                                        <form action="{{ route('atribut-produk.destroy', $atribut->id) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Nonaktifkan atribut ini?')">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="rounded-md bg-[#B96F60] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#A2574B]">
                                                                Nonaktifkan
                                                            </button>
                                                        </form>
                                                    @endif

                                                </div>
                                            </td>
                                        @endif

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'manager' ? 6 : 5 }}"
                                            class="px-4 py-12 text-center">
                                            <p class="text-sm font-medium text-[#765746]">
                                                Belum ada atribut produk.
                                            </p>
                                            <p class="mt-1 text-xs text-[#A18B7D]">
                                                Data atribut yang tersedia akan muncul di sini.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($atributs->hasPages())
                    <div class="border-t border-[#EDE2D8] px-6 py-4">
                        {{ $atributs->links() }}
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
