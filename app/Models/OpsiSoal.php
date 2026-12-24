<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpsiSoal extends Model
{
    protected $table = 'opsi_soal';

    public $timestamps = false;

    protected $fillable = [
        'soal_id',
        'teks',
        'benar',
    ];

    protected function casts(): array
    {
        return [
            'benar' => 'boolean',
        ];
    }

    public function soal(): BelongsTo
    {
        return $this->belongsTo(Soal::class, 'soal_id');
    }
}
