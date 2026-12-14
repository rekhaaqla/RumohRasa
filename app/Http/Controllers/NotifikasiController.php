<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = Notifikasi::where('id_pengguna', auth()->id())
            ->latest('created_at')
            ->get();

        $jumlahBelumDibaca = Notifikasi::where('id_pengguna', auth()->id())
            ->where('sudah_dibaca', false)
            ->count();

        return view('notifikasi.index', compact(
            'notifikasi',
            'jumlahBelumDibaca'
        ));
    }

    public function baca($id)
    {
        $notifikasi = Notifikasi::where('id_notifikasi', $id)
            ->where('id_pengguna', auth()->id())
            ->firstOrFail();

        $notifikasi->update([
            'sudah_dibaca' => true,
        ]);

        // Jika notifikasi berasal dari pesan
        if ($notifikasi->jenis === 'pesan' && $notifikasi->id_pengirim) {
            return redirect()->route('pesan.show', $notifikasi->id_pengirim);
        }

        // Jika notifikasi berasal dari Like atau Komentar
        if ($notifikasi->id_konten) {
            return redirect()->route('konten.show', $notifikasi->id_konten);
        }

        return redirect()->route('notifikasi.index');
    }
}
