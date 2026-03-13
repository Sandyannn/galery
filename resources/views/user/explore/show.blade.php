<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Foto') }}
            </h2>
            <a href="{{ route('user.explore') }}" class="text-sm text-indigo-600 hover:text-indigo-900 font-bold uppercase tracking-tighter">
                &larr; Kembali ke Jelajahi
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-2 border border-gray-200">
                        <img src="{{ asset('storage/' . $foto->lokasi_foto) }}" class="w-full h-auto rounded-md shadow-inner">
                        
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h1 class="text-3xl font-extrabold text-gray-900">{{ $foto->judul_foto }}</h1>
                                <span class="bg-gray-100 text-gray-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase">
                                    {{ $foto->created_at->format('d M Y') }}
                                </span>
                            </div>

                            <div class="flex items-center space-x-4 mb-6 pb-4 border-b">
                                <form action="{{ route('user.like.toggle') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="fotos_id" value="{{ $foto->id }}">
                                    <button type="submit" class="flex items-center space-x-2 group focus:outline-none">
                                        @if($foto->isLikedByAuthUser())
                                            <svg class="w-8 h-8 text-red-500 fill-current" viewBox="0 0 24 24">
                                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                            </svg>
                                        @else
                                            <svg class="w-8 h-8 text-gray-400 group-hover:text-red-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                            </svg>
                                        @endif
                                        <span class="text-xl font-bold {{ $foto->isLikedByAuthUser() ? 'text-red-500' : 'text-gray-500' }}">
                                            {{ $foto->likes->count() }}
                                        </span>
                                    </button>
                                </form>
                                <span class="text-sm text-gray-400 font-medium tracking-tight">Menyukai foto ini</span>
                            </div>

                            <p class="text-gray-700 leading-relaxed bg-gray-50 p-4 rounded-lg border-l-4 border-indigo-500 italic">
                                "{{ $foto->deskripsi_foto }}"
                            </p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white p-6 shadow-sm rounded-lg border border-gray-200 mb-6">
                        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Pengunggah</h3>
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold uppercase">
                                {{ substr($foto->user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-gray-900 font-bold leading-none">{{ $foto->user->name }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $foto->user->email }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 shadow-sm rounded-lg border border-gray-200 flex flex-col h-[500px]">
                        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Komentar ({{ $foto->komentars->count() }})</h3>
                        
                        <div class="flex-grow overflow-y-auto space-y-4 mb-4 pr-2 custom-scrollbar">
                            @forelse($foto->komentars as $komentar)
                                <div class="bg-gray-50 p-3 rounded-lg border border-gray-100 relative group">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs font-bold text-indigo-600">{{ $komentar->user->name }}</span>
                                        <span class="text-[9px] text-gray-400">{{ $komentar->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm text-gray-700 leading-snug">{{ $komentar->isi_komentar }}</p>
                                    
                                    @if($komentar->users_id === Auth::id())
                                        <form action="{{ route('user.komentar.destroy', $komentar->id) }}" method="POST" class="absolute top-2 right-2 hidden group-hover:block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-600" onclick="return confirm('Hapus komentar?')">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @empty
                                <div class="text-center py-10">
                                    <p class="text-xs text-gray-400 italic">Belum ada komentar.</p>
                                </div>
                            @endforelse
                        </div>

                        <div class="border-t pt-4">
                            <form action="{{ route('user.komentar.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="fotos_id" value="{{ $foto->id }}">
                                <div class="flex flex-col space-y-2">
                                    <textarea name="isi_komentar" rows="2" 
                                        class="text-sm w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" 
                                        placeholder="Tulis komentar..." required></textarea>
                                    <button type="submit" class="w-full bg-indigo-600 text-white text-xs font-bold py-2 rounded-md hover:bg-indigo-700 transition">
                                        Kirim Komentar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #888; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #555; }
    </style>
</x-app-layout>