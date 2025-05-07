<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnimeManagement;
use App\Models\User;
use App\Models\AnimeCategory;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Menghitung total anime di database
        $totalAnime = AnimeManagement::count();

        // Menghitung jumlah anime yang ditambahkan hari ini
        $animeAddedToday = AnimeManagement::whereDate('created_at', Carbon::today())->count();

        // Menghitung pendaftaran pengguna hari ini
        $usersRegisteredToday = User::whereDate('created_at', Carbon::today())->count();

        // Menghitung pengguna aktif (yang memiliki aktivitas dalam 24 jam terakhir)
        $activeUsers = DB::table('sessions')
            ->distinct('user_id')
            ->whereNotNull('user_id')
            ->where('last_activity', '>=', Carbon::now()->subHours(24)->timestamp)
            ->count();

        // Mengambil distribusi anime per kategori
        $animeCategories = DB::table('anime_management_category_relation')
            ->join('anime_category', 'anime_category.id', '=', 'anime_management_category_relation.category_id')
            ->select('anime_category.category_name', DB::raw('count(*) as total'))
            ->groupBy('anime_category.category_name')
            ->orderBy('total', 'desc')
            ->limit(7)
            ->get();

        // Menyiapkan data untuk chart
        $categoryLabels = $animeCategories->pluck('category_name')->toArray();
        $categoryData = $animeCategories->pluck('total')->toArray();

        // Mengambil data pertumbuhan pengguna selama 6 bulan terakhir
        $userGrowth = [];
        $monthLabels = [];

        // Array nama bulan dalam bahasa Indonesia
        $bulanIndonesia = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        // Loop untuk 6 bulan ke belakang dari bulan sekarang
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
            $monthEnd = Carbon::now()->subMonths($i)->endOfMonth();

            // Dapatkan nama bulan dalam bahasa Indonesia
            $bulanIndex = (int) $date->format('n');
            $monthName = $bulanIndonesia[$bulanIndex];
            $monthLabels[] = $monthName;

            // Menghitung jumlah pengguna baru per bulan
            $newUsers = User::whereBetween('created_at', [$monthStart, $monthEnd])->count();
            $userGrowth[] = $newUsers;
        }

        return view('admin-layouts.admin-dashboard', [
            'totalAnime' => $totalAnime,
            'animeAddedToday' => $animeAddedToday,
            'usersRegisteredToday' => $usersRegisteredToday,
            'activeUsers' => $activeUsers,
            'categoryLabels' => $categoryLabels,
            'categoryData' => $categoryData,
            'monthLabels' => $monthLabels,
            'userGrowth' => $userGrowth
        ]);
    }
}