<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ActivationMail extends Mailable
{
    public function __construct(public User $user) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'TrustAid: Activate your account');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.activation',
            with: ['url' => route('activation.show', $this->user->activationToken)],
        );
    }
}