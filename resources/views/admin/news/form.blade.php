@extends('layouts.admin')

@section('title', ($news->exists ? 'Edit' : 'Tambah') . ' Berita — Admin STBN')
@section('page_title', ($news->exists ? 'Edit' : 'Tambah') . ' Berita')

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

        <form method="POST" action="{{ $news->exists ? route('admin.news.update', $news) : route('admin.news.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($news->exists)
                @method('PUT')
            @endif

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Berita *</label>
                <input type="text" name="title" value="{{ old('title', $news->title) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Ringkasan (Excerpt)</label>
                <textarea name="excerpt" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('excerpt', $news->excerpt) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Isi Berita *</label>
                <textarea name="content" rows="6" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('content', $news->content) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Gambar Sampul (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="text-sm">
            </div>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $news->exists ? $news->is_published : true))>
                <span>Publikasikan</span>
            </label>
            <div class="flex gap-3 pt-4">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm">Simpan</button>
                <a href="{{ route('admin.news.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
