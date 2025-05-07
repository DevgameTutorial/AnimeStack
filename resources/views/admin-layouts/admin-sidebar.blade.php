<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin AnimeStack')</title>
    <style>
        body {
            background-image: url('{{ asset('images/layouts-assets/light-background.jpg') }}') !important;
            background-size: cover !important;
            background-attachment: fixed !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
            position: relative;
            z-index: 0;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-color: rgba(255, 255, 255, 0.2);
        }

        .flex-1 {
            background-color: transparent !important;
        }
    </style>
</head>
<body>
    @vite(['public/css/**', 'public/js/**', 'resources/css/app.css', 'resources/js/app.js'])
    <!-- Link ke CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin-sidebar.css') }}">

    <!-- Sidebar Admin untuk AnimeStack -->
    <div class="flex h-screen bg-transparent">
        <!-- Sidebar -->
        <div class="bg-gradient-to-b from-indigo-900 to-indigo-800 text-white w-72 absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition duration-200 ease-in-out shadow-xl flex flex-col h-full min-h-screen" id="admin-sidebar">
            <!-- Logo -->
            <div class="flex items-center space-x-3 px-2 py-7">
                <img src="{{ asset('images/layouts-assets/animestack-logo.png') }}" alt="AnimeStack Logo" class="h-10 w-auto">
                <span class="text-xl font-bold tracking-wider">Admin Panel</span>
            </div>

            <!-- Garis Pembatas -->
            <div class="border-b-2 border-indigo-700 mx-2"></div>

            <!-- Navigasi -->
            <nav class="mt-6 space-y-2 px-2 flex-grow overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="py-3 px-5 rounded-lg transition duration-200 hover:bg-indigo-700 flex items-center group">
                    <svg class="h-5 w-5 mr-3 text-indigo-300 group-hover:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.anime.manager') }}" class="py-3 px-5 rounded-lg transition duration-200 hover:bg-indigo-700 flex items-center group">
                    <svg class="h-5 w-5 mr-3 text-indigo-300 group-hover:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
                    </svg>
                    <span>Manajemen Anime</span>
                </a>

                <a href="{{ route('admin.anime.scheduling') }}" class="py-3 px-5 rounded-lg transition duration-200 hover:bg-indigo-700 flex items-center group">
                    <svg class="h-5 w-5 mr-3 text-indigo-300 group-hover:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>Penjadwalan</span>
                </a>

                <a href="#" class="py-3 px-5 rounded-lg transition duration-200 hover:bg-indigo-700 flex items-center group">
                    <svg class="h-5 w-5 mr-3 text-indigo-300 group-hover:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span>Manajemen Pengguna</span>
                </a>

                <a href="#" class="py-3 px-5 rounded-lg transition duration-200 hover:bg-indigo-700 flex items-center group">
                    <svg class="h-5 w-5 mr-3 text-indigo-300 group-hover:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                    </svg>
                    <span>Laporan Link Rusak</span>
                </a>

                <a href="#" class="py-3 px-5 rounded-lg transition duration-200 hover:bg-indigo-700 flex items-center group">
                    <svg class="h-5 w-5 mr-3 text-indigo-300 group-hover:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                    </svg>
                    <span>Keluhan dan Masukan</span>
                </a>

                <a href="#" class="py-3 px-5 rounded-lg transition duration-200 hover:bg-indigo-700 flex items-center group">
                    <svg class="h-5 w-5 mr-3 text-indigo-300 group-hover:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                    </svg>
                    <span>Pengumuman</span>
                </a>

                <a href="#" class="py-3 px-5 rounded-lg transition duration-200 hover:bg-indigo-700 flex items-center group">
                    <svg class="h-5 w-5 mr-3 text-indigo-300 group-hover:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span>Pengaturan Profil</span>
                </a>
            </nav>

            <!-- Garis Pembatas -->
            <div class="border-b-2 border-indigo-700 mx-2 mt-auto"></div>

            <!-- Tombol Keluar -->
            <div class="px-4 py-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3 px-5 rounded-lg transition duration-200 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-center flex justify-center items-center font-medium shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Tombol Toggle Sidebar untuk tampilan mobile -->
        <div class="fixed bottom-5 left-5 md:hidden">
            <button id="sidebar-toggle" class="bg-indigo-900 text-white p-3 rounded-full shadow-lg hover:bg-indigo-800 focus:outline-none transform transition hover:scale-105">
                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Konten Utama -->
        <div class="flex-1 p-10 overflow-y-auto bg-transparent">
            @yield('container')
        </div>
    </div>

    <!-- JavaScript -->
    <script src="{{ asset('js/admin-sidebar.js') }}"></script>
</body>
</html>
