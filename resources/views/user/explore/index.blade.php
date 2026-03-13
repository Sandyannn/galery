<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Jelajahi Album') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($albums as $album)
                    <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
                        <div class="h-40 bg-gray-200 overflow-hidden">
                            @if($album->fotos->count() > 0)
                                <img src="{{ asset('storage/' . $album->fotos->first()->lokasi_foto) }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full text-gray-400 text-xs">Album Kosong</div>
                            @endif
                        </div>
                        
                        <div class="p-4">
                            <h3 class="font-bold text-lg text-gray-900">{{ $album->nama_album }}</h3>
                            <p class="text-xs text-indigo-600 font-semibold mb-2">Oleh: {{ $album->user->name }}</p>
                            <p class="text-sm text-gray-500 line-clamp-2 mb-4">{{ $album->deskripsi }}</p>
                            
                            <div class="flex justify-between items-center border-t pt-3">
                                <span class="text-xs text-gray-400 font-bold uppercase">{{ $album->fotos->count() }} Foto</span>
                                <a href="{{ route('user.explore.album.photos', $album->id) }}" class="inline-flex items-center px-3 py-1 bg-indigo-600 text-white text-[10px] font-bold rounded uppercase hover:bg-indigo-700">
                                    Buka Album &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>