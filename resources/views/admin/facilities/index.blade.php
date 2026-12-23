@extends('layouts.admin')

@section('title', 'Kelola Fasilitas — Admin STBN')
@section('page_title', 'Kelola Fasilitas Kampus')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <p class="text-sm text-slate-600">Daftar fasilitas kampus STBN (khusus Admin).</p>
        <a href="{{ route('admin.facilities.create') }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm">+ Tambah Fasilitas</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama Fasilitas</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Kapasitas</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($facilities as $facility)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $facility->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $facility->category }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $facility->capacity ?? '-' }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.facilities.edit', $facility) }}" class="text-blue-700 hover:underline font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada fasilitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $facilities->links() }}</div>
@endsection
