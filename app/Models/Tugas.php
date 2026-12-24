<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = [
        'penugasan_guru_id',
        'judul',
        'deskripsi',
        'ketentuan',
        'tenggat',
        'jenis_jawaban',
    ];

    protected function casts(): array
    {
        return [
            'tenggat' => 'datetime',
        ];
    }

    public function penugasanGuru(): BelongsTo
    {
        return $this->belongsTo(PenugasanGuru::class, 'penugasan_guru_id');
    }

    public function pengumpulan(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class, 'tugas_id');
    }
}
