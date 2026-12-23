<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — STBN')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased overflow-x-hidden" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-200 flex flex-col transition-transform duration-200 lg:static">
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-amber-500 text-slate-950 font-extrabold text-xs">SB</span>
                    <span class="font-bold text-white text-sm">Admin STBN</span>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">&times;</button>
            </div>

            <nav class="flex-1 p-4 space-y-1 text-sm overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500 text-slate-950 font-bold' : 'hover:bg-slate-800' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.startups.index') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.startups.*') ? 'bg-amber-500 text-slate-950 font-bold' : 'hover:bg-slate-800 text-amber-300' }}">
                    Inkubator Startup
                </a>
                <a href="{{ route('admin.news.index') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.news.*') ? 'bg-amber-500 text-slate-950 font-bold' : 'hover:bg-slate-800' }}">
                    Berita
                </a>
                <a href="{{ route('admin.announcements.index') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.announcements.*') ? 'bg-amber-500 text-slate-950 font-bold' : 'hover:bg-slate-800' }}">
                    Pengumuman
                </a>

                @if (auth()->user()->isAdmin())
                    <div class="pt-3 mt-3 border-t border-slate-800">
                        <p class="px-3 text-[11px] uppercase tracking-wider text-slate-500 font-semibold mb-1">Khusus Admin</p>
                        <a href="{{ route('admin.study-programs.index') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.study-programs.*') ? 'bg-amber-500 text-slate-950 font-bold' : 'hover:bg-slate-800' }}">
                            Program Studi
                        </a>
                        <a href="{{ route('admin.facilities.index') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.facilities.*') ? 'bg-amber-500 text-slate-950 font-bold' : 'hover:bg-slate-800' }}">
                            Fasilitas
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.users.*') ? 'bg-amber-500 text-slate-950 font-bold' : 'hover:bg-slate-800' }}">
                            Manajemen Pengguna
                        </a>
                    </div>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-800 space-y-2 text-xs">
                <a href="{{ route('home') }}" class="block text-slate-300 hover:text-amber-400">&larr; Lihat Portal Publik</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left text-red-400 hover:text-red-300 font-semibold">Keluar</button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-700" aria-label="Buka Sidebar">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-2 text-xs sm:text-sm">
                    <span class="font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                    <span class="px-2 py-0.5 rounded-full bg-slate-900 text-amber-400 text-[11px] font-bold uppercase">{{ auth()->user()->role }}</span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @if (session('status'))
                    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
