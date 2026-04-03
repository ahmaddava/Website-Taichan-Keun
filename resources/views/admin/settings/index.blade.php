@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto animate-fade-in">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-dark font-display tracking-tight uppercase">Pengaturan Situs</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola kontak dan identitas digital Taichan Keun</p>
        </div>
        <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center rotate-3 flex-shrink-0">
            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-lg border border-cream-dark/20 overflow-hidden relative">
        <div class="p-6 sm:p-8 relative z-10">
            <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
                @csrf

                <div class="space-y-6">
                    {{-- WhatsApp Section --}}
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                            <h3 class="font-bold text-dark">Informasi WhatsApp</h3>
                        </div>
                        
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nomor Aktif</label>
                            <input type="text" name="whatsapp_number" 
                                value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all text-sm font-semibold text-dark outline-none placeholder:text-gray-300" 
                                placeholder="0812xxxx">
                            @error('whatsapp_number')
                                <p class="text-red-500 text-xs mt-1 ml-1">⚠️ {{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Instagram Section --}}
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                            <h3 class="font-bold text-dark">Instagram</h3>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Username Instagram</label>
                            <div class="flex group">
                                <div class="flex items-center justify-center px-4 bg-gray-100 border border-r-0 border-gray-200 rounded-l-xl text-gray-400 font-bold text-sm bg-gray-50">
                                    @
                                </div>
                                <input type="text" name="instagram_handler" 
                                    value="{{ old('instagram_handler', $settings['instagram_handler']) }}" 
                                    class="flex-1 px-4 py-3 bg-gray-50 border border-gray-200 rounded-r-xl focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all text-sm font-semibold text-dark outline-none placeholder:text-gray-300" 
                                    placeholder="Username_IG">
                            </div>
                            @error('instagram_handler')
                                <p class="text-red-500 text-xs mt-1 ml-1">⚠️ {{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-50 flex justify-end">
                    <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-8 py-3 rounded-xl font-bold text-sm transition-all hover:shadow-lg active:scale-95 flex items-center gap-2">
                        <span>Simpan Perubahan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
