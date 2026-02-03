<!DOCTYPE html>
<html>
<head>
    <style>
        @page {
            size: A4;
            margin: 0;
        }

        body {
            margin: 0;
            font-family: "Times New Roman", serif;
        }

        .page {
            position: relative;
            width: 210mm;
            height: 297mm;
        }

        .bg {
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            text-align: center;
        }

        .nama {
            position: absolute;
            top: 135mm;
            width: 100%;
            font-size: 26px;
            font-weight: bold;
        }

        .nilai {
            position: absolute;
            top: 190mm;
            width: 100%;
            font-size: 16px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>

{{-- HALAMAN 1 --}}
<div class="page page-break">
    <img src="{{ public_path('assets/sertifikat/halaman-1.png') }}" class="bg">

    <div class="content">
        <div class="nama">{{ $user->name }}</div>
        <div class="nilai">Nilai Akhir: {{ $penilaian->nilai }}</div>
    </div>
</div>

{{-- HALAMAN 2 --}}
<div class="page">
    <img src="{{ public_path('assets/sertifikat/halaman-2.png') }}" class="bg">
</div>

</body>
</html>
