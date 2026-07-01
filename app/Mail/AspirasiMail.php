<?php

namespace App\Mail;

use App\Models\Aspirasi;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AspirasiMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Aspirasi $aspirasi) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Aspirasi Baru: ' . $this->aspirasi->nama,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.aspirasi',
        );
    }
}
