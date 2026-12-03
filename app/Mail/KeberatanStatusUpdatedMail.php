<?php

namespace App\Mail;

use App\Models\Keberatan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class KeberatanStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Keberatan $keberatan,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[PPID Bappeda Jateng] Tanggapan Keberatan {$this->keberatan->reg_keberatan}: {$this->keberatan->status}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.keberatan-status-updated',
            with: [
                'k' => $this->keberatan,
                'trackingUrl' => route('keberatan', ['kode' => $this->keberatan->reg_keberatan]),
            ],
        );
    }
}
