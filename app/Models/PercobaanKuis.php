<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PercobaanKuis extends Model
{
    protected $table = 'percobaan_kuis';

    public $timestamps = false;

    protected $fillable = [
        'kuis_id',
        'siswa_id',
        'mulai_pada',
        'selesai_pada',
        'skor',
    ];

    protected function casts(): array
    {
        return [
            'mulai_pada' => 'datetime',
            'selesai_pada' => 'datetime',
            'skor' => 'decimal:2',
        ];
    }

    public function kuis(): BelongsTo
    {
        return $this->belongsTo(Kuis::class, 'kuis_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function jawaban(): HasMany
    {
        return $this->hasMany(JawabanKuis::class, 'percobaan_id');
    }
}
