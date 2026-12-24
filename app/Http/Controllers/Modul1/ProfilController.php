<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function __construct(protected OtpService $otp)
    {
    }

    public function show(Request $request): View
    {
        $user = $request->user();

        return view('modul1.profil', [
            'user' => $user,
            'penempatan' => $user->isSiswa() ? $user->penempatanAktif() : null,
            'emailMenunggu' => $request->session()->get('email_menunggu'),
        ]);
    }

    public function ubahSandi(Request $request): RedirectResponse
    {
        $request->validateWithBag('sandi', [
            'kata_sandi_lama' => ['required', 'current_password'],
            'kata_sandi_baru' => ['required', 'confirmed', Password::min(8)->letters()->numbers(), 'different:kata_sandi_lama'],
        ], [], ['kata_sandi_lama' => 'kata sandi saat ini']);

        $request->user()->update(['kata_sandi' => $request->kata_sandi_baru]);

        return back()->with('sukses', 'Kata sandi berhasil diubah.');
    }

    public function kirimKodeEmail(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validateWithBag('email', [
            'email_pemulihan' => ['required', 'email:rfc', 'max:150', Rule::unique('users', 'email_pemulihan')->ignore($user->id)],
        ]);

        $this->otp->kirim($user, $request->email_pemulihan, OtpService::TUJUAN_VERIFIKASI);
        $request->session()->put('email_menunggu', $request->email_pemulihan);

        return redirect(route('profil.show').'#email')->with('sukses', 'Kode verifikasi dikirim ke '.$request->email_pemulihan.'. Berlaku 5 menit.');
    }

    public function verifikasiEmail(Request $request): RedirectResponse
    {
        $email = $request->session()->get('email_menunggu');

        if (! $email) {
            return redirect()->route('profil.show');
        }

        $request->validateWithBag('email', ['kode' => ['required', 'digits:6']]);

        if ($galat = $this->otp->periksa($request->user(), OtpService::TUJUAN_VERIFIKASI, $request->kode)) {
            return redirect(route('profil.show').'#email')->withErrors(['kode' => $galat], 'email');
        }

        $request->user()->update(['email_pemulihan' => $email, 'email_terverifikasi_pada' => now()]);
        $request->session()->forget('email_menunggu');

        return redirect(route('profil.show').'#email')->with('sukses', 'Email pemulihan terverifikasi.');
    }
}
