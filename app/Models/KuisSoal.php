<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KuisSoal extends Model
{
    protected $table = 'kuis_soal';

    public $timestamps = false;

    protected $fillable = [
        'kuis_id',
        'soal_id',
        'urutan',
    ];

    public function kuis(): BelongsTo
    {
        return $this->belongsTo(Kuis::class, 'kuis_id');
    }

    public function soal(): BelongsTo
    {
        return $this->belongsTo(Soal::class, 'soal_id');
    }
}
