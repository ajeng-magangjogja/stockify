<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Stock Opname | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen w-full px-5 py-7 md:ml-[255px] md:w-[calc(100%-255px)] md:px-10 lg:px-12 xl:px-16">

        <div class="mx-auto w-full max-w-[1450px]">

            {{-- Header --}}
            <header class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-xl font-semibold text-[#bd6688]">
                        Stock Opname
                    </h1>
                    <p class="mt-1 text-sm text-[#a68b98]">
                        Pencatatan dan pemeriksaan stok fisik barang gudang.
                    </p>
                </div>

                {{-- Dropdown Pengguna --}}
                <div class="relative flex justify-start sm:justify-end">
                    <button id="userDropdownButton"
                        data-dropdown-toggle="userDropdown"
                        data-dropdown-placement="bottom-end"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl border border-[#efd3df] bg-white px-4 py-2.5 text-sm font-medium text-[#765464] shadow-sm hover:bg-[#fffafd] focus:outline-none">
                        <span>👤</span>
                        {{ ucfirst(auth()->user()->role) }}
                        <svg class="h-3 w-3" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2"
                                d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>

                    <div id="userDropdown"
                        class="z-50 hidden w-64 divide-y divide-[#f3dce5] rounded-xl border border-[#f3dce5] bg-white shadow-lg">

                        <div class="px-4 py-3">
                            <p class="text-xs text-[#a68b98]">Masuk sebagai</p>
                            <p class="mt-1 truncate text-sm font-semibold text-[#bd6688]">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-xs capitalize text-[#a68b98]">
                                {{ auth()->user()->role }}
                            </p>
                        </div>

                        <div class="p-2">
                            <p class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-[#b99aa8]">
                                Ganti Akun
                            </p>

                            @foreach ([
                                'admin' => 'Admin',
                                'manager' => 'Manager',
                                'staff' => 'Staff'
                            ] as $role => $label)

                                @php
                                    $account = \App\Models\User::where('role', $role)->first();
                                @endphp

                                @if ($account)
                                    <form action="{{ route('account.switch', $account->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            @if(auth()->id() == $account->id) disabled @endif
                                            class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm transition
                                            {{ auth()->id() == $account->id
                                                ? 'bg-[#fff0f5] font-semibold text-[#bd6688]'
                                                : 'text-[#765464] hover:bg-[#fff5f8]' }}">
                                            <span>{{ $label }}</span>
                                            @if(auth()->id() == $account->id)
                                                <span class="text-xs">Aktif</span>
                                            @endif
                                        </button>
                                    </form>
                                @endif
                            @endforeach
                        </div>

                        @if(in_array(auth()->user()->role, ['admin']))
                            <div class="p-2">
                                <a href="{{ route('users.index') }}"
                                    class="block rounded-lg px-3 py-2 text-sm text-[#bd6688] hover:bg-[#fff5f8]">
                                    ⚙️ Edit Manajemen Pengguna
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </header>

            {{-- Konten --}}
            <section class="w-full overflow-hidden rounded-2xl border border-[#f3dce5] bg-white p-4 shadow-sm sm:p-6">

                <div class="mb-6 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-base font-semibold text-[#bd6688]">
                            Daftar Stock Opname
                        </h2>
                        <p class="mt-1 text-xs text-[#a68b98]">
                            Riwayat pemeriksaan stok barang gudang.
                        </p>
                    </div>

                    @if(in_array(auth()->user()->role, ['manager', 'staff']))
                        <a href="{{ route('stock-opname.create') }}"
                            class="inline-flex items-center justify-center rounded-xl bg-[#bd6688] px-4 py-2.5 text-xs font-medium text-white shadow-sm transition hover:bg-[#a95376]">
                            + Tambah Stock Opname
                        </a>
                    @endif
                </div>

                {{-- Pesan Berhasil --}}
                @if(session('success'))
                    <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Pesan Error --}}
                @if(session('error'))
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Tabel --}}
                <div class="w-full overflow-hidden rounded-xl">
                    <table class="w-full table-fixed text-[10px] sm:text-[11px]">

                        <thead class="bg-[#fff0f5] text-[10px] uppercase text-[#a95376] sm:text-[11px]">
                            <tr>
                                <th class="w-[5%] px-2 py-2 text-center sm:px-2">No</th>
                                <th class="w-[13%] break-words px-2 py-2 sm:px-2">Kode Opname</th>
                                <th class="w-[16%] break-words px-2 py-2 sm:px-2">Nama Barang</th>
                                <th class="w-[9%] break-words px-2 py-2 sm:px-2">Stok Sistem</th>
                                <th class="w-[9%] break-words px-2 py-2 sm:px-2">Stok Fisik</th>
                                <th class="w-[8%] break-words px-2 py-2 sm:px-2">Selisih</th>
                                <th class="w-[12%] break-words px-2 py-2 sm:px-2">Tanggal</th>
                                <th class="w-[13%] break-words px-2 py-2 sm:px-2">Petugas</th>
                                <th class="w-[15%] break-words px-2 py-2 text-center sm:px-2">Status / Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#f3dce5] text-center">

                            @forelse($stockOpnames as $opname)
                                <tr class="transition hover:bg-[#fffafd]">

                                    <td class="px-2 py-2 text-center sm:px-2">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-2 py-2 sm:px-2">
                                        {{ $opname->kode_opname }}
                                    </td>

                                    <td class="px-2 py-2 sm:px-2">
                                        {{ $opname->produk->nama_produk ?? '-' }}
                                    </td>

                                    <td class="px-2 py-2 sm:px-2">
                                        {{ $opname->stok_sistem }}
                                    </td>

                                    <td class="px-2 py-2 sm:px-2">
                                        {{ $opname->stok_fisik }}
                                    </td>

                                    <td class="px-2 py-2 sm:px-2">
                                        {{ $opname->selisih }}
                                    </td>

                                    <td class="px-2 py-2 sm:px-2">
                                        {{ $opname->tanggal_opname }}
                                    </td>

                                    <td class="px-2 py-2 sm:px-2">
                                        {{ $opname->user->name ?? '-' }}
                                    </td>

                                    


<td class="px-2 py-2 text-center sm:px-2">
    <div class="flex items-center justify-center gap-1">

        {{-- Tombol Kelola hanya saat menunggu --}}
        @if(
            $opname->status == 'menunggu' &&
            in_array(auth()->user()->role, ['manager'])
        )
            <a href="{{ route('stock-opname.edit', $opname->id) }}"
                class="inline-flex rounded-lg bg-[#bd6688] px-2 py-1.5 text-[10px] font-medium text-white transition hover:bg-[#a95376]">
                Kelola
            </a>
        @endif

        {{-- Status --}}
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

        {{-- Tombol Hapus --}}
        @if(in_array(auth()->user()->role, ['manager']))
            <form action="{{ route('stock-opname.destroy', $opname->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menghapus data Stock Opname ini?')">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="inline-flex rounded-lg bg-[#A95778] px-2 py-1.5 text-[10px] font-medium text-white transition hover:bg-[#8F4564]">
                    Hapus
                </button>
            </form>
        @endif

    </div>
</td>


                                </tr>

                            @empty
                                <tr>
                                    <td colspan="9" class="px-3 py-10 text-center text-sm text-[#a68b98]">
                                        Belum ada data Stock Opname.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

            </section>
        </div>
    </main>

</body>
</html>
