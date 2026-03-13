<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Foto extends Model
{
    protected $fillable = ['albums_id', 'users_id', 'judul_foto', 'deskripsi_foto', 'lokasi_foto'];

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class, 'albums_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function komentars(): HasMany
    {
        return $this->hasMany(KomentarFoto::class, 'fotos_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(LikeFoto::class, 'fotos_id');
    }

    public function isLikedByAuthUser()
    {
        return $this->likes()->where('users_id', auth()->id())->exists();
    }
}
