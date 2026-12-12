<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang | Stockify</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            color: #57434c;
        }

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


        .main {
            margin-left: 255px;
            padding: 35px;
        }

        .header {
            margin-bottom: 20px;
        }

        .header h1 {
            color: #bd6688;
            margin-bottom: 8px;
        }

        .content {
            background: white;
            padding: 15px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(190, 110, 145, 0.08);
        }

        .content h2 {
            color: #bd6688;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #f3dce5;
        }

        th {
            background: #fff0f5;
            color: #a95376;
        }

        .empty {
            text-align: center;
            padding: 5px;
            color: #999;
        }

        .back {
            display: inline-block;
            margin-bottom: 15px;
            color: #bd6688;
            text-decoration: none;
        }

        .btn-tambah {
            display: inline-block;
            background: #bd6688;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 18px;
        }

        .btn-edit, .btn-hapus {
            padding: 7px 12px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            color: white;
        }

        .btn-edit {
            background: #d99ab2;
        }

        .btn-hapus {
            background: #dc6b7d;
        }

        .aksi {
            display: flex;
            gap: 7px;
        }

        .alert {
            background: #e5f6e9;
            color: #287a3c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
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

        <a href="{{ route('produk.index') }}" class="active">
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


    <main class="main">
        <div class="header" style="display:flex; justify-content:space-between; align-items:center;">

    <div>
        <h1>Data Barang</h1>
        <p>Kelola dan pantau seluruh persediaan barang Stockify.</p>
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

<section class="content">

    <h2>Daftar Barang</h2>

    @if (session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('produk.create') }}" class="btn-tambah">
        + Tambah Barang
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Ukuran</th>
                <th>Warna</th>
                <th>Berat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($produks as $produk)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $produk->kode_produk }}</td>
                    <td>{{ $produk->nama_produk }}</td>
                    <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $produk->stok }}</td>
                    <td>{{ $produk->satuan }}</td>
                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td>{{ $produk->ukuran ?? '-' }}</td>
                    <td>{{ $produk->warna ?? '-' }}</td>
                    <td>{{ $produk->berat ?? '-' }}</td>
                    <td>
                        <div class="aksi">

                            <a href="{{ route('produk.edit', $produk->id) }}"
                               class="btn-edit">
                                Edit
                            </a>

                            <form action="{{ route('produk.destroy', $produk->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-hapus">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="11" class="empty">
                        Belum ada data barang.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</section>
    </main>

</body>
</html>
