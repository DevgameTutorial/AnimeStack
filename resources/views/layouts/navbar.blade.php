<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> --}}
    <title>@yield('title', 'AnimeStack')</title>
    <style>
        body {
            background-image: url('{{ asset('images/layouts-assets/light-background.jpg') }}');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
        }
    </style>
</head>
<body>
    @vite(['public/css/**', 'public/js/**', 'resources/css/app.css', 'resources/js/app.js'])
    <!--link ke css-->
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <!-- Navbar for AnimeStack -->
    <nav class="bg-indigo-900 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <img src="{{ asset('images/layouts-assets/animestack-logo.png') }}" alt="AnimeStack Logo" class="h-10 w-auto mr-2">
                        <span class="text-white text-xl font-bold">AnimeStack</span>
                    </div>
                    <!-- Navigation Links -->
                    <div class="hidden md:ml-6 md:flex md:space-x-4">
                        <a href="{{ route('home') }}" class="text-white hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium transition-all duration-200">Beranda</a>
                        <a href="{{ route('anime.list') }}" class="text-white hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium transition-all duration-200">Daftar Anime</a>
                        <a href="{{ route('anime.agenda') }}" class="text-white hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium transition-all duration-200">Jadwal Rilis</a>
                        <a href="#" class="text-white hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium transition-all duration-200">Cara Unduh</a>
                        <a href="#" class="text-white hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium transition-all duration-200">Lapor Link Rusak</a>
                        <a href="#" class="text-white hover:bg-indigo-700 px-3 py-2 rounded-md text-sm font-medium transition-all duration-200">Request Anime</a>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="flex items-center">
                    <div class="relative">
                        <form action="{{ route('anime.search') }}" method="GET">
                            <input type="text" name="q" placeholder="Cari anime..." class="bg-indigo-800 text-white placeholder-indigo-300 rounded-lg py-1 px-4 pr-10 focus:outline-none focus:ring-2 focus:ring-indigo-300 w-full md:w-64">
                            <button type="submit" class="absolute right-0 top-0 mr-3 search-icon-button z-10">
                                <svg class="h-6 w-6 text-white hover:text-indigo-200 search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden">
                    <button type="button" class="mobile-menu-button bg-indigo-800 inline-flex items-center justify-center p-2 rounded-md text-indigo-200 hover:text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white" aria-expanded="false">
                        <span class="sr-only">Buka menu utama</span>
                        <!-- Icon when menu is closed -->
                        <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu, show/hide based on menu state. -->
        <div class="mobile-menu hidden md:hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="{{ route('home') }}" class="text-white hover:bg-indigo-700 block px-3 py-2 rounded-md text-base font-medium">Beranda</a>
                <a href="{{ route('anime.list') }}" class="text-white hover:bg-indigo-700 block px-3 py-2 rounded-md text-base font-medium">Daftar Anime</a>
                <a href="{{ route('anime.agenda') }}" class="text-white hover:bg-indigo-700 block px-3 py-2 rounded-md text-base font-medium">Jadwal Rilis</a>
                <a href="{{ route('anime.download') }}" class="text-white hover:bg-indigo-700 block px-3 py-2 rounded-md text-base font-medium">Download</a>
                <a href="{{ route('anime.ongoing') }}" class="text-white hover:bg-indigo-700 block px-3 py-2 rounded-md text-base font-medium">Ongoing</a>
                <a href="{{ route('anime.completed') }}" class="text-white hover:bg-indigo-700 block px-3 py-2 rounded-md text-base font-medium">Complete</a>

                <!-- Mobile Genre Dropdown -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="text-white hover:bg-indigo-700 px-3 py-2 rounded-md text-base font-medium w-full text-left flex justify-between items-center">
                        Genre
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" class="bg-indigo-800 rounded-md py-1 mt-1 w-full">
                        <a href="{{ route('anime.genre', ['action']) }}" class="block px-4 py-2 text-sm text-white hover:bg-indigo-700">Action</a>
                        <a href="{{ route('anime.genre', ['adventure']) }}" class="block px-4 py-2 text-sm text-white hover:bg-indigo-700">Adventure</a>
                        <a href="{{ route('anime.genre', ['comedy']) }}" class="block px-4 py-2 text-sm text-white hover:bg-indigo-700">Comedy</a>
                        <a href="{{ route('anime.genre', ['drama']) }}" class="block px-4 py-2 text-sm text-white hover:bg-indigo-700">Drama</a>
                        <a href="{{ route('anime.genre', ['fantasy']) }}" class="block px-4 py-2 text-sm text-white hover:bg-indigo-700">Fantasy</a>
                        <a href="{{ route('anime.genres') }}" class="block px-4 py-2 text-sm text-indigo-300 hover:bg-indigo-700 border-t border-indigo-700">Semua Genre</a>
                    </div>
                </div>

                <!-- Mobile Search -->
                <div class="px-3 py-2">
                    <form action="{{ route('anime.search') }}" method="GET">
                        <div class="relative">
                            <input type="text" name="q" placeholder="Cari anime..." class="bg-indigo-800 text-white placeholder-indigo-300 rounded-lg py-1 px-4 pr-10 focus:outline-none focus:ring-2 focus:ring-indigo-300 w-full">
                            <button type="submit" class="absolute right-0 top-0 mt-1.5 mr-3 search-icon-button">
                                <svg class="h-6 w-6 text-white hover:text-indigo-200 search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    @yield('container')

    <!-- Load Alpine.js for mobile dropdown -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="{{ asset('js/navbar.js') }}"></script>
</body>
</html>
