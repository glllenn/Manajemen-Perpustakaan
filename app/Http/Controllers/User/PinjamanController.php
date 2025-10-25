<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pinjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth; 


class PinjamanController extends Controller
{
    public function index() {
        $pinjamans = auth()->user()->pinjamans()->with('buku')->get();
        return view('user.pinjaman.index', compact('pinjamans'));
    }

    public function create(Buku $buku)
    {
        return view('user.pinjaman.create', compact('buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'nama_peminjam' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        Pinjaman::create([
            'buku_id' => $request->buku_id,
            'user_id' => Auth::id(),
            'nama_peminjam' => $request->nama_peminjam,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'pending',
        ]);

        return redirect()->route('user.pinjaman.success');
    }

    public function show($id) {
    $pinjaman = auth()->user()->pinjamans()->with('buku')->findOrFail($id);
    return view('user.pinjaman.show', compact('pinjaman'));
}

    public function success()
    {
        return view('user.pinjaman.success');
    }
}
