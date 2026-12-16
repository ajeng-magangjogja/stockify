<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Tambah Transaksi | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        {{-- Header --}}
        <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold text-[#bd6688]">
                    Tambah Transaksi
                </h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Catat transaksi barang masuk dan barang keluar.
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
                                <form action="{{ route('account.switch', $account->id) }}"
                                    method="POST">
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

        {{-- Form Transaksi --}}
        <div class="max-w-3xl rounded-2xl border border-[#f3dce5] bg-white p-5 shadow-sm sm:p-7">

            <a href="{{ route('transaksi.index') }}"
                class="mb-6 inline-flex items-center gap-2 text-sm font-medium text-[#bd6688] hover:text-[#a95376]">
                <span>←</span>
                Kembali ke Data Transaksi
            </a>

            <div class="mb-6 border-b border-[#f5e5eb] pb-4">
                <h2 class="text-lg font-semibold text-[#bd6688]">
                    Formulir Transaksi Barang
                </h2>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Lengkapi informasi transaksi berikut.
                </p>
            </div>

            {{-- Pesan Error --}}
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">Transaksi belum berhasil disimpan:</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('transaksi.store') }}" method="POST"
                class="space-y-5">
                @csrf

                {{-- Nama Barang --}}
                <div>
                    <label for="produk_id"
                        class="mb-2 block text-sm font-medium text-[#765464]">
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

                {{-- Jenis Transaksi --}}
                <div>
                    <label for="jenis_transaksi"
                        class="mb-2 block text-sm font-medium text-[#765464]">
                        Jenis Transaksi
                    </label>

                    <select name="jenis_transaksi" id="jenis_transaksi" required
                        class="block w-full rounded-xl border border-[#efd3df] bg-[#fffafd] p-3 text-sm text-[#57434c] focus:border-[#bd6688] focus:ring-[#bd6688]">
                        <option value="">-- Pilih Jenis Transaksi --</option>
                        <option value="masuk"
                            {{ old('jenis_transaksi') == 'masuk' ? 'selected' : '' }}>
                            Barang Masuk
                        </option>
                        <option value="keluar"
                            {{ old('jenis_transaksi') == 'keluar' ? 'selected' : '' }}>
                            Barang Keluar
                        </option>
                    </select>
                    @error('jenis_transaksi')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jumlah --}}
                <div>
                    <label for="jumlah"
                        class="mb-2 block text-sm font-medium text-[#765464]">
                        Jumlah Barang
                    </label>

                    <input type="number" name="jumlah" id="jumlah"
                        min="1" value="{{ old('jumlah') }}"
                        placeholder="Masukkan jumlah barang" required
                        class="block w-full rounded-xl border border-[#efd3df] bg-[#fffafd] p-3 text-sm text-[#57434c] placeholder-[#c3aab5] focus:border-[#bd6688] focus:ring-[#bd6688]">

                    @error('jumlah')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal --}}
                <div>
                    <label for="tanggal_transaksi"
                        class="mb-2 block text-sm font-medium text-[#765464]">
                        Tanggal Transaksi
                    </label>

                    <input type="date" name="tanggal_transaksi"
                        id="tanggal_transaksi"
                        value="{{ old('tanggal_transaksi', date('Y-m-d')) }}"
                        required
                        class="block w-full rounded-xl border border-[#efd3df] bg-[#fffafd] p-3 text-sm text-[#57434c] focus:border-[#bd6688] focus:ring-[#bd6688]">

                    @error('tanggal_transaksi')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Keterangan --}}
                <div>
                    <label for="keterangan"
                        class="mb-2 block text-sm font-medium text-[#765464]">
                        Keterangan
                    </label>

                    <textarea name="keterangan" id="keterangan" rows="3"
                        placeholder="Tambahkan keterangan jika ada"
                        class="block w-full rounded-xl border border-[#efd3df] bg-[#fffafd] p-3 text-sm text-[#57434c] placeholder-[#c3aab5] focus:border-[#bd6688] focus:ring-[#bd6688]">{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="flex flex-col gap-3 border-t border-[#f5e5eb] pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('transaksi.index') }}"
                        class="rounded-xl border border-[#efd3df] px-5 py-3 text-center text-sm font-medium text-[#9b7888] transition hover:bg-[#fff5f8]">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-xl bg-[#bd6688] px-6 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-[#a95376] focus:outline-none focus:ring-4 focus:ring-[#f3d5e1]">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
