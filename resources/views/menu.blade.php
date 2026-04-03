@extends('layouts.app')
@section('content')

{{-- Page Header --}}
<section class="bg-gradient-to-r from-primary to-primary-dark py-12 relative overflow-hidden">
    <div class="absolute inset-0 checkered-sm opacity-10"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
        <h1 class="text-4xl font-bold font-display mb-2">Menu Kami 🍢</h1>
        <p class="text-white/80">Pilih menu favoritmu dan pesan sekarang!</p>
    </div>
</section>

<section class="py-12 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Category Filter --}}
        <div class="flex flex-wrap gap-3 mb-8 justify-center">
            <a href="/menu" class="px-5 py-2 rounded-full font-semibold text-sm transition-all {{ !$selectedCategory ? 'bg-primary text-white shadow-lg' : 'bg-white text-dark-light hover:bg-primary hover:text-white border border-cream-dark' }}">
                Semua
            </a>
            @foreach($categories as $category)
            <a href="/menu?category={{ $category->slug }}" class="px-5 py-2 rounded-full font-semibold text-sm transition-all {{ $selectedCategory === $category->slug ? 'bg-primary text-white shadow-lg' : 'bg-white text-dark-light hover:bg-primary hover:text-white border border-cream-dark' }}">
                {{ $category->name }} ({{ $category->menus_count }})
            </a>
            @endforeach
        </div>

        {{-- Menu Grid --}}
        @if($menus->isEmpty())
        <div class="text-center py-20">
            <span class="text-6xl">😢</span>
            <p class="text-xl text-gray-500 mt-4">Belum ada menu tersedia</p>
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($menus as $index => $menu)
            <div class="menu-card bg-white rounded-2xl overflow-hidden shadow-sm border border-cream-dark/30 animate-fade-in-up" style="animation-delay: {{ $index * 0.05 }}s">
                {{-- Image --}}
                <div class="relative aspect-[4/3] bg-gradient-to-br from-warm-light/30 to-cream-dark flex items-center justify-center">
                    @if($menu->image)
                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-5xl">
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

                <div class="p-4">
                    <span class="text-xs bg-primary/10 text-primary px-2 py-0.5 rounded-full font-medium">{{ $menu->category->name }}</span>
                    <h3 class="font-bold text-dark mt-2 mb-1">{{ $menu->name }}</h3>
                    <p class="text-sm text-gray-500 mb-3 line-clamp-2">{{ $menu->description }}</p>

                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold text-primary">{{ $menu->formatted_price }}</span>
                        @auth
                        <form action="{{ route('cart.add', $menu) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" max="99" class="w-14 text-center border border-cream-dark rounded-lg py-1 text-sm focus:border-primary focus:outline-none">
                            <button type="submit" class="bg-primary hover:bg-primary-dark text-white p-2 rounded-xl transition-all hover:scale-105" title="Tambah ke keranjang">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            </button>
                        </form>
                        @else
                        <a href="/login" class="btn-primary text-sm py-2 px-4">Pesan</a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection
