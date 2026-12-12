<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Stock Opname | Stockify</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            color: #684b59;
        }

        .content {
            margin-left: 255px;
            padding: 35px;
        }

        h1 {
            color: #bd6688;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #987b89;
            margin-bottom: 25px;
        }

        .form-box {
            background: white;
            padding: 25px;
            border-radius: 13px;
            max-width: 750px;
            box-shadow: 0 3px 12px rgba(189, 102, 136, 0.08);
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

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ead3dd;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            color: #684b59;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #bd6688;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .error {
            color: #c0395b;
            font-size: 12px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .save-button {
            background: #bd6688;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        .back-button {
            background: #f5e5ec;
            color: #92536e;
            padding: 11px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
        }
    </style>
</head>

<body>
    @include('partials.akses-alert')
    <div class="content">

        <h1>Tambah Stock Opname</h1>
        <p class="subtitle">Masukkan hasil pengecekan fisik barang di gudang.</p>

        <div class="form-box">

            <form action="{{ route('stock-opname.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Barang</label>
                    <select name="produk_id" required>
                        <option value="">-- Pilih Barang --</option>

                        @foreach($produks as $produk)
                            <option value="{{ $produk->id }}"
                                {{ old('produk_id') == $produk->id ? 'selected' : '' }}>
                                {{ $produk->nama_produk }} (Stok: {{ $produk->stok }})
                            </option>
                        @endforeach
                    </select>

                    @error('produk_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Stok Fisik di Gudang</label>
                    <input type="number" name="stok_fisik"
                        min="0" value="{{ old('stok_fisik') }}" required>

                    @error('stok_fisik')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Pengecekan</label>
                    <input type="date" name="tanggal_opname"
                        value="{{ old('tanggal_opname', date('Y-m-d')) }}" required>

                    @error('tanggal_opname')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan"
                        placeholder="Tuliskan keterangan jika ada...">{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="buttons">
                    <button type="submit" class="save-button">
                        Simpan Data
                    </button>

                    <a href="{{ route('stock-opname.index') }}" class="back-button">
                        Kembali
                    </a>
                </div>

            </form>

        </div>

    </div>

</body>
</html>
