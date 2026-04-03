@extends('layouts.admin')
@section('page-title', 'Detail Pesanan')
@section('content')

<a href="/admin/orders" class="text-sm text-gray-500 hover:text-primary mb-4 inline-flex items-center gap-1">← Kembali ke Pesanan</a>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        {{-- Order Status & Update --}}
        <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-dark">Status Pesanan</h2>
                <span class="badge badge-{{ match($order->status) {
                    'pending' => 'pending', 'waiting_confirmation' => 'waiting', 'confirmed' => 'confirmed',
                    'processing' => 'processing', 'completed' => 'completed', 'cancelled' => 'cancelled', default => 'pending'
                } }} text-sm">{{ $order->status_label }}</span>
            </div>
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="flex items-center gap-3">
                @csrf @method('PATCH')
                <select name="status" class="form-input flex-1">
                    @foreach(['pending' => 'Pending', 'waiting_confirmation' => 'Menunggu Konfirmasi', 'confirmed' => 'Dikonfirmasi', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                    <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary">Update</button>
            </form>
        </div>

        {{-- Items --}}
        <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
            <h2 class="text-lg font-bold text-dark mb-4">Item Pesanan</h2>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex items-center gap-4 py-2 border-b border-cream-dark/30 last:border-0">
                    <div class="w-10 h-10 bg-cream-dark rounded-lg flex items-center justify-center"><span>🍢</span></div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-dark text-sm">{{ $item->menu->name ?? 'Menu dihapus' }}</h4>
                        <p class="text-xs text-gray-500">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </div>
                    <p class="font-bold text-dark text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                </div>
                @endforeach
            </div>
            <div class="border-t border-cream-dark mt-4 pt-4 flex justify-between items-center">
                <span class="font-bold text-dark">Total</span>
                <span class="text-xl font-bold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Payment Proof --}}
        @if($order->payment_proof)
        <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
            <h2 class="text-lg font-bold text-dark mb-4">Bukti Pembayaran</h2>
            <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Pembayaran" class="rounded-xl max-w-md">
        </div>
        @endif
    </div>

    <div class="space-y-4">
        <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
            <h3 class="font-bold text-dark mb-3">Info Pesanan</h3>
            <div class="space-y-3 text-sm">
                <div><span class="text-gray-500">No. Pesanan</span><p class="font-semibold text-dark">{{ $order->order_number }}</p></div>
                <div><span class="text-gray-500">Tanggal</span><p class="font-semibold text-dark">{{ $order->created_at->format('d M Y, H:i') }}</p></div>
                <div><span class="text-gray-500">Metode Bayar</span><p class="font-semibold text-dark">{{ ucfirst($order->payment_method ?? '-') }}</p></div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
            <h3 class="font-bold text-dark mb-3">Info Penerima</h3>
            <div class="space-y-3 text-sm">
                <div><span class="text-gray-500">Nama</span><p class="font-semibold text-dark">{{ $order->customer_name }}</p></div>
                <div><span class="text-gray-500">No. HP</span><p class="font-semibold text-dark">{{ $order->customer_phone }}</p></div>
                @if($order->customer_address)<div><span class="text-gray-500">Alamat</span><p class="font-semibold text-dark">{{ $order->customer_address }}</p></div>@endif
                @if($order->table_number)<div><span class="text-gray-500">Nomor Meja</span><p class="font-semibold text-dark">{{ $order->table_number }}</p></div>@endif
                @if($order->notes)<div><span class="text-gray-500">Catatan</span><p class="font-semibold text-dark">{{ $order->notes }}</p></div>@endif
            </div>
        </div>
        @if($order->user)
        <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
            <h3 class="font-bold text-dark mb-3">Akun User</h3>
            <div class="space-y-2 text-sm">
                <p class="font-semibold text-dark">{{ $order->user->name }}</p>
                <p class="text-gray-500">{{ $order->user->email }}</p>
                <p class="text-gray-500">{{ $order->user->phone }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
