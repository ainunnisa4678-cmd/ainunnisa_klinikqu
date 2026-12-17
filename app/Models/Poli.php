<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poli extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_poli',
        'deskripsi',
    ];

    public function dokters(): HasMany
    {
        return $this->hasMany(Dokter::class);
    }
}
