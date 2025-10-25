@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-primary fw-bold">Daftar Buku</h2>

    <a href="{{ route('seller.buku.create') }}" class="btn btn-success mb-3">+ Tambah Buku</a>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama Buku</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Gambar</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukus ?? [] as $index => $buku)
                    <tr>
                        <th scope="row">{{ $index + 1 }}</th>
                        <td>{{ $buku->nama_buku }}</td>
                        <td>{{ $buku->kategori }}</td>
                        <td>{{ $buku->jumlah }}</td>
                        <td>
                            @if($buku->gambar)
                                <img src="{{ asset('storage/' . $buku->gambar) }}" class="img-thumbnail" width="80">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ Str::limit($buku->deskripsi, 50, '...') }}</td>
                        <td>
                            <a href="{{ route('seller.buku.edit', $buku->id) }}" class="btn btn-sm btn-warning mb-1">Edit</a>
                            <form action="{{ route('seller.buku.destroy', $buku->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada buku</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
