<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $fillable = [
        'kategori_id', 
        'nama_alat', 
        'stok',
        'foto',
    ];

    public function kategori()
    {
        return $this->BelongsTo(Kategori::class);
    }
}
