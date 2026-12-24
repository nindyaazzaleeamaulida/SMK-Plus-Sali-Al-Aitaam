<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_halaman_login_tampil(): void
    {
        $this->get('/masuk')->assertOk()->assertSee('Masuk ke LMS');
    }

    public function test_setiap_peran_diarahkan_ke_dashboardnya(): void
    {
        foreach (['admin' => '/admin', 'GR-017' => '/guru', '0081234567' => '/siswa'] as $akun => $tujuan) {
            $this->post('/masuk', ['identitas_login' => $akun, 'kata_sandi' => 'password'])->assertRedirect('/dashboard');
            $this->get('/dashboard')->assertRedirect($tujuan);
            $this->get($tujuan)->assertOk();
            $this->post('/keluar');
        }
    }

    public function test_kata_sandi_salah_ditolak(): void
    {
        $this->post('/masuk', ['identitas_login' => 'admin', 'kata_sandi' => 'salah'])
            ->assertSessionHasErrors('identitas_login');
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_masuk(): void
    {
        User::where('identitas_login', '0081234588')->update(['status_akun' => 'nonaktif']);

        $this->post('/masuk', ['identitas_login' => '0081234588', 'kata_sandi' => 'password'])
            ->assertSessionHasErrors('identitas_login');
        $this->assertGuest();
    }

    public function test_peran_lain_tidak_bisa_membuka_halaman_admin(): void
    {
        $siswa = User::where('identitas_login', '0081234567')->first();

        $this->actingAs($siswa)->get('/admin')->assertForbidden();
    }
}
