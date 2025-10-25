<!-- Converted to dark mode with bubble glass styling -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="backdrop-blur-xl bg-white/5 border border-white/10 overflow-hidden rounded-2xl shadow-2xl hover:bg-white/10 transition-all duration-300">
                <div class="p-6 text-gray-300">
                    <p class="text-lg">{{ __("Selamat datang! Anda berhasil login.") }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
