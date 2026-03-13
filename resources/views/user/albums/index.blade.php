<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Album Foto Saya') }}
            </h2>
            <a href="{{ route('user.album.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 transition ease-in-out duration-150">
                + Tambah Album
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($albums as $album)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 flex flex-col hover:shadow-md transition-shadow duration-300">
                        <div class="p-6 flex-grow">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center">
                                    <svg class="w-8 h-8 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                                    </svg>
                                    <a href="{{ route('user.album.show', $album->id) }}" class="text-lg font-bold text-gray-900 hover:text-indigo-600 transition-colors">
                                        {{ $album->nama_album }}
                                    </a>
                                </div>
                                <span class="bg-indigo-100 text-indigo-700 text-[10px] font-bold px-2 py-1 rounded-full uppercase">
                                    {{ $album->fotos->count() }} Foto
                                </span>
                            </div>

                            <p class="text-gray-600 text-sm line-clamp-2 mb-4">
                                {{ $album->deskripsi }}
                            </p>
                            
                            <div class="flex justify-between items-center mt-auto pt-4 border-t border-gray-50">
                                <p class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold">
                                    Dibuat: {{ $album->created_at->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 px-6 py-3 flex justify-between items-center border-t border-gray-100">
                            <a href="{{ route('user.album.show', $album->id) }}" class="text-xs font-bold text-gray-500 hover:text-indigo-600 uppercase tracking-tighter">
                                Buka Album &rarr;
                            </a>

                            <div class="flex space-x-3">
                                <a href="{{ route('user.album.edit', $album->id) }}" class="text-sm text-indigo-600 hover:text-indigo-900 font-medium">Edit</a>
                                
                                <form action="{{ route('user.album.destroy', $album->id) }}" method="POST" onsubmit="return confirm('Hapus album ini akan menghapus semua foto di dalamnya. Yakin?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-900 font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-12 rounded-lg shadow-sm text-center border-2 border-dashed border-gray-300">
                        <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-gray-500">Belum ada album. Mulai buat koleksi fotomu sekarang!</p>
                        <a href="{{ route('user.album.create') }}" class="mt-4 inline-block text-indigo-600 font-bold hover:underline">Buat Album Pertama</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>