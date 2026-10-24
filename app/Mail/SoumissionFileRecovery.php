<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SoumissionFileRecovery extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $candidateName,
        public string $projectTitle,
        public array $missingFiles,
        public string $recoveryUrl,
        public string $expiresAt,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Un petit complément à votre candidature DSI Awards');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.soumission_file_recovery');
    }
}
