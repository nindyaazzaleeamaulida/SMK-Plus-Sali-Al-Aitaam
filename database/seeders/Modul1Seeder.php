<?php

namespace Database\Seeders;

use App\Models\KonfigurasiGamifikasi;
use App\Models\Lencana;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Data contoh Modul 1: konfigurasi poin, lencana, dan pengumuman. */
class Modul1Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('peran', 'admin')->first();
        $mulai = '2026-07-13';
        $akhir = '2026-12-31';

        $materi = KonfigurasiGamifikasi::create(['dibuat_oleh' => $admin->id, 'nama' => 'Poin materi semester ganjil', 'jenis_aktivitas' => 'materi', 'tanggal_mulai' => $mulai, 'tanggal_akhir' => $akhir, 'status' => 'aktif']);
        $materi->aturanPoin()->create(['poin' => 10]);

        $tugas = KonfigurasiGamifikasi::create(['dibuat_oleh' => $admin->id, 'nama' => 'Poin tugas tepat waktu semester ganjil', 'jenis_aktivitas' => 'tugas', 'tanggal_mulai' => $mulai, 'tanggal_akhir' => $akhir, 'status' => 'aktif']);
        $tugas->aturanPoin()->create(['poin' => 15]);

        $kuis = KonfigurasiGamifikasi::create(['dibuat_oleh' => $admin->id, 'nama' => 'Poin kuis semester ganjil', 'jenis_aktivitas' => 'kuis', 'tanggal_mulai' => $mulai, 'tanggal_akhir' => $akhir, 'status' => 'aktif']);
        $kuis->aturanPoin()->createMany([
            ['poin' => 30, 'skor_min' => 90, 'skor_maks' => 100],
            ['poin' => 20, 'skor_min' => 75, 'skor_maks' => 89.99],
            ['poin' => 10, 'skor_min' => 0, 'skor_maks' => 74.99],
        ]);

        foreach ([
            ['Rajin Membaca', 'Menyelesaikan 5 materi.', 'buku', $materi, 'jumlah_aktivitas', 5],
            ['Tepat Waktu', 'Mengumpulkan 5 tugas tepat waktu.', 'jam', $tugas, 'jumlah_aktivitas', 5],
            ['Konsisten', 'Mengumpulkan 10 tugas tepat waktu.', 'grafik', $tugas, 'jumlah_aktivitas', 10],
            ['Juara Kuis', 'Mengumpulkan 90 poin dari kuis.', 'bintang', $kuis, 'total_poin', 90],
        ] as [$nama, $deskripsi, $ikon, $konfigurasi, $jenis, $minimal]) {
            $l = Lencana::create(['nama' => $nama, 'deskripsi' => $deskripsi, 'ikon' => $ikon]);
            $l->kriteria()->create(['konfigurasi_id' => $konfigurasi->id, 'jenis_kriteria' => $jenis, 'nilai_minimal' => $minimal]);
        }

        Pengumuman::create(['dibuat_oleh' => $admin->id, 'judul' => 'Jadwal Penilaian Akhir Semester Ganjil', 'isi' => "Penilaian Akhir Semester Ganjil dilaksanakan 7 sampai 12 Desember 2026.\nJadwal per kelas dapat dilihat di papan pengumuman sekolah.", 'status' => 'dipublikasikan', 'dipublikasikan_pada' => now()->subDays(4), 'diperbarui_pada' => now()->subDays(2)]);
        Pengumuman::create(['dibuat_oleh' => $admin->id, 'judul' => 'Penggunaan Laboratorium Komputer untuk Kuis Daring', 'isi' => 'Kuis daring dapat dikerjakan di laboratorium komputer pada jam istirahat dengan pendampingan guru piket.', 'status' => 'dipublikasikan', 'dipublikasikan_pada' => now()->subDays(9)]);
        Pengumuman::create(['dibuat_oleh' => $admin->id, 'judul' => 'Libur Akhir Semester dan Pembagian Rapor', 'isi' => 'Rapor dibagikan 19 Desember 2026. Libur semester mulai 22 Desember 2026.', 'status' => 'draft']);
    }
}
