<?php
// app/Mail/CaseNotification.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class CaseNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $title;
    public $message;
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, string $title, string $message, array $data = [])
    {
        $this->user = $user;
        $this->title = $title;
        $this->message = $message;
        $this->data = $data;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject($this->title)
            ->markdown('emails.case-notification')
            ->with([
                'user' => $this->user,
                'title' => $this->title,
                'content' => $this->message,
                'data' => $this->data,
            ]);
    }
}