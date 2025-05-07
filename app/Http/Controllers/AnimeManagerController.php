<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnimeManagement;
use App\Models\AnimeCategory;
use App\Models\AnimeDownloadLink;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class AnimeManagerController extends Controller
{
    /**
     * Menampilkan halaman manajemen anime
     */
    public function index()
    {
        // Mengambil semua data anime dengan kategori
        $animes = AnimeManagement::with('categories')->paginate(8);

        // Mengambil semua kategori untuk filter
        $categories = AnimeCategory::orderBy('category_name')->get();

        return view('admin-layouts.anime-manager', compact('animes', 'categories'));
    }

    /**
     * Menampilkan detail anime
     */
    public function show($id)
    {
        $anime = AnimeManagement::with(['categories', 'downloadLinks'])->findOrFail($id);

        return view('admin-layouts.anime-detail', compact('anime'));
    }

    /**
     * Menampilkan form untuk mengedit anime
     */
    public function edit($id)
    {
        $anime = AnimeManagement::with(['categories', 'downloadLinks'])->findOrFail($id);
        $categories = AnimeCategory::all();

        return view('admin-layouts.anime-manager-form', compact('anime', 'categories'));
    }

    /**
     * Mengupdate data anime
     */
    public function update(Request $request, $id)
    {
        // Validasi data input
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'alternative_title' => 'nullable|string|max:255',
            'producer' => 'nullable|string|max:255',
            'studio' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'total_episodes' => 'required|integer|min:1',
            'status_ongoing' => 'nullable|string',
            'rating' => 'required|numeric|min:0|max:10',
            'synopsis' => 'required|string',
            'categories' => 'required|array|min:1',
            'episode_path' => 'nullable|array',
            'path_name' => 'nullable|array',
            'path_url' => 'nullable|array',
            'video_format' => 'nullable|array',
            'episode_duration' => 'nullable|array',
        ]);

        try {
            // Mulai transaksi database
            DB::beginTransaction();

            $anime = AnimeManagement::findOrFail($id);

            // Upload thumbnail baru jika ada
            if ($request->hasFile('thumbnail')) {
                // Hapus thumbnail lama jika ada
                if ($anime->thumbnail && File::exists(public_path($anime->thumbnail))) {
                    File::delete(public_path($anime->thumbnail));
                }

                // Membuat direktori jika belum ada
                $dirPath = public_path('images/anime/thumbnail/' . $anime->id);

                if (!File::isDirectory($dirPath)) {
                    File::makeDirectory($dirPath, 0777, true);
                }

                // Simpan file dengan nama thumbnail.jpg
                $thumbnailName = 'thumbnail.jpg';
                $request->file('thumbnail')->move($dirPath, $thumbnailName);

                // Path relatif untuk disimpan di database
                $thumbnailPath = 'images/anime/thumbnail/' . $anime->id . '/' . $thumbnailName;

                // Update thumbnail path di database
                $anime->thumbnail = $thumbnailPath;
            }

            // Update data anime
            $anime->title = $request->title;
            $anime->alternative_title = $request->alternative_title;
            $anime->producer = $request->producer;
            $anime->studio = $request->studio;
            $anime->total_episodes = $request->total_episodes;
            $anime->status_ongoing = $request->status_ongoing;
            $anime->rating = $request->rating;
            $anime->synopsis = $request->synopsis;
            $anime->save();

            // Update kategori
            if ($request->has('categories')) {
                // Detach semua kategori lama
                $anime->categories()->detach();

                // Attach kategori baru
                foreach ($request->categories as $categoryName) {
                    $category = AnimeCategory::firstOrCreate(
                        ['category_name' => $categoryName]
                    );
                    $anime->categories()->attach($category->id);
                }
            }

            // Update jalur download jika ada
            if ($request->has('episode_path') && $request->has('path_name') && $request->has('path_url')) {
                // Hapus jalur download lama
                AnimeDownloadLink::where('anime_id', $anime->id)->delete();

                $episodes = $request->episode_path;
                $pathNames = $request->path_name;
                $urls = $request->path_url;
                $videoFormats = $request->video_format ?? [];
                $episodeDurations = $request->episode_duration ?? [];

                for ($i = 0; $i < count($episodes); $i++) {
                    if (isset($episodes[$i]) && isset($pathNames[$i]) && isset($urls[$i])) {
                        AnimeDownloadLink::create([
                            'anime_id' => $anime->id,
                            'episode' => $episodes[$i],
                            'path_name' => $pathNames[$i],
                            'url' => $urls[$i],
                            'video_format' => $videoFormats[$i] ?? null,
                            'episode_duration' => $episodeDurations[$i] ?? null,
                        ]);
                    }
                }
            }

            // Commit transaksi
            DB::commit();

            return redirect()->route('admin.anime.manager')
                ->with('success', 'Anime berhasil diperbarui!');

        } catch (\Exception $e) {
            // Rollback transaksi jika terjadi error
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus anime
     */
    public function destroy($id)
    {
        try {
            // Mulai transaksi database
            DB::beginTransaction();

            $anime = AnimeManagement::findOrFail($id);

            // Hapus thumbnail jika ada
            if ($anime->thumbnail && File::exists(public_path($anime->thumbnail))) {
                File::delete(public_path($anime->thumbnail));

                // Hapus direktori thumbnail jika ada
                $thumbnailDir = public_path('images/anime/thumbnail/' . $anime->id);
                if (File::isDirectory($thumbnailDir)) {
                    File::deleteDirectory($thumbnailDir);
                }
            }

            // Hapus jalur download
            $anime->downloadLinks()->delete();

            // Hapus relasi dengan kategori
            $anime->categories()->detach();

            // Hapus anime
            $anime->delete();

            // Commit transaksi
            DB::commit();

            return redirect()->route('admin.anime.manager')
                ->with('success', 'Anime berhasil dihapus!');

        } catch (\Exception $e) {
            // Rollback transaksi jika terjadi error
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
