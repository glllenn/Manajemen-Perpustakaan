@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10 px-4">
    <div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6">
        <h3 class="text-2xl font-bold text-blue-600 mb-6 text-center">Tambah Pinjaman 📚</h3>

        <form action="{{ route('seller.pinjaman.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="nama_peminjam" class="block text-gray-700 font-semibold mb-2">Nama Peminjam</label>
                <input type="text" name="nama_peminjam" 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                       placeholder="Masukkan nama peminjam" required>
            </div>

            <div>
                <label for="buku_id" class="block text-gray-700 font-semibold mb-2">Pilih Buku</label>
                <select name="buku_id" 
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($bukus as $buku)
                        <option value="{{ $buku->id }}">{{ $buku->nama_buku }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="jumlah" class="block text-gray-700 font-semibold mb-2">Jumlah</label>
                <input type="number" name="jumlah" min="1"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                       placeholder="Masukkan jumlah buku" required>
            </div>

            <div class="text-center">
                <button type="submit" 
                        class="bg-blue-600 text-white font-semibold px-6 py-2 rounded-md shadow hover:bg-blue-700 transition duration-200">
                    Simpan Pinjaman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
