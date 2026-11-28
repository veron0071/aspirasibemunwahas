@extends('layouts.app')

@section('title', 'Admin Aspirasi - BEM UNWAHAS')

@section('content')
<div class="py-10 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold mb-2">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                    Portal Internal Pengurus BEM
                </div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Manajemen Aspirasi Mahasiswa</h1>
                <p class="text-sm text-slate-500 mt-1">Pantau, advokasi, dan berikan balasan resmi untuk setiap suara mahasiswa UNWAHAS.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('aspirasi.index') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 shadow-sm transition">
                    <i data-lucide="external-link" class="w-4 h-4 text-slate-400"></i>
                    <span>Buka Form Publik</span>
                </a>
            </div>
        </div>

        <!-- Success Alert -->
        @if(session('ok'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                    <span class="font-semibold">{{ session('ok') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif

        <!-- Stats Overview Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
            <!-- Total -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <div class="flex items-center justify-between text-slate-400 mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider">Total Masuk</span>
                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                        <i data-lucide="inbox" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-3xl font-black text-slate-900 font-mono">{{ $stats['total'] }}</div>
                <span class="text-xs text-slate-400 mt-1 block">Semua aspirasi</span>
            </div>

            <!-- Diterima -->
            <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm">
                <div class="flex items-center justify-between text-blue-500 mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Diterima</span>
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-3xl font-black text-blue-700 font-mono">{{ $stats['diterima'] }}</div>
                <span class="text-xs text-blue-600/80 mt-1 block">Menunggu telaah</span>
            </div>

            <!-- Diproses -->
            <div class="bg-white p-5 rounded-2xl border border-amber-100 shadow-sm">
                <div class="flex items-center justify-between text-amber-500 mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Diproses</span>
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i data-lucide="clock" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-3xl font-black text-amber-700 font-mono">{{ $stats['diproses'] }}</div>
                <span class="text-xs text-amber-600/80 mt-1 block">Kajian internal</span>
            </div>

            <!-- Ditindaklanjuti -->
            <div class="bg-white p-5 rounded-2xl border border-purple-100 shadow-sm">
                <div class="flex items-center justify-between text-purple-500 mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Advokasi</span>
                    <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                        <i data-lucide="send-to-back" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-3xl font-black text-purple-700 font-mono">{{ $stats['ditindaklanjuti'] }}</div>
                <span class="text-xs text-purple-600/80 mt-1 block">Ke pihak kampus</span>
            </div>

            <!-- Selesai -->
            <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm col-span-2 sm:col-span-1">
                <div class="flex items-center justify-between text-emerald-500 mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Selesai</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-3xl font-black text-emerald-700 font-mono">{{ $stats['selesai'] }}</div>
                <span class="text-xs text-emerald-600/80 mt-1 block">Solusi terjawab</span>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm mb-6">
            <form method="get" class="flex flex-col sm:flex-row items-center gap-3">
                <div class="relative flex-grow w-full">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama mahasiswa, email, atau kata kunci aspirasi..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-800">
                </div>

                <div class="w-full sm:w-56">
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-800 bg-white">
                        <option value="">Semua Status</option>
                        <option value="diterima" @selected(request('status')==='diterima')>Diterima</option>
                        <option value="diproses" @selected(request('status')==='diproses')>Diproses</option>
                        <option value="ditindaklanjuti" @selected(request('status')==='ditindaklanjuti')>Ditindaklanjuti</option>
                        <option value="selesai" @selected(request('status')==='selesai')>Selesai</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition flex items-center justify-center gap-1.5 cursor-pointer">
                        <i data-lucide="filter" class="w-4 h-4"></i>
                        <span>Filter</span>
                    </button>
                    @if(request('q') || request('status'))
                        <a href="{{ route('admin.aspirasi.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50/80 text-xs uppercase font-bold text-slate-500 border-b border-slate-200 tracking-wider">
                        <tr>
                            <th class="py-4 px-6 w-20">ID</th>
                            <th class="py-4 px-6">Pelapor</th>
                            <th class="py-4 px-6">Kategori & Tanggal</th>
                            <th class="py-4 px-6 min-w-[280px]">Isi Aspirasi</th>
                            <th class="py-4 px-6 min-w-[180px]">Status</th>
                            <th class="py-4 px-6 min-w-[300px]">Tanggapan / Balasan BEM</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($aspirasis as $item)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <!-- ID -->
                                <td class="py-4 px-6 font-mono font-bold text-xs text-emerald-800 align-top">
                                    #{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
                                </td>

                                <!-- Pelapor -->
                                <td class="py-4 px-6 align-top">
                                    <div class="font-bold text-slate-900">{{ $item->nama }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">NIM: <span class="font-mono font-medium">{{ $item->nim ?? '-' }}</span></div>
                                    <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-1">
                                        <i data-lucide="mail" class="w-3 h-3"></i>
                                        <span>{{ $item->email }}</span>
                                    </div>
                                </td>

                                <!-- Kategori & Tanggal -->
                                <td class="py-4 px-6 align-top">
                                    <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-700">
                                        {{ ucfirst($item->kategori ?? 'Umum') }}
                                    </span>
                                    <div class="text-[11px] text-slate-400 mt-2">
                                        {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}
                                    </div>
                                </td>

                                <!-- Isi Aspirasi -->
                                <td class="py-4 px-6 align-top text-slate-700 leading-relaxed text-xs">
                                    <div class="max-h-32 overflow-y-auto p-2.5 rounded-xl bg-slate-50 border border-slate-100 whitespace-pre-line">
                                        {{ $item->isi }}
                                    </div>
                                </td>

                                <!-- Status Action -->
                                <td class="py-4 px-6 align-top">
                                    <form method="post" action="{{ route('admin.aspirasi.update', $item) }}">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()"
                                            class="w-full text-xs font-bold py-2 px-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none cursor-pointer
                                            {{ $item->status === 'diterima' ? 'bg-blue-50 text-blue-700 border-blue-200' : '' }}
                                            {{ $item->status === 'diproses' ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                                            {{ $item->status === 'ditindaklanjuti' ? 'bg-purple-50 text-purple-700 border-purple-200' : '' }}
                                            {{ $item->status === 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}">
                                            <option value="diterima" @selected($item->status==='diterima')>Diterima</option>
                                            <option value="diproses" @selected($item->status==='diproses')>Diproses</option>
                                            <option value="ditindaklanjuti" @selected($item->status==='ditindaklanjuti')>Ditindaklanjuti</option>
                                            <option value="selesai" @selected($item->status==='selesai')>Selesai</option>
                                        </select>
                                    </form>
                                    <span class="text-[10px] text-slate-400 mt-1 block">Otomatis tersimpan saat status diganti</span>
                                </td>

                                <!-- Balasan BEM -->
                                <td class="py-4 px-6 align-top">
                                    <form method="post" action="{{ route('admin.aspirasi.update', $item) }}" class="space-y-2">
                                        @csrf
                                        <input type="hidden" name="status" value="{{ $item->status }}">
                                        <textarea name="balasan" rows="2" placeholder="Tulis balasan atau progres tindak lanjut..."
                                            class="w-full p-2.5 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-slate-800 placeholder:text-slate-400">{{ $item->balasan }}</textarea>
                                        <div class="flex justify-end">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs flex items-center gap-1 transition cursor-pointer">
                                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                                <span>Simpan Balasan</span>
                                            </button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-slate-400">
                                    <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                    <p class="font-medium text-slate-500 text-sm">Belum ada aspirasi yang sesuai dengan kriteria.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($aspirasis->hasPages())
                <div class="p-6 border-t border-slate-100 bg-slate-50/50">
                    {{ $aspirasis->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
