<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnimeManagement;
use App\Models\AnimeSchedule;
use Illuminate\Support\Facades\DB;

class AnimeSchedulingController extends Controller
{
    /**
     * Menampilkan halaman penjadwalan anime
     */
    public function index()
    {
        return view('admin-layouts.anime-scheduling');
    }

    /**
     * Mendapatkan daftar anime untuk modal tambah anime
     */
    public function getAnimeList()
    {
        $animes = AnimeManagement::select('id', 'title', 'thumbnail', 'total_episodes', 'status_ongoing')
                    ->orderBy('title')
                    ->get();

        return response()->json(['animes' => $animes]);
    }

    /**
     * Mendapatkan jadwal anime yang ada
     */
    public function getSchedule()
    {
        $schedule = AnimeSchedule::with(['anime:id,title,thumbnail,total_episodes,status_ongoing'])
                        ->orderBy('day')
                        ->orderBy('position')
                        ->get()
                        ->groupBy('day');

        return response()->json(['schedule' => $schedule]);
    }

    /**
     * Menyimpan jadwal anime
     */
    public function saveSchedule(Request $request)
    {
        $validated = $request->validate([
            'schedule' => 'required|array',
            'schedule.*.day' => 'required|string|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'schedule.*.anime_ids' => 'required|array',
            'schedule.*.anime_ids.*' => 'required|integer|exists:anime_management,id',
        ]);

        try {
            DB::beginTransaction();

            // Hapus semua jadwal yang ada terlebih dahulu
            AnimeSchedule::truncate();

            // Simpan jadwal baru
            foreach ($validated['schedule'] as $daySchedule) {
                $day = $daySchedule['day'];
                $animeIds = $daySchedule['anime_ids'];

                foreach ($animeIds as $position => $animeId) {
                    AnimeSchedule::create([
                        'anime_id' => $animeId,
                        'day' => $day,
                        'position' => $position,
                    ]);
                }
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Jadwal berhasil disimpan!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan jadwal: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Menyimpan anime ke jadwal tertentu
     */
    public function addAnimeToSchedule(Request $request)
    {
        $validated = $request->validate([
            'day' => 'required|string|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'anime_ids' => 'required|array',
            'anime_ids.*' => 'required|integer|exists:anime_management,id',
        ]);

        try {
            DB::beginTransaction();

            $day = $validated['day'];
            $animeIds = $validated['anime_ids'];

            // Cari posisi terakhir di hari tersebut
            $lastPosition = AnimeSchedule::where('day', $day)
                ->max('position');

            $currentPosition = $lastPosition !== null ? $lastPosition + 1 : 0;

            $addedAnimeIds = []; // Array untuk menyimpan ID anime yang berhasil ditambahkan
            $existingAnimeIds = []; // Array untuk menyimpan ID anime yang sudah ada

            // Tambahkan anime baru ke jadwal
            foreach ($animeIds as $animeId) {
                // Cek apakah anime sudah dijadwalkan di hari yang sama
                $exists = AnimeSchedule::where('anime_id', $animeId)
                    ->where('day', $day)
                    ->exists();

                if (!$exists) {
                    AnimeSchedule::create([
                        'anime_id' => $animeId,
                        'day' => $day,
                        'position' => $currentPosition++,
                    ]);
                    $addedAnimeIds[] = $animeId;
                } else {
                    $existingAnimeIds[] = $animeId;
                }
            }

            DB::commit();

            // Ambil data anime yang baru saja ditambahkan untuk respons
            $addedAnimes = [];
            if (!empty($addedAnimeIds)) {
                $addedAnimes = AnimeManagement::whereIn('id', $addedAnimeIds)
                    ->select('id', 'title', 'thumbnail', 'total_episodes')
                    ->get();
            }

            // Pesan berdasarkan hasil
            $message = '';
            if (count($addedAnimeIds) > 0 && count($existingAnimeIds) > 0) {
                $message = count($addedAnimeIds) . ' anime berhasil ditambahkan, ' . count($existingAnimeIds) . ' anime sudah ada dalam jadwal';
            } elseif (count($addedAnimeIds) > 0) {
                $message = 'Anime berhasil ditambahkan ke jadwal';
            } elseif (count($existingAnimeIds) > 0) {
                $message = 'Semua anime sudah ada dalam jadwal';
            }

            // Buat nama anime yang sudah ada untuk respons
            $existingAnimeNames = [];
            if (!empty($existingAnimeIds)) {
                $existingAnimes = AnimeManagement::whereIn('id', $existingAnimeIds)
                    ->select('id', 'title')
                    ->get();

                foreach ($existingAnimes as $anime) {
                    $existingAnimeNames[$anime->id] = $anime->title;
                }
            }

            return response()->json([
                'success' => count($addedAnimeIds) > 0,
                'message' => $message,
                'animes' => $addedAnimes,
                'added_count' => count($addedAnimeIds),
                'existing_count' => count($existingAnimeIds),
                'existing_anime_ids' => $existingAnimeIds,
                'existing_anime_names' => $existingAnimeNames
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan anime ke jadwal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menghapus anime dari jadwal
     */
    public function removeAnimeFromSchedule(Request $request)
    {
        $validated = $request->validate([
            'day' => 'required|string|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'anime_id' => 'required|integer|exists:anime_management,id',
        ]);

        try {
            $deleted = AnimeSchedule::where('day', $validated['day'])
                ->where('anime_id', $validated['anime_id'])
                ->delete();

            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Anime berhasil dihapus dari jadwal!'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Anime tidak ditemukan dalam jadwal'
                ], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus anime dari jadwal: ' . $e->getMessage()
            ], 500);
        }
    }
}
