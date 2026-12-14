<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Like extends Model
{
    protected $table = 'likes';

    protected $primaryKey = 'id_like';

    protected $fillable = [
        'id_pengguna',
        'id_konten',
        'tanggal_like',
    ];

    protected $casts = [
        'tanggal_like' => 'datetime',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function konten(): BelongsTo
    {
        return $this->belongsTo(
            KontenKuliner::class,
            'id_konten',
            'id_konten'
        );
    }
}