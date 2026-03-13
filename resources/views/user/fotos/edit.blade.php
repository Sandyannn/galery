<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Detail Foto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('user.foto.update', $foto->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="mb-6">
                        <x-input-label value="Foto Saat Ini" />
                        <img src="{{ asset('storage/' . $foto->lokasi_foto) }}" class="mt-2 w-48 h-32 object-cover rounded-lg border">
                    </div>

                    <div>
                        <x-input-label for="judul_foto" value="Judul Foto" />
                        <x-text-input id="judul_foto" name="judul_foto" type="text" class="block mt-1 w-full" :value="old('judul_foto', $foto->judul_foto)" required />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="deskripsi_foto" value="Deskripsi Foto" />
                        <textarea id="deskripsi_foto" name="deskripsi_foto" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" rows="3">{{ old('deskripsi_foto', $foto->deskripsi_foto) }}</textarea>
                    </div>

                    <div class="mt-4">
                        <x-input-label for="lokasi_foto" value="Ganti Foto (Kosongkan jika tidak ingin mengubah)" />
                        <input type="file" id="lokasi_foto" name="lokasi_foto" class="block mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-gray-50 file:text-gray-700" />
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>