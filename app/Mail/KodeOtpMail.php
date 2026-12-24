<?php

namespace App\Mail;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class KodeOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user, public string $kode, public string $tujuan)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->tujuan === OtpService::TUJUAN_RESET
            ? 'Kode reset kata sandi LMS SMK Plus Sali Al-Aitaam'
            : 'Kode verifikasi email LMS SMK Plus Sali Al-Aitaam');
    }

    public function content(): Content
    {
        return new Content(view: 'modul1.email.kode-otp', with: ['menit' => OtpService::MASA_BERLAKU_MENIT]);
    }
}
