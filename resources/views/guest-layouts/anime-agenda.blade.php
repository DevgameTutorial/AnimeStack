@extends('layouts.navbar')
@section('title', 'Jadwal Rilis Anime - AnimeStack')
@section('container')
<div class="container mx-auto px-4 py-8">
    <div class="content-container">
        <h1 class="text-3xl font-bold text-indigo-900 mb-8 text-center">Jadwal Rilis Anime Mingguan</h1>

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
        @endif

        @if(session('info'))
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Info:</strong>
            <span class="block sm:inline">{{ session('info') }}</span>
        </div>
        @endif

        <!-- Baris 1: Senin, Selasa, Rabu -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            @foreach(array_slice($days, 0, 3) as $day)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-indigo-800 text-white text-center py-3">
                        <h2 class="text-xl font-semibold">{{ $day }}</h2>
                    </div>

                    <div class="p-4 h-60 overflow-y-auto">
                        @if(isset($schedule[strtolower($day)]) && count($schedule[strtolower($day)]) > 0)
                            <ul class="space-y-4">
                                @foreach($schedule[strtolower($day)]->sortBy('position') as $anime)
                                    <li class="border-b border-gray-200 pb-3">
                                        <div class="flex items-center">
                                            <div class="mr-2 text-gray-400 text-xs">{{ $anime->position + 1 }}</div>
                                            <img src="{{ asset($anime->thumbnail) }}" alt="{{ $anime->title }}"
                                                class="w-16 h-20 object-cover rounded mr-3 hover:opacity-80 transition-opacity">

                                            <div>
                                                <a href="{{ route('anime.detail', $anime->anime_id) }}"
                                                   class="text-indigo-700 hover:text-indigo-900 font-semibold text-sm">
                                                    {{ $anime->title }}
                                                </a>

                                                <div class="flex mt-1">
                                                    <span class="text-xs px-2 py-1 bg-indigo-100 text-indigo-800 rounded mr-2">
                                                        {{ $anime->total_episodes }} Episode
                                                    </span>
                                                    <span class="text-xs px-2 py-1 {{ $anime->status_ongoing == 'Ya' || $anime->status_ongoing == 'ya' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }} rounded">
                                                        {{ $anime->status_ongoing == 'Ya' || $anime->status_ongoing == 'ya' ? 'Sedang Berlangsung' : 'Selesai' }}
                                                    </span>
                                                </div>

                                                <p class="text-xs text-gray-600 mt-1 line-clamp-2">
                                                    {{ Str::limit($anime->synopsis, 60) }}
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="text-center py-4 text-gray-500">
                                <p>Tidak ada anime terjadwal</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Baris 2: Kamis, Jumat, Sabtu -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            @foreach(array_slice($days, 3, 3) as $day)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-indigo-800 text-white text-center py-3">
                        <h2 class="text-xl font-semibold">{{ $day }}</h2>
                    </div>

                    <div class="p-4 h-60 overflow-y-auto">
                        @if(isset($schedule[strtolower($day)]) && count($schedule[strtolower($day)]) > 0)
                            <ul class="space-y-4">
                                @foreach($schedule[strtolower($day)]->sortBy('position') as $anime)
                                    <li class="border-b border-gray-200 pb-3">
                                        <div class="flex items-center">
                                            <div class="mr-2 text-gray-400 text-xs">{{ $anime->position + 1 }}</div>
                                            <img src="{{ asset($anime->thumbnail) }}" alt="{{ $anime->title }}"
                                                class="w-16 h-20 object-cover rounded mr-3 hover:opacity-80 transition-opacity">

                                            <div>
                                                <a href="{{ route('anime.detail', $anime->anime_id) }}"
                                                   class="text-indigo-700 hover:text-indigo-900 font-semibold text-sm">
                                                    {{ $anime->title }}
                                                </a>

                                                <div class="flex mt-1">
                                                    <span class="text-xs px-2 py-1 bg-indigo-100 text-indigo-800 rounded mr-2">
                                                        {{ $anime->total_episodes }} Episode
                                                    </span>
                                                    <span class="text-xs px-2 py-1 {{ $anime->status_ongoing == 'Ya' || $anime->status_ongoing == 'ya' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }} rounded">
                                                        {{ $anime->status_ongoing == 'Ya' || $anime->status_ongoing == 'ya' ? 'Sedang Berlangsung' : 'Selesai' }}
                                                    </span>
                                                </div>

                                                <p class="text-xs text-gray-600 mt-1 line-clamp-2">
                                                    {{ Str::limit($anime->synopsis, 60) }}
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="text-center py-4 text-gray-500">
                                <p>Tidak ada anime terjadwal</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Baris 3: Minggu -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-indigo-800 text-white text-center py-3">
                    <h2 class="text-xl font-semibold">{{ $days[6] }}</h2>
                </div>

                <div class="p-4 h-60 overflow-y-auto">
                    @if(isset($schedule[strtolower($days[6])]) && count($schedule[strtolower($days[6])]) > 0)
                        <ul class="space-y-4">
                            @foreach($schedule[strtolower($days[6])]->sortBy('position') as $anime)
                                <li class="border-b border-gray-200 pb-3">
                                    <div class="flex items-center">
                                        <div class="mr-2 text-gray-400 text-xs">{{ $anime->position + 1 }}</div>
                                        <img src="{{ asset($anime->thumbnail) }}" alt="{{ $anime->title }}"
                                            class="w-16 h-20 object-cover rounded mr-3 hover:opacity-80 transition-opacity">

                                        <div>
                                            <a href="{{ route('anime.detail', $anime->anime_id) }}"
                                               class="text-indigo-700 hover:text-indigo-900 font-semibold text-sm">
                                                {{ $anime->title }}
                                            </a>

                                            <div class="flex mt-1">
                                                <span class="text-xs px-2 py-1 bg-indigo-100 text-indigo-800 rounded mr-2">
                                                    {{ $anime->total_episodes }} Episode
                                                </span>
                                                <span class="text-xs px-2 py-1 {{ $anime->status_ongoing == 'Ya' || $anime->status_ongoing == 'ya' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }} rounded">
                                                    {{ $anime->status_ongoing == 'Ya' || $anime->status_ongoing == 'ya' ? 'Sedang Berlangsung' : 'Selesai' }}
                                                </span>
                                            </div>

                                            <p class="text-xs text-gray-600 mt-1 line-clamp-2">
                                                {{ Str::limit($anime->synopsis, 60) }}
                                            </p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-center py-4 text-gray-500">
                            <p>Tidak ada anime terjadwal</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-10 bg-indigo-100 p-4 rounded-lg">
            <h3 class="text-lg font-semibold text-indigo-800 mb-2">Catatan Jadwal</h3>
            <ul class="list-disc pl-5 text-indigo-900">
                <li>Jadwal dapat berubah sewaktu-waktu berdasarkan rilis dari pihak studio anime.</li>
                <li>Episode terbaru akan tersedia dalam waktu 1-3 jam setelah penayangan di Jepang.</li>
                <li>Anime musiman akan diperbarui secara rutin setiap musim.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
