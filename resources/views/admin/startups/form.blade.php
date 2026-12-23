@extends('layouts.admin')

@section('title', ($startup->exists ? 'Edit' : 'Tambah') . ' Startup — Admin STBN')
@section('page_title', ($startup->exists ? 'Edit' : 'Tambah') . ' Startup Inkubator')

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

        <form method="POST" action="{{ $startup->exists ? route('admin.startups.update', $startup) : route('admin.startups.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($startup->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Startup *</label>
                    <input type="text" name="name" value="{{ old('name', $startup->name) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Produk *</label>
                    <input type="text" name="product_name" value="{{ old('product_name', $startup->product_name) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Tagline Singkat</label>
                <input type="text" name="tagline" value="{{ old('tagline', $startup->tagline) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori *</label>
                    <input type="text" name="category" value="{{ old('category', $startup->category) }}" placeholder="SaaS & FinTech" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tahap Inkubasi *</label>
                    <select name="stage" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($stages as $key => $label)
                            <option value="{{ $key }}" @selected(old('stage', $startup->stage ?: 'mvp') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tahun Cohort *</label>
                    <input type="text" name="cohort_year" value="{{ old('cohort_year', $startup->cohort_year ?: date('Y')) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Tim Founder (Mahasiswa) *</label>
                <input type="text" name="founder_names" value="{{ old('founder_names', $startup->founder_names) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Website / Demo URL</label>
                    <input type="url" name="website_url" value="{{ old('website_url', $startup->website_url) }}" placeholder="https://..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email Kontak</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $startup->contact_email) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Produk & Model Bisnis *</label>
                <textarea name="description" rows="5" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('description', $startup->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Logo / Foto Produk (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="text-sm">
            </div>

            <div class="flex flex-wrap gap-6 pt-2">
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $startup->is_featured))>
                    <span>Tampilkan sebagai Unggulan di Beranda</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $startup->exists ? $startup->is_published : true))>
                    <span>Publikasikan</span>
                </label>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm">Simpan</button>
                <a href="{{ route('admin.startups.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
