@extends('layouts.navbar')
@section('title', 'Daftar Anime Lengkap - AnimeStack')
@section('container')
<!--link ke css-->
<link rel="stylesheet" href="{{ asset('css/anime-listing.css') }}">

<!-- Tambahkan struktur untuk dropdown teleport dengan posisi absolute dan fixed ukuran -->
<div id="dropdown-container" style="position: absolute; z-index: 9999; width: 100%;"></div>

<div class="min-h-screen py-4">
    <div class="max-w-7xl mx-auto px-2 sm:px-4 lg:px-6">
        <!-- Header -->
        <div class="content-container mb-8 flex items-center">
            <img src="{{ asset('images/layouts-assets/animestack-logo.png') }}" alt="AnimeStack Logo" class="h-48 mr-4">
            <div>
                <h1 class="text-3xl font-bold text-indigo-900">Daftar Anime Lengkap</h1>
                <p class="text-gray-600 mt-2">Koleksi lengkap anime dari berbagai genre dan tahun</p>
            </div>
        </div>

        <!-- Filter dan Pencarian dengan Alpine.js -->
        <div class="content-container filter-section p-4 rounded-lg shadow-md mb-8"
            x-data="{
                sortFilter: '{{ $currentSort ?? 'Urutkan' }}',
                genreFilter: '{{ $currentGenre ?? 'Genre' }}',
                statusFilter: '{{ $currentStatus ?? 'Status' }}',
                searchQuery: '{{ $searchQuery ?? '' }}',
                showSortDropdown: false,
                showGenreDropdown: false,
                showStatusDropdown: false,
                isSearchFocused: false,

                applyFilters() {
                    // Log filter aktif
                    console.log('Filters applied:');
                    console.log('Sort by:', this.sortFilter !== 'Urutkan' ? this.sortFilter : 'Default');
                    console.log('Genre:', this.genreFilter !== 'Genre' ? this.genreFilter : 'All');
                    console.log('Status:', this.statusFilter !== 'Status' ? this.statusFilter : 'All');
                    console.log('Search term:', this.searchQuery ? this.searchQuery : 'None');

                    // Bangun URL dengan filter
                    const url = new URL(window.location.origin + window.location.pathname);

                    // Tambahkan parameter yang aktif
                    if (this.sortFilter !== 'Urutkan') url.searchParams.set('sort', this.sortFilter);
                    if (this.genreFilter !== 'Genre') url.searchParams.set('genre', this.genreFilter);
                    if (this.statusFilter !== 'Status') url.searchParams.set('status', this.statusFilter);
                    if (this.searchQuery) url.searchParams.set('search', this.searchQuery);

                    // Reset halaman ke 1 ketika filter berubah
                    url.searchParams.delete('page');

                    // Navigasi ke URL baru
                    window.location.href = url.toString();
                }
            }">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <!-- Filter Dropdown yang Diperbarui -->
                <div class="flex flex-wrap gap-2">
                    <!-- Filter Urutan -->
                    <div class="relative inline-block filter-dropdown" x-id="['dropdown-button']" @click.away="showSortDropdown = false">
                        <button @click="showSortDropdown = !showSortDropdown"
                                :class="sortFilter !== 'Urutkan' ? 'bg-indigo-50 border-indigo-300 text-indigo-700' : 'bg-gray-50 border-gray-300 text-gray-900'"
                                class="flex items-center justify-between w-full px-3 py-2 text-sm font-medium rounded-lg border focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                :id="$id('dropdown-button')"
                                x-ref="sortDropdownButton">
                            <span x-text="sortFilter"></span>
                            <svg :class="showSortDropdown ? 'rotate-180' : ''" class="w-4 h-4 ml-2 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-show="showSortDropdown"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute left-0 mt-1 w-full bg-white rounded-md shadow-lg dropdown-menu py-1">
                            <a href="#" @click.prevent="sortFilter = 'Urutkan'; showSortDropdown = false; applyFilters()" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-900">Urutkan</a>
                            <a href="#" @click.prevent="sortFilter = 'Terbaru'; showSortDropdown = false; applyFilters()" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-900">Terbaru</a>
                            <a href="#" @click.prevent="sortFilter = 'Terpopuler'; showSortDropdown = false; applyFilters()" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-900">Terpopuler</a>
                            <a href="#" @click.prevent="sortFilter = 'Rating Tertinggi'; showSortDropdown = false; applyFilters()" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-900">Rating Tertinggi</a>
                            <a href="#" @click.prevent="sortFilter = 'Judul A-Z'; showSortDropdown = false; applyFilters()" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-900">Judul A-Z</a>
                        </div>
                    </div>

                    <!-- Filter Genre -->
                    <div class="relative inline-block filter-dropdown" x-id="['dropdown-button']" @click.away="showGenreDropdown = false">
                        <button @click="showGenreDropdown = !showGenreDropdown"
                                :class="genreFilter !== 'Genre' ? 'bg-indigo-50 border-indigo-300 text-indigo-700' : 'bg-gray-50 border-gray-300 text-gray-900'"
                                class="flex items-center justify-between w-full px-3 py-2 text-sm font-medium rounded-lg border focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                :id="$id('dropdown-button')"
                                x-ref="genreDropdownButton">
                            <span x-text="genreFilter"></span>
                            <svg :class="showGenreDropdown ? 'rotate-180' : ''" class="w-4 h-4 ml-2 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-show="showGenreDropdown"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute left-0 mt-1 w-full bg-white rounded-md shadow-lg dropdown-menu py-1 max-h-60 overflow-y-auto">
                            <a href="#" @click.prevent="genreFilter = 'Genre'; showGenreDropdown = false; applyFilters()" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-900">Genre</a>
                            @foreach($genres as $genre)
                                <a href="#" @click.prevent="genreFilter = '{{ $genre->category_name }}'; showGenreDropdown = false; applyFilters()" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-900">{{ $genre->category_name }}</a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Filter Status -->
                    <div class="relative inline-block filter-dropdown" x-id="['dropdown-button']" @click.away="showStatusDropdown = false">
                        <button @click="showStatusDropdown = !showStatusDropdown"
                                :class="statusFilter !== 'Status' ? 'bg-indigo-50 border-indigo-300 text-indigo-700' : 'bg-gray-50 border-gray-300 text-gray-900'"
                                class="flex items-center justify-between w-full px-3 py-2 text-sm font-medium rounded-lg border focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                :id="$id('dropdown-button')"
                                x-ref="statusDropdownButton">
                            <span x-text="statusFilter"></span>
                            <svg :class="showStatusDropdown ? 'rotate-180' : ''" class="w-4 h-4 ml-2 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-show="showStatusDropdown"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute left-0 mt-1 w-full bg-white rounded-md shadow-lg dropdown-menu py-1">
                            <a href="#" @click.prevent="statusFilter = 'Status'; showStatusDropdown = false; applyFilters()" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-900">Status</a>
                            @foreach($statuses as $status)
                                <a href="#" @click.prevent="statusFilter = '{{ $status }}'; showStatusDropdown = false; applyFilters()" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-900">{{ $status }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Pencarian/ Search Bar -->
                <div class="relative w-full md:w-auto">
                    <div class="relative overflow-hidden rounded-lg transition-all duration-300"
                         :class="{ 'shadow-sm': isSearchFocused || searchQuery }">
                        <input
                            type="text"
                            x-model="searchQuery"
                            @focus="isSearchFocused = true"
                            @blur="isSearchFocused = false"
                            @keyup.enter="applyFilters()"
                            placeholder="Cari anime..."
                            class="w-full p-3 pl-10 pr-10 text-sm text-gray-900 rounded-lg search-input
                                   transition-all duration-300 focus:outline-none border bg-white"
                            :class="isSearchFocused || searchQuery ? 'border-gray-500' : 'border-gray-300'">

                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none transition-all duration-300"
                             :class="{ 'text-gray-700': isSearchFocused || searchQuery, 'text-gray-600': !isSearchFocused && !searchQuery }">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>

                        <button
                            x-show="searchQuery"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-90"
                            x-transition:enter-end="opacity-100 scale-100"
                            @click="searchQuery = ''; applyFilters()"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 search-clear-button text-gray-400 hover:text-gray-700">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div x-show="searchQuery && !isSearchFocused"
                         x-transition
                         class="absolute top-full right-0 mt-1 text-xs text-gray-500 bg-white px-2 py-1 rounded shadow-sm">
                        <template x-if="searchQuery">
                            <span>Tekan Enter untuk mencari</span>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Anime -->
        <div class="content-container anime-list-container p-4 rounded-lg shadow-md mb-8">
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3" id="anime-list">
                @foreach($animes as $anime)
                <!-- Card Anime -->
                <a href="{{ route('anime.detail', ['id' => $anime->id]) }}" class="block">
                    <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300 anime-card" data-anime-id="{{ $anime->id }}">
                        <div class="relative pb-[130%]">
                            <img src="{{ !empty($anime->thumbnail) ? asset($anime->thumbnail) : asset('images/default-anime-thumbnail.jpg') }}" alt="{{ $anime->title }}" class="absolute top-0 left-0 w-full h-full object-cover">
                            <div class="absolute top-0 right-0 bg-{{ $anime->indonesia_status === 'Sedang Berlangsung' ? 'indigo' : 'green' }}-600 text-white px-1.5 py-0.5 text-xs font-bold m-1.5 rounded">
                                {{ $anime->indonesia_status }}
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center text-yellow-400">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                        </svg>
                                        <span class="text-white text-xs">{{ $anime->rating }}</span>
                                    </div>
                                    <div class="flex items-center text-white bg-black bg-opacity-50 px-1.5 rounded">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h18M3 16h18" />
                                        </svg>
                                        <span class="text-white text-xs">{{ $anime->total_episodes }} Eps</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-2">
                            <h3 class="text-sm font-bold text-gray-900 mb-0.5 truncate">{{ $anime->title }}</h3>
                            <div class="flex flex-wrap gap-0.5 mb-1">
                                @php $genreCount = 0; @endphp
                                @foreach($anime->categories as $category)
                                    @if($genreCount < 2)
                                    <span class="px-1.5 py-0.5 text-[10px] bg-indigo-100 text-indigo-800 rounded-full">{{ $category->category_name }}</span>
                                    @php $genreCount++; @endphp
                                    @elseif($genreCount == 2)
                                    <span class="px-1.5 py-0.5 text-[10px] bg-indigo-100 text-indigo-800 rounded-full">+{{ count($anime->categories) - 2 }}</span>
                                    @break
                                    @endif
                                @endforeach
                            </div>
                            <div class="flex items-center justify-between mb-1">
                                <div class="flex items-center text-xs text-gray-500">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                    <span>Ep: {{ $anime->total_episodes }}</span>
                                </div>
                            </div>

                            <!-- Informasi tambahan -->
                            <div class="mt-1">
                                @if($anime->alternative_title)
                                <div class="text-xs text-gray-600 truncate" title="{{ $anime->alternative_title }}">
                                    <span class="font-medium text-gray-700">Alt:</span> {{ $anime->alternative_title }}
                                </div>
                                @endif

                                @if($anime->studio)
                                <div class="text-xs text-gray-600 truncate" title="{{ $anime->studio }}">
                                    <span class="font-medium text-gray-700">Studio:</span> {{ $anime->studio }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        <!-- Pagination -->
        <div class="content-container p-4 rounded-lg shadow-md mt-8">
            <div class="flex justify-center">
                <nav class="flex flex-wrap items-center justify-center gap-2">
                    <!-- Tombol Sebelumnya -->
                    @if ($animes->onFirstPage())
                        <span class="flex items-center px-3 py-2 text-sm font-medium rounded-lg border border-gray-300 text-gray-400 bg-gray-100 cursor-not-allowed">
                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span>Sebelumnya</span>
                        </span>
                    @else
                        <a href="{{ $animes->previousPageUrl() }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-300 border border-gray-300 text-gray-700 hover:text-indigo-700 hover:border-indigo-500 hover:bg-indigo-50">
                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span>Sebelumnya</span>
                        </a>
                    @endif

                    <div class="flex flex-wrap items-center gap-2">
                        {{-- Pagination Links --}}
                        @php
                            $startPage = max($animes->currentPage() - 2, 1);
                            $endPage = min($startPage + 4, $animes->lastPage());

                            if ($endPage - $startPage < 4) {
                                $startPage = max($endPage - 4, 1);
                            }
                        @endphp

                        {{-- Tampilkan halaman pertama jika start page > 1 --}}
                        @if ($startPage > 1)
                            <a href="{{ $animes->url(1) }}" class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium rounded-lg transition-all duration-300 text-gray-700 bg-white border border-gray-300 hover:text-indigo-700 hover:border-indigo-500 hover:bg-indigo-50">1</a>

                            @if ($startPage > 2)
                                <span class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium rounded-lg text-gray-500 bg-gray-100 border border-gray-300">...</span>
                            @endif
                        @endif

                        {{-- Tampilkan halaman pagination --}}
                        @for ($i = $startPage; $i <= $endPage; $i++)
                            <a href="{{ $animes->url($i) }}"
                               class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium rounded-lg transition-all duration-300
                                      {{ $i == $animes->currentPage() ? 'text-white bg-indigo-600 border border-indigo-600' : 'text-gray-700 bg-white border border-gray-300 hover:text-indigo-700 hover:border-indigo-500 hover:bg-indigo-50' }}"
                               {{ $i == $animes->currentPage() ? 'aria-current="page"' : '' }}>
                                {{ $i }}
                            </a>
                        @endfor

                        {{-- Tampilkan halaman terakhir jika end page < last page --}}
                        @if ($endPage < $animes->lastPage())
                            @if ($endPage < $animes->lastPage() - 1)
                                <span class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium rounded-lg text-gray-500 bg-gray-100 border border-gray-300">...</span>
                            @endif

                            <a href="{{ $animes->url($animes->lastPage()) }}" class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium rounded-lg transition-all duration-300 text-gray-700 bg-white border border-gray-300 hover:text-indigo-700 hover:border-indigo-500 hover:bg-indigo-50">{{ $animes->lastPage() }}</a>
                        @endif
                    </div>

                    <!-- Tombol Selanjutnya -->
                    @if ($animes->hasMorePages())
                        <a href="{{ $animes->nextPageUrl() }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-300 border border-gray-300 text-gray-700 hover:text-indigo-700 hover:border-indigo-500 hover:bg-indigo-50">
                            <span>Selanjutnya</span>
                            <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <span class="flex items-center px-3 py-2 text-sm font-medium rounded-lg border border-gray-300 text-gray-400 bg-gray-100 cursor-not-allowed">
                            <span>Selanjutnya</span>
                            <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    @endif
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Include footer -->
@include('layouts.footer')

<!--link ke js-->
<script src="{{ asset('js/anime-listing.js') }}"></script>
@endsection
