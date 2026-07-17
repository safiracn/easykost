<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-grow">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="bg-gray-900 text-gray-300 py-10 mt-auto">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
  <div>
    <h3 class="text-lg font-bold text-white mb-4">Tentang Kami</h3>
    <p class="text-sm text-gray-400">
        EasyKost adalah platform pencarian kost terbaik, tercepat, dan paling terpercaya. Temukan kenyamanan hunian Anda bersama kami.
    </p>
</div>
                    <div>
                        <h3 class="text-lg font-bold text-white mb-4">Tautan Cepat</h3>
                        <ul class="space-y-2 text-sm">
                            <li><a href="/" class="hover:text-blue-400 transition">Beranda</a></li>
                            @guest
                                <li><a href="{{ route('login') }}" class="hover:text-blue-400 transition">Login</a></li>
                                <li><a href="{{ route('register') }}" class="hover:text-blue-400 transition">Daftar</a></li>
                            @endguest
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white mb-4">Kontak Kami</h3>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li>Email: support@easykost.com</li>
                            <li>Telepon: +62 812 3456 7890</li>
                            <li>Alamat: Jl. Kost Nyaman No. 1, Jakarta</li>
                        </ul>
                    </div>
                </div>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 pt-8 border-t border-gray-700 text-sm text-center text-gray-500">
                    &copy; {{ date('Y') }} EasyKost. All rights reserved.
                </div>
            </footer>
        </div>
    </body>
</html>
