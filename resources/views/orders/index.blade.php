@extends('layouts.app')
@section('content')
<section class="bg-gradient-to-r from-primary to-primary-dark py-8 relative overflow-hidden">
    <div class="absolute inset-0 checkered-sm opacity-10"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
        <h1 class="text-3xl font-bold font-display">Pesanan Saya 📋</h1>
        <p class="text-white/80 mt-1">Riwayat dan status pesanan kamu</p>
    </div>
</section>

<section class="py-8 bg-cream min-h-[60vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($orders->isEmpty())
        <div class="text-center py-20 bg-white rounded-2xl shadow-sm">
            <span class="text-6xl">🛒</span>
            <p class="text-xl text-gray-500 mt-4 mb-2">Belum ada pesanan</p>
            <p class="text-gray-400 mb-6">Yuk pesan sate taichan sekarang!</p>
            <a href="/menu" class="btn-primary">🍢 Lihat Menu</a>
        </div>
        @else
        <div class="space-y-4">
            @foreach($orders as $order)
            <a href="/orders/{{ $order->id }}" class="block bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-5 hover:shadow-md transition-all hover:border-primary/30">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <h3 class="font-bold text-dark">{{ $order->order_number }}</h3>
                            <span class="badge badge-{{ match($order->status) {
                                'pending' => 'pending',
                                'waiting_confirmation' => 'waiting',
                                'confirmed' => 'confirmed',
                                'processing' => 'processing',
                                'completed' => 'completed',
                                'cancelled' => 'cancelled',
                                default => 'pending'
                            } }}">{{ $order->status_label }}</span>
                        </div>
                        <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xl font-bold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-500">{{ $order->items->count() ?? '-' }} item</p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</section>
@endsection
