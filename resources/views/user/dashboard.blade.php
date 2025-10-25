@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">
    <h2 class="text-2xl font-bold mb-6">Selamat Datang, {{ auth()->user()->name }}</h2>

    <div class="space-y-4">
        <a href="{{ route('user.pinjaman.create', ['buku' => 1]) }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
           Pinjam Buku Baru
        </a>

        <a href="{{ route('user.pinjaman.index') }}" 
           class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
           Lihat Riwayat Pinjaman
        </a>
    </div>
</div>
@endsection
