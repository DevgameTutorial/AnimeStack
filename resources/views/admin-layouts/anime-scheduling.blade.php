@extends('admin-layouts.admin-sidebar')
@section('title', 'Penjadwalan Anime - Admin AnimeStack')
@section('container')
    <div class="max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h1 class="text-3xl font-bold text-center bg-gradient-to-r from-indigo-600 to-purple-500 bg-clip-text text-transparent mb-2">Penjadwalan Rilis Anime</h1>
            <p class="text-center text-gray-500 mb-4">Atur jadwal perilisan anime baru dalam satu minggu</p>
            <div class="w-24 h-1 bg-gradient-to-r from-indigo-600 to-purple-500 mx-auto rounded-full"></div>
        </div>

        <div class="flex justify-end mb-6 gap-4">
            <button id="btn-add-anime" class="flex items-center justify-center bg-gradient-to-r from-indigo-600 to-indigo-500 text-white px-6 py-2.5 rounded-lg font-semibold text-sm shadow-md hover:shadow-lg transform transition duration-300 hover:-translate-y-1 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Anime
            </button>
            <div class="relative">
                <div class="absolute -top-1 -right-1 w-5 h-5 bg-green-500 text-white text-xs rounded-full flex items-center justify-center opacity-0 transition-opacity duration-500" id="save-indicator">✓</div>
            </div>
        </div>

        <!-- Jadwal Anime -->
        <div class="bg-white rounded-xl overflow-hidden shadow-xl">
            <!-- Baris 1: Senin, Selasa, Rabu -->
            <div class="grid grid-cols-3 bg-gradient-to-r from-indigo-700 to-indigo-600 text-white">
                <div class="py-4 px-2 text-center font-semibold border-r border-indigo-500/30">Senin</div>
                <div class="py-4 px-2 text-center font-semibold border-r border-indigo-500/30">Selasa</div>
                <div class="py-4 px-2 text-center font-semibold">Rabu</div>
            </div>

            <div class="grid grid-cols-3 min-h-[300px]">
                <div class="day-column border-r border-gray-200 p-4 min-h-[300px]" data-day="senin">
                    <div class="drop-zone h-full min-h-[280px] border-2 border-dashed border-gray-300 rounded-xl p-5 bg-gray-50 transition-all overflow-y-auto flex flex-col items-center justify-center">
                        <p class="text-gray-400 italic text-center">Belum ada anime dijadwalkan</p>
                    </div>
                </div>
                <div class="day-column border-r border-gray-200 p-4 min-h-[300px]" data-day="selasa">
                    <div class="drop-zone h-full min-h-[280px] border-2 border-dashed border-gray-300 rounded-xl p-5 bg-gray-50 transition-all overflow-y-auto flex flex-col items-center justify-center">
                        <p class="text-gray-400 italic text-center">Belum ada anime dijadwalkan</p>
                    </div>
                </div>
                <div class="day-column p-4 min-h-[300px]" data-day="rabu">
                    <div class="drop-zone h-full min-h-[280px] border-2 border-dashed border-gray-300 rounded-xl p-5 bg-gray-50 transition-all overflow-y-auto flex flex-col items-center justify-center">
                        <p class="text-gray-400 italic text-center">Belum ada anime dijadwalkan</p>
                    </div>
                </div>
            </div>

            <!-- Baris 2: Kamis, Jumat, Sabtu -->
            <div class="grid grid-cols-3 bg-gradient-to-r from-indigo-700 to-indigo-600 text-white border-t border-indigo-800">
                <div class="py-4 px-2 text-center font-semibold border-r border-indigo-500/30">Kamis</div>
                <div class="py-4 px-2 text-center font-semibold border-r border-indigo-500/30">Jumat</div>
                <div class="py-4 px-2 text-center font-semibold">Sabtu</div>
            </div>

            <div class="grid grid-cols-3 min-h-[300px]">
                <div class="day-column border-r border-gray-200 p-4 min-h-[300px]" data-day="kamis">
                    <div class="drop-zone h-full min-h-[280px] border-2 border-dashed border-gray-300 rounded-xl p-5 bg-gray-50 transition-all overflow-y-auto flex flex-col items-center justify-center">
                        <p class="text-gray-400 italic text-center">Belum ada anime dijadwalkan</p>
                    </div>
                </div>
                <div class="day-column border-r border-gray-200 p-4 min-h-[300px]" data-day="jumat">
                    <div class="drop-zone h-full min-h-[280px] border-2 border-dashed border-gray-300 rounded-xl p-5 bg-gray-50 transition-all overflow-y-auto flex flex-col items-center justify-center">
                        <p class="text-gray-400 italic text-center">Belum ada anime dijadwalkan</p>
                    </div>
                </div>
                <div class="day-column p-4 min-h-[300px]" data-day="sabtu">
                    <div class="drop-zone h-full min-h-[280px] border-2 border-dashed border-gray-300 rounded-xl p-5 bg-gray-50 transition-all overflow-y-auto flex flex-col items-center justify-center">
                        <p class="text-gray-400 italic text-center">Belum ada anime dijadwalkan</p>
                    </div>
                </div>
            </div>

            <!-- Baris 3: Minggu -->
            <div class="grid grid-cols-1 bg-gradient-to-r from-indigo-700 to-indigo-600 text-white border-t border-indigo-800">
                <div class="py-4 px-2 text-center font-semibold">Minggu</div>
            </div>

            <div class="grid grid-cols-1 min-h-[300px]">
                <div class="day-column p-4 min-h-[300px]" data-day="minggu">
                    <div class="drop-zone h-full min-h-[280px] border-2 border-dashed border-gray-300 rounded-xl p-5 bg-gray-50 transition-all overflow-y-auto flex flex-col items-center justify-center">
                        <p class="text-gray-400 italic text-center">Belum ada anime dijadwalkan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk menambahkan anime ke jadwal -->
    <div id="animeModal" class="fixed inset-0 z-50 hidden bg-gradient-to-br from-indigo-900/70 to-purple-900/70 backdrop-blur-sm">
        <div class="w-full h-full flex items-center justify-center" id="modal-wrapper">
            <div class="bg-white rounded-2xl max-w-3xl w-11/12 max-h-[85vh] flex flex-col shadow-2xl transform transition-all opacity-0 translate-y-4 mx-auto mt-6" id="modal-content">
                <div class="bg-gradient-to-r from-indigo-700 to-indigo-600 text-white px-6 py-4 rounded-t-2xl flex justify-between items-center">
                    <h2 class="text-xl font-semibold">Pilih Anime untuk Dijadwalkan</h2>
                    <button class="text-white hover:bg-white/20 rounded-full h-8 w-8 flex items-center justify-center transition-all duration-200 transform hover:rotate-90" id="close-modal">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-6 overflow-y-auto flex-1">
                    <div class="relative mb-5">
                        <input type="text" id="animeSearch" placeholder="Cari anime..." class="w-full px-10 py-3 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                    <div id="anime-list" class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <!-- Anime list akan diisi oleh JavaScript -->
                    </div>
                </div>
                <div class="border-t border-gray-200 px-6 py-4 flex justify-end gap-4">
                    <button id="btn-cancel" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-600 font-medium hover:bg-gray-100 transition-colors duration-200">Batal</button>
                    <button id="btn-confirm" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-500 text-white rounded-lg font-medium hover:shadow-lg transform transition duration-200 hover:-translate-y-1">Tambahkan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- CSRF Token untuk AJAX Request -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="{{ asset('js/anime-scheduling.js') }}"></script>
@endsection
