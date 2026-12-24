<!doctype html>
<html lang="id">
<body style="margin:0;padding:24px;background:#F0FDF4;font-family:Arial,sans-serif;color:#1F2937">
<div style="max-width:480px;margin:0 auto;background:#fff;border:1px solid #E5E7EB;border-radius:12px;padding:28px">
    <p style="margin:0 0 4px;font-size:13px;color:#6B7280">LMS SMK Plus Sali Al-Aitaam</p>
    <h1 style="margin:0 0 16px;font-size:20px;color:#14532D">
        {{ $tujuan === 'reset_sandi' ? 'Kode reset kata sandi' : 'Kode verifikasi email' }}
    </h1>
    <p style="margin:0 0 16px">Halo {{ $user->nama }}, masukkan kode berikut di LMS:</p>
    <p style="margin:0 0 16px;font-size:32px;font-weight:bold;letter-spacing:8px;color:#166534">{{ $kode }}</p>
    <p style="margin:0;font-size:13px;color:#6B7280">Kode berlaku {{ $menit }} menit dan hanya bisa dipakai sekali. Abaikan email ini jika Anda tidak memintanya.</p>
</div>
</body>
</html>
