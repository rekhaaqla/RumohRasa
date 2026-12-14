<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KontenKuliner extends Model
{
    protected $table = 'konten_kuliner';

    protected $primaryKey = 'id_konten';

    protected $fillable = [
        'id_pengguna',
        'id_kategori',
        'judul',
        'deskripsi',
        'media',
        'tanggal_upload',
    ];

    protected $casts = [
        'tanggal_upload' => 'datetime',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function komentars(): HasMany
    {
        return $this->hasMany(Komentar::class, 'id_konten', 'id_konten');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class, 'id_konten', 'id_konten');
    }
}