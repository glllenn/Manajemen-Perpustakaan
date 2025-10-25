<x-guest-layout>
    <!-- Converted to Tailwind only with glassmorphism styling -->
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-white mb-2">Bergabung dengan Athena's Vault</h2>
        <p class="text-gray-400 text-sm">Buat akun baru untuk mengakses perpustakaan</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 p-4 backdrop-blur-md bg-red-500/10 border border-red-500/30 rounded-lg">
            @foreach ($errors->all() as $error)
                <p class="text-red-400 text-sm">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nama Lengkap</label>
            <input id="name" class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap Anda" />
            @error('name')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
            <input id="email" class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Masukkan email Anda" />
            @error('email')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Role Selection -->
        <div>
            <label for="role" class="block text-sm font-medium text-gray-300 mb-2">Daftar sebagai:</label>
            <select id="role" name="role" class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300" required>
                <option value="user" class="bg-black text-white">Siswa</option>
                <option value="seller" class="bg-black text-white">Pustakawan</option>
            </select>
            @error('role')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
            <input id="password" class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300" type="password" name="password" required autocomplete="new-password" placeholder="Masukkan password Anda" />
            @error('password')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Konfirmasi Password</label>
            <input id="password_confirmation" class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Konfirmasi password Anda" />
            @error('password_confirmation')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex items-center justify-between mt-6 pt-4 border-t border-white/10">
            <a class="text-sm text-gray-400 hover:text-white transition-colors duration-300" href="{{ route('login') }}">
                Sudah punya akun?
            </a>

            <button type="submit" class="px-6 py-2 backdrop-blur-md bg-white/20 border border-white/30 rounded-lg text-white font-medium hover:bg-white/30 hover:border-white/40 transition-all duration-300">
                Daftar
            </button>
        </div>
    </form>
</x-guest-layout>
