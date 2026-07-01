<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tracking Aspirasi - BEM UNWAHAS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: system-ui, sans-serif; margin:0; background:#f7f7fb; color:#1f1f2e; }
        header { background:#102a6b; color:#fff; padding: 22px 20px; text-align:center; }
        .wrap { max-width: 720px; margin: 0 auto; padding: 24px 16px; }
        .card { background:#fff; padding: 18px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        input, button { padding:12px; border-radius:10px; border:1px solid #cbd5e1; font: inherit; }
        button { background:#1e3a8a; color:#fff; border:none; font-weight:700; cursor:pointer; }
        .status { display:inline-block; padding:6px 10px; border-radius:999px; background:#e2e8f0; font-weight:700; }
        .status.diterima { background:#dbeafe; color:#1e3a8a; }
        .status.diproses { background:#fef3c7; color:#92400e; }
        .status.ditindaklanjuti { background:#fce7f3; color:#831843; }
        .status.selesai { background:#d1fae5; color:#064e3b; }
        a { color:#1e3a8a; }
    </style>
</head>
<body>
<header>
    <h1>Tracking Aspirasi</h1>
</header>
<div class="wrap">
    <div class="card">
        <form method="get">
            <label>ID Aspirasi</label>
            <input name="id" value="{{ $request->id }}">
            <label style="margin-top:10px;">Email</label>
            <input name="email" type="email" value="{{ $request->email }}">
            <button type="submit" style="margin-top:12px;">Lacak</button>
        </form>
    </div>

    @if($aspirasi)
        <div class="card" style="margin-top:14px;">
            <p><strong>ID:</strong> {{ $aspirasi->id }}</p>
            <p><strong>Nama:</strong> {{ $aspirasi->nama }}</p>
            <p><strong>Kategori:</strong> {{ $aspirasi->kategori ?? '-' }}</p>
            <p><strong>Isi:</strong> {{ $aspirasi->isi }}</p>
            <p><strong>Status:</strong> <span class="status {{ $aspirasi->status }}">{{ ucfirst($aspirasi->status) }}</span></p>
            @if($aspirasi->balasan)
                <p><strong>Balasan:</strong> {{ $aspirasi->balasan }}</p>
            @endif
        </div>
    @elseif($request->filled('id') || $request->filled('email'))
        <p>Data tidak ditemukan.</p>
    @endif

    <p style="margin-top:14px;"><a href="{{ route('aspirasi.index') }}">Kirim aspirasi baru</a></p>
    <p><a href="/">&larr; Beranda</a></p>
</div>
</body>
</html>
