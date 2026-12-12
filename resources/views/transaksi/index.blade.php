<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi | Stockify</title>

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
            overflow-x: auto;
            width: 100%;
        }

        .content h2 {
            color: #bd6688;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #f3dce5;
            font-size: 11px;
        }

        th {
            background: #fff0f5;
            color: #a95376;
            white-space: nowrap;
        }

        .btn-tambah {
            display: inline-block;
            background: #bd6688;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .btn-tambah:hover {
            background: #a95376;
        }

        .alert {
            background: #e5f6e9;
            color: #287a3c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .jenis-masuk {
            color: #287a3c;
            font-weight: bold;
        }

        .jenis-keluar {
            color: #dc6b7d;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #999;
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
        .header h1 {
            font-size: 21px;
        }

        .header p {
            font-size: 12px;
        }

        .content h2 {
            font-size: 16px;
        }

        .btn-tambah {
            font-size: 11px;
            padding: 8px 13px;
        }
    </style>
</head>

<body>
@include('partials.akses-alert')
        <!-- SIDEBAR -->
    @include('partials.sidebar')
    <div class="main">

        <div class="header" style="display:flex; justify-content:space-between; align-items:center;">
    <div>
            <h1>Data Transaksi</h1>
            <p>Kelola transaksi barang masuk dan barang keluar Stockify.</p>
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
        
        <div class="content">

            <h2>Riwayat Transaksi</h2>

            @if(session('success'))
                <div class="alert">
                    {{ session('success') }}
                </div>
            @endif

            <a href="{{ route('transaksi.create') }}" class="btn-tambah">
                + Tambah Transaksi
            </a>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Nama Barang</th>
                        <th>Jenis Transaksi</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Pengguna</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksis as $transaksi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $transaksi->kode_transaksi }}</td>
                            <td>{{ $transaksi->produk->nama_produk }}</td>
                            <td>
                                @if($transaksi->jenis_transaksi == 'masuk')
                                    <span class="jenis-masuk">Barang Masuk</span>
                                @else
                                    <span class="jenis-keluar">Barang Keluar</span>
                                @endif
                            </td>
                            <td>{{ $transaksi->jumlah }}</td>
                            <td>{{ $transaksi->tanggal_transaksi }}</td>
                            <td>{{ $transaksi->user->name }}</td>
                            <td>{{ $transaksi->keterangan ?? '-' }}</td>
                            <td>{{ ucfirst($transaksi->status) }}</td>
                            <td>
                                @if($transaksi->jenis_transaksi == 'keluar' && $transaksi->status == 'persiapan')
                           @if(in_array(auth()->user()->role, ['admin', 'manager']))
            <form action="{{ route('transaksi.konfirmasi', $transaksi->id) }}" method="POST">
                @csrf
                <button type="submit">Konfirmasi</button>
            </form>
        @else
            Menunggu konfirmasi
        @endif
    @else
        -
    @endif
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada transaksi barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</body>
</html>