@extends('layouts.public')

@section('title', 'Profil & Visi-Misi — STBN')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Tentang Institusi</span>
            <h1 class="text-3xl font-extrabold text-slate-900 mt-2">Profil Sekolah Tinggi Bisnis Nusantara (STBN)</h1>
            <p class="mt-4 text-slate-600 leading-relaxed">
                Sekolah Tinggi Bisnis Nusantara (STBN) adalah perguruan tinggi bisnis modern yang berfokus pada penguasaan manajemen strategis, akuntansi digital, dan pengembangan usaha rintisan (startup) melalui pembelajaran berbasis praktik nyata.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-slate-900 text-white rounded-2xl p-6 sm:p-8">
                <h2 class="text-xl font-bold text-amber-400">Visi</h2>
                <p class="mt-3 text-sm sm:text-base text-slate-200 leading-relaxed">
                    Menjadi Sekolah Tinggi Bisnis unggul yang mencetak pemimpin bisnis adaptif dan pendiri startup inovatif berdaya saing global pada tahun 2030.
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
                <h2 class="text-xl font-bold text-slate-900">Misi</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-600 list-disc list-inside">
                    <li>Menyelenggarakan pendidikan tinggi bisnis berbasis teknologi dan praktik industri.</li>
                    <li>Mengembangkan Inkubator Bisnis Mahasiswa sebagai pusat akselerasi produk dan komersialisasi karya mahasiswa.</li>
                    <li>Melaksanakan riset terapan dan pengabdian masyarakat untuk pemberdayaan UMKM.</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
