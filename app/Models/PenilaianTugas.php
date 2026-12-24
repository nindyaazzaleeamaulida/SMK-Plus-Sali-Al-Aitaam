<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenilaianTugas extends Model
{
    protected $table = 'penilaian_tugas';

    public $timestamps = false;

    protected $fillable = [
        'pengumpulan_id',
        'dinilai_oleh',
        'nilai',
        'umpan_balik',
        'dinilai_pada',
    ];

    protected function casts(): array
    {
        return [
            'nilai' => 'decimal:2',
            'dinilai_pada' => 'datetime',
        ];
    }

    public function pengumpulan(): BelongsTo
    {
        return $this->belongsTo(PengumpulanTugas::class, 'pengumpulan_id');
    }

    public function penilai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dinilai_oleh');
    }
}
