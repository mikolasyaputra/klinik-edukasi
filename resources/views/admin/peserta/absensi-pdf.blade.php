<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:6px; }
        th { background:#eee; }
    </style>
</head>
<body>

<h3 align="center">Absensi Peserta</h3>
<p><b>Kegiatan:</b> {{ $kegiatan->judul }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Pagi</th>
            <th>Siang</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kegiatan->peserta as $p)
        @php
            $pagi = $kegiatan->absensi->where('user_id',$p->id)->where('sesi','pagi')->first();
            $siang = $kegiatan->absensi->where('user_id',$p->id)->where('sesi','siang')->first();
        @endphp
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $pagi ? 'Hadir' : '-' }}</td>
            <td>{{ $siang ? 'Hadir' : '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
