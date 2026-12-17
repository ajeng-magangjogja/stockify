<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Data Supplier | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        {{-- Header --}}
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#a95778] md:text-3xl">
                    Data Supplier
                </h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Kelola informasi pemasok barang Stockify.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        {{-- Daftar Supplier --}}
        <section class="overflow-hidden rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm md:p-6">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-[#a95778]">
                        Daftar Supplier
                    </h2>
                    <p class="mt-1 text-xs text-[#b49aa6]">
                        Informasi seluruh pemasok barang yang terdaftar.
                    </p>
                </div>

                {{-- Tambah Supplier --}}
                @if(in_array(auth()->user()->role, ['admin']))
                    <a href="{{ route('supplier.create') }}"
                        class="inline-flex items-center rounded-lg bg-[#bd6688] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#a95778] focus:outline-none focus:ring-4 focus:ring-pink-200">
                        + Tambah Supplier
                    </a>
                @endif
            </div>

            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="mb-5 flex items-center rounded-lg bg-green-50 p-4 text-sm text-green-700"
                    role="alert">
                    <span class="mr-2">✓</span>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-xs text-[#806776]">

                    <thead class="bg-[#fdf0f5] text-[11px] uppercase tracking-wide text-[#a95778]">
                        <tr>
                            <th class="whitespace-nowrap px-3 py-3">No</th>
                            <th class="whitespace-nowrap px-3 py-3">Nama Supplier</th>
                            <th class="whitespace-nowrap px-3 py-3">Nama Kontak</th>
                            <th class="whitespace-nowrap px-3 py-3">Telepon</th>
                            <th class="whitespace-nowrap px-3 py-3">Email</th>
                            <th class="whitespace-nowrap px-3 py-3">Alamat</th>

                            @if(in_array(auth()->user()->role, ['admin']))
                                <th class="whitespace-nowrap px-3 py-3 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($suppliers as $supplier)

                            <tr class="border-b border-[#f7eaf0] bg-white transition hover:bg-[#fff9fb]">

                                <td class="whitespace-nowrap px-3 py-3">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-3 py-3 font-medium text-[#765464]">
                                    {{ $supplier->nama_supplier }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ $supplier->nama_kontak ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-3 py-3">
                                    {{ $supplier->telepon ?? '-' }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ $supplier->email ?? '-' }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ $supplier->alamat ?? '-' }}
                                </td>

                                @if(in_array(auth()->user()->role, ['admin']))
                                    <td class="px-3 py-3">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('supplier.edit', $supplier->id) }}"
                                                class="rounded-lg bg-[#d99ab2] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#c47c99]">
                                                Edit
                                            </a>

                                            <form action="{{ route('supplier.destroy', $supplier->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">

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
                                <td colspan="{{ in_array(auth()->user()->role, ['admin']) ? 7 : 6 }}"
                                    class="px-4 py-10 text-center text-sm text-[#b49aa6]">
                                    Belum ada data supplier.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="py-8 text-center text-xs text-[#b49aa6]">
            © 2026 STOCKIFY. All Rights Reserved. ♡
        </footer>

    </main>

</body>
</html>
