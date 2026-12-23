@extends('layouts.admin')

@section('title', 'Dashboard — Admin STBN')
@section('page_title', 'Dashboard Portal STBN')

@section('content')
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Startup Inkubator</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['startups'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Berita</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['news'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Pengumuman</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['announcements'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Program Studi</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['study_programs'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Fasilitas</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['facilities'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Pengguna</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['users'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-slate-900">Startup Inkubator Terbaru</h2>
                <a href="{{ route('admin.startups.index') }}" class="text-xs font-semibold text-amber-600 hover:underline">Kelola &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 text-sm">
                @foreach ($recentStartups as $startup)
                    <div class="py-2.5 flex items-center justify-between gap-2">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $startup->name }}</p>
                            <p class="text-xs text-slate-500">{{ $startup->product_name }}</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">{{ $startup->stageLabel() }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-slate-900">Berita Terbaru</h2>
                <a href="{{ route('admin.news.index') }}" class="text-xs font-semibold text-blue-800 hover:underline">Kelola &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 text-sm">
                @foreach ($recentNews as $item)
                    <div class="py-2.5 flex items-center justify-between gap-2">
                        <p class="font-medium text-slate-800 truncate">{{ $item->title }}</p>
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $item->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }} shrink-0">
                            {{ $item->is_published ? 'Terbit' : 'Draft' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
