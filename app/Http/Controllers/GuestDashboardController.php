<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnimeManagement;
use App\Models\AnimeCategory;
use App\Models\AnimeManagementCategoryRelation;
use Illuminate\Support\Facades\DB;

class GuestDashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard untuk guest
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Ambil parameter filter dari request
        $sort = $request->input('sort', 'Terbaru');
        $genre = $request->input('genre');
        $status = $request->input('status');
        $search = $request->input('search');

        // Pastikan status tidak terisi dengan nilai default
        $currentStatus = null;
        if ($status && $status !== 'Status') {
            $currentStatus = $status;
        }

        // Mulai query dasar
        $query = AnimeManagement::with('categories');

        // Filter berdasarkan pencarian (hanya title dan alternative_title)
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('alternative_title', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan genre - dari tabel anime_category
        if ($genre && $genre !== 'Genre') {
            $query->whereHas('categories', function($q) use ($genre) {
                $q->where('category_name', $genre);
            });
        }

        // Filter berdasarkan status - dari field status_ongoing di AnimeManagement
        if ($currentStatus) {
            if ($currentStatus === 'Sedang Berlangsung') {
                $query->where(function($q) {
                    $q->where('status_ongoing', 'ongoing')
                        ->orWhere('status_ongoing', 'on going')
                        ->orWhere('status_ongoing', 'Sedang Berlangsung')
                        ->orWhereNull('status_ongoing')
                        ->orWhere(DB::raw('LOWER(status_ongoing)'), 'like', '%ongoing%')
                        ->orWhere(DB::raw('LOWER(status_ongoing)'), 'like', '%berlangsung%');
                });
            } elseif ($currentStatus === 'Selesai') {
                $query->where(function($q) {
                    $q->where('status_ongoing', 'complete')
                        ->orWhere('status_ongoing', 'completed')
                        ->orWhere('status_ongoing', 'Selesai')
                        ->orWhere(DB::raw('LOWER(status_ongoing)'), 'like', '%complete%')
                        ->orWhere(DB::raw('LOWER(status_ongoing)'), 'like', '%selesai%');
                });
            }
        }

        // Sorting
        switch ($sort) {
            case 'Terbaru':
                $query->orderBy('created_at', 'desc');
                break;
            case 'Terpopuler':
                // Contoh: jika Anda memiliki tabel untuk menyimpan hitungan tampilan
                // $query->orderBy('view_count', 'desc');
                $query->orderBy('id', 'desc'); // Placeholder
                break;
            case 'Rating Tertinggi':
                $query->orderBy('rating', 'desc');
                break;
            case 'Judul A-Z':
                $query->orderBy('title', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Ambil data anime dari database dengan paginasi (12 item per halaman)
        $animesData = $query->paginate(12)->withQueryString();

        // Siapkan data untuk ditampilkan di view
        $animes = [];
        foreach ($animesData as $anime) {
            // Ambil genre dari relasi kategoris
            $genres = $anime->categories->pluck('category_name')->toArray();

            // Gunakan accessor dari model untuk mendapatkan status dalam bahasa Indonesia
            $status = $anime->indonesia_status;

            // Format data untuk view
            $animes[] = [
                'id' => $anime->id,
                'title' => $anime->title,
                'alternative_title' => $anime->alternative_title,
                'studio' => $anime->studio,
                'image' => asset("images/anime/thumbnail/{$anime->id}/thumbnail.jpg"),
                'status' => $status,
                'rating' => $anime->rating,
                'genres' => $genres,
                'total_episodes' => $anime->total_episodes
            ];
        }

        // Debug info tidak lagi diperlukan karena menggunakan paginasi
        $statusDebug = [];

        // Ambil semua kategori untuk filter
        $genres = AnimeCategory::pluck('category_name')->toArray();
        $statuses = ['Sedang Berlangsung', 'Selesai'];

        return view('guest-layouts.guest-dashboard', [
            'title' => 'Anime Dashboard',
            'animes' => $animes,
            'pagination' => $animesData, // Kirim data paginasi ke view
            'genres' => $genres,
            'statuses' => $statuses,
            'statusDebug' => $statusDebug,
            'currentSort' => $sort,
            'currentGenre' => $genre,
            'currentStatus' => $currentStatus,
            'searchQuery' => $search
        ]);
    }
}
