@extends('layouts.app')
@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 bg-gradient-to-br from-cream via-cream-dark to-warm-light">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-2 mb-4">
                <span class="text-3xl">🔥</span>
                <span class="text-2xl font-bold gradient-text font-display">TAICHAN KEUN</span>
            </a>
            <h1 class="text-2xl font-bold text-dark">Buat Akun Baru</h1>
            <p class="text-gray-500 mt-1">Daftar untuk mulai memesan sate taichan!</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8 border border-cream-dark/30">
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="/register" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                           class="form-input" placeholder="Nama lengkap kamu">
                </div>

                <div>
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="form-input" placeholder="email@contoh.com">
                </div>

                <div>
                    <label for="phone" class="form-label">Nomor HP / WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                           class="form-input" placeholder="08xxxxxxxxxx">
                </div>

                <div>
                    <label for="address" class="form-label">Alamat <span class="text-gray-400 font-normal">(Opsional)</span></label>
                    <textarea id="address" name="address" rows="2" class="form-input" placeholder="Alamat lengkap kamu">{{ old('address') }}</textarea>
                </div>

                <div>
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" required
                           class="form-input" placeholder="Minimal 8 karakter">
                </div>

                <div>
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="form-input" placeholder="Ulangi password">
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-3 text-lg mt-2">
                    Daftar Sekarang
                </button>
            </form>
        </div>

        <p class="text-center text-gray-500 mt-6 text-sm">
            Sudah punya akun? <a href="/login" class="text-primary font-semibold hover:underline">Masuk disini</a>
        </p>
    </div>
</div>
@endsection
