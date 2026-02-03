<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Narasumber</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
        }

        .header p {
            margin: 4px 0;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
        }

        th {
            background: #f0f0f0;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 12px;
        }

        @media print {
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <!-- HEADER -->
    <div class="header">
        <h2>REKAP DATA NARASUMBER</h2>
        <p>Klinik Edukasi BGTK Riau</p>
        <p>Tanggal Cetak: {{ now()->format('d F Y') }}</p>
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Narasumber</th>
                <th>Email</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($narasumbers as $i => $n)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $n->name }}</td>
                    <td>{{ $n->email }}</td>
                    <td class="text-center">
                        {{ ucfirst($n->status) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <p>
            Pekanbaru, {{ now()->format('d F Y') }}<br>
            <strong>Admin Klinik Edukasi</strong>
        </p>
    </div>

</body>
</html>
