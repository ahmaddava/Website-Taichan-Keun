@extends('layouts.admin')
@section('page-title', 'Kelola Menu')
@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-gray-500">{{ $menus->total() }} menu tersedia</p>
    <a href="/admin/menus/create" class="btn-primary">+ Tambah Menu</a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-cream/50">
                <tr>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Menu</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Harga</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-dark/30">
                @forelse($menus as $menu)
                <tr class="hover:bg-cream/30 transition-colors">
                    <td class="py-3 px-5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-cream-dark rounded-lg flex items-center justify-center flex-shrink-0">
                                @if($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" class="w-10 h-10 rounded-lg object-cover">
                                @else
                                    <span>🍢</span>
                                @endif
                            </div>
                            <span class="font-semibold text-dark">{{ $menu->name }}</span>
                        </div>
                    </td>
                    <td class="py-3 px-5 text-sm">
                        <span class="bg-primary/10 text-primary px-2 py-1 rounded-lg text-xs font-medium">{{ $menu->category->name }}</span>
                    </td>
                    <td class="py-3 px-5 text-sm font-semibold text-dark">{{ $menu->formatted_price }}</td>
                    <td class="py-3 px-5">
                        <span class="badge {{ $menu->is_available ? 'badge-completed' : 'badge-cancelled' }}">
                            {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                        </span>
                    </td>
                    <td class="py-3 px-5">
                        <div class="flex items-center gap-2">
                            <a href="/admin/menus/{{ $menu->id }}/edit" class="text-blue-500 hover:text-blue-700 p-1" title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="/admin/menus/{{ $menu->id }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 p-1" title="Hapus">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-8 text-center text-gray-500">Belum ada menu</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-cream-dark/30">{{ $menus->links() }}</div>
</div>
@endsection
