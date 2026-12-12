<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Stockify</title>

    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #fff5f8;
            color: #96536F;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin: 10px 0 20px;
            border: 1px solid #e8c5d3;
            border-radius: 8px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            background: #CC7899;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .back {
            background: #aaa;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
        }
    </style>
</head>

<body>
    @include('partials.akses-alert')
<div class="container">

    <h2>Edit Kategori</h2>
    <p>Ubah nama kategori barang.</p>

    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Kategori</label>

        <input
            type="text"
            name="nama_kategori"
            value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
            required
        >

        @error('nama_kategori')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn">
            Simpan Perubahan
        </button>

        <a href="{{ route('kategori.index') }}" class="btn back">
            Kembali
        </a>
    </form>

</div>

</body>
</html>
