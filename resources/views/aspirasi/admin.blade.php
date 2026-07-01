<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Aspirasi - BEM UNWAHAS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: system-ui, sans-serif; margin:0; background:#f7f7fb; color:#1f1f2e; }
        header { background:#102a6b; color:#fff; padding: 22px 20px; text-align:center; }
        .wrap { max-width: 1100px; margin: 0 auto; padding: 24px 16px; }
        .card { background:#fff; padding: 16px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        .stats { display:grid; grid-template-columns: repeat(auto-fit,minmax(130px,1fr)); gap:12px; margin-bottom:14px; }
        .stat { background:#fff; padding:14px; border-radius:12px; text-align:center; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        .stat b { display:block; font-size:22px; color:#1e3a8a; }
        form.search { display:flex; gap:8px; flex-wrap:wrap; }
        input, select, button, textarea { padding:10px; border-radius:10px; border:1px solid #cbd5e1; font: inherit; }
        button { background:#1e3a8a; color:#fff; border:none; font-weight:700; cursor:pointer; }
        table { width:100%; border-collapse: collapse; margin-top: 12px; }
        th, td { text-align:left; padding:10px; border-bottom:1px solid #e5e7eb; vertical-align:top; }
        .badge { display:inline-block; padding:4px 8px; border-radius:999px; background:#e2e8f0; font-weight:700; font-size:12px; }
        a { color:#1e3a8a; }
    </style>
</head>
<body>
<header>
    <h1>Admin Aspirasi BEM UNWAHAS</h1>
</header>
<div class="wrap">
    <div class="stats">
        <div class="stat"><b>{{ $stats['total'] }}</b>Total</div>
        <div class="stat"><b>{{ $stats['diterima'] }}</b>Diterima</div>
        <div class="stat"><b>{{ $stats['diproses'] }}</b>Diproses</div>
        <div class="stat"><b>{{ $stats['ditindaklanjuti'] }}</b>Ditindaklanjuti</div>
        <div class="stat"><b>{{ $stats['selesai'] }}</b>Selesai</div>
    </div>

    <div class="card">
        <form class="search" method="get">
            <input name="q" placeholder="Cari nama/email/isi" value="{{ $request->q }}">
            <select name="status">
                <option value="">Semua status</option>
                <option value="diterima" @selected($request->status==='diterima')>Diterima</option>
                <option value="diproses" @selected($request->status==='diproses')>Diproses</option>
                <option value="ditindaklanjuti" @selected($request->status==='ditindaklanjuti')>Ditindaklanjuti</option>
                <option value="selesai" @selected($request->status==='selesai')>Selesai</option>
            </select>
            <button type="submit">Filter</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Balas</th>
                </tr>
            </thead>
            <tbody>
            @forelse($aspirasis as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->nama }} <br><small>{{ $item->nim }}</small></td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>
                        <form method="post" action="{{ route('admin.aspirasi.update', $item) }}">
                            @csrf
                            <select name="status" onchange="this.form.submit()">
                                <option value="diterima" @selected($item->status==='diterima')>Diterima</option>
                                <option value="diproses" @selected($item->status==='diproses')>Diproses</option>
                                <option value="ditindaklanjuti" @selected($item->status==='ditindaklanjuti')>Ditindaklanjuti</option>
                                <option value="selesai" @selected($item->status==='selesai')>Selesai</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <form method="post" action="{{ route('admin.aspirasi.update', $item) }}">
                            @csrf
                            <input type="hidden" name="status" value="{{ $item->status }}">
                            <textarea name="balasan" rows="3" placeholder="Balasan opsional">{{ $item->balasan }}</textarea>
                            <button type="submit">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>

        <div style="margin-top:14px;">
            {{ $aspirasis->links() }}
        </div>
    </div>

    <p><a href="/">&larr; Beranda</a></p>
    @if(session('ok'))
        <p>{{ session('ok') }}</p>
    @endif
</div>
</body>
</html>
