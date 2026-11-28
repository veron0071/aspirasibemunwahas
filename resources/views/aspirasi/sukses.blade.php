@extends('layouts.app')

@section('title', 'Aspirasi Berhasil Dikirim - BEM UNWAHAS')

@section('content')
<div class="py-16 bg-slate-50">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        
        <!-- Success Icon -->
        <div class="w-20 h-20 rounded-3xl bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-6 shadow-lg shadow-emerald-500/10 border border-emerald-200">
            <i data-lucide="check-check" class="w-10 h-10"></i>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-semibold mb-3">
            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Berhasil Diterima
        </span>

        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Terima Kasih, {{ $aspirasi->nama }}!</h1>
        <p class="mt-3 text-slate-600 text-base max-w-lg mx-auto leading-relaxed">
            Aspirasi kamu telah berhasil masuk ke sistem advokasi BEM UNWAHAS dan segera ditelaah oleh kementerian terkait.
        </p>

        <!-- Ticket Card -->
        <div class="mt-8 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm text-left">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <span class="text-xs uppercase font-bold tracking-wider text-slate-400">ID Tiket Aspirasi</span>
                    <div class="text-2xl font-black text-emerald-700 tracking-wider font-mono mt-0.5">
                        #ASP-{{ str_pad($aspirasi->id, 5, '0', STR_PAD_LEFT) }}
                    </div>
                </div>
                <button type="button" onclick="navigator.clipboard.writeText('{{ $aspirasi->id }}'); alert('ID Tiket disalin!');"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 text-xs font-semibold transition border border-slate-200 cursor-pointer">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    <span>Salin ID</span>
                </button>
            </div>

            <div class="mt-4 space-y-2.5 text-sm text-slate-600">
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-400 font-medium">Pelapor:</span>
                    <span class="font-semibold text-slate-800">{{ $aspirasi->nama }} (NIM: {{ $aspirasi->nim ?? '-' }})</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-400 font-medium">Kategori:</span>
                    <span class="font-semibold text-slate-800">{{ ucfirst($aspirasi->kategori ?? 'Umum') }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-slate-400 font-medium">Status Awal:</span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                        {{ ucfirst($aspirasi->status) }}
                    </span>
                </div>
            </div>

            <div class="mt-6 p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 text-xs text-amber-900 flex items-start gap-3">
                <i data-lucide="info" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                <p>Simpan ID tiket ini untuk memantau kemajuan tindak lanjut dan balasan dari pengurus BEM di halaman pelacakan.</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('aspirasi.tracking', ['id' => $aspirasi->id, 'email' => $aspirasi->email]) }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm shadow-md shadow-emerald-700/20 transition">
                <i data-lucide="search" class="w-4 h-4"></i>
                <span>Lacak Status Aspirasi Ini</span>
            </a>
            <a href="{{ url('/') }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm border border-slate-300 transition">
                <i data-lucide="home" class="w-4 h-4 text-slate-400"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

    </div>
</div>
@endsection
