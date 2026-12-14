<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasis';

    protected $primaryKey = 'id_notifikasi';

    protected $fillable = [
        'id_pengguna',
        'id_pengirim',
        'id_konten',
        'jenis',
        'pesan',
        'sudah_dibaca',
    ];

    protected $casts = [
        'sudah_dibaca' => 'boolean',
    ];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'id_pengirim');
    }

    public function konten()
    {
        return $this->belongsTo(KontenKuliner::class, 'id_konten');
    }
}