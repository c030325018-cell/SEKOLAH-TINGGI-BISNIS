@extends('layouts.admin')

@section('title', 'Kelola Program Studi — Admin STBN')
@section('page_title', 'Kelola Program Studi')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <p class="text-sm text-slate-600">Daftar program studi STBN (khusus Admin).</p>
        <a href="{{ route('admin.study-programs.create') }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm">+ Tambah Prodi</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Jenjang</th>
                    <th class="px-4 py-3">Nama Program Studi</th>
                    <th class="px-4 py-3">Akreditasi</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($programs as $program)
                    <tr>
                        <td class="px-4 py-3 font-bold">{{ $program->degree }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $program->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $program->accreditation }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.study-programs.edit', $program) }}" class="text-blue-700 hover:underline font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" class="inline" onsubmit="return confirm('Hapus program studi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada program studi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $programs->links() }}</div>
@endsection
