<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnimeManagement extends Model
{
    protected $table = 'anime_management';

    protected $fillable = [
        'title',
        'alternative_title',
        'producer',
        'studio',
        'thumbnail',
        'total_episodes',
        'status_ongoing',
        'rating',
        'synopsis',
    ];

    /**
     * Relasi many-to-many dengan AnimeCategory
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(AnimeCategory::class, 'anime_management_category_relation', 'anime_id', 'category_id');
    }

    /**
     * Relasi one-to-many dengan AnimeDownloadLink
     */
    public function downloadLinks(): HasMany
    {
        return $this->hasMany(AnimeDownloadLink::class, 'anime_id');
    }

    /**
     * Accessor untuk mendapatkan status dalam Bahasa Indonesia
     *
     * @return string
     */
    public function getIndonesiaStatusAttribute(): string
    {
        if (empty($this->status_ongoing)) {
            // Jika status_ongoing kosong, gunakan jumlah episode
            return ($this->downloadLinks()->count() >= $this->total_episodes)
                ? 'Selesai' : 'Sedang Berlangsung';
        }

        $status_ongoing_lower = strtolower($this->status_ongoing);

        if (str_contains($status_ongoing_lower, 'complete') ||
            str_contains($status_ongoing_lower, 'selesai')) {
            return 'Selesai';
        } elseif (str_contains($status_ongoing_lower, 'ongoing') ||
                 str_contains($status_ongoing_lower, 'on going') ||
                 str_contains($status_ongoing_lower, 'berlangsung')) {
            return 'Sedang Berlangsung';
        }

        // Default jika tidak ada yang cocok
        return 'Sedang Berlangsung';
    }
}
