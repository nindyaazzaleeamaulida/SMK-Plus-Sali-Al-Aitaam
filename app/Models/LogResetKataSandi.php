<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogResetKataSandi extends Model
{
    protected $table = 'log_reset_kata_sandi';

    public $timestamps = false;

    protected $fillable = [
        'admin_id',
        'user_id',
        'direset_pada',
    ];

    protected function casts(): array
    {
        return [
            'direset_pada' => 'datetime',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
