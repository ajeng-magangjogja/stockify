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

    <main class="min-h-screen w-full px-5 py-7 md:ml-[255px] md:w-[calc(100%-255px)] md:px-10 lg:px-12 xl:px-16">

        <div class="mx-auto w-full max-w-[1450px]">

            <header class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[#765746]">
                        Stock Opname
                    </h1>
                    <p class="mt-1 text-sm text-[#A18B7D]">
                        Pencatatan dan pemeriksaan stok fisik barang gudang.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </header>

            <section class="w-full overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white p-4 shadow-sm sm:p-6">

                <div class="mb-6 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-base font-semibold text-[#765746]">
                            Daftar Stock Opname
                        </h2>
                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Riwayat pemeriksaan stok barang gudang.
                        </p>
                    </div>

                    @if(in_array(auth()->user()->role, ['manager', 'staff']))
                        <a href="{{ route('stock-opname.create') }}"
                            class="inline-flex items-center justify-center rounded-xl bg-[#8B6B56] px-4 py-2.5 text-xs font-medium text-white shadow-sm transition hover:bg-[#765746]">
                            + Tambah Stock Opname
                        </a>
                    @endif
                </div>

                @if(session('success'))
                    <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="w-full overflow-x-auto rounded-xl">
                    <table class="w-full min-w-[950px] table-fixed text-[10px] sm:text-[11px]">

                        <thead class="bg-[#F3E9DF] text-[10px] uppercase text-[#765746] sm:text-[11px]">
                            <tr>
                                <th class="w-[5%] px-2 py-3 text-center">No</th>
                                <th class="w-[13%] break-words px-2 py-3">Kode Opname</th>
                                <th class="w-[16%] break-words px-2 py-3">Nama Barang</th>
                                <th class="w-[9%] break-words px-2 py-3">Stok Sistem</th>
                                <th class="w-[9%] break-words px-2 py-3">Stok Fisik</th>
                                <th class="w-[8%] break-words px-2 py-3">Selisih</th>
                                <th class="w-[12%] break-words px-2 py-3">Tanggal</th>
                                <th class="w-[13%] break-words px-2 py-3">Petugas</th>
                                <th class="w-[15%] break-words px-2 py-3 text-center">Status / Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EDE2D8] text-center">

                            @forelse($stockOpnames as $opname)
                                <tr class="transition hover:bg-[#FAF5EF]">

                                    <td class="px-2 py-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="break-words px-2 py-3">
                                        {{ $opname->kode_opname }}
                                    </td>

                                    <td class="break-words px-2 py-3">
                                        {{ $opname->produk->nama_produk ?? '-' }}
                                    </td>

                                    <td class="px-2 py-3">
                                        {{ $opname->stok_sistem }}
                                    </td>

                                    <td class="px-2 py-3">
                                        {{ $opname->stok_fisik }}
                                    </td>

                                    <td class="px-2 py-3">
                                        {{ $opname->selisih }}
                                    </td>

                                    <td class="px-2 py-3">
                                        {{ $opname->tanggal_opname }}
                                    </td>

                                    <td class="break-words px-2 py-3">
                                        {{ $opname->user->name ?? '-' }}
                                    </td>

                                    <td class="px-2 py-3 text-center">
                                        <div class="flex flex-wrap items-center justify-center gap-1">

                                            @if(
                                                $opname->status == 'menunggu' &&
                                                in_array(auth()->user()->role, ['manager'])
                                            )
                                                <a href="{{ route('stock-opname.edit', $opname->id) }}"
                                                    class="inline-flex rounded-lg bg-[#B78B72] px-2 py-1.5 text-[10px] font-medium text-white transition hover:bg-[#9D755E]">
                                                    Kelola
                                                </a>
                                            @endif

                                            @if(!in_array(auth()->user()->role, ['manager']) || $opname->status != 'menunggu')
                                                <span class="inline-block rounded-full px-2 py-1 text-[9px] font-semibold
                                                    {{ $opname->status == 'selesai' || $opname->status == 'dikonfirmasi'
                                                        ? 'bg-green-100 text-green-700'
                                                        : ($opname->status == 'ditolak'
                                                            ? 'bg-red-100 text-red-700'
                                                            : 'bg-amber-100 text-amber-700') }}">
                                                    {{ ucfirst($opname->status ?? 'menunggu') }}
                                                </span>
                                            @endif

                                            @if(in_array(auth()->user()->role, ['manager']))
                                                <form action="{{ route('stock-opname.destroy', $opname->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data Stock Opname ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="inline-flex rounded-lg bg-[#A45B50] px-2 py-1.5 text-[10px] font-medium text-white transition hover:bg-[#87463D]">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="9" class="px-3 py-10 text-center text-sm text-[#A18B7D]">
                                        Belum ada data Stock Opname.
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

        </div>
    </main>

</body>
</html>