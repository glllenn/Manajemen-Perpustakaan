@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">
    <!-- Header with dark mode styling and animation -->
    <div class="flex justify-between items-center mb-8 animate-fade-in">
        <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">📚 Dashboard Seller</h1>
            <p class="text-gray-400 text-sm mt-1">Kelola koleksi buku Anda</p>
        </div>
        <a href="{{ route('seller.buku.create') }}"
           class="px-6 py-3 backdrop-blur-md bg-white/20 border border-white/40 rounded-lg text-white font-medium hover:bg-white/30 hover:border-white/50 transition-all duration-300 button-pulse">
           + Tambah Buku
        </a>
    </div>

    <!-- Success message with dark mode styling -->
    @if(session('success'))
        <div class="mb-6 p-4 backdrop-blur-md bg-green-500/10 border border-green-500/30 rounded-xl text-green-400 animate-slide-in-up">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- Table with dark mode styling, white outline, and animations -->
    <div class="overflow-x-auto backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl shadow-2xl animate-fade-in">
        <table class="min-w-full divide-y divide-white/10">
            <thead class="backdrop-blur-md bg-white/10 border-b border-white/10">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Gambar</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Nama Buku</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Kategori</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-300">Jumlah</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Deskripsi</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-300">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
            @forelse($bukus ?? [] as $index => $buku)
                <tr class="hover:bg-white/5 transition-all duration-300 animate-fade-in" style="animation-delay: {{ $index * 0.05 }}s;">
                    <td class="px-6 py-4">
                        @if($buku->gambar)
                            <img src="{{ asset('storage/' . $buku->gambar) }}" alt="{{ $buku->nama_buku }}" class="w-16 h-20 object-cover rounded-lg shadow-lg">
                        @else
                            <span class="text-gray-500 text-sm">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm font-semibold text-white">{{ $buku->nama_buku }}</td>
                    <td class="px-6 py-4 text-sm text-gray-300">{{ $buku->kategori }}</td>
                    <td class="px-6 py-4 text-center text-sm text-gray-300">{{ $buku->jumlah }}</td>
                    <td class="px-6 py-4 text-sm text-gray-400">{{ Str::limit($buku->deskripsi, 50, '...') }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('seller.buku.edit', $buku->id) }}" 
                               class="px-3 py-1 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-sm text-gray-300 hover:bg-white/20 hover:text-white transition-all duration-300">
                               ✏️ Edit
                            </a>

                            <form action="{{ route('seller.buku.destroy', $buku->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 backdrop-blur-md bg-red-500/10 border border-red-500/20 rounded-lg text-sm text-red-400 hover:bg-red-500/20 hover:border-red-500/30 transition-all duration-300">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                        📭 Belum ada buku. <a href="{{ route('seller.buku.create') }}" class="text-white hover:underline">Tambah sekarang</a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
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
</style>
@endsection
