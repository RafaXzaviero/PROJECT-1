<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SmtpTestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $triggeredBy,
        public string $mailerSource,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[PPID Bappeda Jateng] Uji Konfigurasi SMTP Tracking',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.smtp-test',
            with: [
                'triggeredBy' => $this->triggeredBy,
                'mailerSource' => $this->mailerSource,
                'sentAt' => now()->locale('id')->translatedFormat('d F Y, H:i:s').' WIB',
            ],
        );
    }
}
