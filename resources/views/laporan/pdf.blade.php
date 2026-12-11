<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stockify</title>

    <style>
        body {
            font-family: sans-serif;
            color: #5c4350;
            font-size: 11px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #BD6688;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .logo {
            color: #BD6688;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .header p {
            color: #927987;
            margin: 5px 0;
        }

        .periode {
            margin-bottom: 18px;
            line-height: 1.8;
        }

        .summary {
            width: 100%;
            margin-bottom: 25px;
            border-collapse: separate;
            border-spacing: 8px;
        }

        .summary td {
            background: #fff0f5;
            border: 1px solid #f0d3df;
            padding: 15px;
            text-align: center;
            width: 33.33%;
        }

        .summary-label {
            color: #927987;
            font-size: 11px;
        }

        .summary-number {
            color: #BD6688;
            font-size: 22px;
            font-weight: bold;
            margin-top: 8px;
        }

        h3 {
            color: #BD6688;
            margin-bottom: 10px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        .data th {
            background: #fce6ee;
            color: #9d5472;
            padding: 10px 7px;
            border: 1px solid #edc5d4;
        }

        .data td {
            padding: 9px 7px;
            border: 1px solid #edc5d4;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            color: #927987;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="logo">STOCKIFY</div>
        <h2>LAPORAN PERSEDIAAN BARANG</h2>
        <p>Laporan Riwayat Transaksi Gudang</p>
    </div>

    <div class="periode">
        <strong>Periode Laporan:</strong>
        {{ $tanggalMulai ? date('d/m/Y', strtotime($tanggalMulai)) : 'Awal data' }}
        -
        {{ $tanggalAkhir ? date('d/m/Y', strtotime($tanggalAkhir)) : 'Sekarang' }}
        <br>

        <strong>Tanggal Cetak:</strong>
        {{ $tanggalCetak }}
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Total Barang Masuk</div>
                <div class="summary-number">
                    {{ number_format($totalMasuk) }}
                </div>
            </td>

            <td>
                <div class="summary-label">Total Barang Keluar</div>
                <div class="summary-number">
                    {{ number_format($totalKeluar) }}
                </div>
            </td>

            <td>
                <div class="summary-label">Jumlah Transaksi</div>
                <div class="summary-number">
                    {{ number_format($jumlahTransaksi) }}
                </div>
            </td>
        </tr>
    </table>

    <h3>Riwayat Transaksi</h3>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Nama Barang</th>
                <th>Jenis Transaksi</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Pengguna</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transaksis as $transaksi)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $transaksi->kode_transaksi }}</td>
                    <td>{{ $transaksi->produk->nama_produk ?? '-' }}</td>
                    <td>{{ ucfirst($transaksi->jenis_transaksi) }}</td>
                    <td class="center">{{ $transaksi->jumlah }}</td>
                    <td class="center">
                        {{ date('d/m/Y', strtotime($transaksi->tanggal_transaksi)) }}
                    </td>
                    <td>{{ $transaksi->user->name ?? '-' }}</td>
                    <td class="center">{{ ucfirst($transaksi->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center">
                        Belum ada data transaksi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen dibuat secara otomatis oleh Sistem Stockify.
    </div>

</body>
</html>