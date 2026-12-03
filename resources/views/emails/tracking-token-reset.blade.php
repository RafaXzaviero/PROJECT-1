<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Token Tracking Baru</title></head>
<body style="font-family:Arial,Helvetica,sans-serif;background:#F1F5F9;margin:0;padding:24px;color:#1E293B;">
<div style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;">
    <div style="background:#0F172A;color:#ffffff;padding:20px 24px;">
        <h2 style="margin:0;font-size:18px;">PPID Pelaksana Bappeda Provinsi Jawa Tengah</h2>
        <p style="margin:4px 0 0;font-size:13px;color:#CBD5E1;">Penerbitan Ulang Token Tracking</p>
    </div>
    <div style="padding:24px;line-height:1.6;font-size:14px;">
        <p>Yth. <strong>{{ $p->nama }}</strong>,</p>
        <p>Berikut adalah Token Tracking baru untuk permohonan informasi dengan nomor registrasi <strong>{{ $p->reg }}</strong>. Token sebelumnya kini tidak lagi berlaku.</p>

        <div style="background:#F8FAFC;border:1px solid #CBD5E1;border-radius:8px;padding:16px;margin:16px 0;">
            <div style="margin-bottom:8px;"><strong>Nomor Registrasi:</strong> {{ $p->reg }}</div>
            <div><strong>Token Tracking Baru:</strong> <code style="background:#E2E8F0;padding:3px 8px;border-radius:4px;font-size:15px;font-weight:bold;">{{ $token }}</code></div>
        </div>

        <p style="margin:20px 0;">
            <a href="{{ $trackingUrl }}" style="display:inline-block;background:#1D63B8;color:#ffffff;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;">Lacak Permohonan Sekarang</a>
        </p>
    </div>
</div>
</body>
</html>
