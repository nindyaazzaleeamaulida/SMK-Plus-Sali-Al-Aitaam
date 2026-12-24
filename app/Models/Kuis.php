<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kuis extends Model
{
    protected $table = 'kuis';

    protected $fillable = [
        'penugasan_guru_id',
        'judul',
        'durasi',
        'mulai_pada',
        'berakhir_pada',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'mulai_pada' => 'datetime',
            'berakhir_pada' => 'datetime',
        ];
    }

    public function penugasanGuru(): BelongsTo
    {
        return $this->belongsTo(PenugasanGuru::class, 'penugasan_guru_id');
    }

    public function kuisSoal(): HasMany
    {
        return $this->hasMany(KuisSoal::class, 'kuis_id');
    }

    public function percobaan(): HasMany
    {
        return $this->hasMany(PercobaanKuis::class, 'kuis_id');
    }
}
