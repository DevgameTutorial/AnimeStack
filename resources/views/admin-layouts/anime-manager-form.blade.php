@extends('admin-layouts.admin-sidebar')
@section('title', isset($anime) ? 'Edit Anime - Admin AnimeStack' : 'Tambah Anime - Admin AnimeStack')
@section('container')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .content-container {
            background-color: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(5px);
        }
        .path-media-item, .bg-gray-50 {
            background-color: rgba(249, 250, 251, 0.8) !important;
        }
        #add-category-modal .bg-white {
            background-color: rgba(255, 255, 255, 0.95) !important;
        }
    </style>

    <div class="rounded-lg shadow-lg p-6 content-container">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">{{ isset($anime) ? 'Edit Anime' : 'Tambah Anime Baru' }}</h1>
            <a href="{{ route('admin.anime.manager') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow-md transition duration-300 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>

        <form id="anime-form" action="{{ isset($anime) ? route('admin.anime.update', $anime->id) : route('admin.anime.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($anime))
                @method('PUT')
            @endif

            <!-- Thumbnail -->
            <div class="mb-6">
                <label for="thumbnail" class="block text-gray-700 font-medium mb-2">Thumbnail Anime</label>
                <div class="thumbnail-preview-container mb-3">
                    <img id="thumbnail-preview" src="{{ isset($anime) && $anime->thumbnail ? asset($anime->thumbnail) : asset('images/anime-placeholder.jpg') }}" alt="Thumbnail Preview" class="w-48 h-auto object-cover rounded-lg shadow-md">
                </div>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="hidden" {{ !isset($anime) ? 'required' : '' }}>
                <button type="button" id="thumbnail-upload-btn" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow-md transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Pilih Gambar
                </button>
            </div>

            <!-- Title dan Alternative Title -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="title" class="block text-gray-700 font-medium mb-2">Judul Anime</label>
                    <input type="text" id="title" name="title" value="{{ $anime->title ?? old('title') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                </div>
                <div>
                    <label for="alternative_title" class="block text-gray-700 font-medium mb-2">Judul Alternatif</label>
                    <input type="text" id="alternative_title" name="alternative_title" value="{{ $anime->alternative_title ?? old('alternative_title') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Produser dan Studio -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="producer" class="block text-gray-700 font-medium mb-2">Produser</label>
                    <input type="text" id="producer" name="producer" value="{{ $anime->producer ?? old('producer') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="studio" class="block text-gray-700 font-medium mb-2">Studio</label>
                    <input type="text" id="studio" name="studio" value="{{ $anime->studio ?? old('studio') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Total Episodes dan Rating -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <div class="flex flex-col">
                        <label for="total_episodes" class="block text-gray-700 font-medium mb-2">Total Episode</label>
                        <input type="number" id="total_episodes" name="total_episodes" min="1" value="{{ $anime->total_episodes ?? old('total_episodes') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                        <div class="mt-2 flex items-center">
                            <input type="hidden" name="status_ongoing" value="selesai">
                            <input type="checkbox" id="status_ongoing" name="status_ongoing" value="sedang berlangsung" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" {{ (isset($anime) && $anime->status_ongoing != 'selesai') ? 'checked' : (!isset($anime) ? 'checked' : '') }}>
                            <label for="status_ongoing" class="ml-2 block text-sm text-gray-700">Sedang Berlangsung</label>
                        </div>
                    </div>
                </div>
                <div>
                    <label for="rating" class="block text-gray-700 font-medium mb-2">Rating</label>
                    <input type="number" id="rating" name="rating" min="0" max="10" step="0.01" value="{{ $anime->rating ?? old('rating') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    <p class="text-sm text-gray-500 mt-1">Skala 0-10</p>
                </div>
            </div>

            <!-- Synopsis -->
            <div class="mb-6">
                <label for="synopsis" class="block text-gray-700 font-medium mb-2">Sinopsis</label>
                <textarea id="synopsis" name="synopsis" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>{{ $anime->synopsis ?? old('synopsis') }}</textarea>
            </div>

            <!-- Category -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-gray-700 font-medium">Kategori</label>
                    <button type="button" id="add-category-btn" class="text-indigo-600 hover:text-indigo-800 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Tambah Kategori
                    </button>
                </div>
                <div id="category-container" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 border border-gray-300 rounded-lg p-4 max-h-48 overflow-y-auto">
                    @foreach($categories as $category)
                    <div class="category-item flex items-center justify-between" data-category-id="{{ $category->id }}">
                        <div class="flex items-center">
                            <input type="checkbox" id="category-{{ $category->category_name }}" name="categories[]" value="{{ $category->category_name }}" class="category-checkbox" {{ isset($anime) && $anime->categories->contains('id', $category->id) ? 'checked' : '' }}>
                            <label for="category-{{ $category->category_name }}" class="ml-2 text-gray-700">{{ $category->category_name }}</label>
                        </div>
                        <button type="button" class="delete-category-btn text-red-500 hover:text-red-700 ml-2" data-category="{{ $category->category_name }}" data-category-id="{{ $category->id }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    @endforeach
                </div>
                <p class="text-sm text-gray-500 mt-1">Pilih satu atau lebih kategori</p>
            </div>

            <!-- Path Media Download -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-gray-700 font-medium">Jalur Media Download</label>
                    <button type="button" id="add-path-btn" class="text-indigo-600 hover:text-indigo-800 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Tambah Jalur
                    </button>
                </div>
                <div id="path-media-container">
                    @if(isset($anime) && $anime->downloadLinks->count() > 0)
                        @foreach($anime->downloadLinks as $downloadLink)
                        <div class="path-media-item grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-3 bg-gray-50 p-3 rounded-lg">
                            <div>
                                <label class="block text-gray-700 text-sm mb-1">Episode</label>
                                <input type="number" name="episode_path[]" min="1" value="{{ $downloadLink->episode }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="1">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm mb-1">Path Name</label>
                                <input type="text" name="path_name[]" value="{{ $downloadLink->path_name }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="GDrive, Mega, etc">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm mb-1">Format Video</label>
                                <select name="video_format[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <option value="">-- Pilih Format --</option>
                                    <option value="mp4" {{ $downloadLink->video_format == 'mp4' ? 'selected' : '' }}>MP4</option>
                                    <option value="mkv" {{ $downloadLink->video_format == 'mkv' ? 'selected' : '' }}>MKV</option>
                                    <option value="other" {{ $downloadLink->video_format && !in_array($downloadLink->video_format, ['mp4', 'mkv']) ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm mb-1">Durasi (menit)</label>
                                <input type="text" name="episode_duration[]" value="{{ $downloadLink->episode_duration }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="24">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 text-sm mb-1">URL</label>
                                <div class="flex">
                                    <input type="url" name="path_url[]" value="{{ $downloadLink->url }}" class="w-full px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="https://">
                                    <button type="button" class="delete-path-btn bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-r-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Ditambahkan: {{ $downloadLink->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="path-media-item grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-3 bg-gray-50 p-3 rounded-lg">
                            <div>
                                <label class="block text-gray-700 text-sm mb-1">Episode</label>
                                <input type="number" name="episode_path[]" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="1">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm mb-1">Path Name</label>
                                <input type="text" name="path_name[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="GDrive, Mega, etc">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm mb-1">Format Video</label>
                                <select name="video_format[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <option value="">-- Pilih Format --</option>
                                    <option value="mp4">MP4</option>
                                    <option value="mkv">MKV</option>
                                    <option value="other">Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm mb-1">Durasi (menit)</label>
                                <input type="text" name="episode_duration[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="24">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 text-sm mb-1">URL</label>
                                <div class="flex">
                                    <input type="url" name="path_url[]" class="w-full px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="https://">
                                    <button type="button" class="delete-path-btn bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-r-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="flex justify-end mt-2">
                    <p class="text-sm text-gray-500 mr-2">Tips: Tambahkan semua jalur download untuk setiap episode</p>
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="flex justify-end">
                <a href="{{ route('admin.anime.manager') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium px-6 py-2 rounded-lg mr-2">
                    Batal
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-2 rounded-lg">
                    Simpan
                </button>
            </div>
        </form>

        <!-- Modal Tambah Kategori -->
        <div id="add-category-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md mx-4 p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold">Tambah Kategori Baru</h3>
                    <button id="close-category-modal" class="text-gray-500 hover:text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <form id="category-form">
                    <div class="mb-4">
                        <label for="category_name" class="block text-gray-700 font-medium mb-2">Nama Kategori</label>
                        <input type="text" id="category_name" name="category_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>
                    <div class="flex justify-end">
                        <button type="button" id="cancel-category-btn" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded-lg mr-2">
                            Batal
                        </button>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Link ke CSS dan JS -->
    <link rel="stylesheet" href="{{ asset('css/anime-manager-form.css') }}">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/anime-manager-form.js') }}"></script>
@endsection
