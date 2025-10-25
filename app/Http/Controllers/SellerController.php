<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Pinjaman;

class SellerController extends Controller
{
    // Halaman dashboard seller
    public function index()
    {
        $bukus = Buku::all();
        $pinjaman = Pinjaman::all();

        return view('seller.index', compact('bukus', 'pinjaman'));
    }

    // FORM TAMBAH BUKU
    public function createBuku()
    {
        return view('seller.buku.create');
    }

    // SIMPAN BUKU
    public function storeBuku(Request $request)
    {
        $request->validate([
            'nama_buku' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $path = $request->file('gambar') ? $request->file('gambar')->store('buku') : null;

        Buku::create([
            'nama_buku' => $request->nama_buku,
            'kategori' => $request->kategori,
            'jumlah' => $request->jumlah,
            'deskripsi' => $request->deskripsi,
            'gambar' => $path,
        ]);

        return redirect()->route('seller.index')->with('success','Buku berhasil ditambahkan!');
    }

    // FORM EDIT BUKU
    public function editBuku($id)
    {
        $buku = Buku::findOrFail($id);
        return view('seller.buku.edit', compact('buku'));
    }

    // UPDATE BUKU
    public function updateBuku(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'nama_buku' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        if($request->hasFile('gambar')){
            $buku->gambar = $request->file('gambar')->store('buku','public');
        }

        $buku->update([
            'nama_buku' => $request->nama_buku,
            'kategori' => $request->kategori,
            'jumlah' => $request->jumlah,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('seller.index')->with('success','Buku berhasil diupdate!');
    }

    // HAPUS BUKU
    public function destroyBuku($id)
    {   
        $buku = Buku::findOrFail($id);
        if($buku->gambar){
            \Storage::disk('public')->delete($buku->gambar);
        }
        $buku->delete();
        return redirect()->route('seller.index')->with('success','Buku berhasil dihapus!');
    }

}
