<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Update Keberatan Informasi</title></head>
<body style="font-family:Arial,Helvetica,sans-serif;background:#F1F5F9;margin:0;padding:24px;color:#1E293B;">
<div style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;">
    <div style="background:#0F172A;color:#ffffff;padding:20px 24px;">
        <h2 style="margin:0;font-size:18px;">PPID Pelaksana Bappeda Provinsi Jawa Tengah</h2>
        <p style="margin:4px 0 0;font-size:13px;color:#CBD5E1;">Tanggapan Pengajuan Keberatan Informasi</p>
    </div>
    <div style="padding:24px;line-height:1.6;font-size:14px;">
        <p>Yth. <strong>{{ $k->nama }}</strong>,</p>
        <p>Pengajuan keberatan Anda (<strong>{{ $k->reg_keberatan }}</strong>) mendapatkan pembaruan tanggapan:</p>
        <div style="background:#F8FAFC;border:1px solid #CBD5E1;border-radius:8px;padding:16px;margin:16px 0;">
            <div><strong>Status:</strong> <span style="color:#1D63B8;font-weight:bold;">{{ $k->status }}</span></div>
            @if ($k->tanggapan)
                <div style="margin-top:8px;"><strong>Tanggapan Atasan PPID:</strong><br>{{ $k->tanggapan }}</div>
            @endif
        </div>
        <p><a href="{{ $trackingUrl }}" style="display:inline-block;background:#1D63B8;color:#ffffff;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;">Buka Halaman Keberatan</a></p>
    </div>
</div>
</body>
</html>
