@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-xl font-semibold mb-4">Edit Produk</h2>

    <form action="{{ route('seller.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="block">Nama Produk</label>
            <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}" class="w-full border p-2" required>
        </div>

        <div class="mb-3">
            <label class="block">Kategori</label>
            <input type="text" name="kategori" value="{{ old('kategori', $produk->kategori) }}" class="w-full border p-2" required>
        </div>

        <div class="mb-3">
            <label class="block">Jumlah</label>
            <input type="number" name="jumlah" value="{{ old('jumlah', $produk->jumlah) }}" class="w-full border p-2" min="0" required>
        </div>

        <div class="mb-3">
            <label class="block">Deskripsi</label>
            <textarea name="deskripsi" class="w-full border p-2" rows="4">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="block">Gambar (opsional)</label>
            @if($produk->gambar)
                <img src="{{ asset('storage/'.$produk->gambar) }}" class="w-32 mb-2" alt="gambar">
            @endif
            <input type="file" name="gambar" class="w-full">
        </div>

        <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
        <a href="{{ route('seller.index') }}" class="ml-2 px-4 py-2 bg-gray-300 rounded">Batal</a>
    </form>
</div>
@endsection
