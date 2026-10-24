<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SoumissionNonDeposeeRappel extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public $user,
        public string $submissionUrl,
        public string $deadline = 'jeudi 17 septembre 2026 à 12h00'
    )
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Rappel important : déposez votre candidature DSI Awards');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.soumission_non_deposee_rappel');
    }
}
