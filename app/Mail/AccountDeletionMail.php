<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;

class AccountDeletionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user; // Accessible in the email view

    /**
     * Create a new message instance.
     *
     * @param User $user
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Confirm Your Account Deletion')
                    ->view('emails.account-deletion')
                    ->with([
                        'user' => $this->user,
                    ]);
    }
}

