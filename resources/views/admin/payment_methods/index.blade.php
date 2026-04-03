@extends('layouts.admin')

@section('page-title', 'Metode Pembayaran')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h3 class="text-xl font-bold text-dark">Data Metode Pembayaran</h3>
        <p class="text-gray-500 text-sm">Kelola rekening bank dan e-wallet untuk pembayaran pelanggan.</p>
    </div>
    <a href="{{ route('payment-methods.create') }}" class="btn-primary">
        + Tambah Metode
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-cream border-b border-cream-dark">
                    <th class="p-4 font-semibold text-dark text-sm">ID</th>
                    <th class="p-4 font-semibold text-dark text-sm">Provider (Bank/E-Wallet)</th>
                    <th class="p-4 font-semibold text-dark text-sm">Nama Rekening</th>
                    <th class="p-4 font-semibold text-dark text-sm">Nomor Rekening</th>
                    <th class="p-4 font-semibold text-dark text-sm">Status</th>
                    <th class="p-4 font-semibold text-dark text-sm w-24">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-dark">
                @forelse($paymentMethods as $paymentMethod)
                <tr class="hover:bg-cream/50 transition-colors">
                    <td class="p-4 text-sm text-gray-500">#{{ $paymentMethod->id }}</td>
                    <td class="p-4">
                        <span class="font-bold text-dark">{{ $paymentMethod->provider_name }}</span>
                    </td>
                    <td class="p-4 text-sm">{{ $paymentMethod->account_name }}</td>
                    <td class="p-4 text-sm font-mono text-gray-600">{{ $paymentMethod->account_number }}</td>
                    <td class="p-4">
                        @if($paymentMethod->is_active)
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">Aktif</span>
                        @else
                        <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full font-medium">Nonaktif</span>
                        @endif
                    </td>
                    <td class="p-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('payment-methods.edit', $paymentMethod) }}" class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </a>
                            <form action="{{ route('payment-methods.destroy', $paymentMethod) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus metode pembayaran ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-500">
                        Belum ada data metode pembayaran.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
