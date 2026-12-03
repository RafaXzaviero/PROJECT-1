<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Update Status Permohonan</title></head>
<body style="font-family:Arial,Helvetica,sans-serif;background:#F1F5F9;margin:0;padding:24px;color:#1E293B;">
<div style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;">
    <div style="background:#0F172A;color:#ffffff;padding:20px 24px;">
        <h2 style="margin:0;font-size:18px;">PPID Pelaksana Bappeda Provinsi Jawa Tengah</h2>
        <p style="margin:4px 0 0;font-size:13px;color:#CBD5E1;">Pembaruan Status Permohonan Informasi Publik</p>
    </div>
    <div style="padding:24px;line-height:1.6;font-size:14px;">
        <p>Yth. <strong>{{ $p->nama }}</strong>,</p>
        <p>Permohonan informasi Anda dengan nomor registrasi <strong>{{ $p->reg }}</strong> mendapatkan pembaruan status:</p>

        <div style="background:#F8FAFC;border:1px solid #CBD5E1;border-radius:8px;padding:16px;margin:16px 0;">
            <div style="margin-bottom:8px;"><strong>Status Terbaru:</strong> <span style="color:#1D63B8;font-weight:bold;">{{ $p->status }}</span></div>
            <div style="margin-bottom:8px;"><strong>Catatan Tahapan:</strong> {{ $log->title }}</div>
            @if ($log->description)
                <div style="margin-bottom:8px;"><strong>Keterangan:</strong> {{ $log->description }}</div>
            @endif
            <div><strong>Waktu Pembaruan:</strong> {{ $log->logged_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB</div>
        </div>

        <p style="font-size:13px;color:#475569;">Silakan masukkan Nomor Registrasi dan Token Tracking Anda di halaman Tracking PPID untuk melihat riwayat lengkap maupun mengunduh lampiran jawaban apabila tersedia.</p>

        <p style="margin:20px 0;">
            <a href="{{ $trackingUrl }}" style="display:inline-block;background:#1D63B8;color:#ffffff;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;">Buka Halaman Tracking</a>
        </p>
    </div>
</div>
</body>
</html>
