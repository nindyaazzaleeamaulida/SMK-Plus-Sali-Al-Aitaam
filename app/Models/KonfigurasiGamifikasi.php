<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KonfigurasiGamifikasi extends Model
{
    protected $table = 'konfigurasi_gamifikasi';

    protected $fillable = [
        'dibuat_oleh',
        'nama',
        'jenis_aktivitas',
        'tanggal_mulai',
        'tanggal_akhir',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_akhir' => 'date',
        ];
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function aturanPoin(): HasMany
    {
        return $this->hasMany(AturanPoin::class, 'konfigurasi_id');
    }

    public function kriteriaLencana(): HasMany
    {
        return $this->hasMany(KriteriaLencana::class, 'konfigurasi_id');
    }

    public function riwayatPoin(): HasMany
    {
        return $this->hasMany(RiwayatPoin::class, 'konfigurasi_id');
    }
}
