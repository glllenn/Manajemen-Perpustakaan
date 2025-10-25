<x-guest-layout>
    <!-- Converted to Tailwind only with glassmorphism styling -->
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-white mb-2">Masuk ke Athena's Vault</h2>
        <p class="text-gray-400 text-sm">Akses perpustakaan digital Anda</p>
    </div>

    <!-- Session Status -->
    @if ($errors->any())
        <div class="mb-4 p-4 backdrop-blur-md bg-red-500/10 border border-red-500/30 rounded-lg">
            @foreach ($errors->all() as $error)
                <p class="text-red-400 text-sm">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
            <input id="email" class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Masukkan email Anda" />
            @error('email')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
            <input id="password" class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password Anda" />
            @error('password')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center gap-2">
            <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-white/20 bg-white/10 text-white focus:ring-white/40">
            <label for="remember_me" class="text-sm text-gray-400">Ingat saya</label>
        </div>

        <div class="flex items-center justify-between mt-6 pt-4 border-t border-white/10">
            @if (Route::has('password.request'))
                <a class="text-sm text-gray-400 hover:text-white transition-colors duration-300" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif

            <button type="submit" class="px-6 py-2 backdrop-blur-md bg-white/20 border border-white/30 rounded-lg text-white font-medium hover:bg-white/30 hover:border-white/40 transition-all duration-300">
                Masuk
            </button>
        </div>

        <div class="text-center mt-4 pt-4 border-t border-white/10">
            <p class="text-sm text-gray-400">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-white hover:text-gray-300 transition-colors duration-300 font-medium">Daftar di sini</a>
            </p>
        </div>
    </form>
</x-guest-layout>
