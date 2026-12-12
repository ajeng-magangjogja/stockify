<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna | Stockify</title>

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
    width: 100%;
    min-height: 100vh;
    padding: 35px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h2 {
            color: #a95778;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #a68b98;
            font-size: 13px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            background: #BD6688;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn:hover {
            background: #a95778;
        }

        .table-container {
            background: white;
            padding: 22px;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(189,102,136,.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #f5e5eb;
            font-size: 13px;
        }

        th {
            color: #a95778;
            background: #fff5f8;
        }

        .role {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .admin {
            background: #fce4ec;
            color: #ad5277;
        }

        .manager {
            background: #fcebdc;
            color: #b8793f;
        }

        .staff {
            background: #e8f3ed;
            color: #56866b;
        }

        .action {
            display: flex;
            gap: 7px;
        }

        .edit {
            background: #d98eaa;
            color: white;
            text-decoration: none;
            padding: 7px 11px;
            border-radius: 6px;
            font-size: 12px;
        }

        .delete {
            background: #e58a91;
            color: white;
            padding: 7px 11px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }

        .message {
            padding: 12px;
            background: #e8f5eb;
            color: #39744b;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .error {
            background: #fdebed;
            color: #a33e4b;
        }

        @media(max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
       .header,
.table-container {
    width: 100%;
    max-width: 1100px;
    margin-left: auto;
    margin-right: auto;
    transform: none;
}
.btn-back {
    display: inline-block;
    padding: 10px 16px;
    background: #fce4ec;
    color: #a95778;
    text-decoration: none;
    border-radius: 8px;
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
    {{-- Sesuaikan dengan layout sidebar Stockify milikmu --}}

    <div class="main-content">
<div class="profile">
            
        <div class="header">
            <a href="{{ route('dashboard') }}" class="btn">
    ← Kembali ke Stockify
</a>
            <div>
                <h2>Manajemen Pengguna</h2>
                <p class="subtitle">Kelola akun Admin, Manager, dan Staff Gudang.</p>
            </div>

            <a href="{{ route('users.create') }}" class="btn">
                + Tambah Pengguna
            </a>
        </div>

        @if(session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="message error">{{ session('error') }}</div>
        @endif

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Tanggal Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="role {{ $user->role }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="action">
                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="edit">Edit</a>

                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Belum ada pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>