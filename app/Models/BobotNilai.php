<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BobotNilai extends Model
{
    protected $table = 'bobot_nilai';

    protected $fillable = [
        'penugasan_guru_id',
        'bobot_tugas',
        'bobot_kuis',
    ];

    protected function casts(): array
    {
        return [
            'bobot_tugas' => 'decimal:2',
            'bobot_kuis' => 'decimal:2',
        ];
    }

    public function penugasanGuru(): BelongsTo
    {
        return $this->belongsTo(PenugasanGuru::class, 'penugasan_guru_id');
    }
}
