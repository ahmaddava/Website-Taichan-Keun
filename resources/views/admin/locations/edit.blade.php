@extends('layouts.admin')
@section('page-title', 'Edit Lokasi')
@section('content')

<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-8">
    <form action="{{ route('admin.locations.update', $location) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label class="form-label">Nama Lokasi / Cabang</label>
                <input type="text" name="name" value="{{ old('name', $location->name) }}" required 
                       class="form-input" placeholder="Contoh: Taichan Keun - Pusat">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="address" rows="3" required 
                          class="form-input" placeholder="Masukkan alamat lengkap cabang...">{{ old('address', $location->address) }}</textarea>
                @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="form-label">Google Maps URL (Opsional)</label>
                <input type="url" name="google_maps_url" value="{{ old('google_maps_url', $location->google_maps_url) }}" 
                       class="form-input" placeholder="https://maps.google.com/...">
                @error('google_maps_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $location->is_active) ? 'checked' : '' }}
                           class="w-5 h-5 rounded text-primary border-cream-dark focus:ring-primary">
                    <span class="text-sm font-medium text-dark">Aktif (Tampilkan di website)</span>
                </label>
            </div>

            <div class="pt-4 flex gap-4">
                <button type="submit" class="btn-primary px-8">Update Lokasi</button>
                <a href="{{ route('admin.locations.index') }}" class="btn-secondary px-8">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection
