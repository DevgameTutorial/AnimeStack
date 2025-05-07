@extends('admin-layouts.admin-sidebar')
@section('title', 'Manajemen Anime - Admin AnimeStack')
@section('container')
    <style>
        .content-container {
            background-color: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(5px);
        }
        .anime-card {
            background-color: rgba(249, 250, 251, 0.9) !important;
        }
        .bg-gray-50 {
            background-color: rgba(249, 250, 251, 0.8) !important;
        }
    </style>

    <div class="rounded-lg shadow-lg p-6 content-container">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="flash-message bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 transition-opacity duration-500">
                <span class="block sm:inline">{{ session('success') }}</span>
                <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.style.display='none'">
                    <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <title>Close</title>
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="flash-message bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 transition-opacity duration-500">
                <span class="block sm:inline">{{ session('error') }}</span>
                <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.style.display='none'">
                    <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <title>Close</title>
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </button>
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Anime</h1>
            <a href="{{ route('admin.anime.form') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow-md transition duration-300 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Anime
            </a>
        </div>

        <!-- Filter dan pencarian -->
        <div class="mb-6 bg-gray-50 p-4 rounded-lg">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" id="search-anime" placeholder="Cari judul anime..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="flex gap-4">
                    <select id="filter-status" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="ongoing">Sedang Berlangsung</option>
                        <option value="completed">Selesai</option>
                    </select>
                    <select id="filter-genre" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Semua Genre</option>
                        @foreach($categories as $category)
                            <option value="{{ strtolower($category->category_name) }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Grid untuk menampilkan anime -->
        <div id="anime-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <!-- Card anime dari database -->
            @forelse ($animes as $anime)
                <div class="anime-card bg-gray-50 rounded-lg overflow-hidden shadow-md hover:shadow-xl transition duration-300">
                    <div class="relative anime-card-img-container">
                        @if ($anime->thumbnail)
                            <img src="{{ asset($anime->thumbnail) }}" alt="{{ $anime->title }}" class="w-full h-48 object-cover">
                        @else
                            <img src="{{ asset('images/anime-placeholder.jpg') }}" alt="Anime Cover" class="w-full h-48 object-cover">
                        @endif
                        <div class="absolute top-2 right-2">
                            @if($anime->status_ongoing == 'selesai')
                                <span class="bg-green-600 text-white text-xs font-bold px-2 py-1 rounded">
                                    Selesai
                                </span>
                            @else
                                <span class="bg-indigo-600 text-white text-xs font-bold px-2 py-1 rounded">
                                    Sedang Berlangsung
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $anime->title }}</h3>
                        <div class="flex justify-between text-sm text-gray-600 mb-2">
                            <span>Episode: {{ $anime->total_episodes }}</span>
                            <span>Rating: {{ $anime->rating }}</span>
                        </div>
                        <div class="text-xs text-gray-500 mb-3">
                            @forelse ($anime->categories as $category)
                                <span class="mr-1 bg-gray-200 px-2 py-1 rounded">{{ $category->category_name }}</span>
                            @empty
                                <span class="mr-1 bg-gray-200 px-2 py-1 rounded">Tidak ada kategori</span>
                            @endforelse
                        </div>
                        <div class="flex justify-between mt-2">
                            <a href="{{ route('admin.anime.edit', $anime->id) }}" class="btn-edit text-indigo-600 hover:text-indigo-800">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <form action="{{ route('admin.anime.destroy', $anime->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete text-red-600 hover:text-red-800" onclick="return confirm('Yakin ingin menghapus anime ini?')">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-6">
                    <p class="text-gray-500">Belum ada anime yang tersedia.</p>
                    <a href="{{ route('admin.anime.form') }}" class="mt-2 inline-block text-indigo-600 hover:text-indigo-800">
                        Tambahkan anime sekarang!
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $animes->links() }}
        </div>
    </div>

    <!-- Link ke CSS dan JS -->
    <link rel="stylesheet" href="{{ asset('css/anime-manager.css') }}">
    <script src="{{ asset('js/anime-manager.js') }}"></script>
@endsection
