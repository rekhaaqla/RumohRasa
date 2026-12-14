<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Komentar;
use App\Models\KontenKuliner;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class InteraksiController extends Controller
{
    public function like($id)
    {
        $konten = KontenKuliner::findOrFail($id);

        $like = Like::where('id_pengguna', auth()->id())
            ->where('id_konten', $konten->id_konten)
            ->first();

        if ($like) {
            $like->delete();

            $message = 'Like berhasil dibatalkan!';
        } else {
            Like::create([
                'id_pengguna' => auth()->id(),
                'id_konten' => $konten->id_konten,
            ]);

            // Notifikasi Like untuk pemilik konten
            if ($konten->id_pengguna != auth()->id()) {
                Notifikasi::create([
                    'id_pengguna' => $konten->id_pengguna,
                    'id_pengirim' => auth()->id(),
                    'id_konten' => $konten->id_konten,
                    'jenis' => 'like',
                    'pesan' => 'Menyukai postingan kulinermu.',
                    'sudah_dibaca' => false,
                ]);
            }

            $message = 'Konten berhasil disukai!';
        }

        return back()->with('success', $message);
    }

    public function komentar(Request $request, $id)
    {
        $request->validate([
            'isi_komentar' => 'required|string|max:2000',
        ]);

        $konten = KontenKuliner::findOrFail($id);

        Komentar::create([
            'id_pengguna' => auth()->id(),
            'id_konten' => $konten->id_konten,
            'isi_komentar' => $request->isi_komentar,
        ]);

        // Notifikasi Komentar untuk pemilik konten
        if ($konten->id_pengguna != auth()->id()) {
            Notifikasi::create([
                'id_pengguna' => $konten->id_pengguna,
                'id_pengirim' => auth()->id(),
                'id_konten' => $konten->id_konten,
                'jenis' => 'komentar',
                'pesan' => 'Mengomentari postingan kulinermu.',
                'sudah_dibaca' => false,
            ]);
        }

        return back()->with('success', 'Komentar berhasil dikirim!');
    }

    public function hapusKomentar($id)
    {
        $komentar = Komentar::findOrFail($id);

        abort_unless($komentar->id_pengguna === auth()->id(), 403);

        $komentar->delete();

        return back()->with('success', 'Komentar berhasil dihapus!');
    }
}