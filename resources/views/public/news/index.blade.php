@extends('layouts.public')

@section('title', 'Berita Kampus — STBN')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Informasi Terkini</span>
                <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Berita Sekolah Tinggi Bisnis Nusantara</h1>
            </div>
            <form method="GET" action="{{ route('news.index') }}" class="flex gap-2 w-full md:w-80">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari berita..." class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-amber-500 focus:outline-none">
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 shrink-0">Cari</button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($newsList as $item)
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
                    <div class="h-44 bg-slate-800 flex items-center justify-center overflow-hidden">
                        @if ($item->image_path)
                            <img src="{{ \App\Services\MediaStorageService::url($item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-xs uppercase tracking-widest text-slate-400">Berita STBN</span>
                        @endif
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <p class="text-xs text-slate-500">{{ optional($item->published_at)->format('d M Y') }}</p>
                            <h2 class="text-lg font-bold text-slate-900 mt-1 leading-snug">{{ $item->title }}</h2>
                            <p class="text-sm text-slate-600 mt-2 line-clamp-3">{{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 120) }}</p>
                        </div>
                        <a href="{{ route('news.show', $item->slug) }}" class="inline-flex items-center text-sm font-semibold text-amber-600 hover:text-amber-700">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-slate-500 text-sm">Tidak ada berita yang ditemukan.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $newsList->links() }}
        </div>
    </div>
@endsection
