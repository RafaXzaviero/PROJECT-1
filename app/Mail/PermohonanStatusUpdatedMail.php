<?php

namespace App\Mail;

use App\Models\Permohonan;
use App\Models\PermohonanLog;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PermohonanStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Permohonan $permohonan,
        public PermohonanLog $log,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[PPID Bappeda Jateng] Update Status {$this->permohonan->reg}: {$this->permohonan->status}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.permohonan-status-updated',
            with: [
                'p' => $this->permohonan,
                'log' => $this->log,
                'trackingUrl' => route('tracking', ['kode' => $this->permohonan->reg]),
            ],
        );
    }
}
