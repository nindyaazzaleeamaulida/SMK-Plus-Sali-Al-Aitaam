<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const PERAN_ADMIN = 'admin';
    public const PERAN_GURU = 'guru';
    public const PERAN_SISWA = 'siswa';

    protected $table = 'users';

    protected $fillable = [
        'peran',
        'identitas_login',
        'nama',
        'kata_sandi',
        'status_akun',
        'wajib_ganti_sandi',
        'email_pemulihan',
        'email_terverifikasi_pada',
        'foto_profil',
    ];

    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'kata_sandi' => 'hashed',
            'wajib_ganti_sandi' => 'boolean',
            'email_terverifikasi_pada' => 'datetime',
        ];
    }

    /** Kolom kata sandi memakai nama Indonesia sesuai skema relasi. */
    public function getAuthPasswordName(): string
    {
        return 'kata_sandi';
    }

    public function getAuthPassword(): string
    {
        return $this->kata_sandi;
    }

    /** Laravel memakai email untuk notifikasi: arahkan ke email pemulihan. */
    public function routeNotificationForMail(): ?string
    {
        return $this->email_pemulihan;
    }

    public function isAdmin(): bool
    {
        return $this->peran === self::PERAN_ADMIN;
    }

    public function isGuru(): bool
    {
        return $this->peran === self::PERAN_GURU;
    }

    public function isSiswa(): bool
    {
        return $this->peran === self::PERAN_SISWA;
    }

    public function isAktif(): bool
    {
        return $this->status_akun === 'aktif';
    }

    public function emailTerverifikasi(): bool
    {
        return $this->email_pemulihan !== null && $this->email_terverifikasi_pada !== null;
    }

    public function scopePeran(Builder $q, string $peran): Builder
    {
        return $q->where('peran', $peran);
    }

    public function inisial(): string
    {
        $kata = preg_split('/\s+/', trim($this->nama));

        return strtoupper(mb_substr($kata[0] ?? '', 0, 1).mb_substr($kata[1] ?? '', 0, 1));
    }

    public function kodeOtp(): HasMany
    {
        return $this->hasMany(KodeOtp::class, 'user_id');
    }

    public function penempatan(): HasMany
    {
        return $this->hasMany(PenempatanSiswa::class, 'siswa_id');
    }

    public function penugasan(): HasMany
    {
        return $this->hasMany(PenugasanGuru::class, 'guru_id');
    }

    public function waliKelas(): HasMany
    {
        return $this->hasMany(WaliKelas::class, 'guru_id');
    }

    public function riwayatPoin(): HasMany
    {
        return $this->hasMany(RiwayatPoin::class, 'siswa_id');
    }

    public function perolehanLencana(): HasMany
    {
        return $this->hasMany(PerolehanLencana::class, 'siswa_id');
    }

    public function statusBacaPengumuman(): HasMany
    {
        return $this->hasMany(StatusBacaPengumuman::class, 'user_id');
    }

    /** Penempatan siswa pada tahun ajaran aktif. */
    public function penempatanAktif(): ?PenempatanSiswa
    {
        $ta = TahunAjaran::where('status_aktif', true)->first();

        return $ta ? $this->penempatan()->with('kelas')->where('tahun_ajaran_id', $ta->id)->first() : null;
    }

    /** Kelas yang diwalikan guru pada tahun ajaran aktif. */
    public function kelasWalian(): ?WaliKelas
    {
        $ta = TahunAjaran::where('status_aktif', true)->first();

        return $ta ? $this->waliKelas()->with('kelas')->where('tahun_ajaran_id', $ta->id)->first() : null;
    }
}
