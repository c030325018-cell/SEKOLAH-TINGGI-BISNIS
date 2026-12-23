@extends('layouts.public')

@section('title', 'Beranda — Sekolah Tinggi Bisnis Nusantara (STBN)')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/15 border border-amber-400/30 text-amber-300 text-xs font-semibold tracking-wide uppercase">
                        Kampus Bisnis & Inkubator Startup Mahasiswa
                    </span>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                        Mencetak Pemimpin Bisnis & Pendiri Startup Berdaya Saing Global
                    </h1>
                    <p class="text-slate-300 text-base sm:text-lg leading-relaxed max-w-2xl">
                        Sekolah Tinggi Bisnis Nusantara (STBN) memadukan kurikulum manajemen, akuntansi, dan kewirausahaan digital dengan Inkubator Bisnis Mahasiswa untuk melahirkan produk nyata siap pasar.
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('startups.index') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm transition shadow-lg shadow-amber-500/20">
                            Jelajahi Inkubator Bisnis
                        </a>
                        <a href="{{ route('study-programs.index') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm transition">
                            Lihat Program Studi
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5">
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-6 space-y-4 backdrop-blur-sm">
                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-400">Statistik Ekosistem Kampus</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-slate-900/70 rounded-xl p-4 border border-slate-800">
                                <p class="text-2xl font-extrabold text-white">{{ $programs->count() }}</p>
                                <p class="text-xs text-slate-300 mt-1">Program Studi Bisnis</p>
                            </div>
                            <div class="bg-slate-900/70 rounded-xl p-4 border border-slate-800">
                                <p class="text-2xl font-extrabold text-amber-400">{{ $featuredStartups->count() }}+</p>
                                <p class="text-xs text-slate-300 mt-1">Startup Binaan Aktif</p>
                            </div>
                            <div class="bg-slate-900/70 rounded-xl p-4 border border-slate-800">
                                <p class="text-2xl font-extrabold text-white">{{ $facilities->count() }}</p>
                                <p class="text-xs text-slate-300 mt-1">Fasilitas Modern</p>
                            </div>
                            <div class="bg-slate-900/70 rounded-xl p-4 border border-slate-800">
                                <p class="text-2xl font-extrabold text-white">Unggul</p>
                                <p class="text-xs text-slate-300 mt-1">Kurikulum Praktik</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Ketua & Visi-Misi --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Sambutan Ketua STBN</span>
                    <h2 class="text-2xl font-bold text-slate-900 mt-2">Membangun Kompetensi Bisnis dari Ruang Kuliah ke Pasar Nyata</h2>
                    <p class="mt-4 text-slate-600 leading-relaxed text-sm sm:text-base">
                        "Selamat datang di Portal Resmi Sekolah Tinggi Bisnis Nusantara. Kami berkomitmen mendampingi mahasiswa bukan hanya menguasai teori manajemen dan keuangan, tetapi juga berani membangun produk inovatif melalui Inkubator Bisnis Mahasiswa STBN."
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-slate-900 text-amber-400 flex items-center justify-center font-bold text-sm shrink-0">
                        DR
                    </div>
                    <div>
                        <p class="font-bold text-slate-900 text-sm">Dr. Hendra Kusuma, M.B.A.</p>
                        <p class="text-xs text-slate-500">Ketua Sekolah Tinggi Bisnis Nusantara</p>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-5 bg-slate-900 text-white rounded-2xl p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Visi & Misi Institusi</span>
                    <h3 class="text-xl font-bold mt-2">Visi STBN 2030</h3>
                    <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                        Menjadi perguruan tinggi bisnis terkemuka yang menghasilkan lulusan profesional, adaptif teknologi, dan wirausaha berdampak di tingkat nasional maupun regional.
                    </p>
                    <ul class="mt-4 space-y-2 text-sm text-slate-300 list-disc list-inside">
                        <li>Pendidikan bisnis terapan berbasis proyek dan studi kasus nyata.</li>
                        <li>Akselerasi produk mahasiswa melalui inkubator bisnis kampus.</li>
                        <li>Kolaborasi riset dan kemitraan strategis dengan industri serta UMKM.</li>
                    </ul>
                </div>
                <div class="mt-6">
                    <a href="{{ route('profile') }}" class="text-sm font-semibold text-amber-400 hover:text-amber-300">
                        Baca Profil Lengkap &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Modul Khusus: Inkubator Bisnis Mahasiswa dan Produk --}}
    <section class="bg-slate-100 border-y border-slate-200 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold uppercase tracking-wider">
                        Modul Unggulan STBN
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-2">Inkubator Bisnis Mahasiswa & Produk</h2>
                    <p class="text-slate-600 text-sm sm:text-base mt-1">Showcase startup dan produk inovatif karya mahasiswa binaan Inkubator Bisnis STBN.</p>
                </div>
                <a href="{{ route('startups.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition shrink-0">
                    Lihat Semua Startup &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($featuredStartups as $startup)
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                        <div class="h-40 bg-gradient-to-br from-slate-800 to-blue-900 relative flex items-center justify-center overflow-hidden">
                            @if ($startup->image_path)
                                <img src="{{ \App\Services\MediaStorageService::url($startup->image_path) }}" alt="{{ $startup->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-2xl font-extrabold text-amber-400 tracking-tight">{{ strtoupper(substr($startup->name, 0, 2)) }}</span>
                            @endif
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[11px] font-bold uppercase bg-amber-500 text-slate-950">
                                {{ $startup->stageLabel() }}
                            </span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <p class="text-xs font-semibold text-blue-800 uppercase tracking-wide">{{ $startup->category }}</p>
                                <h3 class="text-lg font-bold text-slate-900 mt-1">{{ $startup->name }}</h3>
                                <p class="text-xs font-medium text-slate-500">{{ $startup->product_name }}</p>
                                <p class="text-sm text-slate-600 mt-2 line-clamp-2">{{ $startup->tagline ?? $startup->description }}</p>
                            </div>
                            <div class="pt-3 border-t border-slate-100">
                                <p class="text-xs text-slate-500 truncate">Tim: {{ $startup->founder_names }}</p>
                                <a href="{{ route('startups.show', $startup->slug) }}" class="mt-3 inline-flex items-center text-sm font-semibold text-amber-600 hover:text-amber-700">
                                    Detail Produk &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full text-slate-500 text-sm">Belum ada startup yang dipublikasikan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-blue-800">Akademik</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Program Studi</h2>
            </div>
            <a href="{{ route('study-programs.index') }}" class="text-sm font-semibold text-blue-800 hover:underline">Semua Program Studi &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($programs as $program)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-900 text-xs font-bold">{{ $program->degree }}</span>
                            <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md">Akreditasi {{ $program->accreditation }}</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $program->name }}</h3>
                        <p class="text-sm text-slate-600 mt-2 line-clamp-3">{{ $program->description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-slate-900">Berita Terbaru</h2>
                    <a href="{{ route('news.index') }}" class="text-sm font-semibold text-blue-800 hover:underline">Semua Berita &rarr;</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($latestNews as $item)
                        <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
                            <div class="h-36 bg-slate-800 overflow-hidden flex items-center justify-center">
                                @if ($item->image_path)
                                    <img src="{{ \App\Services\MediaStorageService::url($item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-xs uppercase tracking-widest text-slate-400">Berita STBN</span>
                                @endif
                            </div>
                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <p class="text-xs text-slate-500">{{ optional($item->published_at)->format('d M Y') }}</p>
                                    <h3 class="font-bold text-slate-900 mt-1 text-sm leading-snug line-clamp-2">{{ $item->title }}</h3>
                                </div>
                                <a href="{{ route('news.show', $item->slug) }}" class="mt-3 text-xs font-semibold text-amber-600 hover:text-amber-700">Baca Selengkapnya &rarr;</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-slate-900">Pengumuman</h2>
                    <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-blue-800 hover:underline">Lihat Semua</a>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100 shadow-sm">
                    @foreach ($announcements as $announcement)
                        <a href="{{ route('announcements.show', $announcement->slug) }}" class="block p-4 hover:bg-slate-50 transition">
                            <p class="text-xs text-amber-600 font-semibold">{{ optional($announcement->published_at)->format('d M Y') }}</p>
                            <p class="text-sm font-semibold text-slate-900 mt-1 line-clamp-2">{{ $announcement->title }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex items-center justify-between mb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-blue-800">Sarana & Prasarana</span>
                <h2 class="text-2xl font-bold text-slate-900 mt-1">Fasilitas Kampus</h2>
            </div>
            <a href="{{ route('facilities.index') }}" class="text-sm font-semibold text-blue-800 hover:underline">Semua Fasilitas &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($facilities as $facility)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <span class="text-xs font-semibold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-md">{{ $facility->category }}</span>
                    <h3 class="font-bold text-slate-900 mt-3 text-base">{{ $facility->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1">Kapasitas: {{ $facility->capacity ?? '-' }} orang</p>
                    <p class="text-sm text-slate-600 mt-2 line-clamp-3">{{ $facility->description }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection
