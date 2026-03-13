<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Moderasi Galeri: Daftar Album') }}
            </h2>
            <span class="bg-red-100 text-red-700 text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-widest border border-red-200">
                Admin Control Mode
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($albums as $album)
                    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200 flex flex-col hover:border-red-300 transition-colors duration-300">
                        <div class="h-48 bg-gray-100 relative overflow-hidden">
                            @if($album->fotos->count() > 0)
                                <img src="{{ asset('storage/' . $album->fotos->first()->lokasi_foto) }}" class="w-full h-full object-cover grayscale-[30%]">
                            @else
                                <div class="flex items-center justify-center h-full text-gray-400">
                                    <svg class="w-12 h-12 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                            <div class="absolute top-3 right-3">
                                <span class="bg-black bg-opacity-60 text-white text-[10px] font-bold px-2 py-1 rounded">
                                    {{ $album->fotos->count() }} FOTO
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-5 flex-grow flex flex-col">
                            <div class="mb-4">
                                <h3 class="font-black text-lg text-gray-900 leading-tight mb-1">{{ $album->nama_album }}</h3>
                                <div class="flex items-center space-x-2">
                                    <div class="w-5 h-5 rounded-full bg-indigo-100 flex items-center justify-center text-[10px] text-indigo-600 font-bold">
                                        {{ substr($album->user->name, 0, 1) }}
                                    </div>
                                    <p class="text-xs font-bold text-indigo-600">Pemilik: {{ $album->user->name }}</p>
                                </div>
                            </div>
                            
                            <p class="text-sm text-gray-500 line-clamp-2 mb-6 italic">
                                "{{ $album->deskripsi }}"
                            </p>
                            
                            <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                                <span class="text-[9px] text-gray-400 font-bold uppercase tracking-widest">
                                    Dibuat: {{ $album->created_at->format('d/m/Y') }}
                                </span>
                                <a href="{{ route('admin.fotos.album.photos', $album->id) }}" class="bg-gray-900 text-white text-[10px] font-bold px-4 py-2 rounded shadow-sm hover:bg-red-600 transition-colors uppercase tracking-widest">
                                    Periksa Album &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>