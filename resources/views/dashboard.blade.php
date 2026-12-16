<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Dashboard | STOCKIFY</title>
</head>
<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">
    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen px-5 py-7 md:ml-[255px] md:px-8 lg:px-10">
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#a95778] md:text-3xl">Dashboard</h1>
                <p class="mt-1 text-sm text-[#a68b98]">Ringkasan informasi persediaan barang Stockify.</p>
            </div>

            <div class="relative">
                <button id="userDropdownButton" data-dropdown-toggle="userDropdown"
                    data-dropdown-placement="bottom-end"
                    class="inline-flex items-center gap-2 rounded-xl border border-[#f2dce5] bg-white px-4 py-3 text-sm font-semibold text-[#a95778] shadow-sm transition hover:bg-[#fff0f5] focus:outline-none focus:ring-4 focus:ring-[#f5dce6]"
                    type="button">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#fce4ec]">👤</span>
                    <span>{{ ucfirst(auth()->user()->role) }}</span>
                    <svg class="h-3 w-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                    </svg>
                </button>

                <div id="userDropdown" class="z-50 hidden w-72 divide-y divide-[#f5e5eb] rounded-xl border border-[#f2dce5] bg-white shadow-xl">
                    <div class="px-4 py-3">
                        <p class="text-sm font-semibold text-[#a95778]">Daftar Akun Pengguna</p>
                        <p class="mt-1 truncate text-xs text-[#a68b98]">{{ auth()->user()->name }}</p>
                    </div>

                    <div class="max-h-80 overflow-y-auto p-2">
                        @php
                            $roleUsers = \App\Models\User::orderBy('id')->get()->groupBy('role');
                        @endphp

                        @foreach(['server' => 'Server', 'admin' => 'Admin', 'manager' => 'Manager', 'staff' => 'Staff'] as $role => $label)
                            <div class="border-b border-[#f7eaf0] px-2 py-2 last:border-0">
                                <p class="mb-2 text-[11px] font-bold uppercase tracking-wide text-[#b18b9d]">{{ $label }}</p>

                                @forelse($roleUsers->get($role, collect()) as $account)
                                    <form action="{{ route('account.switch', $account->id) }}" method="POST"
                                        onsubmit="return confirm('Beralih ke akun {{ $account->name }}?')">
                                        @csrf
                                        <button type="submit" @if($account->id === auth()->id()) disabled @endif
                                            class="mb-1 flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-xs transition
                                            {{ $account->id === auth()->id() ? 'bg-[#fce4ec] font-semibold text-[#a95778]' : 'text-[#765464] hover:bg-[#fff3f7]' }}">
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

        <section class="mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-[#d98eaa] to-[#edb5c9] p-6 text-white shadow-lg shadow-pink-100 md:p-8">
            <h2 class="text-xl font-bold md:text-2xl">Halo 🌸</h2>
            <p class="mt-2 max-w-2xl text-sm leading-7 text-white/95">
                Selamat datang kembali di Stockify. Kelola persediaan barang dengan lebih mudah, cepat, dan efisien.
            </p>
        </section>

        <section class="mb-8">
            <h3 class="mb-4 text-lg font-bold text-[#a95778]">Ringkasan Persediaan</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#fbe8ef] text-xl">📦</div>
                    <p class="text-sm text-[#a58b97]">Total kategori</p>
                    <p class="mt-1 text-2xl font-bold text-[#bd6f8e]">{{ $totalKategori }}</p>
                </article>

                <article class="rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#fbe8ef] text-xl">🗂️</div>
                    <p class="text-sm text-[#a58b97]">Total barang</p>
                    <p class="mt-1 text-2xl font-bold text-[#bd6f8e]">{{ number_format($totalBarang, 0, ',', '.') }}</p>
                </article>

                <article class="rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#fbe8ef] text-xl">📥</div>
                    <p class="text-sm text-[#a58b97]">Barang Masuk</p>
                    <p class="mt-1 text-2xl font-bold text-[#bd6f8e]">{{ number_format($totalMasuk, 0, ',', '.') }}</p>
                </article>

                <article class="rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#fbe8ef] text-xl">📤</div>
                    <p class="text-sm text-[#a58b97]">Barang Keluar</p>
                    <p class="mt-1 text-2xl font-bold text-[#bd6f8e]">{{ number_format($totalKeluar, 0, ',', '.') }}</p>
                </article>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="overflow-hidden rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm xl:col-span-2 md:p-6">
                <h3 class="mb-5 text-base font-bold text-[#a95778]">📦 Barang Terbaru</h3>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[480px] text-left text-sm text-[#806776]">
                        <thead class="bg-[#fdf0f5] text-xs uppercase tracking-wide text-[#a95778]">
                            <tr>
                                <th scope="col" class="px-4 py-3">No</th>
                                <th scope="col" class="px-4 py-3">Nama Barang</th>
                                <th scope="col" class="px-4 py-3">Kategori</th>
                                <th scope="col" class="px-4 py-3">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangTerbaru as $index => $barang)
                                <tr class="border-b border-[#f7eaf0] bg-white hover:bg-[#fff9fb]">
                                    <td class="px-4 py-3">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 font-medium text-[#765464]">{{ $barang->nama_produk }}</td>
                                    <td class="px-4 py-3">{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $barang->stok }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-sm text-[#b49aa6]">Belum ada data barang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl border border-[#f8e6ed] bg-white p-5 shadow-sm md:p-6">
                <h3 class="mb-5 text-base font-bold text-[#a95778]">⚠️ Stok Menipis</h3>
                <div class="flex items-center justify-between gap-3 border-b border-[#f7eaf0] py-4 text-sm">
                    <span>Belum ada data stok</span>
                    <span class="rounded-full bg-[#fbe0e8] px-3 py-1 text-xs font-semibold text-[#c05f82]">-</span>
                </div>
                <p class="mt-4 text-xs leading-6 text-[#b49aa6]">
                    Informasi stok menipis akan ditampilkan setelah data barang tersedia.
                </p>
            </div>
        </section>

        <footer class="py-8 text-center text-xs text-[#b49aa6]">
            © 2026 STOCKIFY. All Rights Reserved. ♡
        </footer>
    </main>
</body>
</html>
