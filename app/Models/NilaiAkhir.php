<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiAkhir extends Model
{
    protected $table = 'nilai_akhir';

    public $timestamps = false;

    protected $fillable = [
        'penugasan_guru_id',
        'siswa_id',
        'nilai_tugas',
        'nilai_kuis',
        'nilai_akhir',
        'dihitung_pada',
    ];

    protected function casts(): array
    {
        return [
            'nilai_tugas' => 'decimal:2',
            'nilai_kuis' => 'decimal:2',
            'nilai_akhir' => 'decimal:2',
            'dihitung_pada' => 'datetime',
        ];
    }

    public function penugasanGuru(): BelongsTo
    {
        return $this->belongsTo(PenugasanGuru::class, 'penugasan_guru_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}
