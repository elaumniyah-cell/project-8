<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $fillable = [
        'nidn',
        'nama',
        'email',
        'alamat',
    ];

    public function matakuliah(): HasMany
    {
        return $this->hasMany(Matakuliah::class);
    }
}
