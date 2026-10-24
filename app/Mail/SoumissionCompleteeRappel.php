<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SoumissionCompleteeRappel extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public $soumission, public string $modificationUrl)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Action requise : complétez votre candidature DSI Awards');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.soumission_completee_rappel');
    }
}
