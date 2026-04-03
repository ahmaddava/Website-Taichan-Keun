@extends('layouts.admin')
@section('page-title', 'Edit Kategori')
@section('content')
<div class="max-w-xl">
    <a href="/admin/categories" class="text-sm text-gray-500 hover:text-primary mb-4 inline-flex items-center gap-1">← Kembali</a>
    <div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 p-6">
        @if($errors->any())<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
        <form method="POST" action="/admin/categories/{{ $category->id }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div><label class="form-label">Nama Kategori</label><input type="text" name="name" value="{{ old('name', $category->name) }}" required class="form-input"></div>
            <div><label class="form-label">Deskripsi</label><textarea name="description" rows="3" class="form-input">{{ old('description', $category->description) }}</textarea></div>
            <div>
                <label class="form-label">Gambar</label>
                @if($category->image)<div class="mb-2"><img src="{{ asset('storage/' . $category->image) }}" class="w-20 h-20 rounded-xl object-cover"></div>@endif
                <input type="file" name="image" accept="image/*" class="form-input file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-primary/10 file:text-primary file:font-semibold file:cursor-pointer">
            </div>
            <button type="submit" class="btn-primary w-full justify-center py-3">Perbarui Kategori</button>
        </form>
    </div>
</div>
@endsection
