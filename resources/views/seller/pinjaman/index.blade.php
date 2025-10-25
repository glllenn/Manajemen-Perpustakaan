<!-- Updated select option styling to make text visible -->
@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6 animate-fade-in">
        <h3 class="text-3xl font-bold bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">📚 Daftar Pinjaman Buku</h3>
        <a href="{{ route('seller.pinjaman.create') }}" 
           class="px-4 py-2 backdrop-blur-md bg-white/20 border border-white/30 rounded-lg text-white font-medium hover:bg-white/30 hover:border-white/40 transition-all duration-300 button-pulse">
           + Tambah Pinjaman
        </a>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="mb-4 p-4 backdrop-blur-md bg-green-500/10 border border-green-500/30 rounded-lg text-green-400 animate-slide-in-up">
            ✓ {{ session('success') }}
        </div>
    @endif

    {{-- Tabel --}}
    <div class="overflow-x-auto backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl shadow-2xl animate-fade-in">
        <table class="min-w-full divide-y divide-white/10">
            <thead class="backdrop-blur-md bg-white/10 border-b border-white/10">
                <tr>
                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-300">No</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-300">Nama Peminjam</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-300">Nama Buku</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-300">Jumlah</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-300">Status</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-300">Tanggal Pinjam</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-300">Tanggal Kembali</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-300">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse($pinjamans as $index => $pinjaman)
                    <tr class="hover:bg-white/5 transition-all duration-300 animate-fade-in" style="animation-delay: {{ $index * 0.05 }}s;">
                        <td class="px-4 py-3 text-center text-sm text-gray-300">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 text-sm font-semibold text-white">{{ $pinjaman->nama_peminjam }}</td>
                        <td class="px-4 py-3 text-sm text-gray-300">{{ $pinjaman->buku->nama_buku }}</td>
                        <td class="px-4 py-3 text-center text-sm text-gray-300">{{ $pinjaman->jumlah }}</td>
                        <td class="px-4 py-3 text-center">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-gray-500/20 border border-gray-500/30 text-gray-300',
                                    'diproses' => 'bg-yellow-500/20 border border-yellow-500/30 text-yellow-300',
                                    'diterima' => 'bg-green-500/20 border border-green-500/30 text-green-300',
                                    'ditolak' => 'bg-red-500/20 border border-red-500/30 text-red-300'
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-lg text-xs font-medium {{ $statusColors[$pinjaman->status] ?? 'bg-gray-500/20 border border-gray-500/30 text-gray-300' }}">
                                {{ ucfirst($pinjaman->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center text-sm text-gray-300">{{ $pinjaman->tanggal_pinjam }}</td>
                        <td class="px-4 py-3 text-center text-sm text-gray-300">{{ $pinjaman->tanggal_kembali }}</td>
                        <td class="px-4 py-3 text-center">
                            <form action="{{ route('seller.pinjaman.update', $pinjaman->id) }}" method="POST" class="inline-flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <!-- Fixed select styling with dark background and visible text -->
                                <select name="status" class="backdrop-blur-md bg-black/40 border border-white/20 rounded-lg px-2 py-1 text-sm text-white focus:outline-none focus:border-white/40 transition-all duration-300 option-text">
                                    <option value="pending" class="bg-black text-white" {{ $pinjaman->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="diproses" class="bg-black text-white" {{ $pinjaman->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="diterima" class="bg-black text-white" {{ $pinjaman->status == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                    <option value="ditolak" class="bg-black text-white" {{ $pinjaman->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                                <button type="submit" class="px-3 py-1 backdrop-blur-md bg-white/20 border border-white/30 rounded-lg text-sm font-medium text-white hover:bg-white/30 hover:border-white/40 transition-all duration-300 button-pulse">
                                    Update
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-400">
                            Belum ada data pinjaman 📭
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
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
        box-shadow: 0 10px 25px rgba(255, 255, 255, 0.2);
    }

    .button-pulse:active {
        transform: translateY(0);
    }

    /* Make select options text visible with dark background -->
    select option {
        background-color: #000;
        color: #fff;
        padding: 8px;
    }

    select option:checked {
        background: linear-gradient(#000, #000);
        background-color: #1a1a1a;
        color: #fff;
    }
</style>
@endsection
