@extends('layouts.public')

@section('title', $startup->name . ' — Inkubator Bisnis STBN')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <a href="{{ route('startups.index') }}" class="text-sm font-semibold text-blue-800 hover:underline">&larr; Kembali ke Katalog Inkubator</a>

        <div class="mt-6 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-12">
                <div class="md:col-span-5 bg-gradient-to-br from-slate-900 to-blue-950 flex items-center justify-center min-h-64 overflow-hidden">
                    @if ($startup->image_path)
                        <img src="{{ \App\Services\MediaStorageService::url($startup->image_path) }}" alt="{{ $startup->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-5xl font-extrabold text-amber-400">{{ strtoupper(substr($startup->name, 0, 2)) }}</span>
                    @endif
                </div>
                <div class="md:col-span-7 p-6 sm:p-8 space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-amber-500 text-slate-950 text-xs font-bold uppercase">{{ $startup->stageLabel() }}</span>
                        <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-900 text-xs font-semibold">{{ $startup->category }}</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-medium">Cohort {{ $startup->cohort_year }}</span>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $startup->name }}</h1>
                        <p class="text-base font-semibold text-amber-700 mt-1">Produk: {{ $startup->product_name }}</p>
                    </div>
                    @if ($startup->tagline)
                        <p class="text-sm text-slate-600 italic">"{{ $startup->tagline }}"</p>
                    @endif
                    <div class="pt-2 border-t border-slate-100 space-y-2 text-sm">
                        <p><span class="font-semibold text-slate-900">Tim Founder:</span> <span class="text-slate-600">{{ $startup->founder_names }}</span></p>
                        @if ($startup->contact_email)
                            <p><span class="font-semibold text-slate-900">Email Kontak:</span> <a href="mailto:{{ $startup->contact_email }}" class="text-blue-800 hover:underline">{{ $startup->contact_email }}</a></p>
                        @endif
                        @if ($startup->website_url)
                            <p><span class="font-semibold text-slate-900">Website / Demo:</span> <a href="{{ $startup->website_url }}" target="_blank" rel="noopener noreferrer" class="text-blue-800 hover:underline break-all">{{ $startup->website_url }}</a></p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="p-6 sm:p-8 border-t border-slate-200 bg-slate-50/50">
                <h2 class="text-lg font-bold text-slate-900 mb-3">Deskripsi Produk & Model Bisnis</h2>
                <div class="text-slate-700 leading-relaxed whitespace-pre-line text-sm sm:text-base">
                    {{ $startup->description }}
                </div>
            </div>
        </div>

        @if ($otherStartups->isNotEmpty())
            <div class="mt-10">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Startup Mahasiswa Lainnya</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach ($otherStartups as $other)
                        <a href="{{ route('startups.show', $other->slug) }}" class="bg-white rounded-xl border border-slate-200 p-4 hover:border-amber-500 transition">
                            <span class="text-[11px] font-bold uppercase text-amber-600">{{ $other->stageLabel() }}</span>
                            <p class="font-bold text-slate-900 mt-1">{{ $other->name }}</p>
                            <p class="text-xs text-slate-500">{{ $other->product_name }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
