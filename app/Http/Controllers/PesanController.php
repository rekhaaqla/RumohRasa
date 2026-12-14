<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pesan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesanController extends Controller
{
    
    public function index()
    {
        $userId = auth()->id();

        // Ambil semua pengguna selain akun yang sedang login
        $pengguna = User::where('id', '!=', $userId)
            ->orderBy('name')
            ->get();

        return view('pesan.index', compact('pengguna'));
    }

    public function show($id)
    {
        $lawanBicara = User::findOrFail($id);

        abort_if($lawanBicara->id == auth()->id(), 404);

        $pesan = Pesan::where(function ($query) use ($id) {
            $query->where('id_pengirim', auth()->id())
                ->where('id_penerima', $id);
        })->orWhere(function ($query) use ($id) {
            $query->where('id_pengirim', $id)
                ->where('id_penerima', auth()->id());
        })->orderBy('waktu_kirim')->get();

        return view('pesan.show', compact('lawanBicara', 'pesan'));
    }

    
    public function store(Request $request, $id)
    {
        $request->validate([
            'isi_pesan' => 'required|string|max:5000',
        ]);

        $penerima = User::findOrFail($id);

        abort_if($penerima->id == auth()->id(), 403);

        // Simpan pesan
        Pesan::create([
            'id_pengirim' => auth()->id(),
            'id_penerima' => $penerima->id,
            'isi_pesan' => $request->isi_pesan,
        ]);

        // Buat notifikasi untuk penerima
        Notifikasi::create([
            'id_pengguna' => $penerima->id,
            'id_pengirim' => auth()->id(),
            'id_konten' => null,
            'jenis' => 'pesan',
            'pesan' => 'Mengirimkan pesan baru kepadamu.',
            'sudah_dibaca' => false,
        ]);

        return redirect()->route('pesan.show', $id);
    }
}