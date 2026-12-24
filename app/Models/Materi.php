<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Materi extends Model
{
    use SoftDeletes;

    protected $table = 'materi';

    protected $fillable = [
        'penugasan_guru_id',
        'judul',
        'isi_teks',
        'jenis_lampiran',
        'berkas_pdf',
        'url_tautan',
    ];

    public function penugasanGuru(): BelongsTo
    {
        return $this->belongsTo(PenugasanGuru::class, 'penugasan_guru_id');
    }

    public function penyelesaian(): HasMany
    {
        return $this->hasMany(PenyelesaianMateri::class, 'materi_id');
    }
}
