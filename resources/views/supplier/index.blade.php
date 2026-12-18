<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Data Supplier | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#765746] md:text-3xl">
                    Data Supplier
                </h1>
                <p class="mt-1 text-sm text-[#A18B7D]">
                    Kelola informasi pemasok barang Stockify.
                </p>
            </div>

            @include('partials.user-dropdown')
        </header>

        <section class="overflow-hidden rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm md:p-6">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-[#765746]">
                        Daftar Supplier
                    </h2>
                    <p class="mt-1 text-xs text-[#A18B7D]">
                        Informasi seluruh pemasok barang yang terdaftar.
                    </p>
                </div>

                @if(in_array(auth()->user()->role, ['admin']))
                    <a href="{{ route('supplier.create') }}"
                        class="inline-flex items-center rounded-lg bg-[#8B6B56] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#765746] focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]">
                        + Tambah Supplier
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
                <table class="w-full min-w-[850px] text-left text-xs text-[#765F50]">

                    <thead class="bg-[#F3E9DF] text-[11px] uppercase tracking-wide text-[#765746]">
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
                            <tr class="border-b border-[#EDE2D8] bg-white transition hover:bg-[#FAF5EF]">

                                <td class="whitespace-nowrap px-3 py-3">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-3 py-3 font-medium text-[#5F493D]">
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
                                                class="rounded-lg bg-[#B78B72] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#9D755E]">
                                                Edit
                                            </a>

                                            <form action="{{ route('supplier.destroy', $supplier->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="rounded-lg bg-[#B96F62] px-3 py-1.5 text-[11px] font-medium text-white transition hover:bg-[#A45B50]">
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
                                    class="px-4 py-10 text-center text-sm text-[#A18B7D]">
                                    Belum ada data supplier.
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