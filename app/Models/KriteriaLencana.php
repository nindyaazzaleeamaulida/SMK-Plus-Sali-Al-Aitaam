<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KriteriaLencana extends Model
{
    protected $table = 'kriteria_lencana';

    public $timestamps = false;

    protected $fillable = [
        'konfigurasi_id',
        'lencana_id',
        'jenis_kriteria',
        'nilai_minimal',
    ];

    public function konfigurasi(): BelongsTo
    {
        return $this->belongsTo(KonfigurasiGamifikasi::class, 'konfigurasi_id');
    }

    public function lencana(): BelongsTo
    {
        return $this->belongsTo(Lencana::class, 'lencana_id');
    }
}
