<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\Album;
use App\Models\KomentarFoto;
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{
    public function index()
    {
        $albums = Album::with(['user', 'fotos'])->latest()->get();
        return view('admin.fotos.index', compact('albums'));
    }

    public function showAlbumPhotos($id)
    {
        $album = Album::with(['user', 'fotos.likes', 'fotos.komentars'])->findOrFail($id);
        return view('admin.fotos.album_photos', compact('album'));
    }

    public function showDetail($id)
    {
        $foto = Foto::with(['user', 'komentars.user'])->findOrFail($id);
        return view('admin.fotos.show', compact('foto'));
    }

    public function destroy($id)
    {
        $foto = Foto::findOrFail($id);
        Storage::disk('public')->delete($foto->lokasi_foto);
        $foto->delete();
        return redirect()->route('admin.fotos.index')->with('success', 'Foto dihapus Admin.');
    }

    public function destroyComment($id)
    {
        $komentar = KomentarFoto::findOrFail($id);
        $komentar->delete();
        return redirect()->back()->with('success', 'Komentar telah dihapus.');
    }
}