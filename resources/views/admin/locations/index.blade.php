@extends('layouts.admin')
@section('page-title', 'Kelola Lokasi / Cabang')
@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-gray-500">{{ $locations->total() }} lokasi</p>
    <a href="{{ route('admin.locations.create') }}" class="btn-primary">+ Tambah Lokasi</a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-cream-dark/30 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-cream/50">
                <tr>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Nama Lokasi</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Alamat</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-left py-3 px-5 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-dark/30">
                @forelse($locations as $location)
                <tr class="hover:bg-cream/30 transition-colors">
                    <td class="py-3 px-5 font-semibold text-dark">
                        {{ $location->name }}
                    </td>
                    <td class="py-3 px-5 text-sm text-gray-500">
                        {{ $location->address }}
                        @if($location->google_maps_url)
                            <a href="{{ $location->google_maps_url }}" target="_blank" class="block text-primary hover:underline text-xs mt-1">📍 Lihat Maps</a>
                        @endif
                    </td>
                    <td class="py-3 px-5">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $location->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $location->is_active ? 'Aktif' : 'Non-aktif' }}
                        </span>
                    </td>
                    <td class="py-3 px-5">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.locations.edit', $location) }}" class="text-blue-500 hover:text-blue-700 p-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.locations.destroy', $location) }}" method="POST" onsubmit="return confirm('Hapus lokasi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 p-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="py-12 text-center text-gray-500 italic">Belum ada data lokasi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-cream-dark/30">{{ $locations->links() }}</div>
</div>
@endsection
