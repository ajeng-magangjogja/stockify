<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Data Kategori | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        {{-- Header --}}
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#a95778] md:text-3xl">
                    Data Kategori
                </h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Kelola seluruh kategori barang Stockify.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        {{-- Daftar Kategori --}}
        <section class="overflow-hidden rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm md:p-6">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-[#a95778]">
                        Daftar Kategori
                    </h2>
                    <p class="mt-1 text-xs text-[#b49aa6]">
                        Informasi seluruh kategori barang yang terdaftar.
                    </p>
                </div>

                @if(in_array(auth()->user()->role, ['admin']))
                    <a href="{{ route('kategori.create') }}"
                        class="inline-flex items-center rounded-lg bg-[#bd6688] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#a95778] focus:outline-none focus:ring-4 focus:ring-pink-200">
                        + Tambah Kategori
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
                <table class="w-full min-w-[600px] text-left text-xs text-[#806776]">

                    <thead class="bg-[#fdf0f5] text-[11px] uppercase tracking-wide text-[#a95778]">
    <tr>
        <th class="whitespace-nowrap px-3 py-3">No</th>
        <th class="whitespace-nowrap px-3 py-3">Nama Kategori</th>
        <th class="whitespace-nowrap px-3 py-3">Deskripsi</th>

        @if(in_array(auth()->user()->role, ['admin']))
            <th class="whitespace-nowrap px-3 py-3 text-center">Aksi</th>
        @endif
    </tr>
</thead>

                    <tbody>
                        @forelse($kategoris as $kategori)
                            <tr class="border-b border-[#f7eaf0] bg-white transition hover:bg-[#fff9fb]">

                                <td class="whitespace-nowrap px-3 py-3">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-3 py-3 font-medium text-[#765464]">
                                    {{ $kategori->nama_kategori }}
                                </td>

                                <td class="px-3 py-3 text-[#806776]">
    {{ $kategori->deskripsi ?: '-' }}
</td>

                                @if(in_array(auth()->user()->role, ['admin']))
                                    <td class="px-3 py-3">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('kategori.edit', $kategori->id) }}"
                                                class="rounded-lg bg-[#d99ab2] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#c47c99]">
                                                Edit
                                            </a>

                                            <form action="{{ route('kategori.destroy', $kategori->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="rounded-lg bg-[#dc6b7d] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#c95469]">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                @endif
                            </tr>

                        @empty
                            <tr>
                                <td colspan="{{ in_array(auth()->user()->role, ['admin']) ? 4 : 3 }}"
                                    class="px-4 py-10 text-center text-sm text-[#b49aa6]">
                                    Belum ada data kategori.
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
