<!-- Converted to dark mode with bubble glass styling -->
<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-white mb-2">Konfirmasi Password</h2>
        <p class="text-gray-400 text-sm">Ini adalah area aman. Silakan konfirmasi password Anda untuk melanjutkan.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
            <input id="password" class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300" 
                type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password Anda" />
            @error('password')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex justify-end mt-6 pt-4 border-t border-white/10">
            <button type="submit" class="px-6 py-2 backdrop-blur-md bg-white/20 border border-white/30 rounded-lg text-white font-medium hover:bg-white/30 hover:border-white/40 transition-all duration-300">
                {{ __('Konfirmasi') }}
            </button>
        </div>
    </form>
</x-guest-layout>
