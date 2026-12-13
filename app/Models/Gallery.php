<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'judul',
        'gambar',
        'keterangan',
    ];

    public function perabot(): BelongsToMany
    {
        return $this->belongsToMany(Perabot::class, 'gallery_perabot');
    }
}
