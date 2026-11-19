<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Instalasi - {{ $namaAplikasi }}</title>
</head>
<body>
    <h1>Laravel berhasil dijalankan</h1>
    <p><strong>Aplikasi:</strong> {{ $namaAplikasi }}</p>
    <p><strong>Versi PHP:</strong> {{ $versiPhp }}</p>
    <p><strong>Nama Pelapor (Fiktif):</strong> {{ $namaMahasiswa }}</p>
    <p><strong>Kelas:</strong> {{ $kelas }}</p>

    <h2>Tiga Alat yang Berhasil Dipasang</h2>
    <ul>
        @foreach ($alatTerpasang as $alat)
            <li>{{ $alat }}</li>
        @endforeach
    </ul>

    <p>Siap mengikuti praktikum Pemrograman Framework.</p>
</body>
</html>
