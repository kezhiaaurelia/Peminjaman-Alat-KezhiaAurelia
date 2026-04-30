<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Alat;

use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])->latest()->get();

        // 🔥 Hitung status (sesuai PetugasController)
        $menunggu = Peminjaman::where('status', 'menunggu')->count();
        $dipinjam = Peminjaman::where('status', 'disetujui')->count();
        $selesai = Peminjaman::where('status', 'kembali')->count();

        return view('petugas.dashboard', compact(
            'peminjamans',
            'menunggu',
            'dipinjam',
            'selesai'
        ));
    }

    public function approve($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $alat = Alat::findOrFail($pinjam->alat_id);

        if ($alat->stok > 0) {
            $pinjam->update(['status' => 'disetujui']);
            $alat->decrement('stok');
            return back()->with('success', 'Disetujui');
        }
        return back()->with('error', 'Stok habis!');
    }

    public function reject($id)
    {
        Peminjaman::where('id', $id)->update(['status' => 'ditolak']);
        return back()->with('success', 'Ditolak');
    }

    public function return($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $pinjam->update(['status' => 'kembali', 'tgl_dikembalikan' => now()]);

        Alat::where('id', $pinjam->alat_id)->increment('stok');
        return back()->with('success', 'Barang kembali');
    }
}
