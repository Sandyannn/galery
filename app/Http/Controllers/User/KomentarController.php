<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\KomentarFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KomentarController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'fotos_id'     => 'required|exists:fotos,id',
            'isi_komentar' => 'required|string|max:500',
        ]);

        KomentarFoto::create([
            'fotos_id'     => $request->fotos_id,
            'users_id'     => Auth::id(), 
            'isi_komentar' => $request->isi_komentar,
        ]);

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $komentar = KomentarFoto::where('users_id', Auth::id())->findOrFail($id);
        $komentar->delete();

        return redirect()->back()->with('success', 'Komentar berhasil dihapus!');
    }
}