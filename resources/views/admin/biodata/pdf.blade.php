<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Biodata Peserta</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
            margin: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h2 {
            font-size: 16px;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .header p {
            font-size: 12px;
            margin: 2px 0;
        }

        hr {
            border: 1px solid #000;
            margin: 10px 0 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 6px 4px;
            vertical-align: top;
        }

        td.label {
            width: 30%;
            font-weight: bold;
        }

        td.colon {
            width: 3%;
        }

        .ttd {
            margin-top: 50px;
            text-align: right;
        }

        .ttd img {
            height: 80px;
            margin-top: 5px;
        }

        .ttd-name {
            margin-top: 5px;
            font-weight: bold;
        }
    </style>
</head>

<body onload="window.print()">

<div class="header">
    <h2>BIODATA PESERTA</h2>
    <p><b>{{ $kegiatan->judul }}</b></p>
    <p>Tanggal {{ $kegiatan->tanggal }}</p>
</div>

<hr>

<table>
    <tr>
        <td class="label">Nama Lengkap</td>
        <td class="colon">:</td>
        <td>{{ $peserta->name }}</td>
    </tr>
    <tr>
        <td class="label">NIK</td>
        <td class="colon">:</td>
        <td>{{ $biodata->nik }}</td>
    </tr>
    <tr>
        <td class="label">Instansi</td>
        <td class="colon">:</td>
        <td>{{ $biodata->instansi }}</td>
    </tr>
    <tr>
        <td class="label">Jabatan</td>
        <td class="colon">:</td>
        <td>{{ $biodata->jabatan }}</td>
    </tr>
    <tr>
        <td class="label">No HP / WA</td>
        <td class="colon">:</td>
        <td>{{ $biodata->no_hp }}</td>
    </tr>
    <tr>
        <td class="label">Status</td>
        <td class="colon">:</td>
        <td>Peserta</td>
    </tr>
</table>

<div class="ttd">
    <p>Peserta</p>

    @if($biodata->ttd_base64)
        <img src="{{ $biodata->ttd_base64 }}">
    @endif

    <div class="ttd-name">
        {{ $peserta->name }}
    </div>
</div>

</body>
</html>
