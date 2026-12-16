<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Tambah Stock Opname | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen w-full px-5 py-7 md:ml-[255px] md:w-[calc(100%-255px)] md:px-10 lg:px-12 xl:px-16">

        {{-- Header --}}
        <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold text-[#bd6688]">
                    Tambah Stock Opname
                </h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Masukkan hasil pengecekan fisik barang di gudang.
                </p>
            </div>

            {{-- Dropdown Pengguna --}}
            <div class="relative flex justify-start sm:justify-end">
                <button id="userDropdownButton"
                    data-dropdown-toggle="userDropdown"
                    data-dropdown-placement="bottom-end"
                    class="inline-flex items-center gap-2 rounded-xl border border-[#efd3df] bg-white px-4 py-2.5 text-sm font-medium text-[#765464] shadow-sm hover:bg-[#fffafd] focus:outline-none"
                    type="button">
                    <span>👤</span>
                    Pengguna
                    <svg class="h-3 w-3" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 10 6">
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
                            'server' => 'Server',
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
                                        @if (auth()->id() == $account->id) disabled @endif
                                        class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm transition
                                        {{ auth()->id() == $account->id
                                            ? 'bg-[#fff0f5] font-semibold text-[#bd6688]'
                                            : 'text-[#765464] hover:bg-[#fff5f8]' }}">
                                        <span>{{ $label }}</span>
                                        @if (auth()->id() == $account->id)
                                            <span class="text-xs">Aktif</span>
                                        @endif
                                    </button>
                                </form>
                            @endif
                        @endforeach
                    </div>

                    @if (in_array(auth()->user()->role, ['admin', 'server']))
                        <div class="p-2">
                            <a href="{{ route('users.index') }}"
                                class="block rounded-lg px-3 py-2 text-sm text-[#bd6688] hover:bg-[#fff5f8]">
                                ⚙️ Edit Manajemen Pengguna
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Form Stock Opname --}}
        <div class="mx-auto w-full max-w-3xl">
            <div class="rounded-2xl border border-[#f3dce5] bg-white p-5 shadow-sm sm:p-7">

                <div class="mb-6 border-b border-[#f5e5eb] pb-4">
                    <h2 class="text-lg font-semibold text-[#bd6688]">
                        Formulir Stock Opname
                    </h2>
                    <p class="mt-1 text-sm text-[#a68b98]">
                        Lengkapi informasi pemeriksaan stok barang berikut.
                    </p>
                </div>

                {{-- Pesan Error --}}
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <p class="mb-2 font-semibold">Data belum berhasil disimpan:</p>
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('stock-opname.store') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Nama Barang --}}
                    <div>
                        <label for="produk_id" class="mb-2 block text-sm font-medium text-[#765464]">
                            Nama Barang
                        </label>

                        <select name="produk_id" id="produk_id" required
                            class="block w-full rounded-xl border border-[#efd3df] bg-[#fffafd] p-3 text-sm text-[#57434c] focus:border-[#bd6688] focus:ring-[#bd6688]">
                            <option value="">-- Pilih Barang --</option>

                            @foreach ($produks as $produk)
                                <option value="{{ $produk->id }}"
                                    {{ old('produk_id') == $produk->id ? 'selected' : '' }}>
                                    {{ $produk->nama_produk }} (Stok: {{ $produk->stok }})
                                </option>
                            @endforeach
                        </select>

                        @error('produk_id')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Stok Fisik --}}
                    <div>
                        <label for="stok_fisik" class="mb-2 block text-sm font-medium text-[#765464]">
                            Stok Fisik di Gudang
                        </label>

                        <input type="number" name="stok_fisik" id="stok_fisik"
                            min="0" value="{{ old('stok_fisik') }}" required
                            placeholder="Masukkan jumlah stok fisik"
                            class="block w-full rounded-xl border border-[#efd3df] bg-[#fffafd] p-3 text-sm text-[#57434c] placeholder-[#c3aab5] focus:border-[#bd6688] focus:ring-[#bd6688]">

                        @error('stok_fisik')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal --}}
                    <div>
                        <label for="tanggal_opname" class="mb-2 block text-sm font-medium text-[#765464]">
                            Tanggal Pengecekan
                        </label>

                        <input type="date" name="tanggal_opname" id="tanggal_opname"
                            value="{{ old('tanggal_opname', date('Y-m-d')) }}" required
                            class="block w-full rounded-xl border border-[#efd3df] bg-[#fffafd] p-3 text-sm text-[#57434c] focus:border-[#bd6688] focus:ring-[#bd6688]">

                        @error('tanggal_opname')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <label for="keterangan" class="mb-2 block text-sm font-medium text-[#765464]">
                            Keterangan
                        </label>

                        <textarea name="keterangan" id="keterangan" rows="3"
                            placeholder="Tuliskan keterangan jika ada..."
                            class="block w-full rounded-xl border border-[#efd3df] bg-[#fffafd] p-3 text-sm text-[#57434c] placeholder-[#c3aab5] focus:border-[#bd6688] focus:ring-[#bd6688]">{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col gap-3 border-t border-[#f5e5eb] pt-5 sm:flex-row sm:justify-end">

                        <a href="{{ route('stock-opname.index') }}"
                            class="rounded-xl border border-[#efd3df] px-5 py-3 text-center text-sm font-medium text-[#9b7888] transition hover:bg-[#fff5f8]">
                            Batal
                        </a>

                        <button type="submit"
                            class="rounded-xl bg-[#bd6688] px-6 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-[#a95376] focus:outline-none focus:ring-4 focus:ring-[#f3d5e1]">
                            Simpan Data
                        </button>

                    </div>
                </form>
            </div>
        </div>

    </main>

</body>
</html>
