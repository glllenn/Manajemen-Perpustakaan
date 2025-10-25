<!-- Updated button with bubble glass clear transparent effect and white outline -->
<button {{ $attributes->merge(['type' => 'submit', 'class' => 'px-6 py-2 backdrop-blur-md bg-white/10 border border-white/30 rounded-lg text-white font-medium hover:bg-white/20 hover:border-white/40 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all duration-300 button-pulse']) }}>
    {{ $slot }}
</button>
