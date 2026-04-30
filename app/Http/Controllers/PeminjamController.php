<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');

    $alats = Alat::query()
        ->when($search, function ($query) use ($search) {
            return $query->where('nama_alat', 'like', "%{$search}%");
        })
        ->get();

    return view('peminjam.create', compact('alats'));
}

    public function create()
    {
        $alats = Alat::all();
        return view('peminjam.create', compact('alats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        if ($request->jumlah > $alat->stok) {
            return back()->with('error', 'Jumlah melebihi stok');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $request->alat_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'menunggu',
        ]);

        // kurangi stok
        $alat->stok -= $request->jumlah;
        $alat->save();

        return redirect()->route('dashboard')->with('success', 'Berhasil diajukan');
    }

    public function history()
    {
        $riwayats = Peminjaman::with('alat')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('peminjam.history', compact('riwayats'));
    }
}