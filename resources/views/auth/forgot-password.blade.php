<!-- Converted to dark mode with bubble glass styling -->
<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-white mb-2">Lupa Password?</h2>
        <p class="text-gray-400 text-sm">Tidak masalah. Cukup beri tahu kami alamat email Anda dan kami akan mengirimkan tautan reset password yang memungkinkan Anda memilih yang baru.</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 p-4 backdrop-blur-md bg-green-500/10 border border-green-500/30 rounded-lg">
            <p class="text-green-400 text-sm">{{ session('status') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
            <input id="email" class="w-full px-4 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-white/40 focus:bg-white/15 transition-all duration-300" 
                type="email" name="email" :value="old('email')" required autofocus placeholder="Masukkan email Anda" />
            @error('email')
                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex items-center justify-end mt-6 pt-4 border-t border-white/10">
            <button type="submit" class="px-6 py-2 backdrop-blur-md bg-white/20 border border-white/30 rounded-lg text-white font-medium hover:bg-white/30 hover:border-white/40 transition-all duration-300">
                {{ __('Kirim Link Reset Password') }}
            </button>
        </div>
    </form>
</x-guest-layout>
