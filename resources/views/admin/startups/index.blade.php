@extends('layouts.admin')

@section('title', 'Kelola Inkubator Startup — Admin STBN')
@section('page_title', 'Inkubator Bisnis Mahasiswa (Startups)')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <p class="text-sm text-slate-600">Daftar startup & produk binaan mahasiswa STBN.</p>
        <a href="{{ route('admin.startups.create') }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm">+ Tambah Startup</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Startup & Produk</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Tahap</th>
                    <th class="px-4 py-3">Founder</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($startups as $startup)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-bold text-slate-900">{{ $startup->name }}</p>
                            <p class="text-xs text-slate-500">{{ $startup->product_name }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $startup->category }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">{{ $startup->stageLabel() }}</span>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $startup->founder_names }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $startup->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $startup->is_published ? 'Publik' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.startups.edit', $startup) }}" class="text-blue-700 hover:underline font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.startups.destroy', $startup) }}" class="inline" onsubmit="return confirm('Hapus startup ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada data startup.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $startups->links() }}</div>
@endsection
