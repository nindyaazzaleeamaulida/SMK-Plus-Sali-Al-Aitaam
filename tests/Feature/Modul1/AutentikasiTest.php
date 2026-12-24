<?php

namespace Tests\Feature\Modul1;

use App\Mail\KodeOtpMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_pengguna_baru_wajib_ganti_sandi_awal(): void
    {
        $guru = User::where('identitas_login', 'GR-030')->first();

        $this->actingAs($guru)->get('/guru')->assertRedirect('/ganti-sandi-awal');

        $this->post('/ganti-sandi-awal', [
            'kata_sandi_lama' => 'password',
            'kata_sandi_baru' => 'SandiBaru123',
            'kata_sandi_baru_confirmation' => 'SandiBaru123',
        ])->assertRedirect('/dashboard');

        $guru->refresh();
        $this->assertFalse($guru->wajib_ganti_sandi);
        $this->assertTrue(Hash::check('SandiBaru123', $guru->kata_sandi));
        $this->get('/guru')->assertOk();
    }

    public function test_sandi_baru_harus_huruf_dan_angka(): void
    {
        $this->actingAs(User::where('identitas_login', 'GR-030')->first())
            ->post('/ganti-sandi-awal', ['kata_sandi_lama' => 'password', 'kata_sandi_baru' => 'abcdefgh', 'kata_sandi_baru_confirmation' => 'abcdefgh'])
            ->assertSessionHasErrors('kata_sandi_baru');
    }

    public function test_lupa_sandi_dengan_kode_otp(): void
    {
        Mail::fake();

        $this->post('/lupa-sandi', ['identitas_login' => 'GR-017'])->assertRedirect('/lupa-sandi/verifikasi');

        $kode = null;
        Mail::assertSent(KodeOtpMail::class, function (KodeOtpMail $m) use (&$kode) {
            $kode = $m->kode;

            return $m->hasTo('ahmad.fauzi@contoh.sch.id');
        });

        $this->post('/lupa-sandi/verifikasi', ['kode' => '000000'])->assertSessionHasErrors('kode');
        $this->post('/lupa-sandi/verifikasi', ['kode' => $kode])->assertRedirect('/lupa-sandi/sandi-baru');
        $this->post('/lupa-sandi/sandi-baru', ['kata_sandi_baru' => 'Rahasia2026', 'kata_sandi_baru_confirmation' => 'Rahasia2026'])->assertRedirect('/masuk');

        $this->post('/masuk', ['identitas_login' => 'GR-017', 'kata_sandi' => 'Rahasia2026'])->assertRedirect('/dashboard');
    }

    public function test_kode_otp_terkunci_setelah_tiga_kali_salah(): void
    {
        Mail::fake();
        $this->post('/lupa-sandi', ['identitas_login' => 'GR-017']);

        $kode = null;
        Mail::assertSent(KodeOtpMail::class, function ($m) use (&$kode) { $kode = $m->kode; return true; });

        foreach (range(1, 3) as $i) {
            $this->post('/lupa-sandi/verifikasi', ['kode' => '111111']);
        }

        $this->post('/lupa-sandi/verifikasi', ['kode' => $kode])->assertSessionHasErrors('kode');
    }

    public function test_lupa_sandi_tanpa_email_diarahkan_ke_admin(): void
    {
        $this->post('/lupa-sandi', ['identitas_login' => '0081234567'])->assertSessionHasErrors('identitas_login');
    }

    public function test_siswa_mendaftarkan_email_pemulihan(): void
    {
        Mail::fake();
        $siswa = User::where('identitas_login', '0081234567')->first();

        $this->actingAs($siswa)->get('/siswa')->assertSee('Email pemulihan belum didaftarkan');
        $this->post('/profil/email', ['email_pemulihan' => 'siti.r@gmail.com'])->assertSessionHasNoErrors();

        $kode = null;
        Mail::assertSent(KodeOtpMail::class, function ($m) use (&$kode) { $kode = $m->kode; return $m->hasTo('siti.r@gmail.com'); });

        $this->post('/profil/email/verifikasi', ['kode' => $kode])->assertSessionHasNoErrors();
        $this->assertTrue($siswa->fresh()->emailTerverifikasi());
        $this->get('/siswa')->assertDontSee('Email pemulihan belum didaftarkan');
    }
}
