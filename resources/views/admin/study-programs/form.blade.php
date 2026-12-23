@extends('layouts.admin')

@section('title', ($program->exists ? 'Edit' : 'Tambah') . ' Program Studi — Admin STBN')
@section('page_title', ($program->exists ? 'Edit' : 'Tambah') . ' Program Studi')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6">
        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $program->exists ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}" class="space-y-4">
            @csrf
            @if ($program->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Program Studi *</label>
                    <input type="text" name="name" value="{{ old('name', $program->name) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Jenjang *</label>
                    <input type="text" name="degree" value="{{ old('degree', $program->degree ?: 'S1') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Akreditasi *</label>
                <input type="text" name="accreditation" value="{{ old('accreditation', $program->accreditation ?: 'Baik Sekali') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi *</label>
                <textarea name="description" rows="4" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('description', $program->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Prospek Karier</label>
                <textarea name="career_prospects" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('career_prospects', $program->career_prospects) }}</textarea>
            </div>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $program->exists ? $program->is_active : true))>
                <span>Aktif</span>
            </label>
            <div class="flex gap-3 pt-4">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm">Simpan</button>
                <a href="{{ route('admin.study-programs.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
