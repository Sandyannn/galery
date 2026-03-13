<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Isi Album: ') }} {{ $album->nama_album }}
            </h2>
            <a href="{{ route('user.album.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900 underline">
                &larr; Kembali ke Daftar Album
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 p-6 bg-white rounded-lg shadow-sm border border-gray-100">
                <p class="text-gray-600 italic">"{{ $album->deskripsi }}"</p>
                <p class="mt-2 text-xs text-gray-400">Total: {{ $album->fotos->count() }} Foto</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @forelse($album->fotos as $foto)
                    <div class="bg-white p-2 rounded-lg shadow-sm border group">
                        <div class="relative overflow-hidden rounded-md h-40">
                            <img src="{{ asset('storage/' . $foto->lokasi_foto) }}" class="w-full h-full object-cover">
                        </div>
                        <p class="mt-2 text-sm font-bold truncate">{{ $foto->judul_foto }}</p>
                    </div>
                @empty
                    <div class="col-span-full py-10 text-center bg-gray-50 rounded-lg border-2 border-dashed">
                        <p class="text-gray-500">Belum ada foto di album ini.</p>
                        <a href="{{ route('user.foto.create') }}" class="text-indigo-600 font-bold mt-2 inline-block">Mulai Unggah Foto</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>