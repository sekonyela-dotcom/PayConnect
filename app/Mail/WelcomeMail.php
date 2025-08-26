<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function build()
    {
        $imagePath = public_path('assets/PayConnect.png');
        $cid = null;
    
        $email = $this->subject('Welcome to Our Platform')
                      ->view('emails.welcome');
    
        $email->withSwiftMessage(function ($message) use ($imagePath, &$cid) {
            $cid = $message->embed(\Swift_Image::fromPath($imagePath));
        });
    
        // Pass $cid to the view so you can use it as image src
        return $email->with([
            'imageCID' => $cid,
        ]);
    }
    

}
