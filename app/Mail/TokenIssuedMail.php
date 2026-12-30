<?php

namespace App\Mail;

use App\Models\Token;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TokenIssuedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Token $token) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your TrustAid Digital Token Is Ready',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'TokenGenerateManagement.TokenIssuedEmail',
        );
    }
}
