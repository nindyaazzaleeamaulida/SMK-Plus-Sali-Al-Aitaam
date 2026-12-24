<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPoin extends Model
{
    protected $table = 'riwayat_poin';

    public $timestamps = false;

    protected $fillable = [
        'siswa_id',
        'konfigurasi_id',
        'semester_id',
        'jenis_aktivitas',
        'referensi_tipe',
        'referensi_id',
        'poin',
        'diperoleh_pada',
    ];

    protected function casts(): array
    {
        return [
            'diperoleh_pada' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function konfigurasi(): BelongsTo
    {
        return $this->belongsTo(KonfigurasiGamifikasi::class, 'konfigurasi_id');
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }
}
