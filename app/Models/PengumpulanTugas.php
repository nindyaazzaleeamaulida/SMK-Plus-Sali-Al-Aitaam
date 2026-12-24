<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PengumpulanTugas extends Model
{
    protected $table = 'pengumpulan_tugas';

    public $timestamps = false;

    protected $fillable = [
        'tugas_id',
        'siswa_id',
        'jawaban_teks',
        'berkas',
        'dikumpulkan_pertama_pada',
        'dikumpulkan_pada',
        'status_pengumpulan',
    ];

    protected function casts(): array
    {
        return [
            'dikumpulkan_pertama_pada' => 'datetime',
            'dikumpulkan_pada' => 'datetime',
        ];
    }

    public function tugas(): BelongsTo
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function penilaian(): HasOne
    {
        return $this->hasOne(PenilaianTugas::class, 'pengumpulan_id');
    }
}
