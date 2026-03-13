<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-red-600 uppercase tracking-tight">Mode Moderasi: {{ $foto->judul_foto }}</h2>
            <form action="{{ route('admin.fotos.destroy', $foto->id) }}" method="POST" onsubmit="return confirm('Hapus permanen foto ini?')">
                @csrf @method('DELETE')
                <button class="bg-red-600 text-white px-4 py-2 rounded text-xs font-bold hover:bg-red-700">HAPUS FOTO</button>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <img src="{{ asset('storage/' . $foto->lokasi_foto) }}" class="w-full rounded shadow">
                <div class="mt-4 p-6 bg-white rounded-lg shadow-sm border border-red-100">
                    <p class="text-gray-500 text-xs font-bold uppercase mb-2">Deskripsi User:</p>
                    <p class="italic text-gray-700">"{{ $foto->deskripsi_foto }}"</p>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="font-bold text-gray-400 text-xs uppercase mb-4">Moderasi Komentar</h3>
                    <div class="space-y-4 max-h-[500px] overflow-y-auto">
                        @foreach($foto->komentars as $k)
                            <div class="p-3 bg-gray-50 rounded border relative group">
                                <span class="text-xs font-bold text-indigo-600">{{ $k->user->name }}</span>
                                <p class="text-sm text-gray-600">{{ $k->isi_komentar }}</p>
                                
                                <form action="{{ route('admin.fotos.komentar.destroy', $k->id) }}" method="POST" class="mt-2">
                                    @csrf @method('DELETE')
                                    <button class="text-[10px] text-red-500 font-bold uppercase hover:underline">Hapus Komentar</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>