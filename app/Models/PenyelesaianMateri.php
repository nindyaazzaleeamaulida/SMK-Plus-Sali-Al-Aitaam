<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenyelesaianMateri extends Model
{
    protected $table = 'penyelesaian_materi';

    public $timestamps = false;

    protected $fillable = [
        'materi_id',
        'siswa_id',
        'diselesaikan_pada',
    ];

    protected function casts(): array
    {
        return [
            'diselesaikan_pada' => 'datetime',
        ];
    }

    public function materi(): BelongsTo
    {
        return $this->belongsTo(Materi::class, 'materi_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}
