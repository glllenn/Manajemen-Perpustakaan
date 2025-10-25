<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pinjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class PinjamanController extends Controller
{
    // Menampilkan semua pinjaman
    public function index()
    {
        $pinjamans = Pinjaman::with('buku', 'user')->latest()->get();
        return view('seller.pinjaman.index', compact('pinjamans'));
    }

    public function create()
    {
        // ambil semua buku agar bisa dipilih di form
        $bukus = Buku::all();
        
        // tampilkan view create.blade.php
        return view('seller.pinjaman.create', compact('bukus'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'buku_id'       => 'required|exists:bukus,id',
            'jumlah'        => 'required|integer|min:1',
        ]);

        // Simpan data termasuk user_id dari user yang login
        Pinjaman::create([
            'user_id'       => Auth::id(),           // <--- tambahkan ini
            'nama_peminjam' => $request->nama_peminjam,
            'buku_id'       => $request->buku_id,
            'jumlah'        => $request->jumlah,
            'status'        => 'dipinjam', 
        ]);

        return redirect()->route('seller.pinjaman.index')
                        ->with('success', 'Data pinjaman berhasil ditambahkan!');
    }

    // Menampilkan detail pinjaman (opsional)
    public function show($id)
    {
        $pinjaman = Pinjaman::with('buku', 'user')->findOrFail($id);
        return view('seller.pinjaman.show', compact('pinjaman'));
    }

    // Mengubah status pinjaman (misal: pending → diproses → diterima)
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,dipinjam,diproses,diterima,ditolak',
        ]);

        $pinjaman = Pinjaman::findOrFail($id);
        $pinjaman->update(['status' => $request->status]);

        return redirect()->route('seller.pinjaman.index')->with('success', 'Status pinjaman berhasil diperbarui.');
    }

    // (opsional) menghapus pinjaman
    public function destroy($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        $pinjaman->delete();

        return redirect()->route('seller.pinjaman.index')->with('success', 'Data pinjaman berhasil dihapus.');
    }
}
