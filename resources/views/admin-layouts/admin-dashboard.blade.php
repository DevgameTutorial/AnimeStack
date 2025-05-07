@extends('admin-layouts.admin-sidebar')
@section('title', 'Dashboard Admin - AnimeStack')
@section('container')
    <div class="dashboard-admin">
        <!-- Header Dashboard Card -->
        <div class="bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg shadow-lg p-6 mb-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Dashboard Admin</h1>
                    <p class="text-indigo-100">Selamat datang di panel pengelolaan AnimeStack</p>
                </div>
                <div class="hidden md:block text-right">
                    <div class="text-xl font-semibold" id="current-date"></div>
                    <div class="text-indigo-100" id="current-time"></div>
                </div>
            </div>
            <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white/20 rounded-lg p-3 backdrop-blur-sm">
                    <p class="text-xs text-indigo-100">Anime Ditambahkan Hari Ini</p>
                    <h3 class="text-xl font-bold">{{ $animeAddedToday }}</h3>
                </div>
                <div class="bg-white/20 rounded-lg p-3 backdrop-blur-sm">
                    <p class="text-xs text-indigo-100">Pendaftaran Hari Ini</p>
                    <h3 class="text-xl font-bold">{{ $usersRegisteredToday }}</h3>
                </div>
                <div class="bg-white/20 rounded-lg p-3 backdrop-blur-sm">
                    <p class="text-xs text-indigo-100">Streaming Aktif</p>
                    <h3 class="text-xl font-bold">184</h3>
                </div>
                <div class="bg-white/20 rounded-lg p-3 backdrop-blur-sm">
                    <p class="text-xs text-indigo-100">Server Status</p>
                    <h3 class="text-xl font-bold text-green-300">Normal</h3>
                </div>
            </div>
        </div>

        <!-- Kartu Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Anime -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Total Anime</p>
                        <h2 class="text-3xl font-bold text-gray-800" id="total-anime">{{ number_format($totalAnime, 0, ',', '.') }}</h2>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.anime.manager') }}" class="text-blue-500 text-sm hover:text-blue-700">Lihat Detail →</a>
                </div>
            </div>

            <!-- Pengguna Aktif -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Pengguna Aktif</p>
                        <h2 class="text-3xl font-bold text-gray-800" id="active-users">{{ number_format($activeUsers, 0, ',', '.') }}</h2>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="#" class="text-green-500 text-sm hover:text-green-700">Lihat Detail →</a>
                </div>
            </div>

            <!-- Keluhan Belum Dibaca -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition-shadow">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100 mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Keluhan Belum Dibaca</p>
                        <h2 class="text-3xl font-bold text-gray-800" id="unread-complaints">24</h2>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="#" class="text-red-500 text-sm hover:text-red-700">Lihat Detail →</a>
                </div>
            </div>
        </div>

        <!-- Grafik & Informasi Tambahan -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Grafik Anime per Kategori -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Anime per Kategori</h3>
                <div class="h-80">
                    <canvas id="animeChartCategory"></canvas>
                </div>
            </div>

            <!-- Grafik Jumlah Pengguna -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Pertumbuhan Pengguna (6 Bulan Terakhir)</h3>
                <div class="h-80">
                    <canvas id="userGrowthChart"></canvas>
                </div>
            </div>

            <!-- Link Rusak Terbaru -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Laporan Link Rusak Terbaru</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Anime</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Episode</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Laporan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="broken-links-table">
                            <!-- Data akan diisi oleh JavaScript -->
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 text-right">
                    <a href="#" class="text-indigo-500 text-sm hover:text-indigo-700">Lihat Semua Link Rusak →</a>
                </div>
            </div>

            <!-- Aktivitas Terbaru -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                <div class="space-y-4 max-h-80 overflow-y-auto" id="recent-activities">
                    <!-- Data akan diisi oleh JavaScript -->
                </div>
                <div class="mt-4 text-right">
                    <a href="#" class="text-indigo-500 text-sm hover:text-indigo-700">Lihat Semua Aktivitas →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Load JavaScript -->
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Data untuk chart kategori anime -->
    <script>
        // Menyiapkan data kategori untuk chart
        var categoryLabels = @json($categoryLabels);
        var categoryData = @json($categoryData);

        // Menyiapkan data pertumbuhan pengguna
        var monthLabels = @json($monthLabels);
        var userGrowthData = @json($userGrowth);
    </script>

    <!-- Custom admin dashboard script -->
    <script src="{{ asset('js/admin-dashboard.js') }}"></script>
@endsection
