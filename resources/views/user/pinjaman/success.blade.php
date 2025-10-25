@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <h3 class="text-success fw-bold mb-3">✅ Permintaan Berhasil Dikirim</h3>
    <p>Silakan tunggu konfirmasi dari admin sebelum mengambil buku.</p>
    <a href="{{ route('welcome') }}" class="btn btn-primary mt-3">Kembali ke Beranda</a>
</div>
@endsection
