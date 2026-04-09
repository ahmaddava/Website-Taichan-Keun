@extends('layouts.app')
@section('content')
<section class="bg-gradient-to-r from-primary to-primary-dark py-12 relative overflow-hidden">
    <div class="absolute inset-0 checkered-sm opacity-10"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
        <h1 class="text-4xl lg:text-5xl font-bold font-display">Cabang Kami 🏠</h1>
        <p class="text-white/80 mt-2 text-lg">Temukan cabang Taichan Keun terdekat dari lokasimu!</p>
    </div>
</section>

<section class="py-16 bg-cream min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-8 lg:gap-12">
            @forelse($locations as $index => $location)
            <div class="bg-white rounded-[2.5rem] p-8 lg:p-10 shadow-sm border border-cream-dark/30 relative overflow-hidden group hover:shadow-2xl transition-all duration-500 animate-fade-in-up" 
                 style="animation-delay: {{ $index * 0.1 }}s">
                {{-- Decorative elements --}}
                <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-bl-[5rem] -z-0 transition-transform group-hover:scale-110"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="bg-primary/10 p-4 rounded-2xl group-hover:bg-primary group-hover:text-white transition-all duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h2 class="text-3xl font-bold text-dark font-display">{{ $location->name }}</h2>
                    </div>

                    <div class="space-y-4 mb-8">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <p class="text-gray-600 leading-relaxed text-lg">{{ $location->address }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-gray-500 font-medium text-sm italic">Buka Setiap Hari: 10.00 - 22.00</p>
                        </div>
                    </div>

                    @if($location->google_maps_url)
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ $location->google_maps_url }}" target="_blank" 
                           class="btn-primary px-8 py-3 rounded-2xl flex items-center gap-2 group/btn">
                           <span>📍 Google Maps</span>
                           <svg class="w-4 h-4 transition-transform group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '628131834213') }}?text=Halo%20Taichan%20Keun%20{{ $location->name }}!" 
                           target="_blank" 
                           class="btn-secondary px-8 py-3 rounded-2xl flex items-center gap-2">
                           <span>💬 Tanya Cabang</span>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-2 text-center py-20 bg-white rounded-3xl shadow-sm border border-cream-dark/30">
                <span class="text-6xl mb-6 block">🍽️</span>
                <h3 class="text-2xl font-bold text-dark">Maaf, Data Cabang Belum Tersedia</h3>
                <p class="text-gray-500 mt-2">Kami akan segera hadir di lokasi lebih banyak!</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- FAQ / Promo --}}
<section class="py-16 bg-white overflow-hidden relative">
    <div class="absolute top-0 left-0 w-full h-1 checked-border opacity-20"></div>
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-dark mb-4 font-display">Ingin Membuka Kemitraan?</h2>
        <p class="text-gray-500 mb-8 max-w-2xl mx-auto">Jadilah bagian dari sukses Taichan Keun dengan bergabung sebagai mitra kami. Hubungi kami untuk informasi lebih lanjut mengenai franchise dan kerjasama.</p>
        <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '628131834213') }}?text=Halo%20saya%20tertarik%20dengan%20kemitraan%20Taichan%20Keun" 
           target="_blank"
           class="inline-flex items-center gap-3 bg-dark hover:bg-black text-white px-10 py-4 rounded-2xl font-bold transition-all hover:scale-105 shadow-xl">
           🤝 Hubungi Manajemen
        </a>
    </div>
</section>
@endsection
