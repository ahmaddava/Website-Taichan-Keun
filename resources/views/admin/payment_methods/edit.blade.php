@extends('layouts.admin')

@section('page-title', 'Edit Metode Pembayaran')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-xl font-bold text-dark">Edit Metode Pembayaran</h3>
        <a href="{{ route('payment-methods.index') }}" class="text-sm text-gray-500 hover:text-primary">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ route('payment-methods.update', $paymentMethod) }}" class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6 space-y-4">
        @csrf
        @method('PUT')
        
        <div>
            <label class="form-label">Provider (Nama Bank / E-Wallet)</label>
            <input type="text" name="provider_name" value="{{ old('provider_name', $paymentMethod->provider_name) }}" required class="form-input" placeholder="Contoh: BCA, Mandiri, OVO, GOPAY">
            @error('provider_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="form-label">Nomor Rekening / No. HP</label>
            <input type="text" name="account_number" value="{{ old('account_number', $paymentMethod->account_number) }}" required class="form-input" placeholder="Contoh: 1234567890">
            @error('account_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="form-label">Nama Pemilik Rekening</label>
            <input type="text" name="account_name" value="{{ old('account_name', $paymentMethod->account_name) }}" required class="form-input" placeholder="Contoh: A/n Taichan Keun">
            @error('account_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center gap-2 mt-4">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $paymentMethod->is_active) ? 'checked' : '' }} class="w-4 h-4 text-primary rounded border-gray-300 focus:ring-primary">
            <label for="is_active" class="font-medium text-dark">Status Aktif</label>
        </div>

        <hr class="border-cream-dark my-6">

        <div class="flex justify-end gap-3">
            <button type="submit" class="btn-primary px-8">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
