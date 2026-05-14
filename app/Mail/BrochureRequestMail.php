<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BrochureRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data; // Data passed from the controller

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('New Brochure Request')
                    ->view('email.brochure_request');
    }
}
