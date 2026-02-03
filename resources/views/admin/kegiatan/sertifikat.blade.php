<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            background: #fdf6e3;
        }
        .sertifikat {
            width: 90%;
            margin: 40px auto;
            padding: 50px;
            border: 12px solid #333;
            text-align: center;
        }
        h1 {
            font-size: 42px;
            margin-bottom: 30px;
        }
        .nama {
            font-size: 36px;
            font-weight: bold;
            margin: 20px 0;
        }
        .kegiatan {
            font-size: 22px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>

<div class="sertifikat">
    <h1>SERTIFIKAT</h1>

    <p>Diberikan kepada</p>

    <div class="nama">{{ $user->name }}</div>

    <p>Atas partisipasi dalam kegiatan</p>

    <div class="kegiatan">
        <strong>{{ $kegiatan->judul }}</strong>
    </div>

    <p>
        Dengan nilai akhir <strong>{{ $penilaian->nilai }}</strong>
    </p>

    <div class="footer">
        <div>
            Pekanbaru, {{ now()->translatedFormat('d F Y') }}<br>
            Ketua Panitia
        </div>

        <div>
            <br><br>
            (___________________)
        </div>
    </div>
</div>

<script>
    window.print();
</script>

</body>
</html>
