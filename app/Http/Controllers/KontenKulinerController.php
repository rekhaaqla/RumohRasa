<?php

namespace App\Http\Controllers;

use App\Models\KontenKuliner;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KontenKulinerController extends Controller
{   
    public function index(Request $request)
    {
        $query = KontenKuliner::with(['pengguna', 'kategori']);

        // Pencarian berdasarkan judul atau deskripsi
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'ilike', "%{$cari}%")
                ->orWhere('deskripsi', 'ilike', "%{$cari}%");
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        $konten = $query->latest('tanggal_upload')
            ->paginate(12)
            ->withQueryString();

        $kategori = Kategori::all();

        return view('konten.index', compact('konten', 'kategori'));
        }

    public function show($id)
    {
        $konten = KontenKuliner::with([
            'pengguna',
            'kategori',
            'komentars.pengguna',
            'likes'
        ])->findOrFail($id);

        return view('konten.show', compact('konten'));
    }

    public function create()
    {
        $kategori = Kategori::all();

        return view('konten.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'media' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov|max:20480',
        ]);

        $mediaPath = null;

        if ($request->hasFile('media')) {
            $mediaPath = $request->file('media')
                ->store('konten-kuliner', 'public');
        }

        KontenKuliner::create([
            'id_pengguna' => auth()->id(),
            'id_kategori' => $request->id_kategori,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'media' => $mediaPath,
        ]);

        return redirect()->route('konten.index')
            ->with('success', 'Konten kuliner berhasil diunggah!');
    }

    public function edit($id)
    {
        $konten = KontenKuliner::findOrFail($id);

        abort_unless($konten->id_pengguna === auth()->id(), 403);

        $kategori = Kategori::all();

        return view('konten.edit', compact('konten', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $konten = KontenKuliner::findOrFail($id);

        abort_unless($konten->id_pengguna === auth()->id(), 403);

        $request->validate([
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'media' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov|max:20480',
        ]);

        if ($request->hasFile('media')) {
            if ($konten->media) {
                Storage::disk('public')->delete($konten->media);
            }

            $konten->media = $request->file('media')
                ->store('konten-kuliner', 'public');
        }

        $konten->id_kategori = $request->id_kategori;
        $konten->judul = $request->judul;
        $konten->deskripsi = $request->deskripsi;
        $konten->save();

        return redirect()->route('konten.show', $id)
            ->with('success', 'Konten berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $konten = KontenKuliner::findOrFail($id);

        abort_unless($konten->id_pengguna === auth()->id(), 403);

        if ($konten->media) {
            Storage::disk('public')->delete($konten->media);
        }

        $konten->delete();

        return redirect()->route('konten.index')
            ->with('success', 'Konten berhasil dihapus!');
    }
}