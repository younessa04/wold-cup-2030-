<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class MailNotify extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $email;
    public $message; // Rename $message to $messageContent

    /**
     * Create a new message instance.
     *
     * @param  string  $name
     * @param  string  $email
  
     * @return void
     */
    public function __construct($name, $email, $message)
    {
        $this->name = $name;
        $this->email = $email;
        $this->message= $message;

       
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.mailNotify')
                    ->with([
                        'name' => $this->name,
                        'email' => $this->email,
                        
                    ]);
    }
}
