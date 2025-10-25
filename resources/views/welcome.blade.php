<!-- Enhanced welcome page with animations and improved styling -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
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

            @keyframes float {
                0%, 100% {
                    transform: translateY(0px);
                }
                50% {
                    transform: translateY(-10px);
                }
            }

            .animate-fade-in {
                animation: fadeIn 0.6s ease-out;
            }

            .animate-slide-in-up {
                animation: slideInUp 0.6s ease-out;
            }

            .animate-float {
                animation: float 3s ease-in-out infinite;
            }

            .card-hover {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .card-hover:hover {
                transform: translateY(-5px);
                box-shadow: 0 20px 40px rgba(255, 255, 255, 0.15);
            }

            .button-hover {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .button-hover:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(255, 255, 255, 0.2);
            }

            .button-hover:active {
                transform: translateY(0);
            }
        </style>
    </head>
    <body class="bg-black text-white font-sans">
        <!-- Animated background elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        </div>

        <!-- Header -->
        <header class="backdrop-blur-xl bg-white/5 border-b border-white/10 sticky top-0 z-50 animate-fade-in">
            <div class="max-w-7xl mx-auto flex justify-between items-center px-4 py-4">
                <a href="/" class="text-2xl font-bold bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent hover:from-gray-200 hover:to-white transition-all duration-300">
                    Athena's Vault
                </a>
                <nav class="flex gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg hover:bg-white/20 transition-all duration-300 font-medium button-hover">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg hover:bg-white/20 transition-all duration-300 font-medium button-hover">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg hover:bg-white/20 transition-all duration-300 font-medium button-hover">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg hover:bg-white/20 transition-all duration-300 font-medium button-hover">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 py-12 relative z-10">
            <!-- Hero Section -->
            <div class="text-center mb-16 animate-slide-in-up">
                <h1 class="text-6xl font-bold mb-4 bg-gradient-to-r from-white via-gray-300 to-white bg-clip-text text-transparent animate-float">
                    Koleksi Buku Perpustakaan
                </h1>
                <p class="text-lg text-gray-400 mb-8">Jelajahi koleksi buku dari Athena's Vault</p>
            </div>

            <!-- Books Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($bukus as $index => $buku)
                    <div class="group backdrop-blur-xl bg-white/5 border border-white/20 rounded-2xl overflow-hidden card-hover animate-slide-in-up" style="animation-delay: {{ $index * 0.1 }}s;">
                        <!-- Book Image -->
                        <div class="relative h-48 bg-gradient-to-br from-white/10 to-white/5 overflow-hidden">
                            @if($buku->gambar)
                                <img src="{{ asset('storage/' . $buku->gambar) }}" alt="{{ $buku->nama_buku }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-500">
                                    Tidak ada gambar
                                </div>
                            @endif
                        </div>

                        <!-- Book Content -->
                        <div class="p-4 space-y-3">
                            <h3 class="text-lg font-bold text-white line-clamp-2 group-hover:text-gray-200 transition-colors">
                                {{ $buku->nama_buku }}
                            </h3>
                            <p class="text-sm text-gray-400">{{ $buku->kategori }}</p>
                            <p class="text-sm text-gray-500 line-clamp-2">
                                {{ Str::limit($buku->deskripsi, 100) }}
                            </p>

                            <!-- Footer -->
                            <div class="flex items-center justify-between pt-3 border-t border-white/10">
                                <span class="text-xs text-gray-400">Stok: {{ $buku->jumlah }}</span>
                                @auth
                                    <a href="{{ route('user.pinjaman.create', ['buku' => $buku->id]) }}" class="px-3 py-1 backdrop-blur-md bg-white/20 border border-white/30 rounded-lg text-xs font-medium hover:bg-white/30 transition-all duration-300 button-hover">
                                        Pinjam Buku
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="px-3 py-1 backdrop-blur-md bg-white/20 border border-white/30 rounded-lg text-xs font-medium hover:bg-white/30 transition-all duration-300 button-hover">
                                        Pinjam Buku
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 animate-fade-in">
                        <p class="text-gray-400 text-lg">Belum ada buku dalam koleksi</p>
                    </div>
                @endforelse
            </div>
        </main>
    </body>
</html>
