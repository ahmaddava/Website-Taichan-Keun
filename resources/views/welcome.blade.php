@extends('layouts.app')
@section('content')

@php
    $waRaw = \App\Models\Setting::get('whatsapp_number', '628131834213');
    $waDisplay = str_starts_with($waRaw, '62') ? '0' . substr($waRaw, 2) : $waRaw;
    $igHandler = \App\Models\Setting::get('instagram_handler', 'taichankeun_');
@endphp

{{-- Hero Section --}}
<section class="relative overflow-hidden bg-gradient-to-br from-cream via-cream-dark to-warm-light">
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-accent/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-fade-in-up">
                <div class="inline-flex items-center gap-2 bg-primary/10 text-primary px-4 py-2 rounded-full text-sm font-semibold mb-6">
                    <span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span>
                    Sate Taichan No.1
                </div>
                <h1 class="text-5xl lg:text-7xl font-black font-display leading-tight mb-6">
                    <span class="gradient-text">TAICHAN</span><br>
                    <span class="text-dark">KEUN</span>
                </h1>
                <p class="text-lg text-dark-light/70 mb-8 max-w-lg leading-relaxed">
                    Nikmati sate taichan terenak dengan bumbu rahasia yang bikin nagih! 🔥 Tersedia berbagai pilihan sate, paket hemat, dan menu spesial lainnya.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="/menu" class="btn-primary text-lg px-8 py-4">
                        🍢 Pesan Sekarang
                    </a>
                    <a href="https://wa.me/{{ $waRaw }}" target="_blank" class="btn-secondary text-lg px-8 py-4">
                        💬 Chat WhatsApp
                    </a>
                </div>

                {{-- Stats --}}
                <div class="flex gap-8 mt-10">
                    <div>
                        <p class="text-3xl font-bold text-primary">7+</p>
                        <p class="text-sm text-gray-500">Menu Pilihan</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-primary">2K</p>
                        <p class="text-sm text-gray-500">Mulai Dari</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-primary">⭐</p>
                        <p class="text-sm text-gray-500">Top Rated</p>
                    </div>
                </div>
            </div>

            {{-- Hero Image Area --}}
            <div class="relative animate-float hidden lg:block">
                <div class="w-96 h-96 mx-auto bg-gradient-to-br from-primary/20 to-accent/20 rounded-full flex items-center justify-center">
                    <div class="text-center w-full px-8">
                        <img src="{{ asset('images/sate taichan.jpg') }}" alt="Sate Taichan" class="w-full h-auto object-cover rounded-3xl shadow-2xl transform rotate-2 hover:rotate-0 transition-transform duration-300 mb-6 border border-white/20">
                        <p class="text-2xl font-bold text-primary">Sate Taichan</p>
                        <p class="text-warm font-medium">Mulai Rp 2.000/tusuk</p>
                    </div>
                </div>
                {{-- Floating badges --}}
                <div class="absolute top-10 -left-4 bg-white rounded-2xl shadow-lg px-4 py-3 animate-fade-in-up" style="animation-delay: 0.3s">
                    <p class="text-sm font-bold text-primary">🔥 Best Seller</p>
                    <p class="text-xs text-gray-500">Sate Taichan</p>
                </div>
                <div class="absolute bottom-10 -right-4 bg-white rounded-2xl shadow-lg px-4 py-3 animate-fade-in-up" style="animation-delay: 0.6s">
                    <p class="text-sm font-bold text-green-600">✅ Fresh Daily</p>
                    <p class="text-xs text-gray-500">Bahan Segar Setiap Hari</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Checkered Divider --}}
<div class="checkered-sm h-7"></div>

{{-- Menu Highlights --}}
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-sm font-semibold text-primary uppercase tracking-wider">Menu Kami</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-dark mt-2 font-display">Menu Favorit 🍢</h2>
            <p class="text-gray-500 mt-3 max-w-md mx-auto">Pilihan menu sate taichan dan paket hemat yang paling disukai pelanggan kami</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($menus as $index => $menu)
            <div class="menu-card bg-cream rounded-2xl overflow-hidden shadow-sm border border-cream-dark/50 animate-fade-in-up" style="animation-delay: {{ $index * 0.1 }}s">
                {{-- Image --}}
                <div class="relative aspect-[4/3] bg-gradient-to-br from-warm-light/50 to-cream-dark flex items-center justify-center">
                    @if($menu->image)
                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-6xl">
                            @switch($menu->slug)
                                @case('sate-taichan') 🍢 @break
                                @case('sate-kulit') 🍗 @break
                                @case('taichan-crispy') 🍤 @break
                                @case('miechan') 🍜 @break
                                @case('paket-nasi-taichan') 🍛 @break
                                @case('paket-mie-taichan') 🍝 @break
                                @case('extra-sambal') 🌶️ @break
                                @default 🍽️
                            @endswitch
                        </span>
                    @endif
                    @if($menu->unit === 'tusuk')
                    <span class="absolute top-3 right-3 bg-primary text-white text-xs font-bold px-2 py-1 rounded-lg">Per Tusuk</span>
                    @endif
                </div>

                {{-- Content --}}
                <div class="p-5">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs bg-primary/10 text-primary px-2 py-0.5 rounded-full font-medium">{{ $menu->category->name }}</span>
                    </div>
                    <h3 class="font-bold text-lg text-dark mb-1">{{ $menu->name }}</h3>
                    <p class="text-sm text-gray-500 mb-3 line-clamp-2">{{ $menu->description }}</p>

                    <div class="flex items-center justify-between">
                        <span class="text-xl font-bold text-primary">{{ $menu->formatted_price }}</span>
                        @auth
                        <form action="{{ route('cart.add', $menu) }}" method="POST">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all hover:scale-105 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                Keranjang
                            </button>
                        </form>
                        @else
                        <a href="/login" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all hover:scale-105">
                            Pesan
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="/menu" class="btn-primary text-lg px-8 py-4">
                Lihat Semua Menu →
            </a>
        </div>
    </div>
</section>

{{-- Lokasi Section --}}
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-sm font-semibold text-primary uppercase tracking-wider">Lokasi Kami</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-dark mt-2 font-display">Kunjungi Cabang Kami 🏠</h2>
            <p class="text-gray-500 mt-3 max-w-md mx-auto">Tersedia di beberapa titik strategis untuk memudahkan kamu menikmati Taichan Keun</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            @foreach($locations as $location)
            <div class="bg-cream rounded-3xl p-8 border border-cream-dark/50 hover:shadow-xl transition-all duration-300 group">
                <div class="flex items-start gap-4">
                    <div class="bg-primary/10 p-4 rounded-2xl group-hover:bg-primary group-hover:text-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold text-dark mb-2">{{ $location->name }}</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">{{ $location->address }}</p>
                        @if($location->google_maps_url)
                        <a href="{{ $location->google_maps_url }}" target="_blank" class="inline-flex items-center gap-2 text-primary font-bold hover:underline">
                            📍 Lihat di Google Maps
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="relative py-16 bg-gradient-to-r from-primary to-primary-dark overflow-hidden">
    <div class="absolute inset-0 checkered-sm opacity-10"></div>
    <div class="relative max-w-4xl mx-auto px-4 text-center text-white">
        <h2 class="text-3xl lg:text-4xl font-bold mb-4 font-display">Mau Pesan Sekarang?</h2>
        <p class="text-white/80 text-lg mb-8 max-w-xl mx-auto">Langsung chat via WhatsApp atau pesan melalui website. Gratis ongkir untuk area tertentu! 🛵</p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="https://wa.me/{{ $waRaw }}?text=Halo%20Taichan%20Keun!%20Saya%20mau%20pesan" target="_blank"
               class="bg-white text-primary hover:bg-cream px-8 py-4 rounded-xl font-bold text-lg transition-all hover:scale-105 hover:shadow-xl inline-flex items-center gap-2">
                💬 Chat WhatsApp
            </a>
            <a href="/menu" class="border-2 border-white text-white hover:bg-white hover:text-primary px-8 py-4 rounded-xl font-bold text-lg transition-all hover:scale-105 inline-flex items-center gap-2">
                🍢 Lihat Menu
            </a>
        </div>
    </div>
</section>

{{-- Price List Section --}}
<section class="py-16 bg-cream-dark">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-dark font-display">Price List</h2>
            <p class="text-gray-500 mt-2">Harga terjangkau, rasa bintang lima!</p>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="checkered-sm h-7"></div>
            <div class="p-6 sm:p-8">
                <table class="w-full">
                    <tbody class="divide-y divide-cream-dark">
                        @foreach($menus as $menu)
                        <tr class="hover:bg-cream/50 transition-colors">
                            <td class="py-4 pr-4">
                                <span class="font-bold text-dark text-lg uppercase">{{ $menu->name }}</span>
                            </td>
                            <td class="py-4 text-right">
                                <span class="text-xl font-bold text-primary">{{ $menu->formatted_price }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="checkered-sm h-7"></div>
        </div>

        <div class="text-center mt-6">
            <p class="text-gray-500">📞 <strong>{{ str_starts_with($waRaw, '62') ? '0' . substr($waRaw, 2) : $waRaw }}</strong> &nbsp; | &nbsp; 📷 <strong>{{ '@' . $igHandler }}</strong></p>
        </div>
    </div>
</section>

@endsection
