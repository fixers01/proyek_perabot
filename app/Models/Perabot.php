<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Perabot extends Model
{
    protected $fillable = [
        'gambar',
        'nama_perabot',
        'bahan',
        'ukuran',
        'harga',
        'keterangan',
    ];

    public function galleries(): BelongsToMany
    {
        return $this->belongsToMany(Gallery::class, 'gallery_perabot');
    }
}
