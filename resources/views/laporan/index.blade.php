<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan | Stockify</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            color: #5c4350;
        }


        .main {
            margin-left: 255px;
            padding: 30px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            color: #BD6688;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header p {
            color: #927987;
            font-size: 14px;
        }

         {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: linear-gradient(135deg, #ffffff, #fff0f5);
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(190, 102, 136, 0.10);
            border: 1px solid #f8e1ea;
            transition: 0.3s;
            text-align: center;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 7px 18px rgba(190, 102, 136, 0.16);
        }

        .card p {
            color: #927987;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .card h2 {
            color: #BD6688;
            font-size: 30px;
            font-weight: bold;
        }

        .section {
            background: white;
            padding: 23px;
            border-radius: 13px;.cards
            box-shadow: 0 3px 12px rgba(190, 102, 136, 0.08);
        }

       .section h2 {
            color: #BD6688;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .riwayat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .riwayat-header h2 {
            margin-bottom: 0;
        }

        .export-button {
            background: #BD6688;
            color: white;
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .export-button:hover {
            background: #a65377;
            transform: translateY(-2px);
        }

       .filter-popup {
    display: none;
    position: absolute;
    top: 65px;
    right: 20px;
    z-index: 1000;
    background: #fff5f8;
    padding: 15px;
    border: 1px solid #f0d3df;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(120, 70, 90, 0.18);
    max-width: 350px;
}

        .filter-popup.show {
            display: block;
        }

        .filter-popup form {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-popup label {
            font-size: 12px;
            color: #927987;
        }

        .filter-popup input {
            padding: 7px;
            border: 1px solid #edc5d4;
            border-radius: 7px;
            font-size: 12px;
        }

        .filter-actions {
            display: flex;
            gap: 8px;
            margin-top: 5px;
        }

        .filter-actions button,
        .filter-actions a {
            padding: 8px 13px;
            border: none;
            border-radius: 7px;
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
        }

        .filter-actions button {
            background: #BD6688;
            color: white;
        }

        .filter-actions a {
            background: #fce6ee;
            color: #BD6688;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .section + .section {
            margin-top: 25px;
        }

        .section .table-wrapper {
            border-radius: 10px;
            overflow-x: auto;
        }

        .section h2 {
            padding-bottom: 12px;
            border-bottom: 1px solid #f5e5eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 750px;
        }

        th {
            background: #fce6ee;
            color: #9d5472;
            padding: 15px 14px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #f5e5eb;
            font-size: 13px;
            color: #6f5662;
        }

        tbody tr {
            transition: background 0.2s ease;
        }

        tbody tr:hover {
            background: #fff5f8;
        }

        .status {
            color: #a13d65;
            background: #f9d6e3;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            color: #927987;
            padding: 25px;
        }

        .logout {
            width: 100%;
            border: none;
            background: transparent;
            color: white;
            text-align: left;
            padding: 13px;
            font-size: 14px;
            cursor: pointer;
        }

        .logout:hover {
            background: white;
            color: #BD6688;
            border-radius: 9px;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
        .sidebar a span {
            display: inline-flex;
            width: 18px;
            min-width: 18px;
            justify-content: center;
            align-items: center;
        }
        input[type="date"]:focus,
        input[type="date"]:focus-visible,
        input[type="date"]:active {
            outline: 0 !important;
            border: 1px solid #e8c5d4 !important;
            box-shadow: none !important;
        }
 .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 10px 18px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(190, 120, 150, 0.08);
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #f5d1df;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #b45f81;
            font-weight: bold;
        }

        .profile-info strong {
            color: #96536f;
            font-size: 13px;
        }

        .profile-info small {
            display: block;
            color: #b49aa6;
            font-size: 11px;
            margin-top: 3px;
        }            </style>
</head>

<body>
    @include('partials.akses-alert')
    @include('partials.sidebar')

    <div class="main">

        <div class="header" style="display:flex; justify-content:space-between; align-items:center;">

    <div>
        <h1>Laporan Stockify</h1>
        <p>Ringkasan dan riwayat aktivitas persediaan barang.</p>
    </div>

    <div class="profile">
<div style="position: relative; display: inline-block;">

    <button type="button"
        onclick="document.getElementById('userDropdown').style.display =
        document.getElementById('userDropdown').style.display === 'block'
        ? 'none' : 'block';"
        style="
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            background: #FCE4EC;
            color: #A95778;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        ">
        👤 {{ ucfirst(auth()->user()->role) }}
<span>⌄</span>
    </button>

    <div id="userDropdown"
        style="
            display: none;
            position: absolute;
            top: 48px;
            right: 0;
            width: 250px;
            max-height: 400px;
            overflow-y: auto;
            background: white;
            border: 1px solid #f0dce4;
            border-radius: 10px;
            padding: 14px;
            box-shadow: 0 5px 18px rgba(189,102,136,0.15);
            z-index: 2000;
        ">

        <p style="font-size: 13px; font-weight: bold;
                  color: #A95778; margin-bottom: 12px;">
            Daftar Akun Pengguna
        </p>

        @php
            $roleUsers = \App\Models\User::orderBy('id')
                ->get()
                ->groupBy('role');
        @endphp

        @foreach(['admin' => 'Admin', 'manager' => 'Manager', 'staff' => 'Staff'] as $role => $label)

            <div style="
                padding: 10px 5px;
                border-bottom: 1px solid #f5e5eb;
            ">

                <p style="
                    font-size: 11px;
                    color: #a68b98;
                    margin-bottom: 6px;
                    font-weight: bold;
                ">
                    {{ $label }}
                </p>

                @forelse($roleUsers->get($role, collect()) as $account)

                    <form action="{{ route('account.switch', $account->id) }}"
                          method="POST"
                          onsubmit="return confirm('Beralih ke akun {{ $account->name }}?')">

                        @csrf

                        <button type="submit"
                            @if($account->id === auth()->id()) disabled @endif
                            style="
                                width: 100%;
                                padding: 8px;
                                text-align: left;
                                border: none;
                                border-radius: 6px;
                                background: {{ $account->id === auth()->id() ? '#FCE4EC' : 'white' }};
                                color: #765464;
                                cursor: {{ $account->id === auth()->id() ? 'default' : 'pointer' }};
                                font-size: 12px;
                            ">

                            {{ $account->name }}

                            @if($account->id === auth()->id())
                                ✓ Aktif
                            @else
                                →
                            @endif

                        </button>

                    </form>

                @empty

                    <p style="font-size: 12px; color: #a68b98;">
                        Belum ada akun.
                    </p>

                @endforelse

            </div>

        @endforeach

        @if(in_array(auth()->user()->role, ['admin', 'server']))
            <a href="{{ route('users.index') }}"
                style="
                    display: block;
                    margin-top: 13px;
                    padding: 10px;
                    background: #BD6688;
                    color: white;
                    text-align: center;
                    text-decoration: none;
                    border-radius: 7px;
                    font-size: 12px;
                    font-weight: bold;
                ">
                Edit Manajemen Pengguna
            </a>
        @endif

    </div>
</div>
    </div>
        </div>

</div>


<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; align-items: stretch;">

    <!-- KOLOM KIRI -->
    <div style="display: flex; flex-direction: column; gap: 18px;">

        <!-- TOTAL BARANG MASUK DAN KELUAR -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">

            <div class="card">
                <p>Total Barang Masuk</p>
                <h2>{{ number_format($totalMasuk) }}</h2>
            </div>

            <div class="card">
                <p>Total Barang Keluar</p>
                <h2>{{ number_format($totalKeluar) }}</h2>
            </div>

        </div>

        <!-- TOTAL JENIS BARANG -->
        <div class="card">
            <p>Total Jenis Barang</p>
            <h2>{{ number_format($totalProduk) }}</h2>
        </div>

        <!-- FILTER LAPORAN -->
        <div class="section" style="flex: 1; text-align: center;">
            <h2>Filter Periode Laporan</h2>

            <form action="{{ route('laporan.index') }}" method="GET">

                <div style="display: flex; gap: 15px; justify-content: center;">

                    <div>
                        <label style="display: inline-block; margin-bottom: 10px;">
                            Tanggal Mulai
                        </label><br>

                        <input type="date" name="tanggal_mulai"
                            value="{{ $tanggalMulai }}"
                            style="width: 45px; height: 42px; padding: 8px; margin-bottom: 10px;
                            border: 1px solid #e8c5d4; border-radius: 8px;
                            cursor: pointer; color: transparent;">
                    </div>

                    <div>
                        <label style="display: inline-block; margin-bottom: 10px;">
                            Tanggal Akhir
                        </label><br>

                        <input type="date" name="tanggal_akhir"
                            value="{{ $tanggalAkhir }}"
                            style="width: 45px; height: 42px; padding: 8px;
                            border: 1px solid #e8c5d4; border-radius: 8px;
                            cursor: pointer; color: transparent;">
                    </div>

                </div>

                <div style="display: flex; gap: 10px; margin-top: 5px; justify-content: center;">

                    <button type="submit"
                        style="background: #BD6688; color: white; border: none;
                        padding: 10px 15px; border-radius: 8px; cursor: pointer;">
                        Tampilkan
                    </button>

                    <a href="{{ route('laporan.index') }}"
                        style="background: #eee; color: #765464;
                        padding: 10px 15px; border-radius: 8px;
                        text-decoration: none;">
                        Reset
                    </a>

                </div>

            </form>
        </div>

    </div>

    <!-- KOLOM KANAN: GRAFIK -->
    <div class="section" style="margin-bottom: 0; min-width: 0;">
        <h2>Grafik Barang Masuk dan Keluar</h2>

        <div style="width: 100%; height: 350px;">
            <canvas id="grafikTransaksi"></canvas>
        </div>
    </div>

</div>


        <div class="section" style="position: relative;">
    <div class="riwayat-header">
    <h2>Riwayat Transaksi</h2>

    <div style="display: flex; gap: 10px; align-items: center;">
        <a href="{{ route('laporan.export', request()->query()) }}"
           class="export-button">
            📥 Export Excel
        </a>

        <a href="{{ route('laporan.pdf', request()->query()) }}"
   class="export-button">
    📄 Export PDF
</a>

        <button type="button" class="calendar-button"
            onclick="toggleFilter()">
            📅
        </button>
    </div>
</div>

<div class="filter-popup" id="filterPopup">
   <form action="{{ route('laporan.index') }}" method="GET"
      style="display: flex; flex-direction: column; gap: 12px; align-items: flex-start;">

    <div style="display: flex; gap: 15px;">

        <div>
            <label>Tanggal Mulai</label><br>
            <input type="date" name="tanggal_mulai"
                   value="{{ $tanggalMulai }}"
                   style="width: 45px; height: 42px; padding: 8px;
                          border: 1px solid #e8c5d4; border-radius: 8px;
                          cursor: pointer; color: transparent;">
        </div>

        <div>
            <label>Tanggal Akhir</label><br>
            <input type="date" name="tanggal_akhir"
                   value="{{ $tanggalAkhir }}"
                   style="width: 45px; height: 42px; padding: 8px;
                          border: 1px solid #e8c5d4; border-radius: 8px;
                          cursor: pointer; color: transparent;">
        </div>

    </div>

    <div style="display: flex; gap: 10px; margin-top: 5px;">
    <button type="submit"
            style="background: #BD6688; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">
        Tampilkan
    </button>

    <a href="{{ route('laporan.index') }}"
       style="background: #eee; color: #765464; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
        Reset
    </a>
</div>

</form>
</div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Nama Barang</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Pengguna</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksis as $transaksi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $transaksi->kode_transaksi }}</td>
                                <td>{{ $transaksi->produk->nama_produk ?? '-' }}</td>
                                <td>{{ ucfirst($transaksi->jenis_transaksi) }}</td>
                                <td>{{ $transaksi->jumlah }}</td>
                                <td>{{ date('d/m/Y', strtotime($transaksi->tanggal_transaksi)) }}</td>
                                <td>{{ $transaksi->user->name ?? '-' }}</td>
                                <td>
                                    <span class="status">
                                        {{ ucfirst($transaksi->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty">
                                    Belum ada data transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

<div class="section" style="margin-top: 25px;">
    <h2>⚠️ Daftar Stok Menipis</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Stok Saat Ini</th>
                    <th>Stok Minimum</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($stokMenipis as $produk)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $produk->kode_produk }}</td>
                        <td>{{ $produk->nama_produk }}</td>
                        <td>{{ $produk->stok }}</td>
                        <td>{{ $produk->stok_minimum }}</td>
                        <td>
                            <span class="status">Stok Menipis</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Tidak ada barang dengan stok menipis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

    </div>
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
                barThickness: 65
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

<script>
    function toggleFilter() {
        const popup = document.getElementById('filterPopup');
        popup.classList.toggle('show');
    }
</script>

</body>
</html>
