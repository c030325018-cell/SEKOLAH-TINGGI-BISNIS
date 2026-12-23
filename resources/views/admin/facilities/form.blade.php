@extends('layouts.admin')

@section('title', ($facility->exists ? 'Edit' : 'Tambah') . ' Fasilitas — Admin STBN')
@section('page_title', ($facility->exists ? 'Edit' : 'Tambah') . ' Fasilitas')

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

        <form method="POST" action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($facility->exists)
                @method('PUT')
            @endif

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Fasilitas *</label>
                <input type="text" name="name" value="{{ old('name', $facility->name) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori *</label>
                    <input type="text" name="category" value="{{ old('category', $facility->category) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kapasitas (Orang)</label>
                    <input type="number" name="capacity" value="{{ old('capacity', $facility->capacity) }}" min="1" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi *</label>
                <textarea name="description" rows="4" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('description', $facility->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Foto Fasilitas (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="text-sm">
            </div>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $facility->exists ? $facility->is_available : true))>
                <span>Tersedia</span>
            </label>
            <div class="flex gap-3 pt-4">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm">Simpan</button>
                <a href="{{ route('admin.facilities.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
