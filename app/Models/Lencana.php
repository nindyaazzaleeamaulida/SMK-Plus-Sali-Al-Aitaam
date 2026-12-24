<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lencana extends Model
{
    protected $table = 'lencana';

    protected $fillable = [
        'nama',
        'deskripsi',
        'ikon',
    ];

    public function kriteria(): HasMany
    {
        return $this->hasMany(KriteriaLencana::class, 'lencana_id');
    }

    public function perolehan(): HasMany
    {
        return $this->hasMany(PerolehanLencana::class, 'lencana_id');
    }
}
