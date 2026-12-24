<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $fillable = [
        'dibuat_oleh',
        'judul',
        'isi',
        'status',
        'dipublikasikan_pada',
        'diperbarui_pada',
    ];

    protected function casts(): array
    {
        return [
            'dipublikasikan_pada' => 'datetime',
            'diperbarui_pada' => 'datetime',
        ];
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function statusBaca(): HasMany
    {
        return $this->hasMany(StatusBacaPengumuman::class, 'pengumuman_id');
    }
}
