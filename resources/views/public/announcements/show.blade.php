@extends('layouts.public')

@section('title', $announcement->title . ' — Pengumuman STBN')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-blue-800 hover:underline">&larr; Kembali ke Pengumuman</a>

        <article class="mt-6 bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-sm space-y-4">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                {{ optional($announcement->published_at)->format('d M Y') }}
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $announcement->title }}</h1>
            <div class="text-slate-700 leading-relaxed whitespace-pre-line pt-2">
                {{ $announcement->content }}
            </div>
        </article>
    </div>
@endsection
