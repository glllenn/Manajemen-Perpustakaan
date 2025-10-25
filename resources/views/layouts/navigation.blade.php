<!-- Enhanced navigation with improved bubble glass styling and animations -->
<nav x-data="{ open: false }" class="backdrop-blur-xl bg-white/5 border-b border-white/10 sticky top-0 z-50 transition-all duration-300 shadow-lg">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-2xl font-bold bg-gradient-to-r from-white via-gray-200 to-gray-400 bg-clip-text text-transparent hover:from-gray-100 hover:via-white hover:to-gray-300 transition-all duration-300 transform hover:scale-105">
                        📚 Athena's Vault
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white border-b-2 {{ request()->routeIs('dashboard') ? 'border-white bg-white/10' : 'border-transparent hover:border-white/50' }} rounded-t-lg transition-all duration-300 hover:bg-white/5">
                        🏠 {{ __('Dashboard') }}
                    </a>
                    <a href="{{ route('seller.pinjaman.index') }}" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white border-b-2 {{ request()->routeIs('seller.pinjaman.index') ? 'border-white bg-white/10' : 'border-transparent hover:border-white/50' }} rounded-t-lg transition-all duration-300 hover:bg-white/5">
                        📖 {{ __('Pinjaman') }}
                    </a>
                    <a href="{{ route('seller.index') }}" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white border-b-2 {{ request()->routeIs('seller.index') ? 'border-white bg-white/10' : 'border-transparent hover:border-white/50' }} rounded-t-lg transition-all duration-300 hover:bg-white/5">
                        📚 {{ __('Buku') }}
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div x-data="{ dropdownOpen: false }" class="relative">
                    <button @click="dropdownOpen = !dropdownOpen" class="inline-flex items-center px-4 py-2 border border-white/20 text-sm leading-4 font-medium rounded-lg text-gray-300 bg-white/10 hover:bg-white/20 hover:text-white focus:outline-none transition ease-in-out duration-150 button-pulse">
                        <div>👤 {{ Auth::user()->name }}</div>
                        <div class="ms-1">
                            <svg class="fill-current h-4 w-4 transition-transform duration-300" :class="{ 'rotate-180': dropdownOpen }" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </button>

                    <div x-show="dropdownOpen" @click.outside="dropdownOpen = false" class="absolute right-0 mt-2 w-48 backdrop-blur-xl bg-white/10 border border-white/20 rounded-lg shadow-xl z-50 transition-all duration-300 animate-fade-in">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-300 first:rounded-t-lg">
                            ⚙️ {{ __('Profile') }}
                        </a>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-300 last:rounded-b-lg">
                                🚪 {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-400 hover:text-gray-300 hover:bg-white/10 focus:outline-none focus:bg-white/10 focus:text-gray-300 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden backdrop-blur-xl bg-white/5 border-t border-white/10 transition-all duration-300">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-300 rounded-lg">
                {{ __('Dashboard') }}
            </a>
            <a href="{{ route('seller.pinjaman.index') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-300 rounded-lg">
                {{ __('Pinjaman') }}
            </a>
            <a href="{{ route('seller.index') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-300 rounded-lg">
                {{ __('Buku') }}
            </a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-white/10">
            <div class="px-4">
                <div class="font-medium text-base text-white">👤 {{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-300 rounded-lg">
                    {{ __('Profile') }}
                </a>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-base font-medium text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-300 rounded-lg">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .animate-fade-in {
        animation: fadeIn 0.3s ease-out;
    }

    .button-pulse {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .button-pulse:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(255, 255, 255, 0.15);
    }

    .button-pulse:active {
        transform: translateY(0);
    }
</style>
