<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EligibilityApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $student,
        public string $temporaryPassword,
        public ?string $semester = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'TrustAid Eligibility Approved — Login Credentials',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'EligibilityApproval.EligibilityEmail',
        );
    }
}
