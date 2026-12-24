# Modul 1: Manajemen Sistem dan Data Sekolah

Penanggung jawab: Nindya Azzaleea Maulida. Branch: `modul-1`.

## Fitur

| Fitur | Rute utama | Peran |
|---|---|---|
| Ganti kata sandi awal (wajib saat login pertama) | `sandi.awal` | Semua |
| Lupa kata sandi lewat kode OTP ke email pemulihan | `sandi.lupa` | Semua |
| Profil, ubah kata sandi, daftar dan verifikasi email pemulihan | `profil.show` | Semua |
| Pengumuman beserta status baca dan notifikasi lonceng | `pengumuman.index` | Guru, siswa |
| Dashboard admin | `admin.dashboard` | Admin |
| Manajemen akun: tambah, ubah, aktif/nonaktif, reset sandi | `admin.akun.index` | Admin |
| Impor akun dari Excel/CSV | `admin.akun.impor.create` | Admin |
| Cetak kartu akun | `admin.akun.kartu.create` | Admin |
| Tahun ajaran dan semester | `admin.tahun-ajaran.index` | Admin |
| Jurusan, kelas, mata pelajaran | `admin.master.index` | Admin |
| Penempatan siswa dan kenaikan kelas | `admin.penempatan.index` | Admin |
| Penugasan guru | `admin.penugasan.index` | Admin |
| Wali kelas | `admin.wali-kelas.index` | Admin |
| Kelola pengumuman | `admin.pengumuman.index` | Admin |
| Konfigurasi poin gamifikasi | `admin.gamifikasi.index` | Admin |
| Lencana dan kriteria | `admin.lencana.index` | Admin |

## Untuk Modul 2 dan Modul 3: memberi poin

Panggil `App\Services\GamifikasiService`. Poin dihitung dari konfigurasi yang sedang aktif, dan satu aktivitas hanya memberi poin sekali.

```php
use App\Services\GamifikasiService;

// Modul 2: siswa menandai materi selesai
app(GamifikasiService::class)->catatPoin($siswa, 'materi', 'materi', $materi->id);

// Modul 2: pengumpulan tugas tepat waktu (jangan dipanggil bila terlambat)
app(GamifikasiService::class)->catatPoin($siswa, 'tugas', 'pengumpulan_tugas', $pengumpulan->id);

// Modul 3: kuis selesai, poin sesuai rentang skor
app(GamifikasiService::class)->catatPoin($siswa, 'kuis', 'percobaan_kuis', $percobaan->id, $skor);
```

`catatPoin` mengembalikan `RiwayatPoin` (lihat kolom `poin`) atau `null` bila tidak ada konfigurasi aktif. Lencana diperiksa otomatis.

Fungsi lain untuk Modul 3:
- `totalPoin($siswa, $semesterId = null)`: total poin siswa pada semester (bawaan: semester aktif).
- `peringkatKelas($kelasId, $tahunAjaranId, $semesterId)`: daftar peringkat poin satu kelas.

## Menambah notifikasi lonceng dari modul lain

```php
// app/Providers/Modul2ServiceProvider.php, di dalam boot()
\App\Support\Notifikasi::daftarkan(fn (\App\Models\User $user) => [
    ['judul' => 'Tenggat 2 hari lagi: '.$tugas->judul, 'keterangan' => '...', 'url' => route('siswa.tugas.show', $tugas), 'baru' => true],
]);
```

## Email OTP

Bawaan `.env` adalah `MAIL_MAILER=log`, jadi email OTP ditulis ke `storage/logs/laravel.log` dan tidak benar-benar terkirim. Ini cukup untuk pengembangan. Untuk mengirim email sungguhan lewat Gmail, isi `.env`:

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=akun.lms.sekolah@gmail.com
MAIL_PASSWORD=sandi-aplikasi-16-karakter
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=akun.lms.sekolah@gmail.com
MAIL_FROM_NAME="LMS SMK Plus Sali Al-Aitaam"
```

`MAIL_PASSWORD` diisi App Password dari pengaturan keamanan Google, bukan kata sandi Gmail biasa.

## Keputusan rancangan

- Kode OTP 6 digit, berlaku 5 menit, maksimal 3 kali salah, disimpan dalam bentuk hash.
- Kata sandi baru minimal 8 karakter dan berisi huruf serta angka.
- Kata sandi disimpan dalam bentuk hash, sehingga kartu akun hanya bisa memuat kata sandi asli sesaat setelah akun dibuat, diimpor, atau direset. Cetak ulang kartu membuat kata sandi sementara baru.
- Impor akun bersifat semua atau tidak sama sekali: bila satu baris salah, tidak ada yang disimpan.
- Data master tidak dihapus, hanya dinonaktifkan, supaya riwayat tetap utuh.
- Konfigurasi poin baru tersimpan sebagai draft. Konfigurasi aktif yang periodenya lewat otomatis menjadi expired.
- Mengubah pengumuman yang sudah terbit menandainya belum dibaca lagi bagi semua pengguna.
