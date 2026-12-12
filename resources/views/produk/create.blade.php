<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang | Stockify</title>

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
            max-width: 850px;
            margin: 40px auto;
            padding: 25px;
        }

        h1 {
            color: #bd6688;
            margin-bottom: 10px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #bd6688;
            text-decoration: none;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(190,110,145,0.08);
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #eccbd8;
            border-radius: 8px;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #bd6688;
        }

        .btn {
            background: #bd6688;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn:hover {
            background: #a95376;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }
        .btn-back {
    display: inline-block !important;
position: static !important;
margin-bottom: 15px !important;
padding: 7px 10px;
background: #fce4ec;
color: #a95778;
text-decoration: none;
border-radius: 6px;
font-size: 13px;
font-weight: bold;
}

.btn-back:hover {
    background: #f8d2df;
}
    </style>
</head>

<body>
    @include('partials.akses-alert')
<main class="main">

     <a href="{{ route('dashboard') }}" class="btn-back">
    ← Kembali ke Stockify
</a>

    <h1>Tambah Barang</h1>
    <p>Masukkan informasi barang baru Stockify.</p>

    <section class="content">

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produk.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Kode Barang</label>
                <input type="text" name="kode_produk"
                    value="{{ old('kode_produk') }}"
                    placeholder="Contoh: A-801" required>
            </div>

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_produk"
                    value="{{ old('nama_produk') }}"
                    placeholder="Masukkan nama barang" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori_id" required>
                    <option value="">Pilih Kategori</option>

                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}"
                            {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok"
                    value="{{ old('stok', 0) }}" min="0" required>
            </div>

            <div class="form-group">
    <label>Stok Minimum</label>
    <input type="number" name="stok_minimum" min="0" value="{{ old('stok_minimum', 5) }}" required>
</div>

            <div class="form-group">
                <label>Satuan</label>
                <input type="text" name="satuan"
                    value="{{ old('satuan') }}"
                    placeholder="Contoh: pcs, box, kg" required>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga"
                    value="{{ old('harga') }}"
                    min="0" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Ukuran</label>
                <input type="text" name="ukuran"
                    value="{{ old('ukuran') }}"
                    placeholder="Contoh: S, M, L, XL">
            </div>

            <div class="form-group">
                <label>Warna</label>
                <input type="text" name="warna"
                    value="{{ old('warna') }}"
                    placeholder="Contoh: Merah, Hitam, Putih">
            </div>

            <div class="form-group">
                <label>Berat</label>
                <input type="number" name="berat"
                    value="{{ old('berat') }}"
                    min="0" step="0.01"
                    placeholder="Masukkan berat">
            </div>

            <button type="submit" class="btn">
                Simpan Barang
            </button>

        </form>

    </section>

</main>

</body>
</html>