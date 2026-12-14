<?php

namespace App\Http\Controllers;

use App\Models\User;

class PenggunaController extends Controller
{
    public function show(User $user)
    {
        $konten = $user->konten()
            ->with('kategori')
            ->withCount(['likes', 'komentars'])
            ->latest('tanggal_upload')
            ->get();

        return view('pengguna.show', compact('user', 'konten'));
    }
}
