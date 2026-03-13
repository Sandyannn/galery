<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Album: ') }} {{ $album->nama_album }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('user.album.update', $album->id) }}">
                    @csrf
                    @method('PATCH')

                    <div>
                        <x-input-label for="nama_album" value="Nama Album" />
                        <x-text-input id="nama_album" name="nama_album" type="text" class="block mt-1 w-full" :value="old('nama_album', $album->nama_album)" required />
                        <x-input-error :messages="$errors->get('nama_album')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="deskripsi" value="Deskripsi Album" />
                        <textarea id="deskripsi" name="deskripsi" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="4" required>{{ old('deskripsi', $album->deskripsi) }}</textarea>
                        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('user.album.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                        <x-primary-button>Update Album</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>