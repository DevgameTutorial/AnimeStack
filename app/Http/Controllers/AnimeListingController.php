<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnimeManagement;
use App\Models\AnimeCategory;
use Illuminate\Support\Facades\DB;

class AnimeListingController extends Controller
{
    /**
     * Tampilkan halaman daftar anime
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
        if ($status && $status !== 'Status') {
            if ($status === 'Sedang Berlangsung') {
                $query->where(function($q) {
                    $q->where('status_ongoing', 'ongoing')
                        ->orWhere('status_ongoing', 'on going')
                        ->orWhere('status_ongoing', 'Sedang Berlangsung')
                        ->orWhereNull('status_ongoing')
                        ->orWhere(DB::raw('LOWER(status_ongoing)'), 'like', '%ongoing%')
                        ->orWhere(DB::raw('LOWER(status_ongoing)'), 'like', '%berlangsung%');
                });
            } elseif ($status === 'Selesai') {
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

        // Paginasi
        $animes = $query->paginate(18)->withQueryString();

        // Dapatkan semua genre untuk filter dropdown dari tabel anime_category
        $genres = AnimeCategory::orderBy('category_name')->get();

        // Dapatkan semua status unik untuk dropdown (jika diperlukan)
        $statuses = ['Sedang Berlangsung', 'Selesai'];

        return view('guest-layouts.anime-listing', [
            'animes' => $animes,
            'genres' => $genres,
            'statuses' => $statuses,
            'currentSort' => $sort,
            'currentGenre' => $genre,
            'currentStatus' => $status,
            'searchQuery' => $search
        ]);
    }

    /**
     * Ambil data anime untuk AJAX request
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getData(Request $request)
    {
        // Ambil parameter filter dari request
        $sort = $request->input('sort', 'Terbaru');
        $genre = $request->input('genre');
        $status = $request->input('status');
        $search = $request->input('search');
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 18);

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
        if ($status && $status !== 'Status') {
            if ($status === 'Sedang Berlangsung') {
                $query->where(function($q) {
                    $q->where('status_ongoing', 'ongoing')
                        ->orWhere('status_ongoing', 'on going')
                        ->orWhere('status_ongoing', 'Sedang Berlangsung')
                        ->orWhereNull('status_ongoing')
                        ->orWhere(DB::raw('LOWER(status_ongoing)'), 'like', '%ongoing%')
                        ->orWhere(DB::raw('LOWER(status_ongoing)'), 'like', '%berlangsung%');
                });
            } elseif ($status === 'Selesai') {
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

        // Paginasi
        $animes = $query->paginate($perPage, ['*'], 'page', $page);

        // Format data untuk respons JSON
        $formattedAnimes = $animes->map(function($anime) {
            return [
                'id' => $anime->id,
                'title' => $anime->title,
                'alternative_title' => $anime->alternative_title,
                'studio' => $anime->studio,
                'thumbnail' => $anime->thumbnail,
                'total_episodes' => $anime->total_episodes,
                'status' => $anime->indonesia_status,
                'rating' => $anime->rating,
                'genres' => $anime->categories->map(function($category) {
                    return $category->category_name;
                })->toArray(),
                'created_at' => $anime->created_at->format('Y-m-d'),
            ];
        });

        return response()->json([
            'animes' => $formattedAnimes,
            'pagination' => [
                'current_page' => $animes->currentPage(),
                'last_page' => $animes->lastPage(),
                'per_page' => $animes->perPage(),
                'total' => $animes->total(),
            ]
        ]);
    }
}
