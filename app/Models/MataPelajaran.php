<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'kode',
        'nama',
        'status',
    ];

    public function penugasanGuru(): HasMany
    {
        return $this->hasMany(PenugasanGuru::class, 'mata_pelajaran_id');
    }

    public function soal(): HasMany
    {
        return $this->hasMany(Soal::class, 'mata_pelajaran_id');
    }
}
