@extends('layouts.app')

@section('title', 'Portal Aspirasi Mahasiswa - BEM UNWAHAS')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-b from-emerald-50/60 via-slate-50 to-slate-50 pt-16 pb-24 lg:pt-24 lg:pb-32 border-b border-slate-200/60">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#0596690a_1px,transparent_1px),linear-gradient(to_bottom,#0596690a_1px,transparent_1px)] bg-[size:3rem_3rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)]"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-100/70 text-emerald-800 text-xs font-semibold mb-6 border border-emerald-200 shadow-sm">
            <i data-lucide="sparkles" class="w-3.5 h-3.5 text-emerald-600"></i>
            Suara Mahasiswa untuk UNWAHAS Berkemajuan
        </div>

        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.15] max-w-4xl mx-auto">
            Ruang Suara & Advokasi Mahasiswa <span class="bg-gradient-to-r from-emerald-700 to-teal-600 bg-clip-text text-transparent">BEM UNWAHAS</span>
        </h1>

        <p class="mt-6 text-lg sm:text-xl text-slate-600 max-w-2xl mx-auto leading-relaxed">
            Sampaikan saran, keluhan akademik, fasilitas kampus, maupun gagasan kreatifmu secara aman, transparan, dan terhubung langsung dengan sistem verifikasi resmi SIKADU.
        </p>

        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4 max-w-md mx-auto">
            <a href="{{ route('aspirasi.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white font-semibold text-base shadow-lg shadow-emerald-700/25 hover:shadow-xl hover:shadow-emerald-700/35 hover:-translate-y-0.5 transition-all duration-200">
                <i data-lucide="send" class="w-5 h-5"></i>
                <span>Sampaikan Aspirasi</span>
            </a>
            <a href="{{ route('aspirasi.tracking') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 font-semibold text-base border border-slate-300 shadow-sm hover:border-slate-400 hover:-translate-y-0.5 transition-all duration-200">
                <i data-lucide="search" class="w-5 h-5 text-slate-500"></i>
                <span>Lacak Status Tiket</span>
            </a>
        </div>

        <!-- Trust Badges -->
        <div class="mt-14 pt-10 border-t border-slate-200/80 max-w-3xl mx-auto grid grid-cols-2 sm:grid-cols-3 gap-6 text-slate-600 text-sm">
            <div class="flex items-center justify-center gap-2">
                <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 shrink-0">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                </div>
                <span class="font-medium text-left">Verifikasi SIKADU</span>
            </div>
            <div class="flex items-center justify-center gap-2">
                <div class="w-8 h-8 rounded-full bg-teal-100 flex items-center justify-center text-teal-700 shrink-0">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </div>
                <span class="font-medium text-left">Respons Terpantau</span>
            </div>
            <div class="col-span-2 sm:col-span-1 flex items-center justify-center gap-2">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 shrink-0">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                </div>
                <span class="font-medium text-left">Privasi Terjaga</span>
            </div>
        </div>
    </div>
</section>

<!-- Flow Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Alur Aspirasi</span>
            <h2 class="text-3xl font-extrabold text-slate-900 mt-2">Bagaimana Aspirasimu Diproses?</h2>
            <p class="mt-3 text-slate-600">Empat langkah mudah mulai dari pengajuan hingga tindak lanjut solusi bersama BEM.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Step 1 -->
            <div class="relative bg-slate-50/80 rounded-2xl p-6 border border-slate-200/70 hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-emerald-700 text-white flex items-center justify-center font-bold text-lg mb-5 shadow-sm">
                    1
                </div>
                <h3 class="font-bold text-lg text-slate-900 mb-2">Validasi NIM</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Ketik NIM-mu untuk diverifikasi otomatis via SIKADU. Sistem mendeteksi nama mahasiswa aktif UNWAHAS.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="relative bg-slate-50/80 rounded-2xl p-6 border border-slate-200/70 hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-teal-700 text-white flex items-center justify-center font-bold text-lg mb-5 shadow-sm">
                    2
                </div>
                <h3 class="font-bold text-lg text-slate-900 mb-2">Isi Aspirasi</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Tuliskan kendala akademik, fasilitas, maupun ide secara lugas dan pilih kategori yang sesuai.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="relative bg-slate-50/80 rounded-2xl p-6 border border-slate-200/70 hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-sky-700 text-white flex items-center justify-center font-bold text-lg mb-5 shadow-sm">
                    3
                </div>
                <h3 class="font-bold text-lg text-slate-900 mb-2">Dapatkan ID Tiket</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Setelah terkirim, kamu menerima ID unik tiket untuk memantau status secara langsung kapan pun.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="relative bg-slate-50/80 rounded-2xl p-6 border border-slate-200/70 hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-indigo-700 text-white flex items-center justify-center font-bold text-lg mb-5 shadow-sm">
                    4
                </div>
                <h3 class="font-bold text-lg text-slate-900 mb-2">Advokasi & Balasan</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Pengurus BEM mengkaji, mengadvokasikan ke birokrasi kampus, dan memberikan balasan resmi.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-20 bg-slate-50 border-t border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Kategori Advokasi</span>
            <h2 class="text-3xl font-extrabold text-slate-900 mt-2">Ruang Lingkup Aspirasi</h2>
            <p class="mt-3 text-slate-600">Berbagai bidang yang siap kami tampung dan perjuangkan solusinya.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:border-emerald-300 transition-all">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-4">
                    <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                </div>
                <h3 class="font-bold text-slate-900 text-base mb-1">Akademik & Perkuliahan</h3>
                <p class="text-sm text-slate-500">Jadwal kuliah, sistem SIKADU, KRS, dosen, kurikulum, serta administrasi fakultas.</p>
            </div>

            <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:border-emerald-300 transition-all">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center mb-4">
                    <i data-lucide="building-2" class="w-5 h-5"></i>
                </div>
                <h3 class="font-bold text-slate-900 text-base mb-1">Fasilitas Kampus</h3>
                <p class="text-sm text-slate-500">Ruang kelas, laboratorium, Wi-Fi kampus, perpustakaan, parkir, dan toilet.</p>
            </div>

            <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:border-emerald-300 transition-all">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center mb-4">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
                <h3 class="font-bold text-slate-900 text-base mb-1">Organisasi & Kemahasiswaan</h3>
                <p class="text-sm text-slate-500">Kegiatan UKM, perizinan acara kampus, dana kegiatan mahasiswa, dan sinergi ormawa.</p>
            </div>

            <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:border-emerald-300 transition-all">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center mb-4">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
                <h3 class="font-bold text-slate-900 text-base mb-1">Finansial & Beasiswa</h3>
                <p class="text-sm text-slate-500">Informasi dan kendala terkait beasiswa, sistem pembayaran UKT, serta dispensasi.</p>
            </div>

            <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:border-emerald-300 transition-all">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center mb-4">
                    <i data-lucide="lightbulb" class="w-5 h-5"></i>
                </div>
                <h3 class="font-bold text-slate-900 text-base mb-1">Inovasi & Gagasan</h3>
                <p class="text-sm text-slate-500">Sumbang saran program kerja baru, kolaborasi eksternal, dan ide kreatif mahasiswa.</p>
            </div>

            <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:border-emerald-300 transition-all">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center mb-4">
                    <i data-lucide="help-circle" class="w-5 h-5"></i>
                </div>
                <h3 class="font-bold text-slate-900 text-base mb-1">Lainnya</h3>
                <p class="text-sm text-slate-500">Keluhan atau masukan di luar kategori di atas yang memerlukan bantuan advokasi BEM.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-16 bg-gradient-to-r from-emerald-800 via-teal-800 to-emerald-900 text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Punya Suara untuk Perubahan UNWAHAS yang Lebih Baik?</h2>
        <p class="mt-4 text-emerald-100 text-base max-w-2xl mx-auto">
            Jangan pendam aspirasimu. Mari kita wujudkan kampus yang inklusif, nyaman, dan berprestasi bersama BEM UNWAHAS.
        </p>
        <div class="mt-8">
            <a href="{{ route('aspirasi.index') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-2xl bg-white text-emerald-900 font-bold hover:bg-emerald-50 shadow-lg hover:shadow-xl hover:scale-105 transition-all">
                <i data-lucide="edit-3" class="w-5 h-5 text-emerald-700"></i>
                <span>Tulis Aspirasi Sekarang</span>
            </a>
        </div>
    </div>
</section>
@endsection
