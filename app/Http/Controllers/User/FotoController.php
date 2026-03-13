<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{
    public function index()
    {
        $fotos = Foto::where('users_id', Auth::id())->with('album')->get();
        return view('user.fotos.index', compact('fotos'));
    }

    public function create()
    {
        $albums = Album::where('users_id', Auth::id())->get();
        return view('user.fotos.create', compact('albums'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_foto' => 'required|string|max:255',
            'deskripsi_foto' => 'required|string',
            'lokasi_foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'albums_id' => 'nullable|exists:albums,id',
        ]);

        $file = $request->file('lokasi_foto');
        $path = $file->store('posts', 'public');

        Foto::create([
            'judul_foto' => $request->judul_foto,
            'deskripsi_foto' => $request->deskripsi_foto,
            'lokasi_foto' => $path,
            'albums_id' => $request->albums_id,
            'users_id' => Auth::id(),
        ]);

        return redirect()->route('user.foto.index')->with('success', 'Foto berhasil diunggah!');
    }

    public function edit($id)
    {
        $foto = Foto::where('users_id', auth()->id())->findOrFail($id);

        $albums = Album::where('users_id', auth()->id())->get();

        return view('user.fotos.edit', compact('foto', 'albums'));
    }

    public function update(Request $request, $id)
    {
        $foto = Foto::where('users_id', auth()->id())->findOrFail($id);

        $request->validate([
            'judul_foto' => 'required',
            'deskripsi_foto' => 'required',
            'lokasi_foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $file = $request->file('lokasi_foto');
        $path = $file->store('posts', 'public');

        $foto->update([
            'judul_foto' => $request->judul_foto,
            'deskripsi_foto' => $request->deskripsi_foto,
            'lokasi_foto' => $path,
        ]);

        return redirect()->route('user.foto.index')->with('success', 'Foto berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $foto = Foto::where('users_id', Auth::id())->findOrFail($id);

        Storage::disk('public')->delete($foto->lokasi_foto);

        $foto->delete();
        return redirect()->back()->with('success', 'Foto berhasil dihapus!');
    }

    public function exploreAlbums()
    {
        $albums = Album::with(['user', 'fotos'])->latest()->get();
        return view('user.explore.index', compact('albums'));
    }

    public function exploreAlbumPhotos($id)
    {
        $album = Album::with(['user', 'fotos.likes', 'fotos.komentars'])->findOrFail($id);
        return view('user.explore.photos', compact('album'));
    }

    public function showPublic($id)
    {
        $foto = Foto::with(['user', 'komentars.user'])->findOrFail($id);
        return view('user.explore.show', compact('foto'));
    }
}
