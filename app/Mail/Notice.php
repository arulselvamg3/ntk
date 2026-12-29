<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

/** One simple, branded email: a heading, a few short paragraphs and an optional button. */
class Notice extends Mailable
{
    public function __construct(
        string $subject,
        public string $heading,
        public array $lines = [],
        public ?string $actionUrl = null,
        public ?string $actionLabel = null,
        public ?string $note = null,
    ) {
        $this->subject($subject);
    }

    public function build()
    {
        return $this->view('mail.notice')->text('mail.notice-text');
    }
}
