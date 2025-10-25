@extends('layouts.app')

@section('content')
<!-- Converted to Tailwind only with glassmorphism styling -->
<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-8 hover:bg-white/10 transition-all duration-300">
        <h2 class="text-3xl font-bold text-center mb-8 bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">
            Form Peminjaman Buku
        </h2>

        {{-- Detail Buku --}}
        <div class="text-center mb-8 pb-8 border-b border-white/10">
            @if($buku->gambar)
                <img src="{{ asset('storage/' . $buku->gambar) }}" 
                     alt="{{ $buku->nama_buku }}" 
                     class="mx-auto rounded-lg mb-4 max-h-48 object-cover hover:scale-105 transition-transform duration-300">
            @endif
            <h3 class="text-2xl font-semibold text-white mb-2">{{ $buku->nama_buku }}</h3>
            <p class="text-gray-400">Kategori: {{ $buku->kategori }}</p>
        </div>

        {{-- Form Pinjam --}}
        <form action="{{ route('user.pinjaman.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="buku_id" value="{{ $buku->id }}">

            <div>
                <label for="nama_peminjam" class="block text-sm font-medium text-gray-300 mb-2">Nama Peminjam</label>
                <input type="text" id="nama_peminjam" name="nama_peminjam" required
                    class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300"
                    placeholder="Masukkan nama Anda" />
                @error('nama_peminjam')
                    <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="jumlah" class="block text-sm font-medium text-gray-300 mb-2">Jumlah Buku</label>
                <input type="number" id="jumlah" name="jumlah" min="1" required
                    class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300"
                    placeholder="Berapa buku yang ingin dipinjam?" />
                @error('jumlah')
                    <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-300 mb-2">Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required
                    class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300" />
                @error('tanggal_pinjam')
                    <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="tanggal_kembali" class="block text-sm font-medium text-gray-300 mb-2">Tanggal Kembali</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali" required
                    class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300" />
                @error('tanggal_kembali')
                    <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="text-center mt-8 pt-6 border-t border-white/10">
                <button type="submit" class="px-8 py-3 backdrop-blur-md bg-white/20 border border-white/30 rounded-lg text-white font-medium hover:bg-white/30 hover:border-white/40 transition-all duration-300">
                    Pinjam Buku
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
