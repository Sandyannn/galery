<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Galeri Foto - UKK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50">
    <nav class="bg-white shadow-sm py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <h1 class="text-2xl font-black text-indigo-600 tracking-tighter">GALLERY.AN</h1>
            <div class="space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-gray-700 hover:text-indigo-600 uppercase">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-700 hover:text-indigo-600 uppercase">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-full text-xs font-bold uppercase hover:bg-indigo-700 transition">Daftar Sekarang</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <header class="py-16 bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4 tracking-tight">Abadikan Setiap Momen Berharga</h2>
            <p class="text-gray-500 max-w-2xl mx-auto italic">Jelajahi berbagai karya foto dari komunitas kami. Daftar untuk mulai berbagi koleksi fotomu sendiri.</p>
        </div>
    </header>

    <main class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h3 class="text-xl font-bold text-gray-800 mb-8 border-l-4 border-indigo-600 pl-4 uppercase tracking-widest text-sm">Album Terbaru</h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($albums as $album)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-xl transition-all duration-500">
                        <div class="relative h-56 overflow-hidden">
                            @if($album->fotos->count() > 0)
                                <img src="{{ asset('storage/' . $album->fotos->first()->lokasi_foto) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400 font-bold">KOSONG</div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-60"></div>
                            <div class="absolute bottom-4 left-4 text-white">
                                <span class="bg-indigo-500 text-[10px] font-bold px-2 py-1 rounded-md uppercase mb-2 inline-block">Album</span>
                                <h4 class="text-xl font-bold leading-tight">{{ $album->nama_album }}</h4>
                            </div>
                        </div>

                        <div class="p-6">
                            <p class="text-gray-500 text-sm line-clamp-2 mb-6 h-10">
                                {{ $album->deskripsi }}
                            </p>
                            
                            <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                                <div class="flex items-center space-x-2">
                                    <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-[10px] font-bold">
                                        {{ substr($album->user->name, 0, 1) }}
                                    </div>
                                    <span class="text-xs font-bold text-gray-700">{{ $album->user->name }}</span>
                                </div>
                                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
                                    {{ $album->fotos->count() }} Foto
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20 text-gray-400 italic">Belum ada album yang dibagikan.</div>
                @endforelse
            </div>

            <div class="mt-20 bg-indigo-900 rounded-3xl p-10 text-center text-white relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-3xl font-bold mb-4">Ingin berinteraksi dengan foto-foto ini?</h3>
                    <p class="text-indigo-200 mb-8">Daftar sekarang untuk bisa memberikan Like dan komentar pada karya favoritmu!</p>
                    <a href="{{ route('register') }}" class="bg-white text-indigo-900 px-8 py-3 rounded-full font-bold uppercase tracking-widest text-sm hover:bg-indigo-50 transition shadow-2xl">Mulai Gabung Sekarang</a>
                </div>
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-indigo-800 rounded-full opacity-50"></div>
                <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-indigo-700 rounded-full opacity-30"></div>
            </div>
        </div>
    </main>

    <footer class="py-10 text-center text-gray-400 text-xs uppercase tracking-widest">
        &copy; {{ date('Y') }} Gallery UKK - SMKN 11 Malang. All Rights Reserved.
    </footer>
</body>
</html>