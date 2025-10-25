<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Added comprehensive animations and bubble glass effects -->
        <style>
            @keyframes slideInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                }
                to {
                    opacity: 1;
                }
            }

            @keyframes glow {
                0%, 100% {
                    box-shadow: 0 0 20px rgba(255, 255, 255, 0.1), inset 0 0 20px rgba(255, 255, 255, 0.05);
                }
                50% {
                    box-shadow: 0 0 30px rgba(255, 255, 255, 0.15), inset 0 0 30px rgba(255, 255, 255, 0.08);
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

            .glass-container {
                animation: slideInUp 0.6s ease-out;
            }

            .glass-glow {
                animation: glow 3s ease-in-out infinite;
            }

            .float-animation {
                animation: float 3s ease-in-out infinite;
            }

            .input-focus {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .button-pulse {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .button-pulse:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(255, 255, 255, 0.2);
            }

            .button-pulse:active {
                transform: translateY(0);
            }

            .animate-fade-in {
                animation: fadeIn 0.5s ease-out;
            }
        </style>
    </head>
    <body class="bg-black text-white font-sans antialiased">
        <!-- Full dark mode background with animated gradient overlay -->
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-black relative overflow-hidden">
            <!-- Animated background elements -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute top-0 left-1/4 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-pulse"></div>
                <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
            </div>

            <!-- Logo/Brand -->
            <div class="mb-8 relative z-10 animate-fade-in">
                <a href="/" class="text-3xl font-bold bg-gradient-to-r from-white via-gray-300 to-gray-400 bg-clip-text text-transparent hover:from-gray-100 hover:via-white hover:to-gray-300 transition-all duration-500">
                    Athena's Vault
                </a>
            </div>

            <!-- Glass Card Container -->
            <div class="w-full sm:max-w-md relative z-10">
                <div class="glass-container glass-glow backdrop-blur-2xl bg-white/10 border border-white/20 rounded-3xl p-8 shadow-2xl">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
