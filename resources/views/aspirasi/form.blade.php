@extends('layouts.app')

@section('title', 'Kirim Aspirasi Mahasiswa - BEM UNWAHAS')

@section('content')
<div class="py-12 bg-slate-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb / Back -->
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-emerald-700 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <a href="{{ route('aspirasi.tracking') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition-colors">
                <i data-lucide="search" class="w-4 h-4"></i>
                <span>Sudah punya tiket? Lacak di sini</span>
            </a>
        </div>

        <!-- Header Card -->
        <div class="bg-gradient-to-r from-emerald-800 to-teal-800 rounded-3xl p-8 sm:p-10 text-white mb-8 shadow-xl shadow-emerald-950/10 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-44 h-44 rounded-full bg-white/5 blur-2xl"></div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-emerald-200 text-xs font-semibold mb-4 border border-white/15">
                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                Formulir Aspirasi Resmi
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Suarakan Masukan & Solusi</h1>
            <p class="mt-2 text-emerald-100/90 text-sm sm:text-base leading-relaxed">
                Setiap aspirasi yang masuk akan ditelaah dan ditindaklanjuti secara seksama oleh kementerian terkait di BEM UNWAHAS.
            </p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm">
            <form id="form-aspirasi" method="post" action="{{ route('aspirasi.store') }}" class="space-y-6">
                @csrf

                <!-- Section: Verifikasi SIKADU -->
                <div class="p-5 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                    <div class="flex items-center gap-2 mb-3">
                        <i data-lucide="shield-check" class="w-5 h-5 text-emerald-600"></i>
                        <h3 class="font-bold text-slate-900 text-sm sm:text-base">Verifikasi Identitas Mahasiswa (SIKADU)</h3>
                    </div>
                    
                    <div>
                        <label for="nim" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nomor Induk Mahasiswa (NIM) <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" id="nim" name="nim" value="{{ old('nim') }}" autocomplete="off" placeholder="Contoh: 211010123" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none transition text-slate-900 font-medium placeholder:text-slate-400">
                            <div id="nim-loader" class="hidden absolute right-3.5 top-3.5">
                                <i data-lucide="loader-2" class="w-5 h-5 text-emerald-600 animate-spin"></i>
                            </div>
                        </div>

                        <!-- Status Alert Box -->
                        <div id="nim-feedback" class="mt-2.5 hidden text-xs sm:text-sm p-3 rounded-xl flex items-start gap-2.5">
                            <!-- Injected via JavaScript -->
                        </div>

                        @error('nim')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Section: Nama Lengkap -->
                <div>
                    <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Nama Anda (akan otomatis terisi saat NIM valid)"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none transition text-slate-900 font-medium placeholder:text-slate-400">
                    </div>
                    @error('nama')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Section: Email -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Alamat Email Aktif <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none transition text-slate-900 font-medium placeholder:text-slate-400">
                    </div>
                    <p class="mt-1 text-xs text-slate-400">Digunakan untuk melacak status tiket dan menerima balasan resmi.</p>
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Section: Kategori -->
                <div>
                    <label for="kategori" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kategori Aspirasi
                    </label>
                    <div class="relative">
                        <select id="kategori" name="kategori"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none transition text-slate-900 font-medium bg-white">
                            <option value="">Pilih Kategori Aspirasi</option>
                            <option value="akademik" @selected(old('kategori')==='akademik')>Akademik & Perkuliahan</option>
                            <option value="fasilitas" @selected(old('kategori')==='fasilitas')>Fasilitas Kampus & Laboratorium</option>
                            <option value="organisasi" @selected(old('kategori')==='organisasi')>Organisasi & Kemahasiswaan</option>
                            <option value="non-akademik" @selected(old('kategori')==='non-akademik')>Finansial, UKT & Beasiswa</option>
                            <option value="lainnya" @selected(old('kategori')==='lainnya')>Lainnya / Masukan Umum</option>
                        </select>
                    </div>
                    @error('kategori')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Section: Isi Aspirasi -->
                <div>
                    <label for="isi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Isi Aspirasi / Keluhan / Saran <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="isi" name="isi" rows="6" required placeholder="Tuliskan detail aspirasi secara objektif, jelas, dan konstruktif..."
                        class="w-full p-4 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none transition text-slate-900 font-medium placeholder:text-slate-400">{{ old('isi') }}</textarea>
                    @error('isi')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <button type="submit" id="btn-submit"
                        class="w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white font-bold text-base shadow-lg shadow-emerald-700/20 hover:shadow-xl hover:shadow-emerald-700/30 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <i data-lucide="send" class="w-5 h-5"></i>
                        <span>Kirimkan Aspirasi Saya</span>
                    </button>
                    <p class="text-center text-xs text-slate-400 mt-3">
                        Aspirasi akan dijaga kerahasiaannya dan hanya diproses oleh tim advokasi BEM UNWAHAS.
                    </p>
                </div>
            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const nimInput = document.getElementById('nim');
    const namaInput = document.getElementById('nama');
    const nimFeedback = document.getElementById('nim-feedback');
    const nimLoader = document.getElementById('nim-loader');
    const form = document.getElementById('form-aspirasi');
    const submitBtn = document.getElementById('btn-submit');
    
    let isNimVerified = false;

    // Check if initial value exists
    if(nimInput.value.trim() !== '') {
        verifyNim(nimInput.value.trim());
    }

    nimInput.addEventListener('blur', () => {
        const val = nimInput.value.trim();
        if(val) {
            verifyNim(val);
        } else {
            resetFeedback();
        }
    });

    async function verifyNim(nim) {
        nimLoader.classList.remove('hidden');
        nimFeedback.classList.remove('hidden', 'bg-emerald-50', 'text-emerald-800', 'border-emerald-200', 'bg-rose-50', 'text-rose-800', 'border-rose-200');
        nimFeedback.classList.add('bg-slate-100', 'text-slate-600', 'border', 'border-slate-200');
        nimFeedback.innerHTML = `<i data-lucide="loader-2" class="w-4 h-4 animate-spin text-slate-500 shrink-0 mt-0.5"></i> <span>Memvalidasi identitas ke SIKADU UNWAHAS...</span>`;
        lucide.createIcons();

        try {
            const res = await fetch("{{ route('aspirasi.verify-nim') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ nim })
            });

            const data = await res.json();
            nimLoader.classList.add('hidden');

            if (data.valid) {
                isNimVerified = true;
                nimInput.classList.remove('border-rose-400', 'border-slate-300');
                nimInput.classList.add('border-emerald-500', 'bg-emerald-50/20');
                
                nimFeedback.className = "mt-2.5 text-xs sm:text-sm p-3 rounded-xl flex items-start gap-2.5 bg-emerald-50 text-emerald-800 border border-emerald-200";
                const nama = data.nama || '';
                nimFeedback.innerHTML = `
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                    <div>
                        <strong class="font-semibold">NIM Terverifikasi Resmi SIKADU!</strong>
                        ${nama ? `<p class="mt-0.5 text-xs text-emerald-700">Mahasiswa: <strong>${nama}</strong></p>` : ''}
                    </div>
                `;
                
                if (nama && !namaInput.value.trim()) {
                    namaInput.value = nama;
                }
            } else {
                isNimVerified = false;
                nimInput.classList.remove('border-emerald-500', 'bg-emerald-50/20');
                nimInput.classList.add('border-rose-400');
                
                nimFeedback.className = "mt-2.5 text-xs sm:text-sm p-3 rounded-xl flex items-start gap-2.5 bg-rose-50 text-rose-800 border border-rose-200";
                nimFeedback.innerHTML = `
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0 mt-0.5"></i>
                    <div>
                        <strong class="font-semibold">NIM Tidak Ditemukan</strong>
                        <p class="mt-0.5 text-xs text-rose-700">${data.message || 'Pastikan NIM terdaftar aktif di SIKADU UNWAHAS.'}</p>
                    </div>
                `;
            }
        } catch (e) {
            isNimVerified = false;
            nimLoader.classList.add('hidden');
            nimFeedback.className = "mt-2.5 text-xs sm:text-sm p-3 rounded-xl flex items-start gap-2.5 bg-amber-50 text-amber-800 border border-amber-200";
            nimFeedback.innerHTML = `
                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                <span>Gagal menghubungi server SIKADU. Silakan periksa koneksi atau coba beberapa saat lagi.</span>
            `;
        }
        lucide.createIcons();
    }

    function resetFeedback() {
        nimLoader.classList.add('hidden');
        nimFeedback.classList.add('hidden');
        nimInput.classList.remove('border-emerald-500', 'border-rose-400', 'bg-emerald-50/20');
        isNimVerified = false;
    }

    form.addEventListener('submit', (e) => {
        if (!isNimVerified) {
            e.preventDefault();
            nimInput.focus();
            nimFeedback.classList.remove('hidden');
            nimFeedback.className = "mt-2.5 text-xs sm:text-sm p-3 rounded-xl flex items-start gap-2.5 bg-rose-50 text-rose-800 border border-rose-200";
            nimFeedback.innerHTML = `
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0 mt-0.5"></i>
                <span>Harap masukkan NIM yang valid dan terverifikasi terlebih dahulu sebelum mengirim aspirasi.</span>
            `;
            lucide.createIcons();
        }
    });
});
</script>
@endpush
@endsection
