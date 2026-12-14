<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'foto_profil',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function konten(): HasMany
    {
        return $this->hasMany(KontenKuliner::class, 'id_pengguna');
    }

    public function komentars(): HasMany
    {
        return $this->hasMany(Komentar::class, 'id_pengguna');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class, 'id_pengguna');
    }

    public function pesanTerkirim(): HasMany
    {
        return $this->hasMany(Pesan::class, 'id_pengirim');
    }

    public function pesanDiterima(): HasMany
    {
        return $this->hasMany(Pesan::class, 'id_penerima');
    }
}
