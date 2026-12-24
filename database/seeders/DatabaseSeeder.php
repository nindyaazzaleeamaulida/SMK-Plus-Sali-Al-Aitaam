<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PenempatanSiswa;
use App\Models\PenugasanGuru;
use App\Models\Semester;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Database\Seeder;

/**
 * Data contoh bersama untuk pengembangan dan uji coba.
 * Semua akun contoh memakai kata sandi: password
 * Nama dan nomor induk di sini fiktif.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $ta = TahunAjaran::create(['nama' => '2026/2027', 'tanggal_mulai' => '2026-07-13', 'tanggal_selesai' => '2027-06-30', 'status_aktif' => true]);
        $smt1 = Semester::create(['tahun_ajaran_id' => $ta->id, 'nomor' => 1, 'tanggal_mulai' => '2026-07-13', 'tanggal_selesai' => '2026-12-31', 'status_aktif' => true]);
        Semester::create(['tahun_ajaran_id' => $ta->id, 'nomor' => 2, 'tanggal_mulai' => '2027-01-04', 'tanggal_selesai' => '2027-06-30', 'status_aktif' => false]);

        $jurusan = collect([
            ['TJKT', 'Teknik Jaringan Komputer dan Telekomunikasi'],
            ['DKV', 'Desain Komunikasi Visual'],
            ['TKRO', 'Teknik Kendaraan Ringan Otomotif'],
            ['MPLB', 'Manajemen Perkantoran dan Layanan Bisnis'],
        ])->mapWithKeys(fn ($j) => [$j[0] => Jurusan::create(['kode' => $j[0], 'nama' => $j[1]])]);

        $kelas = collect();
        foreach ($jurusan as $kode => $j) {
            foreach (['X', 'XI', 'XII'] as $tingkat) {
                $kelas[$tingkat.' '.$kode.' 1'] = Kelas::create(['jurusan_id' => $j->id, 'tingkat' => $tingkat, 'nama' => $tingkat.' '.$kode.' 1']);
            }
        }

        $mapel = collect([
            ['AIJ', 'Administrasi Infrastruktur Jaringan'],
            ['KJD', 'Komputer dan Jaringan Dasar'],
            ['BIND', 'Bahasa Indonesia'],
            ['MTK', 'Matematika'],
            ['PAI', 'Pendidikan Agama Islam'],
            ['BING', 'Bahasa Inggris'],
        ])->mapWithKeys(fn ($m) => [$m[0] => MataPelajaran::create(['kode' => $m[0], 'nama' => $m[1]])]);

        $sandi = 'password';

        User::create(['peran' => 'admin', 'identitas_login' => 'admin', 'nama' => 'Admin Sekolah', 'kata_sandi' => $sandi, 'wajib_ganti_sandi' => false]);

        $ahmad = User::create(['peran' => 'guru', 'identitas_login' => 'GR-017', 'nama' => 'Ahmad Fauzi', 'kata_sandi' => $sandi, 'wajib_ganti_sandi' => false, 'email_pemulihan' => 'ahmad.fauzi@contoh.sch.id', 'email_terverifikasi_pada' => $now]);
        $rina = User::create(['peran' => 'guru', 'identitas_login' => 'GR-021', 'nama' => 'Rina Kartika', 'kata_sandi' => $sandi, 'wajib_ganti_sandi' => false]);
        $baru = User::create(['peran' => 'guru', 'identitas_login' => 'GR-030', 'nama' => 'Dedi Kurniawan', 'kata_sandi' => $sandi, 'wajib_ganti_sandi' => true]);

        // Penugasan guru semester ganjil
        PenugasanGuru::create(['guru_id' => $ahmad->id, 'kelas_id' => $kelas['XI TJKT 1']->id, 'mata_pelajaran_id' => $mapel['AIJ']->id, 'semester_id' => $smt1->id]);
        PenugasanGuru::create(['guru_id' => $ahmad->id, 'kelas_id' => $kelas['X TJKT 1']->id, 'mata_pelajaran_id' => $mapel['KJD']->id, 'semester_id' => $smt1->id]);
        PenugasanGuru::create(['guru_id' => $rina->id, 'kelas_id' => $kelas['XI TJKT 1']->id, 'mata_pelajaran_id' => $mapel['BIND']->id, 'semester_id' => $smt1->id]);

        WaliKelas::create(['guru_id' => $ahmad->id, 'kelas_id' => $kelas['XI TJKT 1']->id, 'tahun_ajaran_id' => $ta->id, 'ditetapkan_pada' => $now]);

        $siswa = [
            ['0081234567', 'Siti Rahmawati', 'XI TJKT 1', false],
            ['0081234501', 'Indah Permata Sari', 'XI TJKT 1', false],
            ['0081234533', 'Yoga Pratama', 'XI TJKT 1', false],
            ['0081234512', 'Agus Setiawan', 'XI TJKT 1', false],
            ['0081234588', 'Salsabila Nur', 'XI TJKT 1', false],
            ['0081234599', 'Reza Firmansyah', 'XI TJKT 1', true],
            ['0092345678', 'Muhammad Rizky Pratama', 'X TJKT 1', false],
            ['0095678901', 'Nabila Putri Azzahra', 'X TJKT 1', true],
        ];

        foreach ($siswa as [$nisn, $nama, $namaKelas, $wajibGanti]) {
            $u = User::create(['peran' => 'siswa', 'identitas_login' => $nisn, 'nama' => $nama, 'kata_sandi' => $sandi, 'wajib_ganti_sandi' => $wajibGanti]);
            PenempatanSiswa::create(['siswa_id' => $u->id, 'kelas_id' => $kelas[$namaKelas]->id, 'tahun_ajaran_id' => $ta->id, 'ditetapkan_pada' => $now]);
        }

        // Seeder tiap modul dijalankan bila ada di branch tersebut.
        foreach (['Modul1Seeder', 'Modul2Seeder', 'Modul3Seeder'] as $kelasSeeder) {
            if (class_exists($fqcn = __NAMESPACE__.'\\'.$kelasSeeder)) {
                $this->call($fqcn);
            }
        }
    }
}
