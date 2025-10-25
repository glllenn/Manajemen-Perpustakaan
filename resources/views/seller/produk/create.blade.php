<!-- Converted to dark mode with bubble glass styling -->
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-8 hover:bg-white/10 transition-all duration-300">
        <h2 class="text-3xl font-bold text-center mb-8 bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">
            Tambah Produk Baru
        </h2>

        <form action="{{ route('seller.produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Nama Produk -->
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-300 mb-2">Nama Produk</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" 
                    class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300"
                    placeholder="Masukkan nama produk" required>
                @error('nama')
                    <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label for="kategori" class="block text-sm font-medium text-gray-300 mb-2">Kategori</label>
                <input type="text" id="kategori" name="kategori" value="{{ old('kategori') }}" 
                    class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300"
                    placeholder="Contoh: Novel / Pelajaran / Komik" required>
                @error('kategori')
                    <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jumlah -->
            <div>
                <label for="jumlah" class="block text-sm font-medium text-gray-300 mb-2">Jumlah</label>
                <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" 
                    class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300"
                    min="0" required>
                @error('jumlah')
                    <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="deskripsi" class="block text-sm font-medium text-gray-300 mb-2">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                    class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300"
                    placeholder="Masukkan deskripsi produk">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Gambar -->
            <div>
                <label for="gambar" class="block text-sm font-medium text-gray-300 mb-2">Gambar (Opsional)</label>
                <div class="relative">
                    <input type="file" id="gambar" name="gambar" accept="image/*"
                        class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-white/20 file:text-white hover:file:bg-white/30 focus:outline-none focus:border-white/40 transition-all duration-300">
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-between gap-4 mt-8 pt-6 border-t border-white/10">
                <a href="{{ route('seller.index') }}" class="px-6 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-gray-300 font-medium hover:bg-white/20 hover:text-white transition-all duration-300">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 backdrop-blur-md bg-white/20 border border-white/30 rounded-lg text-white font-medium hover:bg-white/30 hover:border-white/40 transition-all duration-300">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
