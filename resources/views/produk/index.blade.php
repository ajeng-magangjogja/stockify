<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Data Barang | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                    Data Barang
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Kelola dan pantau seluruh persediaan barang Stockify.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm md:p-6">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-[#765746]">
                        Daftar Barang
                    </h2>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Informasi seluruh barang yang terdaftar.
                    </p>
                </div>

                @if(in_array(auth()->user()->role, ['manager']))
                    <a href="{{ route('produk.create') }}"
                        class="inline-flex items-center rounded-lg bg-[#8B6B56] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                        + Tambah Barang
                    </a>
                @endif
            </div>

            @if(session('success'))
                <div class="mb-5 flex items-center rounded-lg bg-green-50 p-4 text-sm text-green-700" role="alert">
                    <span class="mr-2">✓</span>
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left text-xs text-[#765F50]">

                    <thead class="bg-[#F3E9DF] text-[11px] uppercase tracking-wide text-[#765746]">
                        <tr>
                            <th class="whitespace-nowrap px-3 py-3">No</th>
                            <th class="whitespace-nowrap px-3 py-3">Foto</th>
                            <th class="whitespace-nowrap px-3 py-3">Kode Barang</th>
                            <th class="whitespace-nowrap px-3 py-3">Nama Barang</th>
                            <th class="whitespace-nowrap px-3 py-3">Kategori</th>
                            <th class="whitespace-nowrap px-3 py-3">Stok</th>
                            <th class="whitespace-nowrap px-3 py-3">Satuan</th>
                            <th class="whitespace-nowrap px-3 py-3">Harga</th>
                            <th class="whitespace-nowrap px-3 py-3">Ukuran</th>
                            <th class="whitespace-nowrap px-3 py-3">Warna</th>
                            <th class="whitespace-nowrap px-3 py-3">Berat</th>

                            @if(in_array(auth()->user()->role, ['manager']))
                                <th class="whitespace-nowrap px-3 py-3 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($produks as $produk)
                            <tr class="border-b border-[#EDE2D8] bg-white transition hover:bg-[#FAF5EF]">

                                <td class="whitespace-nowrap px-3 py-3">
                                    {{ $loop->iteration }}
                                </td>

                               <td class="whitespace-nowrap px-3 py-3">
                                    @if($produk->foto)
                                        <img
                                            src="{{ asset('storage/' . $produk->foto) }}"
                                            alt="Foto {{ $produk->nama_produk }}"
                                            class="h-12 w-12 rounded-lg border border-[#EDE2D8] object-cover"
                                        >
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-[#F3E9DF] text-lg text-[#A18B7D]">
                                            📦
                                        </div>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-3 py-3">
                                    {{ $produk->kode_produk }}
                                </td>
                                <td class="px-3 py-3 font-medium text-[#5F493D]">
                                    {{ $produk->nama_produk }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ $produk->kategori->nama_kategori ?? '-' }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ $produk->stok }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ $produk->satuan }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ $produk->ukuran ?? '-' }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ $produk->warna ?? '-' }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ $produk->berat ?? '-' }}
                                </td>

                                @if(in_array(auth()->user()->role, ['manager']))
                                    <td class="px-3 py-3">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('produk.edit', $produk->id) }}"
                                                class="rounded-lg bg-[#B78B72] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#8B6B56]">
                                                Edit
                                            </a>

                                            <form action="{{ route('produk.destroy', $produk->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menonaktifkan barang {{ $produk->nama_produk }}? Barang tidak akan tampil lagi di daftar barang aktif.')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="rounded-lg bg-[#B96F60] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#A2574B]">
                                                    Nonaktifkan
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                @endif
                            </tr>

                        @empty
                            <tr>
                                <td colspan="{{ in_array(auth()->user()->role, ['manager']) ? 12 : 10 }}"
                                    class="px-4 py-10 text-center text-sm text-[#A18B7D]">
                                    Belum ada data barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="py-8 text-center text-xs text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved. ♡
        </footer>

    </main>

</body>
</html>