@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-10 px-4">
    <!-- Updated header with dark mode styling and animation -->
    <div class="mb-8 animate-fade-in">
        <h2 class="text-3xl font-bold bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent mb-2">✏️ Edit Buku</h2>
        <p class="text-gray-400 text-sm">Perbarui informasi buku Anda</p>
    </div>

    <!-- Success message with dark mode styling -->
    @if(session('success'))
        <div class="mb-6 p-4 backdrop-blur-md bg-green-500/10 border border-green-500/30 rounded-xl text-green-400 animate-slide-in-up">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- Form with bubble glass styling and animations -->
    <form action="{{ route('seller.buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data" class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-8 shadow-2xl space-y-6 animate-fade-in">
        @csrf
        @method('PUT')

        <!-- Nama Buku -->
        <div class="group">
            <label class="block text-sm font-semibold text-white mb-2">Nama Buku</label>
            <input type="text" name="nama_buku" value="{{ old('nama_buku', $buku->nama_buku) }}"
                   class="w-full backdrop-blur-md bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300 @error('nama_buku') border-red-500/50 @enderror">
            @error('nama_buku') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <!-- Kategori -->
        <div class="group">
            <label class="block text-sm font-semibold text-white mb-2">Kategori</label>
            <input type="text" name="kategori" value="{{ old('kategori', $buku->kategori) }}"
                   class="w-full backdrop-blur-md bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300 @error('kategori') border-red-500/50 @enderror">
            @error('kategori') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <!-- Jumlah -->
        <div class="group">
            <label class="block text-sm font-semibold text-white mb-2">Jumlah</label>
            <input type="number" name="jumlah" value="{{ old('jumlah', $buku->jumlah) }}"
                   class="w-full backdrop-blur-md bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300 @error('jumlah') border-red-500/50 @enderror">
            @error('jumlah') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <!-- Deskripsi -->
        <div class="group">
            <label class="block text-sm font-semibold text-white mb-2">Deskripsi</label>
            <textarea name="deskripsi" rows="5"
                      class="w-full backdrop-blur-md bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300 resize-none @error('deskripsi') border-red-500/50 @enderror">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
            @error('deskripsi') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <!-- Gambar -->
        <div class="group">
            <label class="block text-sm font-semibold text-white mb-3">Gambar Buku</label>
            @if($buku->gambar)
                <div class="mb-4 p-4 backdrop-blur-md bg-white/5 border border-white/10 rounded-lg">
                    <img src="{{ asset('storage/' . $buku->gambar) }}" alt="Gambar Buku" class="w-32 h-40 object-cover rounded-lg shadow-lg">
                </div>
            @else
                <p class="text-sm text-gray-400 mb-4">Belum ada gambar</p>
            @endif
            <input type="file" name="gambar" accept="image/*"
                   class="w-full backdrop-blur-md bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-white/20 file:text-white hover:file:bg-white/30 focus:outline-none focus:border-white/40 transition-all duration-300 @error('gambar') border-red-500/50 @enderror">
            @error('gambar') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <!-- Buttons with bubble glass effect and animations -->
        <div class="flex gap-4 pt-4">
            <a href="{{ route('seller.index') }}" 
               class="flex-1 px-6 py-3 backdrop-blur-md bg-white/10 border border-white/30 rounded-lg text-white font-medium hover:bg-white/20 hover:border-white/40 transition-all duration-300 text-center button-pulse">
                ← Kembali
            </a>
            <button type="submit" 
                    class="flex-1 px-6 py-3 backdrop-blur-md bg-white/20 border border-white/40 rounded-lg text-white font-medium hover:bg-white/30 hover:border-white/50 transition-all duration-300 button-pulse">
                ✓ Update Buku
            </button>
        </div>
    </form>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeIn 0.5s ease-out;
    }

    .animate-slide-in-up {
        animation: slideInUp 0.5s ease-out;
    }

    .button-pulse {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .button-pulse:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(255, 255, 255, 0.15);
    }

    .button-pulse:active {
        transform: translateY(0);
    }

    .group input:focus,
    .group textarea:focus {
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
    }
</style>
@endsection
