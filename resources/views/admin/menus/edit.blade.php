@extends('layouts.admin')
@section('page-title', 'Edit Menu')
@section('content')

<div class="max-w-2xl">
    <a href="/admin/menus" class="text-sm text-gray-500 hover:text-primary mb-4 inline-flex items-center gap-1">← Kembali ke Menu</a>

    <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="/admin/menus/{{ $menu->id }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="form-label">Kategori</label>
                <select name="category_id" required class="form-input">
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $menu->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Nama Menu</label>
                <input type="text" name="name" value="{{ old('name', $menu->name) }}" required class="form-input">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $menu->price) }}" required class="form-input" min="0">
                </div>
                <div>
                    <label class="form-label">Satuan</label>
                    <select name="unit" required class="form-input">
                        <option value="porsi" {{ $menu->unit === 'porsi' ? 'selected' : '' }}>Porsi</option>
                        <option value="tusuk" {{ $menu->unit === 'tusuk' ? 'selected' : '' }}>Tusuk</option>
                        <option value="pcs" {{ $menu->unit === 'pcs' ? 'selected' : '' }}>Pcs</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-input">{{ old('description', $menu->description) }}</textarea>
            </div>
            <div>
                <label class="form-label">Gambar</label>
                @if($menu->image)
                <div class="mb-2"><img src="{{ asset('storage/' . $menu->image) }}" class="w-24 h-24 rounded-xl object-cover"></div>
                @endif
                <input type="file" name="image" accept="image/*" class="form-input file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-primary/10 file:text-primary file:font-semibold file:cursor-pointer">
            </div>
            <div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_available" value="1" {{ $menu->is_available ? 'checked' : '' }} class="w-4 h-4 text-primary rounded border-cream-dark">
                    <span class="text-sm font-medium text-dark">Tersedia</span>
                </label>
            </div>
            <button type="submit" class="btn-primary w-full justify-center py-3">Perbarui Menu</button>
        </form>
    </div>
</div>
@endsection
