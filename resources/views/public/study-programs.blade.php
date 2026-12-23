@extends('layouts.public')

@section('title', 'Program Studi — STBN')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Akademik</span>
            <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Program Studi STBN</h1>
            <p class="text-slate-600 mt-2">Pilihan program studi bisnis unggulan yang terintegrasi dengan ekosistem Inkubator Bisnis Mahasiswa.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($programs as $program)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-3 py-1 rounded-lg bg-blue-50 text-blue-900 text-xs font-bold">{{ $program->degree }}</span>
                        <span class="px-3 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-semibold">Akreditasi {{ $program->accreditation }}</span>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $program->name }}</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $program->description }}</p>
                    @if ($program->career_prospects)
                        <div class="pt-3 border-t border-slate-100">
                            <p class="text-xs font-semibold text-slate-700 uppercase">Prospek Karier</p>
                            <p class="text-sm text-slate-600 mt-1">{{ $program->career_prospects }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endsection
