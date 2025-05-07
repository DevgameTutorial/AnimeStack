<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnimeDownloadLink extends Model
{
    protected $table = 'anime_download_link';

    protected $fillable = [
        'anime_id',
        'episode',
        'path_name',
        'url',
        'video_format',
        'episode_duration',
    ];

    /**
     * Relasi dengan AnimeManagement
     */
    public function anime(): BelongsTo
    {
        return $this->belongsTo(AnimeManagement::class, 'anime_id');
    }
}
