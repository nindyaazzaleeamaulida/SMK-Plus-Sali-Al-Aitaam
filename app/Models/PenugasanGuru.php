<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PenugasanGuru extends Model
{
    protected $table = 'penugasan_guru';

    protected $fillable = [
        'guru_id',
        'kelas_id',
        'mata_pelajaran_id',
        'semester_id',
        'status',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }

    public function materi(): HasMany
    {
        return $this->hasMany(Materi::class, 'penugasan_guru_id');
    }

    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class, 'penugasan_guru_id');
    }

    public function kuis(): HasMany
    {
        return $this->hasMany(Kuis::class, 'penugasan_guru_id');
    }

    public function bobotNilai(): HasOne
    {
        return $this->hasOne(BobotNilai::class, 'penugasan_guru_id');
    }

    public function nilaiAkhir(): HasMany
    {
        return $this->hasMany(NilaiAkhir::class, 'penugasan_guru_id');
    }
}
