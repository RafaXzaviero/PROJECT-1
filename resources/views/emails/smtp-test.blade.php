<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Uji SMTP</title></head>
<body style="font-family:Arial,Helvetica,sans-serif;background:#F1F5F9;margin:0;padding:24px;color:#1E293B;">
<div style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;">
    <div style="background:#0F172A;color:#ffffff;padding:20px 24px;">
        <h2 style="margin:0;font-size:18px;">Uji Koneksi SMTP Berhasil</h2>
        <p style="margin:4px 0 0;font-size:13px;color:#CBD5E1;">PPID Pelaksana Bappeda Provinsi Jawa Tengah</p>
    </div>
    <div style="padding:24px;line-height:1.6;font-size:14px;">
        <p>Email ini dikirim untuk memverifikasi bahwa konfigurasi SMTP sistem tracking PPID berfungsi dengan baik.</p>
        <ul>
            <li><strong>Sumber Konfigurasi:</strong> {{ strtoupper($mailerSource) }}</li>
            <li><strong>Diuji oleh:</strong> {{ $triggeredBy }}</li>
            <li><strong>Waktu Kirim:</strong> {{ $sentAt }}</li>
        </ul>
    </div>
</div>
</body>
</html>
