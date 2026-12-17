<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Data Barang | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        {{-- Header --}}
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#a95778] md:text-3xl">
                    Data Barang
                </h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Kelola dan pantau seluruh persediaan barang Stockify.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        {{-- Daftar Barang --}}
        <section class="overflow-hidden rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm md:p-6">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-[#a95778]">
                        Daftar Barang
                    </h2>
                    <p class="mt-1 text-xs text-[#b49aa6]">
                        Informasi seluruh barang yang terdaftar.
                    </p>
                </div>

                @if(in_array(auth()->user()->role, ['manager']))
                    <a href="{{ route('produk.create') }}"
                        class="inline-flex items-center rounded-lg bg-[#bd6688] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#a95778] focus:outline-none focus:ring-4 focus:ring-pink-200">
                        + Tambah Barang
                    </a>
                @endif
            </div>

            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="mb-5 flex items-center rounded-lg bg-green-50 p-4 text-sm text-green-700" role="alert">
                    <span class="mr-2">✓</span>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left text-xs text-[#806776]">

                    <thead class="bg-[#fdf0f5] text-[11px] uppercase tracking-wide text-[#a95778]">
                        <tr>
                            <th class="whitespace-nowrap px-3 py-3">No</th>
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
                            <tr class="border-b border-[#f7eaf0] bg-white transition hover:bg-[#fff9fb]">

                                <td class="whitespace-nowrap px-3 py-3">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3">
                                    {{ $produk->kode_produk }}
                                </td>

                                <td class="px-3 py-3 font-medium text-[#765464]">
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
                                                class="rounded-lg bg-[#d99ab2] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#c47c99]">
                                                Edit
                                            </a>

                                            <form action="{{ route('produk.destroy', $produk->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menonaktifkan barang {{ $produk->nama_produk }}? Barang tidak akan tampil lagi di daftar barang aktif.')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="rounded-lg bg-[#dc6b7d] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#c95469]">
                                                    Nonaktifkan
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                @endif
                            </tr>

                        @empty
                            <tr>
                                <td colspan="{{ in_array(auth()->user()->role, ['manager']) ? 11 : 10 }}"
                                    class="px-4 py-10 text-center text-sm text-[#b49aa6]">
                                    Belum ada data barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="py-8 text-center text-xs text-[#b49aa6]">
            © 2026 STOCKIFY. All Rights Reserved. ♡
        </footer>

    </main>

</body>
</html>
