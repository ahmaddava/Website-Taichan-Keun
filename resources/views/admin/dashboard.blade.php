@extends('layouts.admin')
@section('page-title', 'Dashboard')
@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-cream-dark/30">
        <div class="flex items-center justify-between mb-3">
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <span class="text-xs font-semibold text-blue-500 bg-blue-50 px-2 py-1 rounded-lg">Hari Ini</span>
        </div>
        <p class="text-2xl font-bold text-dark">{{ $todayOrders }}</p>
        <p class="text-sm text-gray-500">Pesanan Hari Ini</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-cream-dark/30">
        <div class="flex items-center justify-between mb-3">
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="text-xs font-semibold text-green-500 bg-green-50 px-2 py-1 rounded-lg">Hari Ini</span>
        </div>
        <p class="text-2xl font-bold text-dark">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
        <p class="text-sm text-gray-500">Pendapatan Hari Ini</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-cream-dark/30">
        <div class="flex items-center justify-between mb-3">
            <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="text-xs font-semibold text-orange-500 bg-orange-50 px-2 py-1 rounded-lg">Pending</span>
        </div>
        <p class="text-2xl font-bold text-dark">{{ $pendingOrders }}</p>
        <p class="text-sm text-gray-500">Menunggu Konfirmasi</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-cream-dark/30">
        <div class="flex items-center justify-between mb-3">
            <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-dark">{{ $totalCustomers }}</p>
        <p class="text-sm text-gray-500">Total Customer</p>
    </div>
</div>

{{-- Monthly Revenue Banner --}}
<div class="bg-gradient-to-r from-primary to-primary-dark rounded-2xl p-6 text-white mb-8 relative overflow-hidden">
    <div class="absolute inset-0 checkered-sm opacity-5"></div>
    <div class="relative flex items-center justify-between">
        <div>
            <p class="text-white/70 text-sm">Pendapatan Bulan Ini</p>
            <p class="text-3xl font-bold mt-1">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="text-5xl">📈</div>
    </div>
</div>

{{-- Recent Orders --}}
<div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 overflow-hidden">
    <div class="p-5 border-b border-cream-dark/30 flex items-center justify-between">
        <h2 class="text-lg font-bold text-dark">Pesanan Terbaru</h2>
        <a href="/admin/orders" class="text-sm text-primary hover:underline font-medium">Lihat Semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-cream/50">
                <tr>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">No. Pesanan</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Customer</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Total</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-dark/30">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-cream/30 transition-colors">
                    <td class="py-3 px-5">
                        <a href="/admin/orders/{{ $order->id }}" class="text-primary font-semibold hover:underline">{{ $order->order_number }}</a>
                    </td>
                    <td class="py-3 px-5 text-sm text-dark">{{ $order->customer_name }}</td>
                    <td class="py-3 px-5 text-sm font-semibold text-dark">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="py-3 px-5">
                        <span class="badge badge-{{ match($order->status) {
                            'pending' => 'pending',
                            'waiting_confirmation' => 'waiting',
                            'confirmed' => 'confirmed',
                            'processing' => 'processing',
                            'completed' => 'completed',
                            'cancelled' => 'cancelled',
                            default => 'pending'
                        } }}">{{ $order->status_label }}</span>
                    </td>
                    <td class="py-3 px-5 text-sm text-gray-500">{{ $order->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-gray-500">Belum ada pesanan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
