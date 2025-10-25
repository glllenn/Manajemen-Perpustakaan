<x-app-layout>
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-md mt-8">
        <div class="flex gap-6">
            <img src="{{ asset('storage/'.$book->image) }}" class="w-48 h-64 object-cover rounded-lg" alt="Gambar Buku">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $book->title }}</h2>
                <p class="text-gray-600">Kategori: {{ $book->category }}</p>
                <p class="mt-2 text-gray-700">{{ $book->description }}</p>
                <p class="mt-2 text-gray-600">Stok tersedia: {{ $book->stock }}</p>
            </div>
        </div>

        <hr class="my-6">

        <h3 class="text-lg font-semibold mb-3">Form Peminjaman</h3>
        <form action="{{ route('user.buku.borrow', $book->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700">Nama Peminjam</label>
                <input type="text" name="borrower_name" class="w-full border rounded-lg p-2" required>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700">Jumlah Buku</label>
                <input type="number" name="amount" class="w-full border rounded-lg p-2" required>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                <input type="date" name="borrowed_at" class="w-full border rounded-lg p-2" required>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700">Tanggal Kembali</label>
                <input type="date" name="returned_at" class="w-full border rounded-lg p-2" required>
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                Pinjam Buku
            </button>
        </form>
    </div>
</x-app-layout>
