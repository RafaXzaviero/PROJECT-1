<?php

namespace App\Mail;

use App\Models\Keberatan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class KeberatanTeregistrasiMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Keberatan $keberatan,
        public string $plainToken,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[PPID Bappeda Jateng] Konfirmasi Pengajuan Keberatan {$this->keberatan->reg_keberatan}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.keberatan-teregistrasi',
            with: [
                'k' => $this->keberatan,
                'token' => $this->plainToken,
                'trackingUrl' => route('keberatan', [
                    'kode' => $this->keberatan->reg_keberatan,
                    'token' => $this->plainToken,
                ]),
            ],
        );
    }
}
