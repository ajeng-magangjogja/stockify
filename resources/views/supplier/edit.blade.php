<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Supplier | Stockify</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        h2 {
            color: #d63384;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        button {
            background: #d63384;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        .back {
            color: #d63384;
            text-decoration: none;
            margin-left: 12px;
        }
    </style>
</head>
<body>
@include('partials.akses-alert')
<div class="container">
    <h2>Edit Supplier</h2>

    <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Supplier</label>
        <input type="text" name="nama_supplier"
            value="{{ old('nama_supplier', $supplier->nama_supplier) }}" required>

        <label>Nama Kontak</label>
        <input type="text" name="nama_kontak"
            value="{{ old('nama_kontak', $supplier->nama_kontak) }}">

        <label>Telepon</label>
        <input type="text" name="telepon"
            value="{{ old('telepon', $supplier->telepon) }}">

        <label>Email</label>
        <input type="email" name="email"
            value="{{ old('email', $supplier->email) }}">

        <label>Alamat</label>
        <textarea name="alamat" rows="4">{{ old('alamat', $supplier->alamat) }}</textarea>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('supplier.index') }}" class="back">Kembali</a>
    </form>
</div>

</body>
</html>