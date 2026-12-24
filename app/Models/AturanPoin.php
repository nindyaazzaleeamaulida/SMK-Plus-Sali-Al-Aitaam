<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AturanPoin extends Model
{
    protected $table = 'aturan_poin';

    public $timestamps = false;

    protected $fillable = [
        'konfigurasi_id',
        'poin',
        'skor_min',
        'skor_maks',
    ];

    protected function casts(): array
    {
        return [
            'skor_min' => 'decimal:2',
            'skor_maks' => 'decimal:2',
        ];
    }

    public function konfigurasi(): BelongsTo
    {
        return $this->belongsTo(KonfigurasiGamifikasi::class, 'konfigurasi_id');
    }
}
