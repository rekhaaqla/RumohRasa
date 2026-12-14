<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Komentar extends Model
{
    protected $table = 'komentars';

    protected $primaryKey = 'id_komentar';

    protected $fillable = [
        'id_pengguna',
        'id_konten',
        'isi_komentar',
        'tanggal_komentar',
    ];

    protected $casts = [
        'tanggal_komentar' => 'datetime',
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