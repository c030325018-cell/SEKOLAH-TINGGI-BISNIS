<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sekolah Tinggi Bisnis Nusantara (STBN)')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased overflow-x-hidden">
    <header x-data="{ open: false }" class="sticky top-0 z-50 bg-slate-900/95 backdrop-blur border-b border-slate-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-amber-500 text-slate-950 font-extrabold text-sm shrink-0">
                        SB
                    </span>
                    <div class="leading-tight truncate">
                        <span class="block font-bold text-sm sm:text-base tracking-tight truncate">STBN</span>
                        <span class="block text-[11px] text-slate-300 truncate">Sekolah Tinggi Bisnis Nusantara</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}" class="hover:text-amber-400 transition {{ request()->routeIs('home') ? 'text-amber-400' : 'text-slate-200' }}">Beranda</a>
                    <a href="{{ route('profile') }}" class="hover:text-amber-400 transition {{ request()->routeIs('profile') ? 'text-amber-400' : 'text-slate-200' }}">Profil & Visi-Misi</a>
                    <a href="{{ route('study-programs.index') }}" class="hover:text-amber-400 transition {{ request()->routeIs('study-programs.*') ? 'text-amber-400' : 'text-slate-200' }}">Program Studi</a>
                    <a href="{{ route('startups.index') }}" class="hover:text-amber-400 transition {{ request()->routeIs('startups.*') ? 'text-amber-400 font-semibold' : 'text-amber-300' }}">Inkubator Bisnis</a>
                    <a href="{{ route('news.index') }}" class="hover:text-amber-400 transition {{ request()->routeIs('news.*') ? 'text-amber-400' : 'text-slate-200' }}">Berita</a>
                    <a href="{{ route('announcements.index') }}" class="hover:text-amber-400 transition {{ request()->routeIs('announcements.*') ? 'text-amber-400' : 'text-slate-200' }}">Pengumuman</a>
                    <a href="{{ route('facilities.index') }}" class="hover:text-amber-400 transition {{ request()->routeIs('facilities.*') ? 'text-amber-400' : 'text-slate-200' }}">Fasilitas</a>
                </nav>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold text-xs sm:text-sm transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white font-medium text-xs sm:text-sm transition">
                            Login Admin
                        </a>
                    @endauth

                    <button type="button" @click="open = !open" class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-200 hover:bg-slate-800 focus:outline-none" aria-label="Toggle Menu">
                        <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="open" x-cloak x-transition class="lg:hidden bg-slate-900 border-t border-slate-800 px-4 py-3 space-y-2 text-sm">
            <a href="{{ route('home') }}" class="block py-2 text-slate-200 hover:text-amber-400">Beranda</a>
            <a href="{{ route('profile') }}" class="block py-2 text-slate-200 hover:text-amber-400">Profil & Visi-Misi</a>
            <a href="{{ route('study-programs.index') }}" class="block py-2 text-slate-200 hover:text-amber-400">Program Studi</a>
            <a href="{{ route('startups.index') }}" class="block py-2 text-amber-400 font-semibold">Inkubator Bisnis Mahasiswa</a>
            <a href="{{ route('news.index') }}" class="block py-2 text-slate-200 hover:text-amber-400">Berita</a>
            <a href="{{ route('announcements.index') }}" class="block py-2 text-slate-200 hover:text-amber-400">Pengumuman</a>
            <a href="{{ route('facilities.index') }}" class="block py-2 text-slate-200 hover:text-amber-400">Fasilitas</a>
            <div class="pt-2 border-t border-slate-800">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="block w-full text-center py-2 rounded-lg bg-amber-500 text-slate-950 font-semibold">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center py-2 rounded-lg bg-slate-800 text-white font-medium">Login Admin</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-slate-950 text-slate-300 border-t border-slate-800 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-amber-500 text-slate-950 font-extrabold text-sm">SB</span>
                    <div>
                        <p class="font-bold text-white">Sekolah Tinggi Bisnis Nusantara</p>
                        <p class="text-xs text-slate-400">Business Leadership & Student Venture Hub</p>
                    </div>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Mencetak wirausaha digital, analis bisnis, dan pemimpin industri yang berdaya saing global melalui pendidikan berbasis praktik dan inkubasi startup mahasiswa.
                </p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Navigasi Cepat</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('profile') }}" class="hover:text-amber-400 transition">Profil & Visi-Misi</a></li>
                    <li><a href="{{ route('study-programs.index') }}" class="hover:text-amber-400 transition">Program Studi</a></li>
                    <li><a href="{{ route('startups.index') }}" class="hover:text-amber-400 transition">Inkubator Bisnis Mahasiswa</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-amber-400 transition">Berita Kampus</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="hover:text-amber-400 transition">Pengumuman Akademik</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="hover:text-amber-400 transition">Fasilitas Kampus</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Kontak Kampus</h3>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li>Jl. Nusantara Bisnis No. 5, Banjarmasin</li>
                    <li>Email: info@stbn.ac.id</li>
                    <li>Inkubator: inkubator@stbn.ac.id</li>
                    <li>Telp: (0511) 555-0185</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-900 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Sekolah Tinggi Bisnis Nusantara (STBN) — Portal Institusi & Inkubator Bisnis Mahasiswa.
        </div>
    </footer>
</body>
</html>
