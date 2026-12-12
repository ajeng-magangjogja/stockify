<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori - Stockify</title>

    <style>
        * {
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
               
        
/* =================================
   SIDEBAR STOCKIFY
================================= */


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


        /* MAIN */
         .main {
            margin-left: 255px;
            padding: 30px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 23px;
            color: #a95778;
        }

        .header p {
            color: #a68b98;
            font-size: 12px;
            margin-top: 5px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(190, 120, 150, 0.07);
            border: 1px solid #f8e6ed;
        }

        .container h2 {
            font-size: 18px;
            margin-bottom: 8px;
            color: #a95778;
        }

        .container p {
            font-size: 12px;
            margin-bottom: 18px;
            color: #a68b98;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            background: #CC7899;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 11px;
            border-bottom: 1px solid #f2dce5;
            text-align: left;
            font-size: 12px;
        }

        th {
            background: #F8DCE7;
            color: #96536F;
        }

        .success {
            background: #e5f5e9;
            color: #287a42;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 12px;
        }

        .action {
            display: flex;
            gap: 7px;
        }

        .delete {
            background: #dc647c;
        }

        .logout-form {
            margin: 0;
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

    <a href="/dashboard">
        <span>⌂</span> Dashboard
    </a>

    <a href="{{ route('produk.index') }}">
        <span>📦</span> Data Barang
    </a>

    <a href="{{ route('kategori.index') }}" class="active">
        <span>🗂️</span> Data Kategori
    </a>

    <a href="{{ route('supplier.index') }}">
        <span>🏢</span> Data Supplier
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

    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="header" style="display:flex; justify-content:space-between; align-items:center;">

    <div>
        <h1>Data Kategori</h1>
        <p>Kelola kategori barang Stockify.</p>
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

        <div class="container">

            <h2>Daftar Kategori</h2>
            <p>Kelola seluruh kategori barang yang tersedia.</p>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            <a href="{{ route('kategori.create') }}" class="btn">
                + Tambah Kategori
            </a>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kategoris as $kategori)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kategori->nama_kategori }}</td>
                            <td>
                                <div class="action">
                                    <a href="{{ route('kategori.edit', $kategori->id) }}"
                                       class="btn">
                                        Edit
                                    </a>

                                    <form action="{{ route('kategori.destroy', $kategori->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center;">
                                Belum ada data kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </main>

</body>
</html>
