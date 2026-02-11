<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Klasifikasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'prefix',
    ];

    public function surat(): HasMany
    {
        return $this->hasMany(Surat::class);
    }
}
