<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna | Stockify</title>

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

        .main {
            margin-left: 255px;
            padding: 35px;
        }

        .section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 900px;
            box-shadow: 0 3px 12px rgba(189, 102, 136, 0.08);
        }

        h1 {
            color: #BD6688;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e8c5d4;
            border-radius: 8px;
            outline: none;
        }

        input:focus {
            border-color: #BD6688;
        }

        button {
            background: #BD6688;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #a95778;
        }

        .success {
            background: #e8f7e9;
            color: #347a3b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            color: #d9534f;
            font-size: 13px;
            margin-top: 5px;
        }


/* LAYOUT PROFIL DAN DAFTAR AKUN */
.profile-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 0.85fr);
    gap: 25px;
    align-items: stretch;
}

.section {
    max-width: none;
    height: 100%;
}

.account-list {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 3px 12px rgba(189, 102, 136, 0.08);
    height: 100%;
}

.account-list h2 {
    color: #BD6688;
    font-size: 20px;
    margin-bottom: 20px;
}

.account-item {
    padding: 15px 0;
    border-bottom: 1px solid #f3dce5;
}

.account-item:last-child {
    border-bottom: none;
}

.account-item h3 {
    color: #BD6688;
    font-size: 14px;
    margin-bottom: 8px;
}

.account-item p {
    font-size: 13px;
    margin-bottom: 6px;
    overflow-wrap: anywhere;
}

@media (max-width: 900px) {
    .profile-layout {
        grid-template-columns: 1fr;
    }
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
        }    </style>
</head>
<body>
    @include('partials.akses-alert')
    <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="logo">🌸 STOCKIFY</div>

            <div class="menu-title">MENU UTAMA</div>
            <a href="/dashboard"><span>⌂</span> Dashboard</a>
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
            <a href="{{ route('transaksi.index') }}"><span>🔄</span> Transaksi</a>
             <a href="{{ route('stock-opname.index') }}">
            <span>📋</span> Stock Opname
        </a>
            <a href="{{ route('laporan.index') }}"><span>📊</span> Laporan</a>
            <div class="menu-title">AKUN</div>
            <a href="{{ route('profil.index')}}" class="active"><span>👤</span> Profil</a>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">
                ↪ Keluar
            </button>
        </form>

    </aside>
    <div class="main">
        <h1>Profil Pengguna</h1>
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
<div class="profile-layout">
        <div class="section">

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name"
                           value="{{ old('name', $user->name) }}">
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                           value="{{ old('email', $user->email) }}">
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password"
                           placeholder="Kosongkan jika tidak ingin mengganti">
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation"
                           placeholder="Ulangi password baru">
                </div>

                <button type="submit">Simpan Perubahan</button>
            </form>

        </div>

<div class="account-list">
    <h2>Daftar Akun Stockify</h2>

    @php
        $roles = [
            'server' => 'Server',
            'admin' => 'Admin',
            'manager' => 'Manager Gudang',
            'staff' => 'Staff Gudang'
        ];
    @endphp

    @foreach($roles as $role => $label)
        @php
            $account = \App\Models\User::where('role', $role)->first();
        @endphp

        <div class="account-item">
            <h3>{{ $label }}</h3>

            @if($account)
                <p>Email: {{ $account->email }}</p>
                <p>Password: ••••••••</p>
            @else
                <p>Akun belum tersedia.</p>
            @endif
        </div>
    @endforeach
</div>
</div>

    </div>

</body>
</html>
