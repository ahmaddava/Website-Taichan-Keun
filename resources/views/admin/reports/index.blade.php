@extends('layouts.admin')
@section('page-title', 'Laporan Penjualan')
@section('content')

{{-- Date Filter --}}
<div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-5 mb-6">
    <form action="/admin/reports" method="GET" class="flex flex-wrap items-end gap-4">
        <div>
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-input">
        </div>
        <div>
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-input">
        </div>
        <button type="submit" class="btn-primary">Filter</button>
    </form>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-cream-dark/30">
        <p class="text-sm text-gray-500">Total Pendapatan</p>
        <p class="text-2xl font-bold text-primary mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-cream-dark/30">
        <p class="text-sm text-gray-500">Total Pesanan</p>
        <p class="text-2xl font-bold text-dark mt-1">{{ $totalOrders }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-cream-dark/30">
        <p class="text-sm text-gray-500">Rata-rata Per Pesanan</p>
        <p class="text-2xl font-bold text-dark mt-1">Rp {{ number_format($avgOrderValue, 0, ',', '.') }}</p>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-6">
    {{-- Best Selling --}}
    <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-5">
        <h2 class="text-lg font-bold text-dark mb-4">🏆 Menu Terlaris</h2>
        @if($bestSelling->isEmpty())
        <p class="text-gray-500 text-center py-8">Belum ada data</p>
        @else
        <div class="space-y-3">
            @foreach($bestSelling as $i => $item)
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 bg-{{ $i < 3 ? 'primary' : 'cream-dark' }} text-{{ $i < 3 ? 'white' : 'dark' }} rounded-full flex items-center justify-center text-sm font-bold">{{ $i + 1 }}</span>
                <div class="flex-1">
                    <p class="font-semibold text-dark text-sm">{{ $item->menu->name ?? 'Menu dihapus' }}</p>
                    <p class="text-xs text-gray-500">{{ $item->total_qty }} terjual</p>
                </div>
                <span class="text-sm font-semibold text-primary">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Daily Revenue --}}
    <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-5">
        <h2 class="text-lg font-bold text-dark mb-4">📊 Pendapatan Harian</h2>
        @if($dailyRevenue->isEmpty())
        <p class="text-gray-500 text-center py-8">Belum ada data</p>
        @else
        <div class="space-y-2 max-h-80 overflow-y-auto">
            @foreach($dailyRevenue as $day)
            <div class="flex items-center justify-between py-2 border-b border-cream-dark/30 last:border-0">
                <div>
                    <p class="text-sm font-medium text-dark">{{ \Carbon\Carbon::parse($day->date)->format('d M Y') }}</p>
                    <p class="text-xs text-gray-500">{{ $day->orders }} pesanan</p>
                </div>
                <span class="font-semibold text-primary text-sm">Rp {{ number_format($day->revenue, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

{{-- Orders Table --}}
<div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 overflow-hidden">
    <div class="p-5 border-b border-cream-dark/30">
        <h2 class="text-lg font-bold text-dark">Detail Pesanan ({{ $startDate }} s/d {{ $endDate }})</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-cream/50">
                <tr>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">No. Pesanan</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Customer</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Total</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-dark/30">
                @forelse($orders as $order)
                <tr class="hover:bg-cream/30 transition-colors">
                    <td class="py-3 px-5 text-sm font-medium text-primary">{{ $order->order_number }}</td>
                    <td class="py-3 px-5 text-sm text-dark">{{ $order->customer_name }}</td>
                    <td class="py-3 px-5 text-sm font-semibold text-dark">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="py-3 px-5"><span class="badge badge-{{ match($order->status) {
                        'confirmed' => 'confirmed', 'processing' => 'processing', 'completed' => 'completed', default => 'pending'
                    } }}">{{ $order->status_label }}</span></td>
                    <td class="py-3 px-5 text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-8 text-center text-gray-500">Tidak ada data untuk periode ini</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
