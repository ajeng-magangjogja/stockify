<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori | STOCKIFY</title>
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
                        Data Kategori
                    </h1>
                    <p class="mt-1 text-sm text-[#A18B7D]">
                        Kelola dan lihat seluruh kategori produk Stockify.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </header>

            <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EDE2D8] px-6 py-5">
                    <div>
                        <h2 class="text-base font-semibold text-[#765746]">
                            Daftar Kategori
                        </h2>
                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Informasi kategori produk yang terdaftar.
                        </p>
                    </div>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('kategori.create') }}"
                           class="inline-flex items-center gap-2 rounded-lg bg-[#8B6B56] px-4 py-2.5 text-xs font-medium text-white transition hover:bg-[#765746]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>
                            Tambah Kategori
                        </a>
                    @endif
                </div>

                <div class="p-6">

                    @if(session('success'))
                        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[600px] text-left text-xs text-[#765F50]">
                            <thead class="bg-[#F3E9DF] text-[11px] uppercase tracking-wide text-[#765746]">
                                <tr>
                                    <th class="whitespace-nowrap px-4 py-3 font-semibold">No</th>
                                    <th class="whitespace-nowrap px-4 py-3 font-semibold">Nama Kategori</th>
                                    <th class="whitespace-nowrap px-4 py-3 font-semibold">Deskripsi</th>

                                    @if(auth()->user()->role === 'admin')
                                        <th class="whitespace-nowrap px-4 py-3 text-center font-semibold">Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($kategoris as $kategori)
                                    <tr class="border-b border-[#EDE2D8] transition hover:bg-[#FAF5EF]">
                                        <td class="whitespace-nowrap px-4 py-3.5">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="px-4 py-3.5 font-medium text-[#5F493D]">
                                            {{ $kategori->nama_kategori }}
                                        </td>

                                        <td class="px-4 py-3.5 text-[#765F50]">
                                            {{ $kategori->produks->pluck('nama_produk')->join(', ') ?: '-' }}
                                        </td>

                                        @if(auth()->user()->role === 'admin')
                                            <td class="px-4 py-3.5">
                                                <div class="flex items-center justify-center gap-2">
                                                    <a href="{{ route('kategori.edit', $kategori->id) }}"
                                                       class="rounded-md bg-[#B78B72] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#8B6B56]">
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('kategori.destroy', $kategori->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="rounded-md bg-[#B96F60] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#A2574B]">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'admin' ? 4 : 3 }}"
                                            class="px-4 py-12 text-center">
                                            <div class="flex flex-col items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34"
                                                     viewBox="0 0 24 24" fill="none" stroke="#B78B72"
                                                     stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M20 7h-9"/>
                                                    <path d="M14 17H5"/>
                                                    <circle cx="17" cy="17" r="3"/>
                                                    <circle cx="7" cy="7" r="3"/>
                                                </svg>
                                                <p class="mt-3 text-sm font-medium text-[#765746]">
                                                    Belum ada data kategori
                                                </p>
                                                <p class="mt-1 text-xs text-[#A18B7D]">
                                                    Data kategori akan muncul di sini.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <footer class="mt-7 pb-3 text-center text-xs text-[#A18B7D]">
                © 2026 STOCKIFY. All Rights Reserved.
            </footer>
        </div>
    </main>
</body>
</html>
