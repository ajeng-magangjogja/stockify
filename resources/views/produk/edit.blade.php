<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Edit Barang | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">

        {{-- Header --}}
        <header class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#a95778] md:text-3xl">
                    Edit Barang
                </h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Perbarui informasi barang Stockify.
                </p>
            </div>

            {{-- Dropdown Pengguna --}}
            <div class="relative">
                <button id="userDropdownButton"
                    data-dropdown-toggle="userDropdown"
                    data-dropdown-placement="bottom-end"
                    type="button"
                    class="inline-flex items-center gap-2 rounded-xl border border-[#f2dce5] bg-white px-4 py-3 text-sm font-semibold text-[#a95778] shadow-sm transition hover:bg-[#fff0f5] focus:outline-none focus:ring-4 focus:ring-[#f5dce6]">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#fce4ec]">👤</span>
                    {{ ucfirst(auth()->user()->role) }}
                    <span>⌄</span>
                </button>

                <div id="userDropdown"
                    class="z-50 hidden w-72 divide-y divide-[#f5e5eb] rounded-xl border border-[#f2dce5] bg-white shadow-xl">

                    <div class="px-4 py-3">
                        <p class="text-sm font-semibold text-[#a95778]">Daftar Akun Pengguna</p>
                        <p class="mt-1 truncate text-xs text-[#a68b98]">{{ auth()->user()->name }}</p>
                    </div>

                    @php
                        $roleUsers = \App\Models\User::orderBy('id')->get()->groupBy('role');
                    @endphp

                    <div class="max-h-80 overflow-y-auto p-2">
                        @foreach(['server' => 'Server', 'admin' => 'Admin', 'manager' => 'Manager', 'staff' => 'Staff'] as $role => $label)
                            <div class="border-b border-[#f7eaf0] px-2 py-2 last:border-0">
                                <p class="mb-2 text-[11px] font-bold uppercase tracking-wide text-[#b18b9d]">{{ $label }}</p>

                                @forelse($roleUsers->get($role, collect()) as $account)
                                    <form action="{{ route('account.switch', $account->id) }}" method="POST"
                                        onsubmit="return confirm('Beralih ke akun {{ $account->name }}?')">
                                        @csrf
                                        <button type="submit"
                                            @disabled($account->id === auth()->id())
                                            class="mb-1 flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-xs transition {{ $account->id === auth()->id() ? 'bg-[#fce4ec] font-semibold text-[#a95778]' : 'text-[#765464] hover:bg-[#fff3f7]' }}">
                                            <span>{{ $account->name }}</span>
                                            <span>{{ $account->id === auth()->id() ? '✓ Aktif' : '→' }}</span>
                                        </button>
                                    </form>
                                @empty
                                    <p class="px-3 py-1 text-xs text-[#b49aa6]">Belum ada akun.</p>
                                @endforelse
                            </div>
                        @endforeach
                    </div>

                    @if(in_array(auth()->user()->role, ['admin', 'server']))
                        <div class="p-3">
                            <a href="{{ route('users.index') }}"
                                class="block rounded-lg bg-[#bd6688] px-3 py-2.5 text-center text-xs font-semibold text-white transition hover:bg-[#a95778]">
                                Edit Manajemen Pengguna
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </header>

        {{-- Tombol Kembali --}}
        <a href="{{ route('produk.index') }}"
            class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-[#bd6688] transition hover:text-[#a95778]">
            ← Kembali ke Data Barang
        </a>

        {{-- Form Edit --}}
        <section class="max-w-4xl rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm md:p-7">

            <div class="mb-6 border-b border-[#f7eaf0] pb-4">
                <h2 class="text-base font-bold text-[#a95778]">Informasi Barang</h2>
                <p class="mt-1 text-xs text-[#b49aa6]">
                    Silakan perbarui data barang pada formulir berikut.
                </p>
            </div>

            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('produk.update', $produk->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label for="kode_produk" class="mb-2 block text-sm font-semibold text-[#765464]">Kode Barang</label>
                        <input id="kode_produk" type="text" name="kode_produk"
                            value="{{ old('kode_produk', $produk->kode_produk) }}" required
                            class="block w-full rounded-lg border border-[#eccbd8] bg-[#fffafd] p-3 text-sm text-[#765464] outline-none transition focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100">
                    </div>

                    <div>
                        <label for="nama_produk" class="mb-2 block text-sm font-semibold text-[#765464]">Nama Barang</label>
                        <input id="nama_produk" type="text" name="nama_produk"
                            value="{{ old('nama_produk', $produk->nama_produk) }}" required
                            class="block w-full rounded-lg border border-[#eccbd8] bg-[#fffafd] p-3 text-sm text-[#765464] outline-none transition focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100">
                    </div>

                    <div>
                        <label for="kategori_id" class="mb-2 block text-sm font-semibold text-[#765464]">Kategori</label>
                        <select id="kategori_id" name="kategori_id" required
                            class="block w-full rounded-lg border border-[#eccbd8] bg-[#fffafd] p-3 text-sm text-[#765464] outline-none transition focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100">
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="stok" class="mb-2 block text-sm font-semibold text-[#765464]">Stok</label>
                        <input id="stok" type="number" name="stok" min="0"
                            value="{{ old('stok', $produk->stok) }}" required
                            class="block w-full rounded-lg border border-[#eccbd8] bg-[#fffafd] p-3 text-sm text-[#765464] outline-none transition focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100">
                    </div>

                    <div>
                        <label for="stok_minimum" class="mb-2 block text-sm font-semibold text-[#765464]">Stok Minimum</label>
                        <input id="stok_minimum" type="number" name="stok_minimum" min="0"
                            value="{{ old('stok_minimum', $produk->stok_minimum) }}" required
                            class="block w-full rounded-lg border border-[#eccbd8] bg-[#fffafd] p-3 text-sm text-[#765464] outline-none transition focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100">
                    </div>

                    <div>
                        <label for="satuan" class="mb-2 block text-sm font-semibold text-[#765464]">Satuan</label>
                        <input id="satuan" type="text" name="satuan"
                            value="{{ old('satuan', $produk->satuan) }}" required
                            class="block w-full rounded-lg border border-[#eccbd8] bg-[#fffafd] p-3 text-sm text-[#765464] outline-none transition focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100">
                    </div>

                    <div>
                        <label for="harga" class="mb-2 block text-sm font-semibold text-[#765464]">Harga</label>
                        <input id="harga" type="number" name="harga" min="0" step="0.01"
                            value="{{ old('harga', $produk->harga) }}" required
                            class="block w-full rounded-lg border border-[#eccbd8] bg-[#fffafd] p-3 text-sm text-[#765464] outline-none transition focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100">
                    </div>

                    <div>
                        <label for="ukuran" class="mb-2 block text-sm font-semibold text-[#765464]">Ukuran</label>
                        <input id="ukuran" type="text" name="ukuran"
                            value="{{ old('ukuran', $produk->ukuran) }}"
                            placeholder="Contoh: S, M, L, XL"
                            class="block w-full rounded-lg border border-[#eccbd8] bg-[#fffafd] p-3 text-sm text-[#765464] outline-none transition focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100">
                    </div>

                    <div>
                        <label for="warna" class="mb-2 block text-sm font-semibold text-[#765464]">Warna</label>
                        <input id="warna" type="text" name="warna"
                            value="{{ old('warna', $produk->warna) }}"
                            placeholder="Contoh: Merah, Hitam, Putih"
                            class="block w-full rounded-lg border border-[#eccbd8] bg-[#fffafd] p-3 text-sm text-[#765464] outline-none transition focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100">
                    </div>

                    <div>
                        <label for="berat" class="mb-2 block text-sm font-semibold text-[#765464]">Berat</label>
                        <input id="berat" type="number" name="berat" min="0" step="0.01"
                            value="{{ old('berat', $produk->berat) }}"
                            placeholder="Masukkan berat"
                            class="block w-full rounded-lg border border-[#eccbd8] bg-[#fffafd] p-3 text-sm text-[#765464] outline-none transition focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100">
                    </div>

                </div>

                <div class="mt-7 flex flex-wrap gap-3 border-t border-[#f7eaf0] pt-5">
                    <button type="submit"
                        class="rounded-lg bg-[#bd6688] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#a95778] focus:outline-none focus:ring-4 focus:ring-pink-200">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('produk.index') }}"
                        class="rounded-lg border border-[#eccbd8] bg-white px-6 py-3 text-sm font-semibold text-[#a95778] transition hover:bg-[#fff3f7]">
                        Batal
                    </a>
                </div>

            </form>
        </section>

        <footer class="py-8 text-center text-xs text-[#b49aa6]">
            © 2026 STOCKIFY. All Rights Reserved. ♡
        </footer>

    </main>
</body>
</html>
