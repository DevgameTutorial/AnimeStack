@extends('layouts.navbar')

@section('title', 'Detail Anime - {{ $anime->title }}')

@section('container')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header Section -->
        <div class="md:flex">
            <!-- Anime Thumbnail -->
            <div class="md:w-1/4 p-4">
                <img src="{{ asset('images/anime/thumbnail/' . $anime->id . '/thumbnail.jpg') }}" alt="{{ $anime->title }}" class="w-full h-auto max-h-80 rounded-lg shadow-md object-cover">
            </div>

            <!-- Anime Details -->
            <div class="md:w-3/4 p-4">
                <h1 class="text-3xl font-bold text-indigo-900 mb-2">{{ $anime->title }}</h1>
                @if($anime->alternative_title)
                    <h2 class="text-xl text-gray-600 mb-4">{{ $anime->alternative_title }}</h2>
                @endif

                <div class="bg-indigo-100 p-3 rounded-lg mb-4">
                    <div class="flex items-center mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-500" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.799-2.034c-.784-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <span class="ml-1 font-bold">Rating: {{ $anime->rating }}/10</span>
                    </div>

                    <div class="mb-2">
                        <span class="font-bold">Total Episode:</span> {{ $anime->total_episodes }}
                    </div>

                    <div class="mb-2">
                        <span class="font-bold">Status:</span>
                        <span class="px-2 py-1 rounded-full text-xs {{ $anime->indonesia_status == 'Selesai' ? 'bg-green-500 text-white' : 'bg-yellow-500 text-white' }}">
                            {{ $anime->indonesia_status }}
                        </span>
                    </div>

                    @if($anime->studio)
                    <div class="mb-2">
                        <span class="font-bold">Studio:</span> {{ $anime->studio }}
                    </div>
                    @endif

                    @if($anime->producer)
                    <div class="mb-2">
                        <span class="font-bold">Produser:</span> {{ $anime->producer }}
                    </div>
                    @endif

                    <div>
                        <span class="font-bold">Kategori:</span>
                        <div class="flex flex-wrap gap-1 mt-1">
                            @foreach($anime->categories as $category)
                                <span class="bg-indigo-500 text-white text-xs px-2 py-1 rounded-full">{{ $category->category_name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Synopsis Section -->
        <div class="p-4 bg-gray-50">
            <h3 class="text-lg font-semibold mb-2">Sinopsis</h3>
            <p class="text-gray-700">{{ $anime->synopsis }}</p>
        </div>

        <!-- Download Links Section -->
        <div class="p-4 bg-gray-50">
            <h3 class="text-xl font-bold text-indigo-900 mb-4">Jalur Media Unduh</h3>

            @if($anime->downloadLinks->count() > 0)
                <!-- Format Filter Buttons -->
                <div class="mb-4">
                    <span class="font-medium mr-2">Filter Format:</span>
                    <div class="flex flex-wrap gap-2 mt-2">
                        <button class="format-filter-btn bg-indigo-600 text-white px-3 py-1 rounded-md text-sm" data-format="all">Semua</button>
                        @php
                            $uniqueFormats = $anime->downloadLinks->pluck('video_format')->unique()->filter()->values();
                        @endphp
                        @foreach($uniqueFormats as $format)
                            <button class="format-filter-btn bg-indigo-300 hover:bg-indigo-500 text-indigo-900 hover:text-white px-3 py-1 rounded-md text-sm transition-colors" data-format="{{ $format }}">{{ strtoupper($format) }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-200">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 border-b text-left">Episode</th>
                                <th class="py-2 px-4 border-b text-left">Link</th>
                                <th class="py-2 px-4 border-b text-left">Format</th>
                                <th class="py-2 px-4 border-b text-left">Durasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $groupedLinks = $anime->downloadLinks->sortBy('episode')->groupBy(['episode', 'video_format']);
                            @endphp

                            @foreach($groupedLinks as $episode => $formatGroups)
                                @foreach($formatGroups as $format => $links)
                                    <tr class="hover:bg-gray-100 download-row" data-format="{{ $format ?? 'unknown' }}">
                                        <td class="py-2 px-4 border-b">Episode {{ $episode }}</td>
                                        <td class="py-2 px-4 border-b">
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($links as $link)
                                                    <a href="{{ $link->url }}" target="_blank"
                                                    class="text-indigo-600 hover:text-indigo-800 download-link bg-indigo-100 px-2 py-1 rounded-md transition-all hover:bg-indigo-200"
                                                    data-path="{{ $link->path_name }}">
                                                        {{ $link->path_name }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="py-2 px-4 border-b">
                                            @if($format)
                                                <span class="px-2 py-1 bg-indigo-100 rounded-md text-xs">{{ strtoupper($format) }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="py-2 px-4 border-b">
                                            @if($links->first()->episode_duration)
                                                {{ $links->first()->episode_duration }} menit
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Javascript untuk filter format -->
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const filterButtons = document.querySelectorAll('.format-filter-btn');
                        const downloadRows = document.querySelectorAll('.download-row');

                        // Aktifkan tombol filter
                        filterButtons.forEach(button => {
                            button.addEventListener('click', function() {
                                // Reset semua tombol
                                filterButtons.forEach(btn => {
                                    btn.classList.remove('bg-indigo-600', 'text-white');
                                    btn.classList.add('bg-indigo-300', 'text-indigo-900');
                                });

                                // Aktifkan tombol yang dipilih
                                this.classList.remove('bg-indigo-300', 'text-indigo-900');
                                this.classList.add('bg-indigo-600', 'text-white');

                                const selectedFormat = this.getAttribute('data-format');

                                // Filter baris berdasarkan format
                                downloadRows.forEach(row => {
                                    if (selectedFormat === 'all' || row.getAttribute('data-format') === selectedFormat) {
                                        row.style.display = '';
                                    } else {
                                        row.style.display = 'none';
                                    }
                                });
                            });
                        });
                    });
                </script>
            @else
                <div class="bg-yellow-100 p-4 rounded-lg">
                    <p class="text-yellow-800">Belum ada link download yang tersedia untuk anime ini.</p>
                </div>
            @endif
        </div>

        <!-- Related Anime Section -->
        <div class="p-4">
            <h3 class="text-xl font-bold text-indigo-900 mb-4">Anime Serupa</h3>

            @if(isset($relatedAnimes) && $relatedAnimes->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach($relatedAnimes as $related)
                        <a href="{{ route('anime.detail', $related->id) }}" class="block group">
                            <div class="bg-white rounded-lg shadow overflow-hidden transition-transform transform group-hover:scale-105">
                                <img src="{{ asset('images/anime/thumbnail/' . $related->id . '/thumbnail.jpg') }}" alt="{{ $related->title }}" class="w-full h-40 object-cover">
                                <div class="p-2">
                                    <h4 class="font-medium text-sm truncate group-hover:text-indigo-600">{{ $related->title }}</h4>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="bg-gray-100 p-4 rounded-lg">
                    <p class="text-gray-700">Tidak ada anime serupa yang ditemukan.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@include('layouts.footer')

@endsection
