<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SoumissionClarification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public $soumission)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Clarification importante - DSI Awards 2026');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.soumission_clarification');
    }
}
