<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KodeOtp extends Model
{
    protected $table = 'kode_otp';

    protected $fillable = [
        'user_id',
        'email_tujuan',
        'kode_hash',
        'tujuan',
        'kedaluwarsa_pada',
        'jumlah_percobaan',
        'dipakai_pada',
    ];

    protected function casts(): array
    {
        return [
            'kedaluwarsa_pada' => 'datetime',
            'dipakai_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
