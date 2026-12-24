<?php

namespace Tests\Feature\Modul1;

use App\Models\KonfigurasiGamifikasi;
use App\Models\Pengumuman;
use App\Models\PerolehanLencana;
use App\Models\User;
use App\Services\GamifikasiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class GamifikasiPengumumanTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-10 09:00:00');
    }

    public function test_poin_materi_dicatat_sekali_dan_lencana_diberikan(): void
    {
        $siswa = User::where('identitas_login', '0081234567')->first();
        $layanan = app(GamifikasiService::class);

        $this->assertSame(10, $layanan->catatPoin($siswa, 'materi', 'materi', 1)->poin);
        $layanan->catatPoin($siswa, 'materi', 'materi', 1);
        $this->assertSame(10, $layanan->totalPoin($siswa));

        foreach (range(2, 5) as $id) {
            $layanan->catatPoin($siswa, 'materi', 'materi', $id);
        }
        $this->assertSame(50, $layanan->totalPoin($siswa));
        $this->assertTrue(PerolehanLencana::where('siswa_id', $siswa->id)->whereHas('lencana', fn ($q) => $q->where('nama', 'Rajin Membaca'))->exists());
    }

    public function test_poin_kuis_mengikuti_rentang_skor(): void
    {
        $siswa = User::where('identitas_login', '0081234567')->first();
        $layanan = app(GamifikasiService::class);

        $this->assertSame(30, $layanan->catatPoin($siswa, 'kuis', 'percobaan_kuis', 1, 95)->poin);
        $this->assertSame(20, $layanan->catatPoin($siswa, 'kuis', 'percobaan_kuis', 2, 80)->poin);
        $this->assertSame(10, $layanan->catatPoin($siswa, 'kuis', 'percobaan_kuis', 3, 40)->poin);
    }

    public function test_tidak_ada_poin_di_luar_periode(): void
    {
        Carbon::setTestNow('2027-01-10 09:00:00');
        $siswa = User::where('identitas_login', '0081234567')->first();

        $this->assertNull(app(GamifikasiService::class)->catatPoin($siswa, 'materi', 'materi', 1));
        $this->assertSame(3, KonfigurasiGamifikasi::where('status', 'expired')->count());
    }

    public function test_konfigurasi_tumpang_tindih_tidak_bisa_diaktifkan(): void
    {
        $admin = User::where('peran', 'admin')->first();

        $this->actingAs($admin)->post('/admin/gamifikasi', [
            'nama' => 'Poin materi khusus Desember', 'jenis_aktivitas' => 'materi',
            'tanggal_mulai' => '2026-12-01', 'tanggal_akhir' => '2026-12-20', 'poin' => 20,
        ])->assertRedirect('/admin/gamifikasi');

        $baru = KonfigurasiGamifikasi::where('nama', 'Poin materi khusus Desember')->first();
        $this->assertSame('draft', $baru->status);

        $this->patch("/admin/gamifikasi/{$baru->id}/status", ['status' => 'aktif'])->assertSessionHas('galat');
        $this->assertSame('draft', $baru->fresh()->status);
    }

    public function test_rentang_skor_kuis_tidak_boleh_bertumpang_tindih(): void
    {
        $this->actingAs(User::where('peran', 'admin')->first())->post('/admin/gamifikasi', [
            'nama' => 'Kuis baru', 'jenis_aktivitas' => 'kuis', 'tanggal_mulai' => '2027-01-04', 'tanggal_akhir' => '2027-06-30',
            'rentang' => [['skor_min' => 80, 'skor_maks' => 100, 'poin' => 30], ['skor_min' => 70, 'skor_maks' => 85, 'poin' => 20]],
        ])->assertSessionHasErrors('rentang');
    }

    public function test_pengumuman_terbit_muncul_di_notifikasi_sampai_dibaca(): void
    {
        $siswa = User::where('identitas_login', '0081234567')->first();
        $p = Pengumuman::where('status', 'dipublikasikan')->first();

        $this->actingAs($siswa)->get('/pengumuman')->assertSee($p->judul)->assertDontSee('Libur Akhir Semester');
        $this->get('/siswa')->assertSee('Pengumuman baru: '.$p->judul);

        $this->get("/pengumuman/{$p->id}")->assertOk();
        $this->get('/siswa')->assertDontSee('Pengumuman baru: '.$p->judul);
    }

    public function test_draft_tidak_bisa_dibuka_pengguna(): void
    {
        $draft = Pengumuman::where('status', 'draft')->first();

        $this->actingAs(User::where('identitas_login', '0081234567')->first())->get("/pengumuman/{$draft->id}")->assertNotFound();
    }
}
