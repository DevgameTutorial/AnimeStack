<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnimeManagement;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AnimeDetailController extends Controller
{
    /**
     * Menampilkan halaman detail anime berdasarkan ID
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        try {
            // Ambil data anime dengan relasi kategori dan download links
            $anime = AnimeManagement::with(['categories', 'downloadLinks'])
                ->findOrFail($id);

            // Dapatkan anime-anime terkait berdasarkan kategori
            $categoryIds = $anime->categories->pluck('id');

            // Jika anime memiliki kategori, cari anime lain dengan kategori yang sama
            if ($categoryIds->count() > 0) {
                $relatedAnimes = AnimeManagement::whereHas('categories', function ($query) use ($categoryIds) {
                    $query->whereIn('category_id', $categoryIds);
                })
                ->where('id', '!=', $id) // Kecuali anime ini
                ->take(6) // Ambil 6 anime terkait
                ->get();
            } else {
                $relatedAnimes = collect([]); // Kosong jika tidak ada kategori
            }

            return view('guest-layouts.anime-detail', [
                'anime' => $anime,
                'relatedAnimes' => $relatedAnimes
            ]);
        } catch (ModelNotFoundException $e) {
            // Redirect ke halaman utama dengan pesan error jika anime tidak ditemukan
            return redirect()->route('home')
                ->with('error', 'Anime yang Anda cari tidak ditemukan.');
        }
    }
}
