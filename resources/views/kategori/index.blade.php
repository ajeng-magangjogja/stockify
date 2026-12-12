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

.header p {
    color: #a68b98;
    font-size: 13px;
}

.container {
    background: white;
    padding: 15px;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(190, 110, 145, 0.08);
}

.container h2 {
    color: #bd6688;
    margin-bottom: 10px;
}

.container p {
    color: #a68b98;
    margin-bottom: 15px;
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

.btn {
    display: inline-block;
    background: #bd6688;
    color: white;
    padding: 11px 18px;
    border-radius: 8px;
    text-decoration: none;
    border: none;
    cursor: pointer;
}

.action {
    display: flex;
    gap: 7px;
}

.delete {
    background: #dc6b7d;
}

.success {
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

    </style>
    <link rel="stylesheet" href="{{ asset('css/stockify.css') }}">
</head>

<body>
    @include('partials.akses-alert')
        
<!-- SIDEBAR -->
@include('partials.sidebar')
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
