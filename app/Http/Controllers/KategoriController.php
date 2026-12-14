<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\KontenKuliner;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::withCount('konten')->get();

        return view('kategori.index', compact('kategori'));
    }

    public function show($id)
    {
        $kategori = Kategori::findOrFail($id);

        $konten = KontenKuliner::with(['pengguna', 'kategori'])
            ->where('id_kategori', $id)
            ->latest('tanggal_upload')
            ->paginate(12);

        return view('kategori.show', compact('kategori', 'konten'));
    }
}