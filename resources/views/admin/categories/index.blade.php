@extends('layouts.admin')
@section('page-title', 'Kelola Kategori')
@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-gray-500">{{ $categories->total() }} kategori</p>
    <a href="/admin/categories/create" class="btn-primary">+ Tambah Kategori</a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-cream/50">
                <tr>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Deskripsi</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Jumlah Menu</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-dark/30">
                @forelse($categories as $category)
                <tr class="hover:bg-cream/30 transition-colors">
                    <td class="py-3 px-5 font-semibold text-dark">{{ $category->name }}</td>
                    <td class="py-3 px-5 text-sm text-gray-500">{{ Str::limit($category->description, 50) }}</td>
                    <td class="py-3 px-5"><span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-semibold">{{ $category->menus_count }}</span></td>
                    <td class="py-3 px-5">
                        <div class="flex items-center gap-2">
                            <a href="/admin/categories/{{ $category->id }}/edit" class="text-blue-500 hover:text-blue-700 p-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                            <form action="/admin/categories/{{ $category->id }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 p-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="py-8 text-center text-gray-500">Belum ada kategori</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-cream-dark/30">{{ $categories->links() }}</div>
</div>
@endsection
