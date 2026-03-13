<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Unggah Foto Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('user.foto.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div>
                        <x-input-label for="judul_foto" value="Judul Foto" />
                        <x-text-input id="judul_foto" class="block mt-1 w-full" type="text" name="judul_foto" :value="old('judul_foto')" required autofocus />
                        <x-input-error :messages="$errors->get('judul_foto')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="albums_id" value="Simpan ke Album" />
                        <select name="albums_id" id="albums_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">-- Pilih Album --</option>
                            @foreach($albums as $album)
                                <option value="{{ $album->id }}">{{ $album->nama_album }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('albums_id')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="deskripsi_foto" value="Deskripsi Foto" />
                        <textarea id="deskripsi_foto" name="deskripsi_foto" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3">{{ old('deskripsi_foto') }}</textarea>
                        <x-input-error :messages="$errors->get('deskripsi_foto')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="lokasi_foto" value="Pilih Gambar" />
                        <input type="file" id="lokasi_foto" name="lokasi_foto" class="block mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" required />
                        <x-input-error :messages="$errors->get('lokasi_foto')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('user.foto.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button>{{ __('Unggah Sekarang') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>