<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SellerCongratulationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $badge;

    public function __construct($badge)
    {
        $this->badge = $badge;
    }

    public function build()
    {
        return $this->subject('Congratulations! You have Earned a Badge')
                    ->view('emails.seller-congratulation-notification');
    }
}
