@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-blue-600">📚 Riwayat Pinjaman Saya</h3>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded shadow">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel --}}
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-2 text-center">No</th>
                    <th class="px-4 py-2 text-left">Nama Buku</th>
                    <th class="px-4 py-2 text-center">Jumlah</th>
                    <th class="px-4 py-2 text-center">Status</th>
                    <th class="px-4 py-2 text-center">Tanggal Pinjam</th>
                    <th class="px-4 py-2 text-center">Tanggal Kembali</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pinjamans as $index => $pinjaman)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 text-center">{{ $index + 1 }}</td>
                        <td class="px-4 py-2">{{ $pinjaman->buku->nama_buku }}</td>
                        <td class="px-4 py-2 text-center">{{ $pinjaman->jumlah }}</td>
                        <td class="px-4 py-2 text-center">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-gray-400',
                                    'diproses' => 'bg-yellow-400 text-black',
                                    'diterima' => 'bg-green-500',
                                    'ditolak' => 'bg-red-500'
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded text-sm {{ $statusColors[$pinjaman->status] ?? 'bg-gray-200' }}">
                                {{ ucfirst($pinjaman->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-center">{{ $pinjaman->tanggal_pinjam }}</td>
                        <td class="px-4 py-2 text-center">{{ $pinjaman->tanggal_kembali }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                            Belum ada pinjaman 📭
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
