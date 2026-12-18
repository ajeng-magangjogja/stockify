S<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stockify</title>

    <style>
        body {
            font-family: sans-serif;
            color: #5F493D;
            font-size: 11px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #8B6B56;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .logo {
            color: #765746;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .header p {
            color: #A18B7D;
            margin: 5px 0;
        }

        .header h2 {
            color: #765746;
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
            background: #FAF5EF;
            border: 1px solid #E8D5C4;
            padding: 15px;
            text-align: center;
            width: 33.33%;
        }

        .summary-label {
            color: #A18B7D;
            font-size: 11px;
        }

        .summary-number {
            color: #765746;
            font-size: 22px;
            font-weight: bold;
            margin-top: 8px;
        }

        h3 {
            color: #765746;
            margin-bottom: 10px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        .data th {
            background: #F3E9DF;
            color: #765746;
            padding: 10px 7px;
            border: 1px solid #E8D5C4;
        }

        .data td {
            padding: 9px 7px;
            border: 1px solid #E8D5C4;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            color: #A18B7D;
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
