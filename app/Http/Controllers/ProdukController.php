<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    // /seller -> tampilkan tabel produk di seller.index
    public function index()
    {
        // ambil semua produk, atau bisa paginasi: Produk::latest()->paginate(10)
        $produks = Produk::latest()->get();
        return view('seller.index', compact('produks'));
    }

    // show listing juga (resource)
    public function create()
    {
        return view('seller.produk.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255', // kategori wajib
            'jumlah' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk','public');
        }

        Produk::create($data);

        return redirect()->route('seller.index')->with('success','Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('seller.produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk','public');
        }

        $produk->update($data);

        return redirect()->route('seller.index')->with('success','Produk berhasil diupdate.');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }
        $produk->delete();

        return redirect()->route('seller.index')->with('success','Produk berhasil dihapus.');
    }

    // optional: show single produk (resource "show")
    public function show(Produk $produk)
    {
        return view('seller.produk.show', compact('produk'));
    }
}
