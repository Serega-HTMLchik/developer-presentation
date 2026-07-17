<?php

namespace App\Mail;

use App\Models\ContactRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OwnerContactNotification extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(public ContactRequest $contactRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Новое обращение с сайта',
            replyTo: [$this->contactRequest->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-owner',
        );
    }
}
