<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Foto;
use App\Models\Album;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_user'  => User::where('role', 'user')->count(),
            'total_foto'  => Foto::count(),
            'total_album' => Album::count(),
            'latest_users' => User::where('role', 'user')->latest()->take(5)->get()
        ];

        return view('admin.dashboard', $data);
    }
}