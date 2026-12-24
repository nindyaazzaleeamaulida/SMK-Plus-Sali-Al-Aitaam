<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JawabanKuis extends Model
{
    protected $table = 'jawaban_kuis';

    public $timestamps = false;

    protected $fillable = [
        'percobaan_id',
        'soal_id',
        'jawaban',
        'benar',
    ];

    protected function casts(): array
    {
        return [
            'benar' => 'boolean',
        ];
    }

    public function percobaan(): BelongsTo
    {
        return $this->belongsTo(PercobaanKuis::class, 'percobaan_id');
    }

    public function soal(): BelongsTo
    {
        return $this->belongsTo(Soal::class, 'soal_id');
    }
}
