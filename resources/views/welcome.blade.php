<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BEM UNWAHAS - Aspirasi Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background:#f7f7fb; color:#1f1f2e; }
        header { background:#102a6b; color:#fff; padding: 28px 20px; text-align:center; }
        header h1 { margin:0; font-size:28px; }
        header p { opacity:.9; margin-top:8px; }
        .wrap { max-width: 960px; margin: 0 auto; padding: 24px 16px; }
        .actions { display:flex; gap: 12px; flex-wrap: wrap; margin-top: 18px; justify-content:center; }
        .btn { display:inline-block; padding: 14px 18px; border-radius: 10px; background:#1e3a8a; color:#fff; text-decoration:none; font-weight:600; }
        .btn.secondary { background:#ffffff; color:#1e3a8a; border:2px solid #1e3a8a; }
        footer { text-align:center; padding: 18px; color:#555; font-size:13px; }
    </style>
</head>
<body>
<header>
    <h1>BEM Universitas Wahid Hasyim</h1>
    <p>Ruang aspirasi, advokasi, dan kolaborasi mahasiswa UNWAHAS.</p>
    <div class="actions">
        <a class="btn" href="{{ route('aspirasi.index') }}">Kirim Aspirasi</a>
        <a class="btn secondary" href="{{ route('aspirasi.tracking') }}">Tracking Aspirasi</a>
        <a class="btn secondary" href="{{ route('admin.aspirasi.index') }}">Admin</a>
    </div>
</header>
<div class="wrap">
    <p>Website ini adalah sistem aspirasi BEM UNWAHAS. Gunakan menu di atas untuk mengirim aspirasi, melacak status, atau mengelola data sebagai admin BEM.</p>
</div>
<footer>&copy; {{ date('Y') }} BEM UNWAHAS</footer>
</body>
</html>
