<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // DASHBOARD
    public function index()
    {
        $users = User::count();
        $peminjamans = Peminjaman::sum('jumlah');
        $proses = Peminjaman::where('status', 'menunggu')->count();
        $alat = Alat::count();
        return view('admin.dashboard', compact('users', 'peminjamans', 'proses', 'alat'));
    }

    // ================= KATEGORI =================
    public function kategori()
    {
        $kategoris = Kategori::all();
        return view('admin.kategori', compact('kategoris'));
    }

    public function storeKategori(Request $request)
    {
        Kategori::create($request->all());
        return back();
    }

    public function destroyKategori($id)
    {
        Kategori::findOrFail($id)->delete();
        return back();
    }

    public function editKategori($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.edit_kategori', compact('kategori'));
    }

    public function updateKategori(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->update($request->all());
        return redirect()->route('admin.kategori');
    }

    // ================= USER =================
    public function user()
    {
        $users = User::all();
        return view('admin.user', compact('users'));
    }

    public function storeUser(Request $request)
    {
        User::create($request->all());
        return back();
    }

    public function destroyUser($id)
    {
        User::findOrFail($id)->delete();
        return back();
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
            'name' => $req->name,
            'email' => $req->email,
            'role' => $req->role
        ];
        if ($req->password) {
            $data['password'] = bcrypt($req->password);
        }
        $u->update($data);
        return redirect()->route('admin.user')->with('success', 'User Diupdate');
    }
    // ================= ALAT =================
    public function alat()
    {
        $alats = Alat::with('kategori')->get();
        $kategoris = Kategori::all();

        return view('admin.alat', compact('alats', 'kategoris'));
    }
    public function storeAlat(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_alat' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $foto = $request->all();
        if ($request->hasFile('gambar')) {
            $foto = $request->file('gambar')->store('alat', 'public');
        }

        Alat::create([
            'kategori_id' => $request->kategori_id,
            'nama_alat' => $request->nama_alat,
            'deskripsi' => $request->deskripsi,
            'stok' => $request->stok,
            'gambar' => $foto,
        ]);
        return back();
    }

    public function destroyAlat($id)
    {
        Alat::findOrFail($id)->delete();
        return back();
    }

    public function editAlat($id)
    {
        $alat = Alat::findOrFail($id);
        $kategoris = Kategori::all();

        return view('admin.edit_alat', compact('alat', 'kategoris'));
    }

    public function updateAlat(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);
        $alat->update($request->all());

        return redirect()->route('admin.alat');
    }
    // ================= USER =================
    public function peminjaman()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])->latest()->get();
        return view('admin.peminjaman', compact('peminjamans'));
    }
    public function peminjamanDestroy($id)
    {
        Peminjaman::destroy($id);
        return back()->with('success', 'Riwayat Dihapus');
    }
    // ================= CETAK =================
    public function cetak()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])->get();
        return view('admin.cetak', compact('peminjamans'));
    }
}