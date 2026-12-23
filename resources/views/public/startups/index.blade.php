@extends('layouts.public')

@section('title', 'Inkubator Bisnis Mahasiswa & Produk — STBN')

@section('content')
    <div class="bg-slate-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold uppercase tracking-wider">
                Modul Unggulan Sekolah Tinggi Bisnis Nusantara
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-3">Inkubator Bisnis Mahasiswa & Produk</h1>
            <p class="text-slate-300 mt-2 max-w-2xl text-sm sm:text-base">
                Jelajahi startup dan produk bisnis inovatif yang dikembangkan oleh mahasiswa STBN dari tahap ideasi hingga komersialisasi pasar.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <form method="GET" action="{{ route('startups.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama startup, produk, founder..." class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-amber-500 focus:outline-none">
            <select name="stage" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-amber-500 focus:outline-none">
                <option value="">Semua Tahap Inkubasi</option>
                @foreach ($stages as $key => $label)
                    <option value="{{ $key }}" @selected($selectedStage === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="category" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-amber-500 focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">Filter</button>
                <a href="{{ route('startups.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">Reset</a>
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($startups as $startup)
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="h-44 bg-gradient-to-br from-slate-800 to-blue-900 relative flex items-center justify-center overflow-hidden">
                        @if ($startup->image_path)
                            <img src="{{ \App\Services\MediaStorageService::url($startup->image_path) }}" alt="{{ $startup->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-3xl font-extrabold text-amber-400">{{ strtoupper(substr($startup->name, 0, 2)) }}</span>
                        @endif
                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-bold uppercase bg-amber-500 text-slate-950">
                            {{ $startup->stageLabel() }}
                        </span>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-blue-800 uppercase">{{ $startup->category }}</span>
                                <span class="text-xs text-slate-400">Cohort {{ $startup->cohort_year }}</span>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900 mt-1">{{ $startup->name }}</h2>
                            <p class="text-sm font-medium text-slate-600">{{ $startup->product_name }}</p>
                            <p class="text-sm text-slate-600 mt-2 line-clamp-3">{{ $startup->tagline ?? $startup->description }}</p>
                        </div>
                        <div class="pt-4 border-t border-slate-100">
                            <p class="text-xs text-slate-500">Founder: {{ $startup->founder_names }}</p>
                            <a href="{{ route('startups.show', $startup->slug) }}" class="mt-3 inline-flex items-center text-sm font-bold text-amber-600 hover:text-amber-700">
                                Lihat Profil Startup &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-slate-500 text-sm">Belum ada startup yang sesuai dengan filter.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $startups->links() }}
        </div>
    </div>
@endsection
