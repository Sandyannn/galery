<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\LikeFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'fotos_id' => 'required|exists:fotos,id'
        ]);

        $userId = Auth::id();
        $fotoId = $request->fotos_id;

        $like = LikeFoto::where('users_id', $userId)
                        ->where('fotos_id', $fotoId)
                        ->first();

        if ($like) {
            $like->delete();
            $message = 'Batal menyukai foto.';
        } else {
            LikeFoto::create([
                'users_id' => $userId,
                'fotos_id' => $fotoId,
                'tanggal_like' => now(),
            ]);
            $message = 'Menyukai foto ini!';
        }

        return redirect()->back()->with('success', $message);
    }
}