<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Aspirasi - BEM UNWAHAS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: system-ui, sans-serif; margin:0; background:#f7f7fb; color:#1f1f2e; }
        header { background:#102a6b; color:#fff; padding: 22px 20px; text-align:center; }
        .wrap { max-width: 720px; margin: 0 auto; padding: 24px 16px; }
        .card { background:#fff; padding: 18px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        label { display:block; font-weight:600; margin: 12px 0 6px; }
        input, select, textarea { width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:10px; font: inherit; }
        button { margin-top:16px; padding:12px 16px; background:#1e3a8a; color:#fff; border:none; border-radius:10px; font-weight:700; cursor:pointer; }
        .back { display:inline-block; margin-top:14px; color:#1e3a8a; text-decoration:none; font-weight:600; }
        .error { color:#b91c1c; font-size:13px; }
        .nim-status { font-size:13px; margin-top:6px; }
        .nim-status.ok { color:#047857; }
        .nim-status.fail { color:#b91c1c; }
        .verified { border-color:#10b981 !important; }
        .invalid { border-color:#ef4444 !important; }
    </style>
</head>
<body>
<header>
    <h1>Form Aspirasi Mahasiswa</h1>
</header>
<div class="wrap">
    <div class="card">
        <form id="form-aspirasi" method="post" action="{{ route('aspirasi.store') }}">
            @csrf
            <label for="nim">NIM</label>
            <input id="nim" name="nim" value="{{ old('nim') }}" autocomplete="off">
            <div id="nim-status" class="nim-status"></div>
            @error('nim') <div class="error">{{ $message }}</div> @enderror

            <label for="nama">Nama Lengkap</label>
            <input id="nama" name="nama" value="{{ old('nama') }}" required>
            @error('nama') <div class="error">{{ $message }}</div> @enderror

            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori">
                <option value="">Pilih kategori</option>
                <option value="akademik">Akademik</option>
                <option value="non-akademik">Non-Akademik</option>
                <option value="fasilitas">Fasilitas</option>
                <option value="organisasi">Organisasi</option>
                <option value="lainnya">Lainnya</option>
            </select>
            @error('kategori') <div class="error">{{ $message }}</div> @enderror

            <label for="isi">Isi Aspirasi</label>
            <textarea id="isi" name="isi" rows="5" required>{{ old('isi') }}</textarea>
            @error('isi') <div class="error">{{ $message }}</div> @enderror

            <button type="submit">Kirim Aspirasi</button>
        </form>
        <a class="back" href="{{ route('aspirasi.tracking') }}">Tracking aspirasi</a>
        <a class="back" href="/">&larr; Beranda</a>
    </div>
</div>

<script>
const nimInput = document.getElementById('nim');
const namaInput = document.getElementById('nama');
const nimStatus = document.getElementById('nim-status');
const form = document.getElementById('form-aspirasi');
let nimVerified = false;

nimInput.addEventListener('blur', async () => {
    const nim = nimInput.value.trim();
    nimStatus.textContent = '';
    nimInput.classList.remove('verified', 'invalid');

    if (!nim) return;

    nimStatus.textContent = 'Memverifikasi...';
    nimStatus.className = 'nim-status';

    try {
        const res = await fetch("{{ route('aspirasi.verify-nim') }}", {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}", 'Accept': 'application/json', 'Content-Type': 'application/json'},
            body: JSON.stringify({nim})
        });
        const data = await res.json();

        if (data.valid) {
            nimVerified = true;
            nimInput.classList.add('verified');
            const nama = data.nama || '';
            nimStatus.textContent = 'NIM terverifikasi' + (nama ? ': ' + nama : '');
            nimStatus.className = 'nim-status ok';
            if (nama && !namaInput.value.trim()) namaInput.value = nama;
        } else {
            nimVerified = false;
            nimInput.classList.add('invalid');
            nimStatus.textContent = data.message || 'NIM tidak valid.';
            nimStatus.className = 'nim-status fail';
            if (data.debug) alert('DEBUG SIKADU\n' + JSON.stringify(data.debug, null, 2));
        }
    } catch (e) {
        nimVerified = false;
        nimInput.classList.add('invalid');
        nimStatus.textContent = 'Gagal menghubungi SIKADU.';
        nimStatus.className = 'nim-status fail';
    }
});

form.addEventListener('submit', (e) => {
    if (!nimVerified) {
        e.preventDefault();
        nimStatus.textContent = 'Harap verifikasi NIM terlebih dahulu.';
        nimStatus.className = 'nim-status fail';
        nimInput.focus();
    }
});
</script>
</body>
</html>
