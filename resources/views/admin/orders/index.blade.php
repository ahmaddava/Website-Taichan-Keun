@extends('layouts.admin')
@section('page-title', 'Kelola Pesanan')
@section('content')

{{-- Status Filter --}}
<div class="flex flex-wrap gap-2 mb-6">
    <a href="/admin/orders" class="px-4 py-2 rounded-full text-sm font-semibold transition-all {{ !request('status') ? 'bg-primary text-white' : 'bg-white text-dark-light hover:bg-primary/10 border border-cream-dark' }}">
        Semua ({{ $statusCounts['all'] }})
    </a>
    @foreach(['pending' => 'Pending', 'waiting_confirmation' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $key => $label)
    <a href="/admin/orders?status={{ $key }}" class="px-4 py-2 rounded-full text-sm font-semibold transition-all {{ request('status') === $key ? 'bg-primary text-white' : 'bg-white text-dark-light hover:bg-primary/10 border border-cream-dark' }}">
        {{ $label }} ({{ $statusCounts[$key] }})
    </a>
    @endforeach
</div>

{{-- Search --}}
<div class="mb-6">
    <form action="/admin/orders" method="GET" class="flex gap-2">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. pesanan, nama, atau no. HP..." class="form-input max-w-md">
        <button type="submit" class="btn-primary">Cari</button>
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-cream/50">
                <tr>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">No. Pesanan</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Customer</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Total</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Pembayaran</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Waktu</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-dark/30">
                @forelse($orders as $order)
                <tr class="hover:bg-cream/30 transition-colors">
                    <td class="py-3 px-5"><a href="/admin/orders/{{ $order->id }}" class="text-primary font-semibold hover:underline">{{ $order->order_number }}</a></td>
                    <td class="py-3 px-5">
                        <p class="text-sm font-medium text-dark">{{ $order->customer_name }}</p>
                        <p class="text-xs text-gray-500">{{ $order->customer_phone }}</p>
                    </td>
                    <td class="py-3 px-5 text-sm font-semibold text-dark">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="py-3 px-5 text-sm text-gray-500">
                        {{ ucfirst($order->payment_method ?? '-') }}
                        @if($order->payment_proof)<span class="text-green-500 ml-1" title="Bukti sudah diupload">✅</span>@endif
                    </td>
                    <td class="py-3 px-5">
                        <span class="badge badge-{{ match($order->status) {
                            'pending' => 'pending', 'waiting_confirmation' => 'waiting', 'confirmed' => 'confirmed',
                            'processing' => 'processing', 'completed' => 'completed', 'cancelled' => 'cancelled', default => 'pending'
                        } }}">{{ $order->status_label }}</span>
                    </td>
                    <td class="py-3 px-5 text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="py-3 px-5">
                        <a href="/admin/orders/{{ $order->id }}" class="text-blue-500 hover:text-blue-700 text-sm font-medium">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="py-8 text-center text-gray-500">Tidak ada pesanan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-cream-dark/30">{{ $orders->links() }}</div>
</div>
@endsection
