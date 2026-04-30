<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalDipinjam = Peminjaman::count();

        $menungguVerifikasi = Peminjaman::where('status', 'menunggu')->count();

        $sedangDipinjam = Peminjaman::where('status', 'disetujui')->count();

        $peminjamanSelesai = Peminjaman::whereNotNull('tgl_dikembalikan')->count();

        return view('admin.dashboard', compact(
            'totalDipinjam',
            'menungguVerifikasi',
            'sedangDipinjam',
            'peminjamanSelesai'
        ));
    }

    public function kategori()
    {
        $kategoris = Kategori::all();
        return view('admin.kategori', compact('kategoris'));
    }

    public function storeKategori(Request $req)
    {
        Kategori::create($req->all());
        return back()->with('success', 'Kategori Ditambah');
    }

    public function destroyKategori($id)
    {
        Kategori::destroy($id);
        return back()->with('success', 'Kategori Dihapus');
    }

    public function editKategori($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.edit_kategori', compact('kategori'));
    }

    public function updateKategori(Request $req, $id)
    {
        $k = Kategori::findOrFail($id);
        $k->update($req->all());

        return redirect()->route('admin.kategori')->with('success', 'Kategori Diupdate');
    }

    public function alat()
    {
        $alats = Alat::with('kategori')->get();
        $kategoris = Kategori::all();

        return view('admin.alat', compact('alats', 'kategoris'));
    }

    public function storeAlat(Request $req)
    {
        $req->validate([
            'nama_alat' => 'required',
            'stok' => 'required',
            'kategori_id' => 'required',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $fotoPath = $req->file('foto')->store('alat', 'public');

        Alat::create([
            'nama_alat'   => $req->nama_alat,
            'stok'        => $req->stok,
            'kategori_id' => $req->kategori_id,
            'foto'        => $fotoPath,
        ]);

        return back()->with('success', 'Alat Ditambah');
    }

    public function destroyAlat($id)
    {
        Alat::destroy($id);

        return back()->with('success', 'Alat Dihapus');
    }

    public function editAlat($id)
    {
        $alat = Alat::findOrFail($id);
        $kategoris = Kategori::all();

        return view('admin.edit_alat', compact('alat', 'kategoris'));
    }

    public function updateAlat(Request $req, $id)
    {
        $a = Alat::findOrFail($id);

        $data = [
            'nama_alat'   => $req->nama_alat,
            'stok'        => $req->stok,
            'kategori_id' => $req->kategori_id,
        ];

        if ($req->hasFile('foto')) {
            $data['foto'] = $req->file('foto')->store('alat', 'public');
        }

        $a->update($data);

        return redirect()->route('admin.alat')->with('success', 'Alat Diupdate');
    }

    public function user()
    {
        $users = User::all();

        return view('admin.user', compact('users'));
    }

    public function storeUser(Request $req)
    {
        User::create([
            'name'     => $req->name,
            'email'    => $req->email,
            'password' => bcrypt($req->password),
            'role'     => $req->role,
        ]);

        return back()->with('success', 'User Ditambah');
    }

    public function destroyUser($id)
    {
        User::destroy($id);

        return back()->with('success', 'User Dihapus');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);

        return view('admin.edit_user', compact('user'));
    }

    public function updateUser(Request $req, $id)
    {
        $u = User::findOrFail($id);

        $data = [
            'name'  => $req->name,
            'email' => $req->email,
            'role'  => $req->role,
        ];

        if ($req->password) {
            $data['password'] = bcrypt($req->password);
        }

        $u->update($data);

        return redirect()->route('admin.user')->with('success', 'User Diupdate');
    }

    public function peminjaman()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])->latest()->get();

        return view('admin.peminjaman', compact('peminjamans'));
    }

    public function destroyPeminjaman($id)
    {
        Peminjaman::destroy($id);

        return back()->with('success', 'Peminjaman Dihapus');
    }

    // FITUR CETAK
    public function cetak()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])->get();

        return view('admin.cetak', compact('peminjamans'));
    }
}
