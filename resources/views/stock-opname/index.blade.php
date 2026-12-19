<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Stock Opname | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                    Stock Opname
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Pencatatan dan pemeriksaan stok fisik barang gudang.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm md:p-6">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-[#765746]">
                        Daftar Stock Opname
                    </h2>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Riwayat pemeriksaan stok barang gudang.
                    </p>
                </div>

                @if(in_array(auth()->user()->role, ['manager', 'staff']))
                    <a href="{{ route('stock-opname.create') }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#8B6B56] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        Tambah Stock Opname
                    </a>
                @endif
            </div>

            @if(session('success'))
                <div class="mb-5 flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 p-3.5 text-xs text-green-700" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 p-3.5 text-xs text-red-700" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4m0 4h.01"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <div class="overflow-x-auto rounded-xl border border-[#EDE2D8]">
                <table class="w-full min-w-[950px] text-left text-xs text-[#765F50]">

                    <thead class="bg-[#F3E9DF] text-[11px] uppercase tracking-wide text-[#765746]">
                        <tr>
                            <th class="whitespace-nowrap px-3 py-3.5 text-center">No</th>
                            <th class="whitespace-nowrap px-3 py-3.5">Kode Opname</th>
                            <th class="whitespace-nowrap px-3 py-3.5">Nama Barang</th>
                            <th class="whitespace-nowrap px-3 py-3.5 text-center">Stok Sistem</th>
                            <th class="whitespace-nowrap px-3 py-3.5 text-center">Stok Fisik</th>
                            <th class="whitespace-nowrap px-3 py-3.5 text-center">Selisih</th>
                            <th class="whitespace-nowrap px-3 py-3.5">Tanggal</th>
                            <th class="whitespace-nowrap px-3 py-3.5">Petugas</th>
                            <th class="whitespace-nowrap px-3 py-3.5 text-center">Status / Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EDE2D8]">
                        @forelse($stockOpnames as $opname)
                            <tr class="bg-white transition hover:bg-[#FAF5EF]">

                                <td class="whitespace-nowrap px-3 py-3.5 text-center text-[#A18B7D]">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5 font-semibold text-[#5F493D]">
                                    {{ $opname->kode_opname }}
                                </td>

                                <td class="px-3 py-3.5 font-medium">
                                    {{ $opname->produk->nama_produk ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5 text-center">
                                    {{ $opname->stok_sistem }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5 text-center">
                                    {{ $opname->stok_fisik }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5 text-center font-semibold
                                    {{ $opname->selisih < 0 ? 'text-red-600' : ($opname->selisih > 0 ? 'text-green-700' : 'text-[#765F50]') }}">
                                    {{ $opname->selisih > 0 ? '+' : '' }}{{ $opname->selisih }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3.5">
                                    {{ $opname->tanggal_opname }}
                                </td>

                                <td class="px-3 py-3.5">
                                    {{ $opname->user->name ?? '-' }}
                                </td>

                                <td class="px-3 py-3.5">
                                    <div class="flex flex-wrap items-center justify-center gap-1.5">

                                        @if($opname->status == 'menunggu' && auth()->user()->role === 'manager')
                                            <a href="{{ route('stock-opname.edit', $opname->id) }}"
                                                class="rounded-lg bg-[#B78B72] px-2.5 py-1.5 text-[10px] font-semibold text-white transition hover:bg-[#9D755E]">
                                                Kelola
                                            </a>
                                        @else
                                            <span class="inline-flex rounded-full px-2.5 py-1.5 text-[10px] font-semibold
                                                {{ in_array($opname->status, ['selesai', 'dikonfirmasi'])
                                                    ? 'bg-green-50 text-green-700'
                                                    : ($opname->status == 'ditolak'
                                                        ? 'bg-red-50 text-red-700'
                                                        : 'bg-amber-50 text-amber-700') }}">
                                                {{ ucfirst($opname->status ?? 'menunggu') }}
                                            </span>
                                        @endif

                                        @if(auth()->user()->role === 'manager')
                                            <form action="{{ route('stock-opname.destroy', $opname->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data Stock Opname ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="rounded-lg bg-[#A45B50] px-2.5 py-1.5 text-[10px] font-semibold text-white transition hover:bg-[#87463D]">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#F3E9DF] text-[#A18B7D]">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="4" width="18" height="17" rx="2"/>
                                                <path d="M8 2v4m8-4v4M3 10h18m-13 4 2 2 4-4"/>
                                            </svg>
                                        </div>
                                        <p class="text-sm font-semibold text-[#765746]">
                                            Belum ada data Stock Opname
                                        </p>
                                        <p class="mt-1 text-xs text-[#A18B7D]">
                                            Hasil pemeriksaan stok akan ditampilkan di sini.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </section>

        <footer class="py-8 text-center text-xs text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </footer>

    </main>

</body>
</html>
