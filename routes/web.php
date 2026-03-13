<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserManagementController as AdminUser;
use App\Http\Controllers\Admin\FotoController as AdminFoto;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\AlbumController as UserAlbum;
use App\Http\Controllers\User\FotoController as UserFoto;
use App\Http\Controllers\User\KomentarController as UserKomentar;
use App\Http\Controllers\User\LikeController;

Route::get('/', function () {
    $albums = App\Models\Album::with(['user', 'fotos'])->latest()->take(6)->get();
    return view('welcome', compact('albums'));
});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminUser::class, 'index'])->name('users.index');
    Route::delete('/users/{id}', [AdminUser::class, 'destroy'])->name('users.destroy');

    Route::get('/fotos', [AdminFoto::class, 'index'])->name('fotos.index');
    Route::get('/fotos/album/{id}', [AdminFoto::class, 'showAlbumPhotos'])->name('fotos.album.photos');
    Route::get('/fotos/detail/{id}', [AdminFoto::class, 'showDetail'])->name('fotos.show');
    Route::delete('/fotos/{id}', [AdminFoto::class, 'destroy'])->name('fotos.destroy');
    Route::delete('/fotos/komentar/{id}', [AdminFoto::class, 'destroyComment'])->name('fotos.komentar.destroy');
});

Route::middleware(['auth', 'verified', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');

    Route::post('/like/toggle', [LikeController::class, 'toggle'])->name('like.toggle');

    Route::resource('album', UserAlbum::class);

    Route::resource('foto', UserFoto::class);
    Route::get('/explore', [UserFoto::class, 'exploreAlbums'])->name('explore');
    Route::get('/explore/album/{id}', [UserFoto::class, 'exploreAlbumPhotos'])->name('explore.album.photos');
    Route::get('/explore/foto/{id}', [UserFoto::class, 'showPublic'])->name('explore.show');

    Route::post('/komentar', [UserKomentar::class, 'store'])->name('komentar.store');
    Route::delete('/komentar/{id}', [UserKomentar::class, 'destroy'])->name('komentar.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
