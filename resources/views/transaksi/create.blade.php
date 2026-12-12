<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi | Stockify</title>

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
            padding: 30px 20px;
            background: linear-gradient(180deg, #D98EAA, #C97898);
            color: white;
            box-shadow: 4px 0 15px rgba(190, 110, 145, 0.15);
            display: flex;
            flex-direction: column;
        }

        .logo {
            text-align: center;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 45px;
        }

        .logo span {
            font-size: 30px;
            margin-right: 8px;
        }

        .menu-title {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.8px;
            margin: 20px 12px 13px;
            opacity: 0.8;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            margin-bottom: 8px;
            color: white;
            text-decoration: none;
            border-radius: 11px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: white;
            color: #BD6688;
            box-shadow: 0 4px 12px rgba(120, 50, 80, 0.12);
            transform: translateX(3px);
        }

        .logout-form {
            margin-top: auto;
        }

        .logout-form button {
            width: 100%;
            padding: 13px 15px;
            text-align: left;
            border: none;
            border-radius: 11px;
            background: transparent;
            color: white;
            font-size: 14px;
            cursor: pointer;
        }

        .logout-form button:hover {
            background: white;
            color: #BD6688;
        }

        .main {
            margin-left: 255px;
            padding: 35px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            color: #bd6688;
            margin-bottom: 8px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(190, 110, 145, 0.08);
            max-width: 850px;
        }

        .content h2 {
            color: #bd6688;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #765361;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #efd3df;
            border-radius: 8px;
            font-size: 14px;
            color: #57434c;
            background: #fffafd;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #bd6688;
            box-shadow: 0 0 5px rgba(189, 102, 136, 0.2);
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .btn-simpan {
            background: #bd6688;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-simpan:hover {
            background: #a95376;
        }

        .btn-kembali {
            display: inline-block;
            color: #bd6688;
            text-decoration: none;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .error {
            color: #dc6b7d;
            font-size: 13px;
            margin-top: 5px;
        }

        .alert-error {
            background: #fff0f0;
            color: #c03950;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
        }
    </style>
</head>

<body>
@include('partials.akses-alert')
    <div class="sidebar">
        <div class="logo"><span>🌸</span>STOCKIFY</div>

        <div class="menu-title">MENU UTAMA</div>

        <a href="/dashboard">🏠 Dashboard</a>
        <a href="{{ route('produk.index') }}">📦 Data Barang</a>
        <a href="{{ route('kategori.index') }}">📂 Data Kategori</a>
        <a href="{{ route('supplier.index') }}">🏢 Data Supplier</a>
        <a href="{{ route('transaksi.index') }}" class="active">🔄 Transaksi</a>
        <a href="#">📊 Laporan</a>
        <a href="#">👤 Profil</a>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit">🚪 Keluar</button>
        </form>
    </div>

    <div class="main">

        <div class="header">
            <h1>Tambah Transaksi</h1>
            <p>Catat transaksi barang masuk dan barang keluar.</p>
        </div>

        <div class="content">

            <a href="{{ route('transaksi.index') }}" class="btn-kembali">
                ← Kembali ke Data Transaksi
            </a>

            <h2>Formulir Transaksi Barang</h2>

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Barang</label>
                    <select name="produk_id" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($produks as $produk)
                            <option value="{{ $produk->id }}"
                                {{ old('produk_id') == $produk->id ? 'selected' : '' }}>
                                {{ $produk->nama_produk }} (Stok: {{ $produk->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Jenis Transaksi</label>
                    <select name="jenis_transaksi" required>
                        <option value="">-- Pilih Jenis Transaksi --</option>
                        <option value="masuk" {{ old('jenis_transaksi') == 'masuk' ? 'selected' : '' }}>
                            Barang Masuk
                        </option>
                        <option value="keluar" {{ old('jenis_transaksi') == 'keluar' ? 'selected' : '' }}>
                            Barang Keluar
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah Barang</label>
                    <input type="number" name="jumlah" min="1"
                        value="{{ old('jumlah') }}" placeholder="Masukkan jumlah barang" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Transaksi</label>
                    <input type="date" name="tanggal_transaksi"
                        value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan" placeholder="Tambahkan keterangan jika ada">{{ old('keterangan') }}</textarea>
                </div>

                <button type="submit" class="btn-simpan">Simpan Transaksi</button>
            </form>

        </div>
    </div>

</body>
</html>