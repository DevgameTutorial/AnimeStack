<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AnimeCategory extends Model
{
    protected $table = 'anime_category';

    protected $fillable = [
        'category_name',
    ];

    /**
     * Relasi many-to-many dengan AnimeManagement
     */
    public function animes(): BelongsToMany
    {
        return $this->belongsToMany(AnimeManagement::class, 'anime_management_category_relation', 'category_id', 'anime_id');
    }
}
