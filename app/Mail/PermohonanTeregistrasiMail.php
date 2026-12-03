<?php

namespace App\Mail;

use App\Models\Permohonan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PermohonanTeregistrasiMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Permohonan $permohonan,
        public string $plainToken,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[PPID Bappeda Jateng] Konfirmasi Permohonan {$this->permohonan->reg}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.permohonan-teregistrasi',
            with: [
                'p' => $this->permohonan,
                'token' => $this->plainToken,
                'trackingUrl' => route('tracking', [
                    'kode' => $this->permohonan->reg,
                    'token' => $this->plainToken,
                ]),
            ],
        );
    }
}
