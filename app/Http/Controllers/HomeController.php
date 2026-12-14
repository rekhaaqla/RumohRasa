<?php

namespace App\Http\Controllers;

use App\Models\KontenKuliner;
use App\Models\Kategori;

class HomeController extends Controller
{
    public function index()
    {
        $kontenTerbaru = KontenKuliner::with(['pengguna', 'kategori'])
            ->latest('tanggal_upload')
            ->take(6)
            ->get();

        $kategori = Kategori::withCount('konten')->get();

        return view('home', compact('kontenTerbaru', 'kategori'));
    }
}