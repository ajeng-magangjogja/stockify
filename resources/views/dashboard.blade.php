
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | STOCKIFY</title>

    <style> {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #fff5f8;
            color: #765464;
            min-height: 100vh;
            font-size: 13px;
}

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            padding: 20px 20px;
            background: linear-gradient(180deg, #D98EAA, #C97898);
            color: white;
            box-shadow: 3px 0 15px rgba(180, 100, 130, 0.12);
            display: flex;
            flex-direction: column;
        }

        .logo {
            text-align: center;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        .logo span {
            font-size: 30px;
        }

        .menu-title {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.8px;
            margin: 8px 0 7px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 12px;
            margin-bottom: 4px;
            color: white;
            text-decoration: none;
            border-radius: 11px;
            font-size: 13px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: white;
            color: #BD6688;
            transform: translateX(3px);
        }

        .logout-form {
            margin-top: auto;
            width: 100%;
        }

        .logout-button {
            width: 100%;
            padding: 13px 15px;
            border: none;
            background: transparent;
            color: white;
            text-align: left;
            font-size: 14px;
            cursor: pointer;
            border-radius: 11px;
        }

        .logout-button:hover {
            background: white;
            color: #BD6688;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 255px;
            padding: 30px 35px;
        }

        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .header h1 {
            font-size: 27px;
            color: #a95778;
        }

        .header p {
            color: #a68b98;
            font-size: 13px;
            margin-top: 6px;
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
        }

        /* WELCOME */
        .welcome {
            padding: 30px;
            border-radius: 20px;
            background: linear-gradient(120deg, #d98eaa, #edb5c9);
            color: white;
            margin-bottom: 28px;
            box-shadow: 0 7px 20px rgba(195, 111, 145, 0.15);
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 14px;
            line-height: 1.7;
            max-width: 600px;
        }

        /* STATISTICS */
        .section-title {
            color: #a95778;
            font-size: 18px;
            margin-bottom: 17px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 17px;
            box-shadow: 0 4px 15px rgba(190, 120, 150, 0.07);
            border: 1px solid #f8e6ed;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            background: #fbe8ef;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 16px;
        }

        .stat-card p {
            font-size: 13px;
            color: #a58b97;
            margin-bottom: 9px;
        }

        .stat-card h2 {
            font-size: 19px;
            color: #bd6f8e;
        }

        /* CONTENT GRID */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            border-radius: 17px;
            padding: 23px;
            box-shadow: 0 4px 15px rgba(190, 120, 150, 0.07);
            border: 1px solid #f8e6ed;
        }

        .panel h3 {
            color: #a95778;
            font-size: 16px;
            margin-bottom: 20px;
        }

        /* TABLE */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 400px;
        }

        th {
            background: #fdf0f5;
            color: #a95778;
            font-size: 12px;
            text-align: left;
            padding: 13px 12px;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #f7eaf0;
            font-size: 15px;
            color: #806776;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #b49aa6;
        }

        /* STOCK ALERT */
        .stock-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f7eaf0;
            font-size: 13px;
            gap: 10px;
        }

        .stock-item:last-child {
            border-bottom: none;
        }

        .badge {
            background: #fbe0e8;
            color: #c05f82;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 15px;
            white-space: nowrap;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #b49aa6;
            font-size: 15px;
            padding: 28px 0 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 25px 20px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar .logout {
                position: static;
                width: 100%;
            }

            .main {
                margin-left: 0;
            }

            .header {
                flex-wrap: wrap;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>

<link rel="stylesheet" href="{{ asset('css/stockify.css') }}">

</head>

<body>
@include('partials.akses-alert')
    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <span>🌸</span> STOCKIFY
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <a href="/dashboard" class="active">
            <span>⌂</span> Dashboard
        </a>

        <a href="{{ route('produk.index') }}">
            <span>📦</span> Data Barang
        </a>

        <a href="{{ route('kategori.index') }}">
            <span>🗂️</span> Data Kategori
        </a>

         <a href="{{ route('supplier.index') }}">
    <span>🏢</span>
    <span>Data Supplier</span>
</a>

        <a href="{{ route('transaksi.index') }}">
            <span>🔄</span> Transaksi
        </a>

         <a href="{{ route('stock-opname.index') }}">
            <span>📋</span> Stock Opname
        </a>

        <a href="{{ route('laporan.index') }}">
            <span>📊</span> Laporan
        </a>

        <div class="menu-title">AKUN</div>

        <a href="{{ route('profil.index') }}">
            <span>👤</span> Profil
        </a>

        <a href="#" class="logout">
            <span>↪</span> Keluar
        </a>

    </aside>

    <!-- MAIN -->
    <main class="main">

        <!-- HEADER -->
        <header class="header">

            <div>
                <h1>Dashboard</h1>
                <p>Ringkasan informasi persediaan barang Stockify.</p>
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

        </header>

        <!-- WELCOME -->
        <section class="welcome">

            <h2>Halo🌸</h2>

            <p>
                Selamat datang kembali di Stockify.
                Kelola persediaan barang dengan lebih mudah,
                cepat, dan efisien.
            </p>

        </section>

        <!-- STATISTIK -->
        <h3 class="section-title">Ringkasan Persediaan</h3>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <p>Total kategori</p>
                <h2>{{ $totalKategori }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🗂️</div>
                <p>Total barang</p>
                <h2>{{ number_format($totalBarang, 0, ',', '.') }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📥</div>
                <p>Barang Masuk</p>
                <h2>{{ number_format($totalMasuk, 0, ',', '.') }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📤</div>
                <p>Barang Keluar</p>
                <h2>{{ number_format($totalKeluar, 0, ',', '.') }}</h2>
            </div>

        </section>

        <!-- CONTENT -->
        <section class="content-grid">

            <!-- TABEL BARANG -->
            <div class="panel">

                <h3>📦 Barang Terbaru</h3>

                <div class="table-wrapper">

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                            </tr>
                        </thead>

                        <tbody>
    @forelse($barangTerbaru as $index => $barang)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $barang->nama_produk }}</td>
            <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
            <td>{{ $barang->stok }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="empty">
                Belum ada data barang.
            </td>
        </tr>
    @endforelse
</tbody>

                    </table>

                </div>

            </div>

            <!-- STOK MENIPIS -->
            <div class="panel">

                <h3>⚠️ Stok Menipis</h3>

                <div class="stock-item">
                    <span>Belum ada data stok</span>
                    <span class="badge">-</span>
                </div>

                <p style="font-size:12px; color:#b49aa6; margin-top:15px; line-height:1.6;">
                    Informasi stok menipis akan ditampilkan
                    setelah data barang tersedia.
                </p>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="footer">
            © 2026 STOCKIFY. All Rights Reserved. ♡
        </footer>

    </main>

</body>
</html>
