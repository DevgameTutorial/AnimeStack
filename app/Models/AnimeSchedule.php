<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnimeSchedule extends Model
{
    /**
     * Nama tabel yang terkait dengan model.
     *
     * @var string
     */
    protected $table = 'anime_schedule';

    /**
     * Atribut yang dapat diisi.
     *
     * @var array
     */
    protected $fillable = [
        'anime_id',
        'day',
        'position',
    ];

    /**
     * Mendapatkan anime yang terkait dengan jadwal ini.
     */
    public function anime(): BelongsTo
    {
        return $this->belongsTo(AnimeManagement::class, 'anime_id');
    }
}
