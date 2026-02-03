<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Peserta Kegiatan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
        }

        .header p {
            margin: 4px 0;
            font-size: 11px;
        }

        .info {
            margin-bottom: 15px;
        }

        .info table {
            width: 100%;
            font-size: 12px;
        }

        .info td {
            padding: 3px 0;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th,
        table.data td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 11px;
        }

        table.data th {
            background: #f0f0f0;
            text-align: center;
        }

        table.data td {
            vertical-align: middle;
        }

        .footer {
            margin-top: 30px;
            width: 100%;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <h2>Daftar Peserta Kegiatan</h2>
        <p>Klinik Edukasi BGTK Riau</p>
    </div>

    <!-- INFO KEGIATAN -->
    <div class="info">
        <table>
            <tr>
                <td width="20%">Nama Kegiatan</td>
                <td width="2%">:</td>
                <td>{{ $kegiatan->judul }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>{{ $kegiatan->tanggal }}</td>
            </tr>
            <tr>
                <td>Jumlah Peserta</td>
                <td>:</td>
                <td>{{ $pesertas->count() }} Orang</td>
            </tr>
        </table>
    </div>

    <!-- TABEL PESERTA -->
    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Peserta</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesertas as $p)
                <tr>
                    <td align="center">{{ $loop->iteration }}</td>
                    <td>{{ $p->name ?? '-' }}</td>
                    <td>{{ $p->email ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" align="center">
                        Tidak ada data peserta
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <p>
            Riau, {{ now()->format('d F Y') }}<br>
            <br><br><br>
            ___________________________<br>
            Panitia / Admin
        </p>
    </div>

</body>
</html>
