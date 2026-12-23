@extends('layouts.public')

@section('title', 'Pengumuman — STBN')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Informasi Resmi</span>
            <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Pengumuman Akademik & Kemahasiswaan</h1>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100 shadow-sm">
            @forelse ($announcements as $announcement)
                <a href="{{ route('announcements.show', $announcement->slug) }}" class="block p-6 hover:bg-slate-50 transition">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h2 class="text-lg font-bold text-slate-900">{{ $announcement->title }}</h2>
                        <span class="text-xs font-semibold text-amber-700 bg-amber-50 px-3 py-1 rounded-full shrink-0 self-start">
                            {{ optional($announcement->published_at)->format('d M Y') }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-600 mt-2 line-clamp-2">{{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 160) }}</p>
                </a>
            @empty
                <p class="p-6 text-sm text-slate-500">Belum ada pengumuman yang dipublikasikan.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $announcements->links() }}
        </div>
    </div>
@endsection
