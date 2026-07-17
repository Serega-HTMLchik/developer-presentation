<?php

namespace App\Handlers;

use App\Mail\OwnerContactNotification;
use App\Mail\UserContactCopy;
use App\Models\ContactRequest;
use Illuminate\Support\Facades\Mail;

class ContactMailHandler
{
    public function send(ContactRequest $contactRequest): void
    {
        Mail::to(config('contact.owner_email'))->send(new OwnerContactNotification($contactRequest));
        Mail::to($contactRequest->email)->send(new UserContactCopy($contactRequest));
    }
}
