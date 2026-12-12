<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Opname | Stockify</title>

    <link rel="stylesheet" href="{{ asset('css/stockify.css') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            color: #765464;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            padding: 20px;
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

        /* MAIN */
        .main {
            margin-left: 255px;
            padding: 30px 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 27px;
            color: #a95778;
            margin-bottom: 7px;
        }

        .header p {
            color: #a68b98;
            font-size: 13px;
        }

        /* PROFILE */
        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 10px 18px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(190, 120, 150, 0.08);
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-button {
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
        }

        .user-dropdown {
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
        }

        .user-dropdown.show {
            display: block;
        }

        .user-dropdown-title {
            font-size: 13px;
            font-weight: bold;
            color: #A95778;
            margin-bottom: 12px;
        }

        .role-group {
            padding: 10px 5px;
            border-bottom: 1px solid #f5e5eb;
        }

        .role-label {
            font-size: 11px;
            color: #a68b98;
            margin-bottom: 6px;
            font-weight: bold;
        }

        .account-button {
            width: 100%;
            padding: 8px;
            text-align: left;
            border: none;
            border-radius: 6px;
            color: #765464;
            font-size: 12px;
            cursor: pointer;
        }

        .account-button.active {
            background: #FCE4EC;
            cursor: default;
        }

        .account-button.inactive {
            background: white;
        }

        .no-account {
            font-size: 12px;
            color: #a68b98;
        }

        .manage-users {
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
        }

        /* CONTENT */
        .content-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(180, 100, 130, 0.07);
        }

        .card-header {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 22px;
        }

        .card-header h2 {
            color: #a95778;
            font-size: 19px;
        }

        .btn-add {
            display: inline-block;
            background: #BD6688;
            color: white;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-add:hover {
            background: #a95778;
        }

        .success {
            background: #e5f7ec;
            color: #368653;
            padding: 12px 15px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .error {
            background: #ffe5e5;
            color: #c04e4e;
            padding: 12px 15px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #fff0f5;
            color: #a95778;
            font-size: 12px;
            padding: 14px 12px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #f5e5eb;
            font-size: 12px;
            color: #765464;
        }

        tr:hover td {
            background: #fffafd;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            background: #fff0d9;
            color: #b17a28;
        }

        .status.selesai,
        .status.dikonfirmasi {
            background: #e5f7ec;
            color: #368653;
        }

        .status.ditolak {
            background: #ffe5e5;
            color: #c04e4e;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #a68b98;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 20px;
            }

            .header {
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>

<body>
    @include('partials.akses-alert')
    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <span>🌸</span> STOCKIFY
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <a href="/dashboard">
            <span>⌂</span> Dashboard
        </a>

        <a href="{{ route('produk.index') }}">
            <span>📦</span> Data Barang
        </a>

        <a href="{{ route('kategori.index') }}">
            <span>🗂️</span> Data Kategori
        </a>

        <a href="{{ route('supplier.index') }}">
            <span>🏢</span> Data Supplier
        </a>

        <a href="{{ route('transaksi.index') }}">
            <span>🔄</span> Transaksi
        </a>

        <a href="{{ route('stock-opname.index') }}" class="active">
            <span>📋</span> Stock Opname
        </a>

        <a href="{{ route('laporan.index') }}">
            <span>📊</span> Laporan
        </a>

        <div class="menu-title">AKUN</div>

        <a href="{{ route('profil.index') }}">
            <span>👤</span> Profil
        </a>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">
                <span>↪</span> Keluar
            </button>
        </form>

    </aside>

    <!-- MAIN -->
    <main class="main">

        <!-- HEADER -->
        <header class="header">

            <div>
                <h1>Stock Opname</h1>
                <p>Pencatatan dan pemeriksaan stok fisik barang gudang.</p>
            </div>

            <!-- PROFILE DROPDOWN -->
            <div class="profile">

                <div class="profile-dropdown">

                    <button type="button"
                        class="profile-button"
                        onclick="document.getElementById('userDropdown').classList.toggle('show')">

                        👤 {{ ucfirst(auth()->user()->role) }}
                        <span>⌄</span>

                    </button>

                    <div id="userDropdown" class="user-dropdown">

                        <p class="user-dropdown-title">
                            Daftar Akun Pengguna
                        </p>

                        @php
                            $roleUsers = \App\Models\User::orderBy('id')
                                ->get()
                                ->groupBy('role');
                        @endphp

                        @foreach(['admin' => 'Admin', 'manager' => 'Manager', 'staff' => 'Staff'] as $role => $label)

                            <div class="role-group">

                                <p class="role-label">
                                    {{ $label }}
                                </p>

                                @forelse($roleUsers->get($role, collect()) as $account)

                                    <form action="{{ route('account.switch', $account->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Beralih ke akun {{ $account->name }}?')">

                                        @csrf

                                        <button type="submit"
                                            class="account-button {{ $account->id === auth()->id() ? 'active' : 'inactive' }}"
                                            @if($account->id === auth()->id()) disabled @endif>

                                            {{ $account->name }}

                                            @if($account->id === auth()->id())
                                                ✓ Aktif
                                            @else
                                                →
                                            @endif

                                        </button>

                                    </form>

                                @empty

                                    <p class="no-account">
                                        Belum ada akun.
                                    </p>

                                @endforelse

                            </div>

                        @endforeach

                        @if(auth()->user()->role == 'admin')
                            <a href="{{ route('users.index') }}" class="manage-users">
                                Edit Manajemen Pengguna
                            </a>
                        @endif

                    </div>

                </div>

            </div>

        </header>

        <!-- CONTENT -->
        <section class="content-card">

            <div class="card-header">

                <h2>Daftar Stock Opname</h2>

                @if(in_array(auth()->user()->role, ['server', 'manager', 'staff']))
                    <a href="{{ route('stock-opname.create') }}" class="btn-add">
                        + Tambah Stock Opname
                    </a>
                @endif

            </div>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="error">
                    {{ session('error') }}
                </div>
            @endif

            <!-- TABLE -->
            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Opname</th>
                            <th>Nama Barang</th>
                            <th>Stok Sistem</th>
                            <th>Stok Fisik</th>
                            <th>Selisih</th>
                            <th>Tanggal</th>
                            <th>Petugas</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($stockOpnames as $opname)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $opname->kode_opname }}</td>
                                <td>{{ $opname->produk->nama_produk ?? '-' }}</td>
                                <td>{{ $opname->stok_sistem }}</td>
                                <td>{{ $opname->stok_fisik }}</td>
                                <td>{{ $opname->selisih }}</td>
                                <td>{{ $opname->tanggal_opname }}</td>
                                <td>{{ $opname->user->name ?? '-' }}</td>

                                <td>
                                    @if($opname->status == 'menunggu' &&
                                        auth()->user()->role == 'manager')

                                        <a href="{{ route('stock-opname.edit', $opname->id) }}"
                                           class="btn-add"
                                           style="padding:6px 12px; font-size:11px;">
                                            Kelola
                                        </a>

                                    @else

                                        <span class="status {{ $opname->status }}">
                                            {{ ucfirst($opname->status) }}
                                        </span>

                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="empty">
                                    Belum ada data Stock Opname.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</body>
</html>