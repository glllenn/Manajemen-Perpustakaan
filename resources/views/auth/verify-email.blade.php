<!-- Converted to dark mode with bubble glass styling -->
<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-white mb-2">Verifikasi Email</h2>
        <p class="text-gray-400 text-sm">Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi email Anda dengan mengklik tautan yang kami kirimkan. Jika Anda tidak menerima email, kami dengan senang hati akan mengirimkan yang lain.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 p-4 backdrop-blur-md bg-green-500/10 border border-green-500/30 rounded-lg">
            <p class="text-green-400 text-sm">{{ __('Tautan verifikasi baru telah dikirim ke alamat email yang Anda berikan saat pendaftaran.') }}</p>
        </div>
    @endif

    <div class="mt-6 flex items-center justify-between gap-4 pt-4 border-t border-white/10">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="px-6 py-2 backdrop-blur-md bg-white/20 border border-white/30 rounded-lg text-white font-medium hover:bg-white/30 hover:border-white/40 transition-all duration-300">
                {{ __('Kirim Ulang Email Verifikasi') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-6 py-2 backdrop-blur-md bg-white/10 border border-white/20 rounded-lg text-gray-300 font-medium hover:bg-white/20 hover:text-white transition-all duration-300">
                {{ __('Logout') }}
            </button>
        </form>
    </div>
</x-guest-layout>
