<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Peserta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h2, h4 {
            text-align: center;
            margin: 4px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
        }
        th {
            background: #eee;
        }
    </style>
</head>
<body onload="window.print()">

<h2>DAFTAR PESERTA KEGIATAN</h2>
<h4>{{ $kegiatan->judul }}</h4>

<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th>Nama Peserta</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pesertas as $i => $p)
            <tr>
                <td align="center">{{ $i + 1 }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->email }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3" align="center">
                    Belum ada peserta
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
