<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Stock Opname | Stockify</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            padding: 35px;
            color: #765464;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(189, 102, 136, 0.08);
        }

        h2 {
            color: #BD6688;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #f0cbd9;
            border-radius: 8px;
            color: #765464;
        }

        .btn {
            background: #BD6688;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
        }

        .btn-kembali {
            background: #eee;
            color: #765464;
            margin-right: 8px;
        }
    </style>
</head>

<body>
    @include('partials.akses-alert')
<div class="container">

    <h2>Kelola Stock Opname</h2>

    <form action="{{ route('stock-opname.update', $stockOpname->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Opname</label>
            <input type="text" value="{{ $stockOpname->kode_opname }}" readonly>
        </div>

        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" value="{{ $stockOpname->produk->nama_produk }}" readonly>
        </div>

        <div class="form-group">
            <label>Stok Sistem</label>
            <input type="number" value="{{ $stockOpname->stok_sistem }}" readonly>
        </div>

        <div class="form-group">
            <label>Stok Fisik</label>
            <input type="number" name="stok_fisik"
                   value="{{ old('stok_fisik', $stockOpname->stok_fisik) }}"
                   min="0" required>
        </div>

        <div class="form-group">
            <label>Tanggal Opname</label>
            <input type="date" name="tanggal_opname"
                   value="{{ old('tanggal_opname', $stockOpname->tanggal_opname) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" rows="4">{{ old('keterangan', $stockOpname->keterangan) }}</textarea>
        </div>

        <a href="{{ route('stock-opname.index') }}" class="btn btn-kembali">
            Kembali
        </a>

        <button type="submit" class="btn">
            Simpan & Konfirmasi
        </button>

    </form>

</div>

</body>
</html>