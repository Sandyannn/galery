<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <img src="{{ asset('storage/' . $foto->lokasi_foto) }}" class="w-full rounded-lg shadow-md">
                
                <div class="mt-4 border-b pb-4">
                    <h2 class="text-2xl font-bold">{{ $foto->judul_foto }}</h2>
                    <p class="text-gray-600 italic">{{ $foto->deskripsi_foto }}</p>
                </div>

                <div class="mt-8">
                    <h3 class="text-lg font-semibold mb-4 text-gray-800">Komentar ({{ $foto->komentars->count() }})</h3>

                    <div class="space-y-4 mb-6">
                        @forelse($foto->komentars as $komentar)
                            <div class="flex space-x-3 p-4 bg-gray-50 rounded-lg border border-gray-100">
                                <div class="flex-grow">
                                    <div class="flex justify-between items-center">
                                        <span class="font-bold text-sm text-indigo-600">{{ $komentar->user->name }}</span>
                                        <span class="text-[10px] text-gray-400">{{ $komentar->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-gray-700 mt-1 text-sm">{{ $komentar->isi_komentar }}</p>
                                </div>

                                @if($komentar->users_id === Auth::id())
                                    <form action="{{ route('user.komentar.destroy', $komentar->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-600" onclick="return confirm('Hapus komentar?')">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <p class="text-center text-gray-400 text-sm italic">Belum ada komentar. Jadilah yang pertama!</p>
                        @endforelse
                    </div>

                    <form action="{{ route('user.komentar.store') }}" method="POST" class="mt-6 border-t pt-6">
                        @csrf
                        <input type="hidden" name="fotos_id" value="{{ $foto->id }}">
                        
                        <div>
                            <x-input-label for="isi_komentar" value="Tulis Komentar" />
                            <textarea id="isi_komentar" name="isi_komentar" rows="3" 
                                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" 
                                placeholder="Tuliskan pendapatmu tentang foto ini..." required></textarea>
                            <x-input-error :messages="$errors->get('isi_komentar')" class="mt-2" />
                        </div>

                        <div class="flex justify-end mt-3">
                            <x-primary-button>
                                Kirim Komentar
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>