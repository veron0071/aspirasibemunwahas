<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi Aspirasi Baru</title>
</head>
<body>
    <p>Ada aspirasi baru dari <strong>{{ $aspirasi->nama }}</strong> ({{ $aspirasi->email }})</p>
    <p>Kategori: {{ $aspirasi->kategori ?? '-' }}</p>
    <p>Isi:</p>
    <p>{{ $aspirasi->isi }}</p>
    <p>Status: {{ $aspirasi->status }}</p>
    <p><a href="{{ route('admin.aspirasi.index') }}">Buka Admin</a></p>
</body>
</html>
