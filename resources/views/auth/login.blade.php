@extends('layouts.public')

@section('title', 'Login Admin & Editor — STBN')

@section('content')
    <div class="max-w-md mx-auto px-4 py-16">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <div class="text-center mb-6">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-slate-900 text-amber-400 font-extrabold text-lg">SB</span>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-3">Login Portal Admin</h1>
                <p class="text-sm text-slate-500 mt-1">Masuk sebagai Admin atau Editor Konten STBN</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div class="flex items-center gap-2">
                    <input id="remember" type="checkbox" name="remember" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                    <label for="remember" class="text-sm text-slate-600">Ingat saya</label>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm transition">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>
    </div>
@endsection
