<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-gray-800">Isi Album: {{ $album->nama_album }}</h2>
                <p class="text-xs text-red-500 font-bold uppercase tracking-widest">Moderator View - Milik {{ $album->user->name }}</p>
            </div>
            <a href="{{ route('admin.fotos.index') }}" class="text-xs font-bold text-gray-400 hover:text-black uppercase">&larr; Kembali ke Daftar Album</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($album->fotos as $foto)
                    <div class="group bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden relative">
                        <img src="{{ asset('storage/' . $foto->lokasi_foto) }}" class="w-full h-40 object-cover">
                        
                        <div class="absolute inset-0 bg-gray-900 bg-opacity-0 group-hover:bg-opacity-80 transition-all duration-300 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 p-4">
                            <a href="{{ route('admin.fotos.show', $foto->id) }}" class="w-full bg-white text-gray-900 text-center py-2 rounded text-[10px] font-bold mb-2 hover:bg-indigo-50 transition">
                                LIHAT DETAIL & KOMENTAR
                            </a>
                            <form action="{{ route('admin.fotos.destroy', $foto->id) }}" method="POST" class="w-full" onsubmit="return confirm('Hapus foto ini secara paksa?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full bg-red-600 text-white py-2 rounded text-[10px] font-bold hover:bg-red-700 transition uppercase">
                                    HAPUS SEKARANG
                                </button>
                            </form>
                        </div>

                        <div class="p-2 border-t text-center">
                            <p class="text-[11px] font-bold text-gray-700 truncate">{{ $foto->judul_foto }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>