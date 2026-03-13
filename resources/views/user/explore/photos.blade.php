<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Album: {{ $album->nama_album }}</h2>
                <p class="text-xs text-gray-500">Karya dari {{ $album->user->name }}</p>
            </div>
            <a href="{{ route('user.explore') }}"
                class="text-xs font-bold text-gray-400 hover:text-indigo-600 uppercase transition-colors duration-200">&larr;
                Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
                @forelse($album->fotos as $foto)
                    <div
                        class="group bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-300">

                        <div class="relative">
                            <img src="{{ asset('storage/' . $foto->lokasi_foto) }}"
                                class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-105">

                            <div
                                class="absolute inset-0 bg-black bg-opacity-30 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <a href="{{ route('user.explore.show', $foto->id) }}"
                                    class="bg-white text-gray-900 px-4 py-2 rounded-full text-[10px] font-bold shadow-lg uppercase tracking-wider hover:bg-indigo-50 transition">
                                    Detail Foto
                                </a>
                            </div>
                        </div>

                        <div class="p-3">
                            <h3 class="text-sm font-bold text-gray-800 truncate mb-2" title="{{ $foto->judul_foto }}">
                                {{ $foto->judul_foto }}
                            </h3>

                            <div class="flex justify-between items-center">
                                <div class="flex items-center space-x-3 text-gray-500">

                                    <form action="{{ route('user.like.toggle') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="fotos_id" value="{{ $foto->id }}">
                                        <button type="submit"
                                            class="flex items-center space-x-1 group focus:outline-none">
                                            @if ($foto->isLikedByAuthUser())
                                                <svg class="w-4 h-4 text-red-500 fill-current" viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4 group-hover:text-red-500 transition-colors"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                </svg>
                                            @endif
                                            <span
                                                class="text-[11px] font-bold {{ $foto->isLikedByAuthUser() ? 'text-red-500' : '' }}">
                                                {{ $foto->likes->count() }}
                                            </span>
                                        </button>
                                    </form>

                                    <div class="flex items-center space-x-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.855-1.246L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                        <span class="text-[11px] font-medium">{{ $foto->komentars->count() }}</span>
                                    </div>
                                </div>

                                <span class="text-[9px] text-gray-400 font-bold uppercase tracking-tighter">
                                    {{ $foto->created_at->format('d/m/y') }}
                                </span>
                            </div>
                        </div>

                    </div>
                @empty
                    <div
                        class="col-span-full text-center py-24 bg-white rounded-xl shadow-sm border-2 border-dashed border-gray-100">
                        <svg class="w-12 h-12 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 002-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="text-gray-400 text-sm italic">Album ini belum memiliki koleksi foto.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
