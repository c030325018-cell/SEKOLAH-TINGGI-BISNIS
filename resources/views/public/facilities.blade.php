@extends('layouts.public')

@section('title', 'Fasilitas Kampus — STBN')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Sarana & Prasarana</span>
            <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Fasilitas Kampus STBN</h1>
            <p class="text-slate-600 mt-2">Fasilitas modern untuk mendukung pembelajaran bisnis, riset pasar, dan pengembangan startup mahasiswa.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($facilities as $facility)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
                    @if ($facility->image_path)
                        <img src="{{ \App\Services\MediaStorageService::url($facility->image_path) }}" alt="{{ $facility->name }}" class="h-48 w-full object-cover">
                    @endif
                    <div class="p-6 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 text-xs font-semibold">{{ $facility->category }}</span>
                            <span class="text-xs text-slate-500">Kapasitas: {{ $facility->capacity ?? '-' }} orang</span>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900">{{ $facility->name }}</h2>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $facility->description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
