@extends('layouts.app')
@section('content')
<section class="bg-gradient-to-r from-primary to-primary-dark py-8 relative overflow-hidden">
    <div class="absolute inset-0 checkered-sm opacity-10"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
        <div class="flex items-center gap-4">
            <a href="/orders" class="hover:bg-white/10 p-2 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold font-display">Detail Pesanan</h1>
                <p class="text-white/80 mt-1">{{ $order->order_number }}</p>
            </div>
        </div>
    </div>
</section>

<section class="py-8 bg-cream min-h-[60vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Order Info --}}
            <div class="lg:col-span-2 space-y-4">
                {{-- Status Card --}}
                <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-dark">Status Pesanan</h2>
                        <span class="badge badge-{{ match($order->status) {
                            'pending' => 'pending',
                            'waiting_confirmation' => 'waiting',
                            'confirmed' => 'confirmed',
                            'processing' => 'processing',
                            'completed' => 'completed',
                            'cancelled' => 'cancelled',
                            default => 'pending'
                        } }} text-sm">{{ $order->status_label }}</span>
                    </div>

                    {{-- Status Timeline --}}
                    <div class="flex items-center gap-2 overflow-x-auto pb-2">
                        @php
                            $stages = ['pending', 'waiting_confirmation', 'confirmed', 'processing', 'completed'];
                            $currentIndex = array_search($order->status, $stages);
                            if ($order->status === 'cancelled') $currentIndex = -1;
                        @endphp
                        @foreach($stages as $i => $stage)
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold
                                {{ $i <= $currentIndex ? 'bg-primary text-white' : 'bg-cream-dark text-gray-400' }}">
                                {{ $i + 1 }}
                            </div>
                            @if($i < count($stages) - 1)
                            <div class="w-8 h-0.5 {{ $i < $currentIndex ? 'bg-primary' : 'bg-cream-dark' }}"></div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Items --}}
                <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
                    <h2 class="text-lg font-bold text-dark mb-4">Item Pesanan</h2>
                    <div class="space-y-3">
                        @foreach($order->items as $item)
                        <div class="flex items-center gap-4 py-2 border-b border-cream-dark/30 last:border-0">
                            <div class="w-12 h-12 bg-cream-dark rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="text-xl">🍢</span>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-dark">{{ $item->menu->name ?? 'Menu dihapus' }}</h4>
                                <p class="text-sm text-gray-500">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <p class="font-bold text-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>
                    <div class="border-t border-cream-dark mt-4 pt-4 flex justify-between items-center">
                        <span class="text-lg font-bold text-dark">Total</span>
                        <span class="text-xl font-bold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Upload Payment Proof --}}
                @if(in_array($order->status, ['pending']) && $order->user_id === auth()->id())
                @if(isset($paymentInfo))
                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 text-blue-900 list-disc">
                    <h3 class="font-bold mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Instruksi Pembayaran
                    </h3>
                    <p class="mb-2 text-sm">Silakan lakukan transfer sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> ke rekening berikut:</p>
                    <div class="bg-white rounded-xl border border-blue-100 p-4 inline-block shadow-sm">
                        <p class="text-xs text-gray-500 mb-1">{{ $paymentInfo->provider_name }}</p>
                        <p class="text-xl font-mono font-bold tracking-wider mb-1">{{ $paymentInfo->account_number }}</p>
                        <p class="text-sm font-medium">a/n {{ $paymentInfo->account_name }}</p>
                    </div>
                </div>
                @endif

                <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
                    <h2 class="text-lg font-bold text-dark mb-2">Upload Bukti Pembayaran</h2>
                    <p class="text-sm text-gray-500 mb-4">Upload bukti transfer/pembayaran agar pesanan segera diproses.</p>
                    <form action="{{ route('orders.upload-proof', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="file" name="payment_proof" accept="image/*" required
                               class="form-input file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-primary/10 file:text-primary file:font-semibold hover:file:bg-primary/20 file:cursor-pointer">
                        @error('payment_proof')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="btn-primary">
                            📤 Upload Bukti
                        </button>
                    </form>
                </div>
                @endif

                {{-- Payment proof preview --}}
                @if($order->payment_proof)
                <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
                    <h2 class="text-lg font-bold text-dark mb-4">Bukti Pembayaran</h2>
                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Pembayaran" class="rounded-xl max-w-sm">
                </div>
                @endif
            </div>

            {{-- Sidebar Info --}}
            <div class="space-y-4">
                <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
                    <h3 class="font-bold text-dark mb-3">Info Pesanan</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-gray-500">Cabang</span>
                            <p class="font-semibold text-dark">{{ $order->location->name ?? 'N/A' }}</p>
                            @if($order->location)
                                <p class="text-xs text-gray-400">{{ $order->location->address }}</p>
                            @endif
                        </div>
                        <div>
                            <span class="text-gray-500">No. Pesanan</span>
                            <p class="font-semibold text-dark">{{ $order->order_number }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Tanggal</span>
                            <p class="font-semibold text-dark">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Metode Bayar</span>
                            <p class="font-semibold text-dark">{{ ucfirst($order->payment_method ?? '-') }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
                    <h3 class="font-bold text-dark mb-3">Info Penerima</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-gray-500">Nama</span>
                            <p class="font-semibold text-dark">{{ $order->customer_name }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">No. HP</span>
                            <p class="font-semibold text-dark">{{ $order->customer_phone }}</p>
                        </div>
                        @if($order->customer_address)
                        <div>
                            <span class="text-gray-500">Alamat Pengeriman</span>
                            <p class="font-semibold text-dark">{{ $order->customer_address }}</p>
                        </div>
                        @endif
                        @if($order->table_number)
                        <div>
                            <span class="text-gray-500">Nomor Meja</span>
                            <p class="font-semibold text-dark">{{ $order->table_number }}</p>
                        </div>
                        @endif
                        @if($order->notes)
                        <div>
                            <span class="text-gray-500">Catatan</span>
                            <p class="font-semibold text-dark">{{ $order->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
