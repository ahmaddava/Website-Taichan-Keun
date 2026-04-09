<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Taichan Keun - Sate Taichan Terenak! Pesan sate taichan, sate kulit, dan menu lezat lainnya secara online.">
    <title>{{ $title ?? 'Taichan Keun - Sate Taichan Terenak!' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream min-h-screen font-sans">
    {{-- Toast Notification --}}
    @if(session('success'))
    <div id="toast" class="toast fixed top-4 right-4 z-[100] bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
        <button onclick="this.parentElement.remove()" class="ml-2 hover:opacity-70">&times;</button>
    </div>
    <script>setTimeout(() => document.getElementById('toast')?.remove(), 4000);</script>
    @endif

    @if(session('error'))
    <div id="toast-error" class="toast fixed top-4 right-4 z-[100] bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        {{ session('error') }}
        <button onclick="this.parentElement.remove()" class="ml-2 hover:opacity-70">&times;</button>
    </div>
    <script>setTimeout(() => document.getElementById('toast-error')?.remove(), 4000);</script>
    @endif

    {{-- Navbar --}}
    <nav class="sticky top-0 z-50 glass shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                {{-- Logo --}}
                <a href="/" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-12 w-auto object-contain drop-shadow-sm">
                    <span class="text-xl font-bold gradient-text font-display">TAICHAN KEUN</span>
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="/" class="text-dark-light hover:text-primary font-medium transition-colors {{ request()->is('/') ? 'text-primary' : '' }}">Beranda</a>
                    <a href="/menu" class="text-dark-light hover:text-primary font-medium transition-colors {{ request()->is('menu') ? 'text-primary' : '' }}">Menu</a>
                    <a href="/locations" class="text-dark-light hover:text-primary font-medium transition-colors {{ request()->is('locations') ? 'text-primary' : '' }}">Cabang</a>
                    @auth
                        <a href="/orders" class="text-dark-light hover:text-primary font-medium transition-colors {{ request()->is('orders*') ? 'text-primary' : '' }}">Pesanan Saya</a>
                    @endauth
                    <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '628131834213') }}" target="_blank" class="text-dark-light hover:text-primary font-medium transition-colors">Kontak</a>
                </div>

                {{-- Right Side --}}
                <div class="flex items-center gap-4">
                    {{-- Cart --}}
                    @auth
                    <a href="/cart" class="relative p-2 text-dark-light hover:text-primary transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        @php $cartCount = count(session('cart', [])); @endphp
                        @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-primary text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold">{{ $cartCount }}</span>
                        @endif
                    </a>
                    @endauth

                    @auth
                        <div class="relative group">
                            <button class="flex items-center gap-2 text-dark-light hover:text-primary font-medium transition-colors">
                                <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center">
                                    <span class="text-primary font-bold text-sm">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                </div>
                                <span class="hidden md:block">{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 py-2 border border-cream-dark">
                                @if(auth()->user()->isAdmin())
                                <a href="/admin/dashboard" class="block px-4 py-2 text-sm text-dark-light hover:bg-cream hover:text-primary transition-colors">Dashboard Admin</a>
                                @endif
                                <a href="/orders" class="block px-4 py-2 text-sm text-dark-light hover:bg-cream hover:text-primary transition-colors">Pesanan Saya</a>
                                <hr class="my-1 border-cream-dark">
                                <form method="POST" action="/logout">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50 transition-colors">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="/login" class="btn-secondary text-sm py-2 px-4">Masuk</a>
                        <a href="/register" class="btn-primary text-sm py-2 px-4 hidden sm:inline-flex">Daftar</a>
                    @endauth

                    {{-- Mobile menu toggle --}}
                    <button id="mobile-menu-btn" class="md:hidden p-2 text-dark-light hover:text-primary">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Nav --}}
        <div id="mobile-menu" class="md:hidden hidden bg-white border-t border-cream-dark px-4 py-3 space-y-2">
            <a href="/" class="block py-2 text-dark-light hover:text-primary font-medium">Beranda</a>
            <a href="/menu" class="block py-2 text-dark-light hover:text-primary font-medium">Menu</a>
            <a href="/locations" class="block py-2 text-dark-light hover:text-primary font-medium">Cabang</a>
            @auth
                <a href="/orders" class="block py-2 text-dark-light hover:text-primary font-medium">Pesanan Saya</a>
            @endauth
            <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '628131834213') }}" target="_blank" class="block py-2 text-dark-light hover:text-primary font-medium">Kontak</a>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-dark text-white mt-auto">
        <div class="checkered-border h-9"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Brand --}}
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-16 w-auto object-contain">
                        <span class="text-2xl font-bold text-white font-display">TAICHAN KEUN</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">Sate taichan terenak dengan bumbu rahasia yang bikin nagih! Pesan sekarang dan rasakan kelezatannya.</p>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h3 class="font-bold text-lg mb-4 text-warm">Menu Cepat</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/" class="text-gray-400 hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="/menu" class="text-gray-400 hover:text-white transition-colors">Menu</a></li>
                        <li><a href="/locations" class="text-gray-400 hover:text-white transition-colors">Lokasi Cabang</a></li>
                        <li><a href="/register" class="text-gray-400 hover:text-white transition-colors">Daftar</a></li>
                        <li><a href="/login" class="text-gray-400 hover:text-white transition-colors">Masuk</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                @php
                    $waRaw = \App\Models\Setting::get('whatsapp_number', '628131834213');
                    $waDisplay = str_starts_with($waRaw, '62') ? '0' . substr($waRaw, 2) : $waRaw;
                    $igHandler = \App\Models\Setting::get('instagram_handler', 'taichankeun_');
                @endphp
                <div>
                    <h3 class="font-bold text-lg mb-4 text-warm">Kontak Kami</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center gap-3 text-gray-400">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:+{{ $waRaw }}" class="hover:text-white transition-colors">{{ $waDisplay }}</a>
                        </li>
                        <li class="flex items-center gap-3 text-gray-400">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                            <a href="https://wa.me/{{ $waRaw }}" target="_blank" class="hover:text-white transition-colors">WhatsApp</a>
                        </li>
                        <li class="flex items-center gap-3 text-gray-400">
                            <span class="text-primary font-bold text-xl leading-none">@</span>
                            <a href="https://instagram.com/{{ $igHandler }}" target="_blank" class="hover:text-white transition-colors">{{ '@' . $igHandler }}</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-6 text-center text-gray-500 text-sm">
                <p>&copy; {{ date('Y') }} Taichan Keun. All rights reserved.</p>
            </div>
        </div>
    </footer>

    {{-- WhatsApp Float Button --}}
    <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '628131834213') }}" target="_blank"
       class="fixed bottom-6 right-6 z-50 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-110"
       title="Chat via WhatsApp">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
    </a>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
    </script>
</body>
</html>
