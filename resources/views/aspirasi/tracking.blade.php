@extends('layouts.app')

@section('title', 'Lacak Status Aspirasi - BEM UNWAHAS')

@section('content')
<div class="py-12 bg-slate-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-xl mx-auto mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Transparansi Advokasi</span>
            <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Lacak Status Tiket Aspirasi</h1>
            <p class="mt-2 text-slate-600 text-sm">
                Masukkan ID Tiket atau Alamat Email yang kamu gunakan saat mengajukan aspirasi.
            </p>
        </div>

        <!-- Search Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm mb-8">
            <form method="get" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            ID Tiket
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="hash" class="w-4 h-4"></i>
                            </div>
                            <input type="text" id="id" name="id" value="{{ request('id') }}" placeholder="Contoh: 1 atau 00001"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none transition text-slate-900 text-sm font-medium">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Email Pelapor
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <input type="email" id="email" name="email" value="{{ request('email') }}" placeholder="nama@email.com"
                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none transition text-slate-900 text-sm font-medium">
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white font-bold text-sm shadow-md shadow-emerald-700/20 hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer">
                        <i data-lucide="search" class="w-4 h-4"></i>
                        <span>Cari & Lacak Tiket</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Result Section -->
        @if($aspirasi)
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm mb-8 space-y-6">
                <!-- Top Status Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Tiket Aspirasi</span>
                            <span class="font-mono text-emerald-700 font-bold text-sm">#ASP-{{ str_pad($aspirasi->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900 mt-1">{{ $aspirasi->nama }}</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Diajukan pada {{ $aspirasi->created_at ? $aspirasi->created_at->format('d M Y, H:i') : '-' }} WIB</p>
                    </div>

                    <div>
                        @php
                            $statusStyles = [
                                'diterima' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'diproses' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'ditindaklanjuti' => 'bg-purple-50 text-purple-700 border-purple-200',
                                'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            ];
                            $style = $statusStyles[$aspirasi->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold border {{ $style }}">
                            <span class="w-2 h-2 rounded-full bg-current"></span>
                            Status: {{ ucfirst($aspirasi->status) }}
                        </span>
                    </div>
                </div>

                <!-- Timeline Step Indicator -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">Progres Advokasi</h4>
                    @php
                        $stepMap = ['diterima' => 1, 'diproses' => 2, 'ditindaklanjuti' => 3, 'selesai' => 4];
                        $currentStep = $stepMap[$aspirasi->status] ?? 1;
                    @endphp
                    <div class="grid grid-cols-4 gap-2 text-center text-xs">
                        <div class="space-y-2">
                            <div class="h-2 rounded-full {{ $currentStep >= 1 ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                            <span class="font-semibold {{ $currentStep >= 1 ? 'text-emerald-700' : 'text-slate-400' }}">Diterima</span>
                        </div>
                        <div class="space-y-2">
                            <div class="h-2 rounded-full {{ $currentStep >= 2 ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                            <span class="font-semibold {{ $currentStep >= 2 ? 'text-emerald-700' : 'text-slate-400' }}">Diproses</span>
                        </div>
                        <div class="space-y-2">
                            <div class="h-2 rounded-full {{ $currentStep >= 3 ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                            <span class="font-semibold {{ $currentStep >= 3 ? 'text-emerald-700' : 'text-slate-400' }}">Ditindaklanjuti</span>
                        </div>
                        <div class="space-y-2">
                            <div class="h-2 rounded-full {{ $currentStep >= 4 ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                            <span class="font-semibold {{ $currentStep >= 4 ? 'text-emerald-700' : 'text-slate-400' }}">Selesai</span>
                        </div>
                    </div>
                </div>

                <!-- Aspirasi Content Details -->
                <div class="space-y-4 pt-4 border-t border-slate-100">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 font-semibold block">Kategori</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">{{ ucfirst($aspirasi->kategori ?? 'Umum') }}</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 font-semibold block">NIM Mahasiswa</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">{{ $aspirasi->nim ?? '-' }}</span>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Isi Aspirasi yang Disampaikan</h4>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                            {{ $aspirasi->isi }}
                        </div>
                    </div>

                    <!-- Official BEM Response -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Balasan / Tindak Lanjut Resmi BEM</h4>
                        @if($aspirasi->balasan)
                            <div class="p-5 rounded-2xl bg-emerald-50/80 border border-emerald-200 text-sm text-emerald-900 leading-relaxed whitespace-pre-line">
                                <div class="flex items-center gap-2 mb-2 font-bold text-emerald-800 text-xs uppercase tracking-wider">
                                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                                    Tanggapan Pengurus BEM UNWAHAS:
                                </div>
                                {{ $aspirasi->balasan }}
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-xs text-slate-500 flex items-center gap-2">
                                <i data-lucide="clock" class="w-4 h-4 text-slate-400 shrink-0"></i>
                                <span>Aspirasi ini sedang dalam antrean telaah pengurus BEM. Balasan resmi akan segera ditampilkan di sini.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @elseif(request()->filled('id') || request()->filled('email'))
            <!-- Not Found State -->
            <div class="bg-white rounded-3xl p-10 border border-slate-200/90 shadow-sm text-center">
                <div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center mx-auto mb-4 border border-rose-100">
                    <i data-lucide="search-x" class="w-8 h-8"></i>
                </div>
                <h3 class="font-bold text-lg text-slate-900">Tiket Tidak Ditemukan</h3>
                <p class="text-sm text-slate-500 mt-1 max-w-sm mx-auto">
                    Data aspirasi dengan ID atau email tersebut tidak ditemukan. Mohon pastikan kembali data yang Anda masukkan sudah sesuai.
                </p>
                <div class="mt-6">
                    <a href="{{ route('aspirasi.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 text-white font-semibold text-xs hover:bg-emerald-800 transition">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Kirim Aspirasi Baru</span>
                    </a>
                </div>
            </div>
        @else
            <!-- Initial State Info -->
            <div class="text-center py-8 text-xs text-slate-400">
                <i data-lucide="shield-alert" class="w-6 h-6 mx-auto mb-2 text-slate-300"></i>
                <span>Gunakan nomor ID tiket atau email yang didaftarkan untuk memeriksa respons terkini.</span>
            </div>
        @endif

    </div>
</div>
@endsection
