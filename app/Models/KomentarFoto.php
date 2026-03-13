<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomentarFoto extends Model
{
    protected $fillable = ['fotos_id', 'users_id', 'isi_komentar'];

    public function foto() { return $this->belongsTo(Foto::class, 'fotos_id'); }
    public function user() { return $this->belongsTo(User::class, 'users_id'); }
}
