<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\Album;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_foto'  => Foto::where('users_id', Auth::id())->count(),
            'total_album' => Album::where('users_id', Auth::id())->count(),
            'recent_fotos' => Foto::where('users_id', Auth::id())->latest()->take(5)->get()
        ];

        return view('user.dashboard', $data);
    }
}
