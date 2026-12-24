<?php

/*
| Menu navigasi per peran. Item yang rutenya belum ada (modul belum digabung)
| tetap tampil dengan label "Segera", sehingga tiap branch modul cukup menambah rute.
| Kolom 'aktif' berisi pola nama rute untuk menandai menu yang sedang dibuka.
*/

return [
    'admin' => [
        ['grup' => null, 'item' => [
            ['label' => 'Dashboard', 'rute' => 'admin.dashboard', 'ikon' => 'rumah', 'aktif' => 'admin.dashboard'],
        ]],
        ['grup' => 'Pengguna', 'item' => [
            ['label' => 'Manajemen Akun', 'rute' => 'admin.akun.index', 'ikon' => 'pengguna', 'aktif' => 'admin.akun.*'],
        ]],
        ['grup' => 'Akademik', 'item' => [
            ['label' => 'Tahun Ajaran', 'rute' => 'admin.tahun-ajaran.index', 'ikon' => 'kalender', 'aktif' => 'admin.tahun-ajaran.*'],
            ['label' => 'Jurusan, Kelas, Mapel', 'rute' => 'admin.master.index', 'ikon' => 'lapisan', 'aktif' => 'admin.master.*'],
            ['label' => 'Penempatan Siswa', 'rute' => 'admin.penempatan.index', 'ikon' => 'daftar', 'aktif' => 'admin.penempatan.*'],
            ['label' => 'Penugasan Guru', 'rute' => 'admin.penugasan.index', 'ikon' => 'koper', 'aktif' => 'admin.penugasan.*'],
            ['label' => 'Wali Kelas', 'rute' => 'admin.wali-kelas.index', 'ikon' => 'perisai', 'aktif' => 'admin.wali-kelas.*'],
        ]],
        ['grup' => 'Informasi', 'item' => [
            ['label' => 'Pengumuman', 'rute' => 'admin.pengumuman.index', 'ikon' => 'toa', 'aktif' => 'admin.pengumuman.*'],
        ]],
        ['grup' => 'Gamifikasi', 'item' => [
            ['label' => 'Konfigurasi Poin', 'rute' => 'admin.gamifikasi.index', 'ikon' => 'penggeser', 'aktif' => 'admin.gamifikasi.*'],
            ['label' => 'Lencana', 'rute' => 'admin.lencana.index', 'ikon' => 'medali', 'aktif' => 'admin.lencana.*'],
        ]],
    ],

    'guru' => [
        ['grup' => null, 'item' => [
            ['label' => 'Dashboard', 'rute' => 'guru.dashboard', 'ikon' => 'rumah', 'aktif' => 'guru.dashboard'],
            ['label' => 'Pengumuman', 'rute' => 'pengumuman.index', 'ikon' => 'toa', 'aktif' => 'pengumuman.*'],
        ]],
        ['grup' => 'Pembelajaran', 'item' => [
            ['label' => 'Materi', 'rute' => 'guru.materi.index', 'ikon' => 'buku', 'aktif' => 'guru.materi.*'],
            ['label' => 'Tugas', 'rute' => 'guru.tugas.index', 'ikon' => 'dokumen', 'aktif' => 'guru.tugas.*'],
        ]],
        ['grup' => 'Evaluasi', 'item' => [
            ['label' => 'Bank Soal', 'rute' => 'guru.soal.index', 'ikon' => 'daftar', 'aktif' => 'guru.soal.*'],
            ['label' => 'Kuis', 'rute' => 'guru.kuis.index', 'ikon' => 'centang', 'aktif' => 'guru.kuis.*'],
            ['label' => 'Bobot Nilai', 'rute' => 'guru.bobot.index', 'ikon' => 'timbangan', 'aktif' => 'guru.bobot.*'],
            ['label' => 'Rekap Nilai', 'rute' => 'guru.rekap.index', 'ikon' => 'grafik', 'aktif' => 'guru.rekap.*'],
            ['label' => 'Papan Peringkat', 'rute' => 'guru.peringkat.index', 'ikon' => 'piala', 'aktif' => 'guru.peringkat.*'],
        ]],
        ['grup' => 'Wali Kelas', 'hanya_wali' => true, 'item' => [
            ['label' => 'Dashboard Wali Kelas', 'rute' => 'wali.dashboard', 'ikon' => 'kisi', 'aktif' => 'wali.dashboard'],
            ['label' => 'Rekap Nilai Kelas', 'rute' => 'wali.rekap', 'ikon' => 'grafik', 'aktif' => 'wali.rekap*'],
            ['label' => 'Status Tugas Kelas', 'rute' => 'wali.status-tugas', 'ikon' => 'centang', 'aktif' => 'wali.status-tugas*'],
        ]],
    ],

    'siswa' => [
        ['grup' => null, 'item' => [
            ['label' => 'Dashboard', 'rute' => 'siswa.dashboard', 'ikon' => 'rumah', 'aktif' => 'siswa.dashboard'],
            ['label' => 'Pengumuman', 'rute' => 'pengumuman.index', 'ikon' => 'toa', 'aktif' => 'pengumuman.*'],
        ]],
        ['grup' => 'Belajar', 'item' => [
            ['label' => 'Materi', 'rute' => 'siswa.materi.index', 'ikon' => 'buku', 'aktif' => 'siswa.materi.*'],
            ['label' => 'Tugas', 'rute' => 'siswa.tugas.index', 'ikon' => 'dokumen', 'aktif' => 'siswa.tugas.*'],
            ['label' => 'Kuis', 'rute' => 'siswa.kuis.index', 'ikon' => 'centang', 'aktif' => 'siswa.kuis.*'],
        ]],
        ['grup' => 'Hasil', 'item' => [
            ['label' => 'Nilai Saya', 'rute' => 'siswa.nilai.index', 'ikon' => 'grafik', 'aktif' => 'siswa.nilai.*'],
            ['label' => 'Poin dan Lencana', 'rute' => 'siswa.poin.index', 'ikon' => 'medali', 'aktif' => 'siswa.poin.*'],
            ['label' => 'Papan Peringkat', 'rute' => 'siswa.peringkat.index', 'ikon' => 'piala', 'aktif' => 'siswa.peringkat.*'],
        ]],
    ],
];
