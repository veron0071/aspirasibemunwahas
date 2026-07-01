<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Terima Kasih - BEM UNWAHAS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: system-ui, sans-serif; margin:0; background:#f7f7fb; color:#1f1f2e; }
        header { background:#102a6b; color:#fff; padding: 22px 20px; text-align:center; }
        .wrap { max-width: 720px; margin: 0 auto; padding: 24px 16px; }
        .card { background:#fff; padding: 18px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        .id { font-weight:700; color:#1e3a8a; }
        a { color:#1e3a8a; }
    </style>
</head>
<body>
<header>
    <h1>Aspirasi Terkirim</h1>
</header>
<div class="wrap">
    <div class="card">
        <p>Terima kasih, <strong>{{ $aspirasi->nama }}</strong>.</p>
        <p>ID aspirasi kamu: <span class="id">{{ $aspirasi->id }}</span></p>
        <p>Gunakan ID ini untuk melacak status aspirasi.</p>
        <p><a href="{{ route('aspirasi.tracking') }}">Tracking sekarang</a></p>
        <p><a href="/">&larr; Beranda</a></p>
    </div>
</div>
</body>
</html>
