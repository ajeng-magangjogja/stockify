<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Laporan | Stockify</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen w-full px-3 py-5 md:ml-[255px] md:w-[calc(100%-255px)] md:px-5 lg:px-7">

        <!-- HEADER -->
        <div class="mb-6 flex items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-[#BD6688] md:text-2xl">
                    Laporan Stockify
                </h1>
                <p class="mt-1 text-xs text-[#927987] md:text-sm">
                    Ringkasan dan riwayat aktivitas persediaan barang.
                </p>
            </div>

            <!-- DROPDOWN PENGGUNA -->
            <div class="relative shrink-0">
                <button id="userDropdownButton"
                    data-dropdown-toggle="userDropdown"
                    data-dropdown-placement="bottom-end"
                    type="button"
                    class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-xs font-semibold text-[#A95778] shadow-sm hover:bg-[#FCE4EC]">
                    👤 {{ ucfirst(auth()->user()->role) }}
                    <span>⌄</span>
                </button>

                <div id="userDropdown"
                    class="z-50 hidden w-64 rounded-xl border border-[#f0dce4] bg-white p-3 shadow-lg">

                    <p class="mb-2 text-xs font-bold text-[#A95778]">
                        Daftar Akun Pengguna
                    </p>

                    @php
                        $roleUsers = \App\Models\User::orderBy('id')->get()->groupBy('role');
                    @endphp

                    @foreach([
                        'admin' => 'Admin',
                        'manager' => 'Manager',
                        'staff' => 'Staff',
                        'server' => 'Server'
                    ] as $role => $label)

                        <div class="border-b border-[#f5e5eb] py-2 last:border-0">
                            <p class="mb-1 text-[10px] font-bold uppercase text-[#a68b98]">
                                {{ $label }}
                            </p>

                            @forelse($roleUsers->get($role, collect()) as $account)
                                <form action="{{ route('account.switch', $account->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Beralih ke akun {{ $account->name }}?')">
                                    @csrf

                                    <button type="submit"
                                        @disabled($account->id === auth()->id())
                                        class="w-full rounded-md px-2 py-2 text-left text-xs
                                        {{ $account->id === auth()->id()
                                            ? 'bg-[#FCE4EC] font-semibold text-[#A95778]'
                                            : 'text-[#765464] hover:bg-[#fff5f8]' }}">
                                        {{ $account->name }}

                                        @if($account->id === auth()->id())
                                            <span class="float-right">✓ Aktif</span>
                                        @else
                                            <span class="float-right">→</span>
                                        @endif
                                    </button>
                                </form>
                            @empty
                                <p class="text-xs text-[#a68b98]">Belum ada akun.</p>
                            @endforelse
                        </div>
                    @endforeach

                    @if(in_array(auth()->user()->role, ['admin', 'server']))
                        <a href="{{ route('users.index') }}"
                            class="mt-2 block rounded-lg bg-[#BD6688] px-3 py-2 text-center text-xs font-semibold text-white hover:bg-[#a65377]">
                            Edit Manajemen Pengguna
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- RINGKASAN DAN GRAFIK -->
        <div class="mb-6 grid grid-cols-2 items-stretch gap-3">

            <!-- KOLOM KIRI -->
            <div class="flex min-w-0 flex-col gap-3">

                <div class="grid grid-cols-2 gap-2">
                    <div class="rounded-xl border border-[#f8e1ea] bg-gradient-to-br from-white to-[#fff0f5] p-3 text-center shadow-sm">
                        <p class="mb-2 text-[10px] text-[#927987] sm:text-xs">
                            Total Barang Masuk
                        </p>
                        <h2 class="text-xl font-bold text-[#BD6688] sm:text-2xl">
                            {{ number_format($totalMasuk) }}
                        </h2>
                    </div>

                    <div class="rounded-xl border border-[#f8e1ea] bg-gradient-to-br from-white to-[#fff0f5] p-3 text-center shadow-sm">
                        <p class="mb-2 text-[10px] text-[#927987] sm:text-xs">
                            Total Barang Keluar
                        </p>
                        <h2 class="text-xl font-bold text-[#BD6688] sm:text-2xl">
                            {{ number_format($totalKeluar) }}
                        </h2>
                    </div>
                </div>

                <div class="rounded-xl border border-[#f8e1ea] bg-gradient-to-br from-white to-[#fff0f5] p-4 text-center shadow-sm">
                    <p class="mb-2 text-xs text-[#927987]">
                        Total Jenis Barang
                    </p>
                    <h2 class="text-2xl font-bold text-[#BD6688]">
                        {{ number_format($totalProduk) }}
                    </h2>
                </div>

                <!-- FILTER PERIODE -->
                <div class="flex flex-1 flex-col justify-center rounded-xl border border-[#f8e1ea] bg-white p-3 shadow-sm">
                    <h2 class="mb-3 border-b border-[#f5e5eb] pb-2 text-center text-sm font-semibold text-[#BD6688]">
                        Filter Periode Laporan
                    </h2>

                    <form action="{{ route('laporan.index') }}" method="GET">
                        <div class="grid grid-cols-2 gap-2">
                            <div class="min-w-0">
                                <label class="mb-1 block text-[10px] text-[#927987] sm:text-xs">
                                    Tanggal Mulai
                                </label>
                                <input type="date" name="tanggal_mulai"
                                    value="{{ $tanggalMulai }}"
                                    class="w-full min-w-0 rounded-lg border border-[#e8c5d4] bg-[#fffafd] px-2 py-2 text-[10px] text-[#765464] focus:border-[#BD6688] focus:ring-[#BD6688] sm:text-xs">
                            </div>

                            <div class="min-w-0">
                                <label class="mb-1 block text-[10px] text-[#927987] sm:text-xs">
                                    Tanggal Akhir
                                </label>
                                <input type="date" name="tanggal_akhir"
                                    value="{{ $tanggalAkhir }}"
                                    class="w-full min-w-0 rounded-lg border border-[#e8c5d4] bg-[#fffafd] px-2 py-2 text-[10px] text-[#765464] focus:border-[#BD6688] focus:ring-[#BD6688] sm:text-xs">
                            </div>
                        </div>

                        <div class="mt-3 flex justify-center gap-2">
                            <button type="submit"
                                class="rounded-lg bg-[#BD6688] px-3 py-2 text-[10px] font-semibold text-white hover:bg-[#a65377] sm:text-xs">
                                Tampilkan
                            </button>

                            <a href="{{ route('laporan.index') }}"
                                class="rounded-lg bg-[#fce6ee] px-3 py-2 text-[10px] font-semibold text-[#BD6688] hover:bg-[#f7d6e3] sm:text-xs">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- KOLOM KANAN: GRAFIK -->
            <div class="min-w-0 rounded-xl border border-[#f8e1ea] bg-white p-3 shadow-sm sm:p-4">
                <h2 class="mb-3 border-b border-[#f5e5eb] pb-2 text-xs font-semibold text-[#BD6688] sm:text-sm">
                    Grafik Barang Masuk dan Keluar
                </h2>

                <div class="relative h-[260px] w-full sm:h-[320px]">
                    <canvas id="grafikTransaksi"></canvas>
                </div>
            </div>
        </div>

        <!-- RIWAYAT TRANSAKSI -->
        <div class="mb-5 min-w-0 rounded-xl border border-[#f8e1ea] bg-white p-3 shadow-sm sm:p-4">

            <div class="mb-4 flex items-center justify-between gap-2">
                <h2 class="text-sm font-semibold text-[#BD6688] sm:text-base">
                    Riwayat Transaksi
                </h2>

                <div class="flex shrink-0 items-center gap-1.5">
                    <a href="{{ route('laporan.export', request()->query()) }}"
                        class="rounded-lg bg-[#BD6688] px-2 py-2 text-[9px] font-semibold text-white hover:bg-[#a65377] sm:px-3 sm:text-xs">
                        📥 Excel
                    </a>

                    <a href="{{ route('laporan.pdf', request()->query()) }}"
                        class="rounded-lg bg-[#BD6688] px-2 py-2 text-[9px] font-semibold text-white hover:bg-[#a65377] sm:px-3 sm:text-xs">
                        📄 PDF
                    </a>

                    <button id="filterButton"
                        data-dropdown-toggle="filterPopup"
                        data-dropdown-placement="bottom-end"
                        type="button"
                        class="rounded-lg bg-[#FCE4EC] px-2.5 py-2 text-xs text-[#A95778] hover:bg-[#f7d6e3]">
                        📅
                    </button>
                </div>
            </div>

            <!-- FILTER POPUP -->
            <div id="filterPopup"
                class="z-50 hidden w-64 rounded-xl border border-[#f0d3df] bg-white p-4 shadow-lg">

                <form action="{{ route('laporan.index') }}" method="GET" class="space-y-3">
                    <div>
                        <label class="mb-1 block text-xs text-[#927987]">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai"
                            value="{{ $tanggalMulai }}"
                            class="w-full rounded-lg border border-[#e8c5d4] px-2 py-2 text-xs text-[#765464] focus:border-[#BD6688] focus:ring-[#BD6688]">
                    </div>

                    <div>
                        <label class="mb-1 block text-xs text-[#927987]">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir"
                            value="{{ $tanggalAkhir }}"
                            class="w-full rounded-lg border border-[#e8c5d4] px-2 py-2 text-xs text-[#765464] focus:border-[#BD6688] focus:ring-[#BD6688]">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                            class="flex-1 rounded-lg bg-[#BD6688] px-3 py-2 text-xs font-semibold text-white hover:bg-[#a65377]">
                            Tampilkan
                        </button>

                        <a href="{{ route('laporan.index') }}"
                            class="flex-1 rounded-lg bg-[#fce6ee] px-3 py-2 text-center text-xs font-semibold text-[#BD6688]">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- TABEL RIWAYAT -->
            <div class="w-full overflow-hidden rounded-lg">
                <table class="w-full border-collapse text-left text-[9px] sm:text-[10px] lg:text-[11px]">
                    <thead class="bg-[#fce6ee] text-[#9d5472]">
                        <tr>
                            <th class="whitespace-nowrap px-1 py-3 font-semibold">No</th>
                            <th class="whitespace-nowrap px-1 py-3 font-semibold">Kode Transaksi</th>
                            <th class="whitespace-nowrap px-1 py-3 font-semibold">Nama Barang</th>
                            <th class="whitespace-nowrap px-1 py-3 font-semibold">Jenis</th>
                            <th class="whitespace-nowrap px-1 py-3 font-semibold">Jumlah</th>
                            <th class="whitespace-nowrap px-1 py-3 font-semibold">Tanggal</th>
                            <th class="whitespace-nowrap px-1 py-3 font-semibold">Pengguna</th>
                            <th class="whitespace-nowrap px-1 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#f5e5eb]">
                        @forelse($transaksis as $transaksi)
                            <tr class="hover:bg-[#fff5f8]">
                                <td class="whitespace-nowrap px-1 py-3">{{ $loop->iteration }}</td>
                                <td class="whitespace-nowrap px-1 py-3">{{ $transaksi->kode_transaksi }}</td>
                                <td class="whitespace-nowrap px-1 py-3">{{ $transaksi->produk->nama_produk ?? '-' }}</td>
                                <td class="whitespace-nowrap px-1 py-3">{{ ucfirst($transaksi->jenis_transaksi) }}</td>
                                <td class="whitespace-nowrap px-1 py-3">{{ $transaksi->jumlah }}</td>
                                <td class="whitespace-nowrap px-1 py-3">{{ date('d/m/Y', strtotime($transaksi->tanggal_transaksi)) }}</td>
                                <td class="whitespace-nowrap px-1 py-3">{{ $transaksi->user->name ?? '-' }}</td>
                                <td class="whitespace-nowrap px-1 py-3">
                                    <span class="inline-block rounded-full bg-[#f9d6e3] px-1.5 py-1 text-[8px] font-semibold text-[#a13d65] sm:text-[9px]">
                                        {{ ucfirst($transaksi->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-2 py-6 text-center text-xs text-[#927987]">
                                    Belum ada data transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- DAFTAR STOK MENIPIS -->
        <div class="min-w-0 rounded-xl border border-[#f8e1ea] bg-white p-3 shadow-sm sm:p-4">

            <h2 class="mb-4 border-b border-[#f5e5eb] pb-3 text-sm font-semibold text-[#BD6688] sm:text-base">
                ⚠️ Daftar Stok Menipis
            </h2>

            <div class="w-full overflow-hidden rounded-lg">
                <table class="w-full border-collapse text-left text-[9px] sm:text-[10px] lg:text-[11px]">
                    <thead class="bg-[#fce6ee] text-[#9d5472]">
                        <tr>
                            <th class="whitespace-nowrap px-1.5 py-3 font-semibold">No</th>
                            <th class="whitespace-nowrap px-1.5 py-3 font-semibold">Kode Barang</th>
                            <th class="whitespace-nowrap px-1.5 py-3 font-semibold">Nama Barang</th>
                            <th class="whitespace-nowrap px-1.5 py-3 font-semibold">Stok Saat Ini</th>
                            <th class="whitespace-nowrap px-1.5 py-3 font-semibold">Stok Minimum</th>
                            <th class="whitespace-nowrap px-1.5 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#f5e5eb]">
                        @forelse($stokMenipis as $produk)
                            <tr class="hover:bg-[#fff5f8]">
                                <td class="whitespace-nowrap px-1.5 py-3">{{ $loop->iteration }}</td>
                                <td class="whitespace-nowrap px-1.5 py-3">{{ $produk->kode_produk }}</td>
                                <td class="whitespace-nowrap px-1.5 py-3">{{ $produk->nama_produk }}</td>
                                <td class="whitespace-nowrap px-1.5 py-3">{{ $produk->stok }}</td>
                                <td class="whitespace-nowrap px-1.5 py-3">{{ $produk->stok_minimum }}</td>
                                <td class="whitespace-nowrap px-1.5 py-3">
                                    <span class="inline-block rounded-full bg-[#f9d6e3] px-1.5 py-1 text-[8px] font-semibold text-[#a13d65] sm:text-[9px]">
                                        Stok Menipis
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-2 py-6 text-center text-xs text-[#927987]">
                                    Tidak ada barang dengan stok menipis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- CHART.JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('grafikTransaksi');

        new Chart(ctx, {
            type: 'bar',

            data: {
                labels: ['Barang Masuk', 'Barang Keluar'],

                datasets: [{
                    label: 'Jumlah Barang',
                    data: [
                        @json($totalMasuk),
                        @json($totalKeluar)
                    ],
                    backgroundColor: [
                        '#D98EAA',
                        '#C97898'
                    ],
                    borderRadius: 8,
                    barThickness: 45
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
