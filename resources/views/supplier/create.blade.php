<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Supplier | Stockify</title>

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

        .back-button {
            background: #f5e5ec;
            color: #92536e;
            padding: 11px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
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

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #eccbd8;
            border-radius: 8px;
            outline: none;
        }

        input:focus, textarea:focus {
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
    </style>
</head>

<body>
@include('partials.akses-alert')
<main class="main">

    <h1>Tambah Supplier</h1>
    <p>Masukkan informasi supplier baru Stockify.</p>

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

        <form action="{{ route('supplier.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Supplier</label>
                <input type="text" name="nama_supplier"
                    value="{{ old('nama_supplier') }}"
                    placeholder="Masukkan nama supplier" required>
            </div>

            <div class="form-group">
                <label>Nama Kontak</label>
                <input type="text" name="nama_kontak"
                    value="{{ old('nama_kontak') }}"
                    placeholder="Masukkan nama kontak">
            </div>

            <div class="form-group">
                <label>Telepon</label>
                <input type="text" name="telepon"
                    value="{{ old('telepon') }}"
                    placeholder="Masukkan nomor telepon">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email">
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="4"
                    placeholder="Masukkan alamat supplier">{{ old('alamat') }}</textarea>
            </div>

            <button type="submit" class="btn">
                Simpan Supplier
            </button>
            <a href="{{ route('stock-opname.index') }}" class="back-button">
                        Kembali
                    </a>
        </form>

    </section>

</main>

</body>
</html>
