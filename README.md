# LMS SMK Plus Sali Al-Aitaam

Learning Management System berbasis web dengan gamifikasi untuk SMK Plus Sali Al-Aitaam.
Proyek Tugas Akhir D3 Sistem Informasi, Telkom University.

| Modul | Lingkup | Penanggung jawab | Branch |
|---|---|---|---|
| Modul 1 | Manajemen Sistem dan Data Sekolah (akun, data akademik, pengumuman, gamifikasi) | Nindya Azzaleea Maulida | `modul-1` |
| Modul 2 | Materi dan Pengelolaan Tugas | Syahrul Mubarrok | `modul-2` |
| Modul 3 | Evaluasi (bank soal, kuis, bobot dan rekap nilai, peringkat) | Jihan Syahla Hafizhah | `modul-3` |

Teknologi: Laravel 12, PHP 8.2 ke atas, MySQL 8 atau MariaDB 10.6 ke atas, Blade, Tailwind CSS 4 lewat Vite.

## Memasang di komputer sendiri (Laragon atau XAMPP)

Prasyarat: PHP 8.2+, Composer, Node.js 20+, MySQL/MariaDB.

```bash
git clone <alamat-repository> lms
cd lms
git checkout modul-1        # atau modul-2 / modul-3 sesuai modul Anda
composer install
npm install
cp .env.example .env        # di Windows: copy .env.example .env
php artisan key:generate
```

Buat basis data `lms_sali` di phpMyAdmin atau HeidiSQL, lalu sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env`.
Bawaan Laragon dan XAMPP adalah `root` tanpa kata sandi.

```bash
php artisan migrate --seed
php artisan storage:link
npm run build               # atau `npm run dev` selama mengembangkan tampilan
php artisan serve
```

Buka http://127.0.0.1:8000. Di Laragon, bisa juga lewat `http://lms.test` bila folder diletakkan di `C:\laragon\www\lms`.

Untuk menjalankan tes, buat juga basis data kosong `lms_sali_test`, lalu jalankan `php artisan test`.

## Akun contoh

Semua akun contoh memakai kata sandi `password`. Nama dan nomor induk fiktif.

| Peran | Login | Nama | Catatan |
|---|---|---|---|
| Admin | `admin` | Admin Sekolah | |
| Guru | `GR-017` | Ahmad Fauzi | Mengampu AIJ (XI TJKT 1) dan KJD (X TJKT 1), wali kelas XI TJKT 1 |
| Guru | `GR-021` | Rina Kartika | Mengampu Bahasa Indonesia (XI TJKT 1) |
| Guru | `GR-030` | Dedi Kurniawan | Wajib ganti kata sandi saat login pertama |
| Siswa | `0081234567` | Siti Rahmawati | XI TJKT 1 |
| Siswa | `0095678901` | Nabila Putri Azzahra | X TJKT 1, wajib ganti kata sandi |

## Aturan kerja branch

- `main` hanya berisi **fondasi bersama**: 32 migrasi, model beserta relasinya, login, layout, middleware peran, dan seeder dasar. Perubahan pada fondasi dibicarakan bertiga dulu.
- Setiap modul bekerja di branch-nya sendiri dan bercabang dari `main`.
- Penggabungan ke `main` lewat Pull Request yang direview minimal satu anggota lain.
- Sebelum mulai bekerja, ambil perubahan terbaru dari main: `git checkout modul-x && git merge main`.

Supaya tiga branch tidak saling bentrok saat digabung, setiap modul **menambah file sendiri** dan tidak mengubah file bersama:

| Kebutuhan | Tempat di modul Anda |
|---|---|
| Rute | `routes/modul1.php`, `routes/modul2.php`, `routes/modul3.php` (dimuat otomatis oleh `routes/web.php`) |
| Controller | `app/Http/Controllers/Modul1/...`, `Modul2/...`, `Modul3/...` |
| Tampilan | `resources/views/modul1/...`, `modul2/...`, `modul3/...` |
| Data contoh | `database/seeders/Modul1Seeder.php` dan seterusnya (dipanggil otomatis oleh `DatabaseSeeder`) |
| Notifikasi lonceng | `App\Support\Notifikasi::daftarkan(...)` di `app/Providers/Modul1ServiceProvider.php` dan seterusnya (didaftarkan otomatis) |
| Tes | `tests/Feature/Modul1/...` dan seterusnya |

Menu samping sudah berisi semua menu ketiga modul (`config/menu.php`). Menu yang rutenya belum ada tampil dengan label **Segera**, dan otomatis aktif setelah rute modulnya ada.

### Nama rute yang sudah dipakai menu

- Modul 1: `admin.dashboard`, `admin.akun.index`, `admin.tahun-ajaran.index`, `admin.master.index`, `admin.penempatan.index`, `admin.penugasan.index`, `admin.wali-kelas.index`, `admin.pengumuman.index`, `admin.gamifikasi.index`, `admin.lencana.index`, `pengumuman.index`, `profil.show`, `sandi.awal`, `sandi.lupa`
- Modul 2: `guru.dashboard`, `guru.materi.index`, `guru.tugas.index`, `siswa.dashboard`, `siswa.materi.index`, `siswa.tugas.index`
- Modul 3: `guru.soal.index`, `guru.kuis.index`, `guru.bobot.index`, `guru.rekap.index`, `guru.peringkat.index`, `wali.dashboard`, `wali.rekap`, `wali.status-tugas`, `siswa.kuis.index`, `siswa.nilai.index`, `siswa.poin.index`, `siswa.peringkat.index`

## Struktur basis data

32 tabel sesuai Skema Relasi Bab III. Selain itu ada tabel bawaan Laravel untuk sesi, cache, dan antrean (`sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`).

Penyesuaian teknis yang tidak mengubah skema relasi:
- Kolom `created_at` dan `updated_at` pada tabel master dan transaksi utama, serta `remember_token` pada `users` untuk fitur "Ingat saya".
- `deleted_at` pada `materi` supaya catatan penyelesaian dan poin tetap tersimpan saat materi dihapus.
- Indeks unik untuk aturan bisnis, misalnya satu percobaan kuis per siswa dan satu poin per aktivitas.
