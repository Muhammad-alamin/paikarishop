<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WithdrawRequestNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $withdrawalData;

    public function __construct($withdrawalData)
    {
        $this->withdrawalData = $withdrawalData;
    }

    public function build()
    {
        return $this->view('emails.withdrawal-request-notification')
            ->subject('Withdrawal Request Notification');
    }
}
