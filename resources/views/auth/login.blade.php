@extends('layouts.app')
@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 bg-gradient-to-br from-cream via-cream-dark to-warm-light">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-2 mb-4">
                <span class="text-3xl">🔥</span>
                <span class="text-2xl font-bold gradient-text font-display">TAICHAN KEUN</span>
            </a>
            <h1 class="text-2xl font-bold text-dark">Selamat Datang Kembali!</h1>
            <p class="text-gray-500 mt-1">Masuk ke akun kamu untuk melanjutkan</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8 border border-cream-dark/30">
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="/login" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           class="form-input" placeholder="email@contoh.com">
                </div>

                <div>
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" required
                           class="form-input" placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-primary border-cream-dark rounded focus:ring-primary">
                        <span class="text-sm text-gray-600">Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-3 text-lg">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-gray-500 mt-6 text-sm">
            Belum punya akun? <a href="/register" class="text-primary font-semibold hover:underline">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
