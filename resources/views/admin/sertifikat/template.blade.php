<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat</title>

    <style>
        @page {
            size: A4;
            margin: 20mm;
        }

        body {
            font-family: "Times New Roman", serif;
            color: #000;
        }

        .sertifikat {
            border: 6px double #1e3a8a;
            padding: 30px;
            height: 257mm;
            box-sizing: border-box;
            position: relative;
        }

        /* HEADER */
        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h3 {
            margin: 0;
            font-size: 14px;
            text-transform: uppercase;
        }

        .header h2 {
            margin: 8px 0;
            font-size: 22px;
            font-weight: bold;
        }

        .header h1 {
            margin: 20px 0;
            font-size: 40px;
            letter-spacing: 6px;
            color: #1e3a8a;
        }

        /* CONTENT */
        .content {
            text-align: center;
            margin-top: 40px;
            font-size: 16px;
            line-height: 1.8;
        }

        .nama {
            font-size: 28px;
            font-weight: bold;
            margin: 20px 0;
            text-transform: uppercase;
        }

        .instansi {
            font-weight: bold;
        }

        .predikat {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }

        /* FOOTER */
        .footer {
            position: absolute;
            bottom: 40px;
            left: 40px;
            right: 40px;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }

        .ttd {
            text-align: center;
            width: 40%;
        }

        .ttd .nama-ttd {
            margin-top: 60px;
            font-weight: bold;
            text-decoration: underline;
        }

        .page-break {
            page-break-after: always;
        }

        /* HALAMAN 2 */
        .judul-halaman2 {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #f1f5f9;
        }
    </style>
</head>
<body>

{{-- ================= HALAMAN 1 ================= --}}
<div class="sertifikat page-break">

    <div class="header">
        <h3>Kementerian Pendidikan Dasar dan Menengah</h3>
        <h2>Direktorat Jenderal Guru dan Tenaga Kependidikan</h2>
        <h1>SERTIFIKAT</h1>
        <div>Nomor: {{ $penilaian->id }}/KEG/{{ date('Y') }}</div>
    </div>

    <div class="content">
        <p>Diberikan kepada:</p>

        <div class="nama">{{ $user->name }}</div>

        <p class="instansi">{{ $user->email }}</p>

        <p>
            Telah mengikuti kegiatan <strong>{{ $kegiatan->judul }}</strong><br>
            dan dinyatakan <strong>LULUS</strong> dengan nilai akhir:
        </p>

        <div class="predikat">
            {{ $penilaian->nilai }} – SANGAT MEMUASKAN
        </div>
    </div>

    <div class="footer">
        <div class="ttd">
            Pekanbaru, {{ now()->translatedFormat('d F Y') }}<br>
            Ketua Panitia
            <div class="nama-ttd">Nama Ketua</div>
        </div>

        <div class="ttd">
            Direktur
            <div class="nama-ttd">Nama Direktur</div>
        </div>
    </div>

</div>

{{-- ================= HALAMAN 2 ================= --}}
<div class="sertifikat">

    <div class="judul-halaman2">
        STRUKTUR PROGRAM KEGIATAN
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Materi</th>
                <th>Jam Pelajaran</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Materi Umum</td>
                <td>10 JP</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Materi Inti</td>
                <td>60 JP</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Evaluasi</td>
                <td>20 JP</td>
            </tr>
            <tr>
                <th colspan="2">TOTAL</th>
                <th>90 JP</th>
            </tr>
        </tbody>
    </table>

</div>

</body>
</html>
