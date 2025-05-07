<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnimeManagementCategoryRelation extends Model
{
    protected $table = 'anime_management_category_relation';

    protected $fillable = [
        'anime_id',
        'category_id',
    ];

    /**
     * Relasi dengan AnimeManagement
     */
    public function anime(): BelongsTo
    {
        return $this->belongsTo(AnimeManagement::class, 'anime_id');
    }

    /**
     * Relasi dengan AnimeCategory
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(AnimeCategory::class, 'category_id');
    }
}
