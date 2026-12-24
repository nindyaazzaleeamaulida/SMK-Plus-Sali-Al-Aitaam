<?php

namespace Tests\Feature\Modul1;

use App\Models\Kelas;
use App\Models\LogResetKataSandi;
use App\Models\PenugasanGuru;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ManajemenAkunTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function admin(): User
    {
        return User::where('peran', 'admin')->first();
    }

    public function test_admin_menambah_siswa_dan_menempatkannya(): void
    {
        $kelas = Kelas::where('nama', 'X TJKT 1')->first();

        $this->actingAs($this->admin())->post('/admin/akun', [
            'peran' => 'siswa', 'nama' => 'Budi Santoso', 'identitas_login' => '0099999999', 'kelas_id' => $kelas->id,
        ])->assertRedirect();

        $budi = User::where('identitas_login', '0099999999')->first();
        $this->assertTrue($budi->wajib_ganti_sandi);
        $this->assertSame($kelas->id, $budi->penempatanAktif()->kelas_id);
        $this->get('/admin/kartu-akun/terakhir')->assertOk()->assertSee('0099999999');
    }

    public function test_identitas_login_harus_unik(): void
    {
        $this->actingAs($this->admin())->post('/admin/akun', ['peran' => 'siswa', 'nama' => 'Ganda', 'identitas_login' => '0081234567'])
            ->assertSessionHasErrors('identitas_login');
    }

    public function test_reset_sandi_tercatat_di_log(): void
    {
        $siswa = User::where('identitas_login', '0081234567')->first();

        $this->actingAs($this->admin())->post("/admin/akun/{$siswa->id}/reset-sandi")->assertRedirect();

        $this->assertTrue($siswa->fresh()->wajib_ganti_sandi);
        $this->assertSame(1, LogResetKataSandi::where('user_id', $siswa->id)->count());
    }

    public function test_impor_csv_menolak_semua_bila_ada_baris_salah(): void
    {
        $csv = "peran,nama,identitas_login,kelas\nsiswa,Andi,0011111111,X TJKT 1\nsiswa,Ganda,0081234567,X TJKT 1\n";

        $this->actingAs($this->admin())->post('/admin/akun-impor', ['berkas' => UploadedFile::fake()->createWithContent('akun.csv', $csv)])
            ->assertOk()->assertSee('sudah terdaftar');

        $this->assertNull(User::where('identitas_login', '0011111111')->first());
    }

    public function test_impor_csv_berhasil(): void
    {
        $csv = "peran,nama,identitas_login,kelas\nsiswa,Andi Wijaya,0011111111,X TJKT 1\nguru,Lina Marlina,GR-099,\n";

        $this->actingAs($this->admin())->post('/admin/akun-impor', ['berkas' => UploadedFile::fake()->createWithContent('akun.csv', $csv)])
            ->assertRedirect('/admin/akun');

        $this->assertSame('X TJKT 1', User::where('identitas_login', '0011111111')->first()->penempatanAktif()->kelas->nama);
        $this->assertTrue(User::where('identitas_login', 'GR-099')->first()->isGuru());
    }

    public function test_satu_mapel_satu_guru_per_kelas_per_semester(): void
    {
        $p = PenugasanGuru::first();
        $rina = User::where('identitas_login', 'GR-021')->first();

        $this->actingAs($this->admin())->post('/admin/penugasan-guru', [
            'guru_id' => $rina->id, 'kelas_id' => $p->kelas_id, 'mata_pelajaran_id' => $p->mata_pelajaran_id,
        ])->assertSessionHasErrors('mata_pelajaran_id');
    }

    public function test_akun_nonaktif_dikeluarkan_dari_sesi(): void
    {
        $siswa = User::where('identitas_login', '0081234567')->first();
        $this->actingAs($this->admin())->patch("/admin/akun/{$siswa->id}/status");

        $this->actingAs($siswa->fresh())->get('/siswa')->assertRedirect('/masuk');
    }
}
