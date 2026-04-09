@extends('layouts.app')
@section('content')
<section class="bg-gradient-to-r from-primary to-primary-dark py-8 relative overflow-hidden">
    <div class="absolute inset-0 checkered-sm opacity-10"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
        <h1 class="text-3xl font-bold font-display">Keranjang & Checkout 🛒</h1>
        <p class="text-white/80 mt-1">Periksa pesananmu sebelum checkout</p>
    </div>
</section>

<section class="py-8 bg-cream min-h-[60vh]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(empty($cart))
        <div class="text-center py-20 bg-white rounded-2xl shadow-sm">
            <span class="text-6xl">🛒</span>
            <p class="text-xl text-gray-500 mt-4 mb-2">Keranjang kosong</p>
            <p class="text-gray-400 mb-6">Tambahkan menu ke keranjang terlebih dahulu</p>
            <a href="/menu" class="btn-primary">🍢 Lihat Menu</a>
        </div>
        @else
        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Cart Items --}}
            <div class="lg:col-span-2 space-y-3">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-dark">Item Keranjang ({{ count($cart) }})</h2>
                    <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan keranjang?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium">Kosongkan</button>
                    </form>
                </div>

                @foreach($cart as $menuId => $item)
                <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-4 flex items-center gap-4">
                    <div class="w-16 h-16 bg-cream-dark rounded-xl flex items-center justify-center flex-shrink-0">
                        @if($item['image'])
                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover rounded-xl">
                        @else
                            <span class="text-2xl">🍢</span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-dark">{{ $item['name'] }}</h3>
                        <p class="text-primary font-semibold">Rp {{ number_format($item['price'], 0, ',', '.') }}{{ $item['unit'] === 'tusuk' ? '/tusuk' : '' }}</p>
                    </div>
                    <form action="{{ route('cart.update', $menuId) }}" method="POST" class="flex items-center gap-2">
                        @csrf @method('PATCH')
                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="99"
                               class="w-16 text-center border border-cream-dark rounded-lg py-1.5 text-sm focus:border-primary focus:outline-none"
                               onchange="this.form.submit()">
                    </form>
                    <p class="font-bold text-dark min-w-[80px] text-right">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                    <form action="{{ route('cart.remove', $menuId) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-600 p-1 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>

            {{-- Checkout Form --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6 sticky top-24">
                    <h2 class="text-xl font-bold text-dark mb-4">Checkout</h2>

                    @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-3 py-2 rounded-xl mb-4 text-sm">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                    @endif

                    <form method="POST" action="{{ route('orders.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="form-label">Nama Penerima</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">No. HP / WhatsApp</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone) }}" required class="form-input">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="form-label">Cabang <span class="text-primary">*</span></label>
                                <select name="location_id" required class="form-input">
                                    <option value="">Pilih cabang...</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }} ({{ $location->address }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-span-2">
                                <label class="form-label">Alamat / Detail Lokasi <span class="text-gray-400 font-normal">(Jika diantar)</span></label>
                                <textarea name="customer_address" rows="2" class="form-input">{{ old('customer_address', auth()->user()->address) }}</textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="form-label">Nomor Meja <span class="text-gray-400 font-normal">(Jika makan di tempat)</span></label>
                                <input type="text" name="table_number" value="{{ old('table_number') }}" class="form-input text-center font-bold text-lg" placeholder="Contoh: 12">
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="payment_method" required class="form-input">
                                <option value="">Pilih metode</option>
                                @foreach($paymentMethods as $method)
                                    <option value="{{ $method->provider_name }}" {{ old('payment_method') === $method->provider_name ? 'selected' : '' }}>
                                        Transfer {{ $method->provider_name }}
                                    </option>
                                @endforeach
                                <option value="Cash" {{ old('payment_method') === 'Cash' ? 'selected' : '' }}>Cash (COD / Bayar di Tempat)</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Catatan <span class="text-gray-400 font-normal">(Opsional)</span></label>
                            <textarea name="notes" rows="2" class="form-input" placeholder="Contoh: Level pedas 3, tanpa bawang...">{{ old('notes') }}</textarea>
                        </div>

                        <hr class="border-cream-dark">

                        <div class="flex justify-between items-center text-lg font-bold">
                            <span class="text-dark">Total</span>
                            <span class="text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <button type="submit" class="btn-primary w-full justify-center py-3 text-lg">
                            ✅ Buat Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
