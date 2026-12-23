@extends('layouts.public')

@section('title', $news->title . ' — Berita STBN')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <a href="{{ route('news.index') }}" class="text-sm font-semibold text-blue-800 hover:underline">&larr; Kembali ke Daftar Berita</a>

        <article class="mt-6 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            @if ($news->image_path)
                <img src="{{ \App\Services\MediaStorageService::url($news->image_path) }}" alt="{{ $news->title }}" class="w-full max-h-96 object-cover">
            @endif
            <div class="p-6 sm:p-10 space-y-4">
                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                    <span>{{ optional($news->published_at)->format('d M Y') }}</span>
                    @if ($news->author)
                        <span>&bull; Oleh {{ $news->author->name }}</span>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">{{ $news->title }}</h1>
                @if ($news->excerpt)
                    <p class="text-base font-medium text-slate-600 border-l-4 border-amber-500 pl-4">{{ $news->excerpt }}</p>
                @endif
                <div class="prose max-w-none text-slate-700 leading-relaxed whitespace-pre-line pt-2">
                    {{ $news->content }}
                </div>
            </div>
        </article>

        @if ($relatedNews->isNotEmpty())
            <div class="mt-10">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Berita Lainnya</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach ($relatedNews as $item)
                        <a href="{{ route('news.show', $item->slug) }}" class="bg-white rounded-xl border border-slate-200 p-4 hover:border-amber-500 transition">
                            <p class="text-xs text-slate-500">{{ optional($item->published_at)->format('d M Y') }}</p>
                            <p class="font-semibold text-sm text-slate-900 mt-1 line-clamp-2">{{ $item->title }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
