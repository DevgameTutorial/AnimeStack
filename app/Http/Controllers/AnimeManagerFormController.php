<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnimeManagement;
use App\Models\AnimeCategory;
use App\Models\AnimeDownloadLink;
use App\Models\AnimeManagementCategoryRelation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class AnimeManagerFormController extends Controller
{
    /**
     * Menampilkan form tambah anime
     */
    public function create(Request $request)
    {
        // Jika ada ID yang diteruskan, berarti ini adalah mode edit
        $anime = null;

        if ($request->has('id')) {
            $anime = AnimeManagement::with(['categories', 'downloadLinks'])->find($request->id);
        }

        // Mengambil semua kategori dari database
        $categories = AnimeCategory::all();

        return view('admin-layouts.anime-manager-form', compact('anime', 'categories'));
    }

    /**
     * Menyimpan data anime ke database
     */
    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'alternative_title' => 'nullable|string|max:255',
            'producer' => 'nullable|string|max:255',
            'studio' => 'nullable|string|max:255',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'total_episodes' => 'required|integer|min:1',
            'status_ongoing' => 'required|string|in:sedang berlangsung,selesai',
            'rating' => 'required|numeric|between:0,10',
            'synopsis' => 'required|string',
            'categories' => 'required|array|min:1',
            'episode_path' => 'required|array|min:1',
            'path_name' => 'required|array|min:1',
            'path_url' => 'required|array|min:1',
            'video_format' => 'nullable|array',
            'episode_duration' => 'nullable|array',
        ]);

        try {
            // Mulai transaksi database
            DB::beginTransaction();

            // Simpan data anime tanpa thumbnail terlebih dahulu
            $anime = AnimeManagement::create([
                'title' => $request->title,
                'alternative_title' => $request->alternative_title,
                'producer' => $request->producer,
                'studio' => $request->studio,
                'thumbnail' => null, // Sementara null, akan diupdate setelah upload
                'total_episodes' => $request->total_episodes,
                'status_ongoing' => $request->status_ongoing,
                'rating' => $request->rating,
                'synopsis' => $request->synopsis,
            ]);

            // Upload thumbnail
            $thumbnailPath = null;
            if ($request->hasFile('thumbnail')) {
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
                $anime->update(['thumbnail' => $thumbnailPath]);
            }

            // Simpan kategori
            if ($request->has('categories')) {
                foreach ($request->categories as $categoryName) {
                    // Cari atau buat kategori jika belum ada
                    $category = AnimeCategory::firstOrCreate(
                        ['category_name' => $categoryName]
                    );

                    // Attach kategori ke anime
                    $anime->categories()->attach($category->id);
                }
            }

            // Simpan jalur download
            if ($request->has('episode_path') && $request->has('path_name') && $request->has('path_url')) {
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

            // Redirect dengan pesan sukses
            return redirect()->route('admin.anime.manager')
                ->with('success', 'Anime berhasil ditambahkan!');

        } catch (\Exception $e) {
            // Rollback transaksi jika terjadi error
            DB::rollBack();

            // Hapus file thumbnail jika sudah terupload
            if (isset($thumbnailPath) && File::exists(public_path($thumbnailPath))) {
                File::delete(public_path($thumbnailPath));
            }

            // Redirect dengan pesan error
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menambahkan kategori baru
     */
    public function storeCategory(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'category_name' => 'required|string|max:255|unique:anime_category,category_name',
        ]);

        try {
            // Simpan kategori baru
            $category = AnimeCategory::create([
                'category_name' => $request->category_name,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil ditambahkan!',
                'category' => $category
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menghapus kategori
     */
    public function destroyCategory($id)
    {
        try {
            // Cari kategori
            $category = AnimeCategory::findOrFail($id);

            // Cek apakah kategori memiliki relasi dengan anime
            $relatedAnimes = AnimeManagementCategoryRelation::where('category_id', $id)
                ->join('anime_management', 'anime_management_category_relation.anime_id', '=', 'anime_management.id')
                ->select('anime_management.id', 'anime_management.title')
                ->get();

            // Jika kategori memiliki relasi, tampilkan peringatan
            if ($relatedAnimes->count() > 0) {
                $animeList = $relatedAnimes->pluck('title')->toArray();

                return response()->json([
                    'success' => false,
                    'message' => 'Kategori tidak dapat dihapus karena masih terhubung dengan anime lain!',
                    'related_animes' => $animeList
                ], 400);
            }

            // Hapus kategori jika tidak memiliki relasi
            $category->delete();

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mendapatkan semua kategori
     */
    public function getCategories()
    {
        $categories = AnimeCategory::all();

        return response()->json([
            'success' => true,
            'categories' => $categories
        ]);
    }
}
