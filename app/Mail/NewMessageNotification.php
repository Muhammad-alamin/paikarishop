<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewMessageNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $textMessage;
    public $sender;

    public function __construct($textMessage, $sender)
    {
        $this->textMessage = $textMessage; // Corrected variable assignment
        $this->sender = $sender;
    }

    public function build()
    {
        return $this->view('emails.message.new_message_notification')
            ->subject('You have a new message')
            ->with([
                'messageData' => $this->textMessage,
                'sender' => $this->sender,
            ]);
    }
}

