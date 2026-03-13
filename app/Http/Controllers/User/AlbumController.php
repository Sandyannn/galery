<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::where('users_id', Auth::id())->latest()->get();
        return view('user.albums.index', compact('albums'));
    }

    public function create()
    {
        return view('user.albums.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_album' => 'required|string|max:255',
            'deskripsi'  => 'required|string',
        ]);

        Album::create([
            'nama_album' => $request->nama_album,
            'deskripsi'  => $request->deskripsi,
            'tanggal_dibuat' => now(),
            'users_id'   => Auth::id(),
        ]);

        return redirect()->route('user.album.index')->with('success', 'Album berhasil dibuat!');
    }

    public function show($id)
    {
        $album = Album::with('fotos')->where('users_id', Auth::id())->findOrFail($id);
        return view('user.albums.show', compact('album'));
    }

    public function edit($id)
    {
        $album = Album::where('users_id', Auth::id())->findOrFail($id);
        return view('user.albums.edit', compact('album'));
    }

    public function update(Request $request, $id)
    {
        $album = Album::where('users_id', Auth::id())->findOrFail($id);

        $request->validate([
            'nama_album' => 'required|string|max:255',
            'deskripsi'  => 'required|string',
        ]);

        $album->update([
            'nama_album' => $request->nama_album,
            'deskripsi'  => $request->deskripsi,
        ]);

        return redirect()->route('user.album.index')->with('success', 'Album berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $album = Album::where('users_id', Auth::id())->findOrFail($id);
        $album->delete();

        return redirect()->route('user.album.index')->with('success', 'Album berhasil dihapus!');
    }
}
