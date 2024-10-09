<?php

namespace App\Mail;

use App\Models\BidRfq;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RfqCustomerNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $bidRfq;

    /**
     * Create a new message instance.
     *
     * @param  BidRfq  $bidRfq
     * @return void
     */
    public function __construct(BidRfq $bidRfq)
    {
        $this->bidRfq = $bidRfq;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.rfq-customer-notification')
                    ->subject('New Bid Received'); // Customize the subject as needed
    }
}
