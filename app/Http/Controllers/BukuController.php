<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // Menampilkan semua buku di dashboard seller
    public function index()
    {
        $bukus = Buku::all();
        return view('seller.index', compact('bukus'));
    }

    // Menampilkan form tambah buku
    public function create()
    {
        return view('seller.buku.create'); 
    }

    // Simpan buku baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_buku' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $buku = new Buku();
        $buku->nama_buku = $request->nama_buku;
        $buku->kategori = $request->kategori;
        $buku->jumlah = $request->jumlah;

        if ($request->hasFile('gambar')) {
            $buku->gambar = $request->file('gambar')->store('bukus', 'public');
        }

        $buku->save();

        return redirect()->route('seller.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    // Form edit buku
    public function edit(Buku $buku)
    {
       return view('seller.buku.edit', compact('buku'));
    }

    // Update buku
    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'nama_buku' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $buku->nama_buku = $request->nama_buku;
        $buku->kategori = $request->kategori;
        $buku->jumlah = $request->jumlah;
        $buku->deskripsi = $request->deskripsi;

        if ($request->hasFile('gambar')) {
            // hapus gambar lama
            if ($buku->gambar) {
                Storage::disk('public')->delete($buku->gambar);
            }
            $buku->gambar = $request->file('gambar')->store('bukus', 'public');
        }

        $buku->save();

        return redirect()->route('seller.index')->with('success', 'Buku berhasil diupdate!');
    }

    // Hapus buku
    public function destroy(Buku $buku)
    {
        if ($buku->gambar) {
            Storage::disk('public')->delete($buku->gambar);
        }
        $buku->delete();

        return redirect()->route('seller.index')->with('success', 'Buku berhasil dihapus!');
    }

    public function welcome()
    {
        $bukus = Buku::all(); 
        return view('welcome', compact('bukus'));
    }
}
