<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Narasumber</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        p {
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px 8px;
        }
        th {
            background: #f0f0f0;
        }
        .status-aktif {
            color: green;
            font-weight: bold;
        }
        .status-nonaktif {
            color: #555;
        }
    </style>
</head>
<body>

<h2>REKAP DATA NARASUMBER</h2>
<p>Klinik Edukasi BGTK Riau<br>
Tanggal Cetak: {{ $tanggal }}</p>

<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="35%">Nama</th>
            <th width="40%">Email</th>
            <th width="20%">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($narasumbers as $i => $n)
            <tr>
                <td align="center">{{ $i + 1 }}</td>
                <td>{{ $n->name }}</td>
                <td>{{ $n->email }}</td>
                <td align="center"
                    class="{{ $n->status === 'aktif' ? 'status-aktif' : 'status-nonaktif' }}">
                    {{ ucfirst($n->status) }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<br><br>
<p style="text-align:right">
    Dicetak oleh sistem
</p>

</body>
</html>
