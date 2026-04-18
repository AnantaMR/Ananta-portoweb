<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $senderName,
        public string $senderEmail,
        public string $topic,
        public string $messageBody,
    ) {}

    public function envelope(): Envelope
    {
        $subjects = [
            'job'     => 'Job Opportunity',
            'project' => 'Project Collaboration',
            'ai'      => 'AI Integration Help',
            'general' => 'General Inquiry',
        ];

        return new Envelope(
            replyTo: [$this->senderEmail],
            subject: '[Portfolio] ' . ($subjects[$this->topic] ?? $this->topic) . ' — from ' . $this->senderName,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact');
    }
}
