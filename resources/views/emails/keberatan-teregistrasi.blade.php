<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Konfirmasi Keberatan Informasi</title></head>
<body style="font-family:Arial,Helvetica,sans-serif;background:#F1F5F9;margin:0;padding:24px;color:#1E293B;">
<div style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;">
    <div style="background:#0F172A;color:#ffffff;padding:20px 24px;">
        <h2 style="margin:0;font-size:18px;">PPID Pelaksana Bappeda Provinsi Jawa Tengah</h2>
        <p style="margin:4px 0 0;font-size:13px;color:#CBD5E1;">Konfirmasi Pengajuan Keberatan Informasi Publik</p>
    </div>
    <div style="padding:24px;line-height:1.6;font-size:14px;">
        <p>Yth. <strong>{{ $k->nama }}</strong>,</p>
        <p>Pengajuan keberatan informasi publik Anda telah diterima dan diteruskan untuk ditelaah oleh Atasan PPID.</p>
        <div style="background:#F8FAFC;border:1px solid #CBD5E1;border-radius:8px;padding:16px;margin:16px 0;">
            <div><strong>Nomor Registrasi Keberatan:</strong> <span style="color:#1D63B8;">{{ $k->reg_keberatan }}</span></div>
            <div><strong>Token Tracking:</strong> <code style="background:#E2E8F0;padding:3px 8px;border-radius:4px;font-weight:bold;">{{ $token }}</code></div>
            <div><strong>Status:</strong> {{ $k->status }}</div>
            <div><strong>Batas Tanggapan (30 Hari Kerja):</strong> {{ optional($k->sla_date)->locale('id')->translatedFormat('d F Y') }}</div>
        </div>
        <p><a href="{{ $trackingUrl }}" style="display:inline-block;background:#1D63B8;color:#ffffff;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;">Lacak Keberatan</a></p>
    </div>
</div>
</body>
</html>
