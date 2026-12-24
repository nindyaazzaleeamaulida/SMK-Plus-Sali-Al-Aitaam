<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerolehanLencana extends Model
{
    protected $table = 'perolehan_lencana';

    public $timestamps = false;

    protected $fillable = [
        'siswa_id',
        'lencana_id',
        'kriteria_lencana_id',
        'referensi_tipe',
        'referensi_id',
        'diperoleh_pada',
    ];

    protected function casts(): array
    {
        return [
            'diperoleh_pada' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function lencana(): BelongsTo
    {
        return $this->belongsTo(Lencana::class, 'lencana_id');
    }

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(KriteriaLencana::class, 'kriteria_lencana_id');
    }
}
