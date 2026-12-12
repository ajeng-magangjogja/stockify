<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna | Stockify</title>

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

        .main-content {
            margin-left: 255px;
            padding: 35px;
        }

        h2 {
            color: #a95778;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #a68b98;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-container {
            background: white;
            padding: 28px;
            border-radius: 13px;
            max-width: 750px;
            box-shadow: 0 3px 12px rgba(189,102,136,.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: bold;
            color: #765464;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #eed9e2;
            border-radius: 8px;
            outline: none;
            color: #765464;
            background: white;
            font-size: 13px;
        }

        input:focus, select:focus {
            border-color: #BD6688;
        }

        .hint {
            font-size: 11px;
            color: #a68b98;
            margin-top: 6px;
        }

        .error {
            color: #d95368;
            font-size: 12px;
            margin-top: 6px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .save {
            background: #BD6688;
            color: white;
        }

        .back {
            background: #f7e8ee;
            color: #a95778;
        }

        @media(max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>
@include('partials.akses-alert')
    <div class="main-content">

        <h2>Edit Pengguna</h2>
        <p class="subtitle">Perbarui informasi akun pengguna Stockify.</p>

        <div class="form-container">

            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $user->name) }}">

                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email', $user->email) }}">

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password"
                           name="password"
                           placeholder="Kosongkan jika tidak ingin mengganti password">

                    <p class="hint">Isi hanya jika ingin mengganti password.</p>

                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Role Pengguna</label>

                    <select name="role">
                        <option value="server" {{ old('role', $user->role) == 'server' ? 'selected' : '' }}>
                            Server
                        </option>

                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>
                            Manager Gudang
                        </option>

                        <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>
                            Staff Gudang
                        </option>
                    </select>

                    @error('role')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="button-group">
                    <button type="submit" class="btn save">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('users.index') }}" class="btn back">
                        Kembali
                    </a>
                </div>

            </form>

        </div>

    </div>

</body>
</html>