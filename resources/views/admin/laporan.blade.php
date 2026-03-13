<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight print:hidden">
                {{ __('Laporan Galeri') }}
            </h2>
            <button onclick="window.print()" class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs uppercase tracking-widest hover:bg-gray-700 print:hidden">
                Cetak PDF / Print
            </button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold text-center mb-6 hidden print:block">LAPORAN DATA FOTO - WEB GALERI</h1>
                
                <table class="w-full text-sm text-left border-collapse border border-gray-200">
                    <thead class="bg-gray-50 uppercase font-bold">
                        <tr>
                            <th class="border border-gray-200 px-4 py-2">No</th>
                            <th class="border border-gray-200 px-4 py-2">Judul Foto</th>
                            <th class="border border-gray-200 px-4 py-2">Album</th>
                            <th class="border border-gray-200 px-4 py-2">Pengunggah</th>
                            <th class="border border-gray-200 px-4 py-2">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($all_fotos as $index => $foto)
                        <tr>
                            <td class="border border-gray-200 px-4 py-2">{{ $index + 1 }}</td>
                            <td class="border border-gray-200 px-4 py-2">{{ $foto->judul_foto }}</td>
                            <td class="border border-gray-200 px-4 py-2">{{ $foto->album->nama_album }}</td>
                            <td class="border border-gray-200 px-4 py-2">{{ $foto->user->name }}</td>
                            <td class="border border-gray-200 px-4 py-2">{{ $foto->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>