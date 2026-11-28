<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BEM UNWAHAS - Portal Aspirasi Mahasiswa')</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        },
                        navy: {
                            800: '#0f172a',
                            900: '#020617',
                            950: '#080d1a',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        [x-cloak] { display: none !important; }
        .glass-header {
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased font-sans selection:bg-brand-500 selection:text-white">

    <!-- Top Announcement Bar -->
    <div class="bg-gradient-to-r from-emerald-700 via-teal-700 to-emerald-800 text-white text-xs font-medium py-2 px-4 text-center tracking-wide">
        <span class="inline-flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            Resmi Terintegrasi Sistem Informasi Akademik (SIKADU) UNWAHAS
        </span>
    </div>

    <!-- Main Navigation Header -->
    <header class="sticky top-0 z-50 bg-white/90 border-b border-slate-200/80 glass-header transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand / Logo -->
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-700 flex items-center justify-center text-white shadow-md shadow-emerald-600/20 group-hover:scale-105 transition-transform duration-300">
                        <i data-lucide="message-square-quote" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-lg tracking-tight text-slate-900 group-hover:text-emerald-700 transition-colors">BEM UNWAHAS</span>
                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60 rounded-full">Aspirasi</span>
                        </div>
                        <p class="text-xs text-slate-500 font-medium">Universitas Wahid Hasyim Semarang</p>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ url('/') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition-colors {{ request()->is('/') ? 'text-emerald-700 bg-emerald-50/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                        Beranda
                    </a>
                    <a href="{{ route('aspirasi.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('aspirasi.index') ? 'text-emerald-700 bg-emerald-50/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                        Kirim Aspirasi
                    </a>
                    <a href="{{ route('aspirasi.tracking') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('aspirasi.tracking') ? 'text-emerald-700 bg-emerald-50/80' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                        Lacak Aspirasi
                    </a>
                    <div class="h-5 w-px bg-slate-200 mx-2"></div>
                    <a href="{{ route('admin.aspirasi.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:text-emerald-700 bg-slate-100/80 hover:bg-emerald-50 transition-colors border border-slate-200/60">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                        <span>Admin BEM</span>
                    </a>
                </nav>

                <!-- Mobile Menu Button -->
                <div class="flex md:hidden">
                    <button type="button" id="mobile-menu-btn" class="p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Nav Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white/95 px-4 pt-3 pb-5 space-y-1">
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded-lg text-base font-semibold {{ request()->is('/') ? 'text-emerald-700 bg-emerald-50' : 'text-slate-700 hover:bg-slate-50' }}">
                Beranda
            </a>
            <a href="{{ route('aspirasi.index') }}" class="block px-3 py-2 rounded-lg text-base font-semibold {{ request()->routeIs('aspirasi.index') ? 'text-emerald-700 bg-emerald-50' : 'text-slate-700 hover:bg-slate-50' }}">
                Kirim Aspirasi
            </a>
            <a href="{{ route('aspirasi.tracking') }}" class="block px-3 py-2 rounded-lg text-base font-semibold {{ request()->routeIs('aspirasi.tracking') ? 'text-emerald-700 bg-emerald-50' : 'text-slate-700 hover:bg-slate-50' }}">
                Lacak Aspirasi
            </a>
            <a href="{{ route('admin.aspirasi.index') }}" class="block px-3 py-2 rounded-lg text-base font-semibold text-emerald-700 bg-emerald-50/60">
                Admin BEM
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Modern Footer -->
    <footer class="bg-white border-t border-slate-200 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-700 flex items-center justify-center text-white">
                            <i data-lucide="message-square-quote" class="w-5 h-5"></i>
                        </div>
                        <span class="font-bold text-lg text-slate-900">BEM Universitas Wahid Hasyim</span>
                    </div>
                    <p class="text-sm text-slate-500 leading-relaxed max-w-md">
                        Kanal aspirasi resmi Badan Eksekutif Mahasiswa (BEM) UNWAHAS. Menjadi jembatan advokasi yang solutif, transparan, dan akuntabel demi kemajuan civitas akademika UNWAHAS.
                    </p>
                    <div class="flex items-center gap-3 text-xs text-slate-400">
                        <span class="flex items-center gap-1"><i data-lucide="map-pin" class="w-3.5 h-3.5"></i> Kampus 1 Menoreh / Kampus 2 Nongkosawit, Semarang</span>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-4">Navigasi Layanan</h4>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        <li><a href="{{ url('/') }}" class="hover:text-emerald-700 transition-colors">Beranda Utama</a></li>
                        <li><a href="{{ route('aspirasi.index') }}" class="hover:text-emerald-700 transition-colors">Sampaikan Aspirasi</a></li>
                        <li><a href="{{ route('aspirasi.tracking') }}" class="hover:text-emerald-700 transition-colors">Lacak Status Tiket</a></li>
                        <li><a href="{{ route('admin.aspirasi.index') }}" class="hover:text-emerald-700 transition-colors">Portal Admin</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-4">Integrasi Kampus</h4>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
                        <div class="flex items-center gap-2 text-xs font-semibold text-emerald-800">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                            SIKADU UNWAHAS
                        </div>
                        <p class="text-xs text-slate-500 leading-normal">
                            Data kemahasiswaan diverifikasi otomatis melalui integrasi API SIKADU.
                        </p>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} BEM UNWAHAS Semarang. Hak Cipta Dilindungi.</p>
                <p class="flex items-center gap-1">
                    Dikembangkan untuk Mahasiswa UNWAHAS
                </p>
            </div>
        </div>
    </footer>

    <!-- Initialize Lucide Icons & Mobile Menu -->
    <script>
        lucide.createIcons();
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if(btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
