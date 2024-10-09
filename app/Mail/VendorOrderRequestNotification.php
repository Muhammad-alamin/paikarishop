<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VendorOrderRequestNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $orderRequest;

    public function __construct($orderRequest)
    {
        $this->orderRequest = $orderRequest;
    }

    public function build()
    {
        return $this->view('emails.vendorOrderRequestNotification.vendor_notification')
                    ->with([
                        'orderRequest' => $this->orderRequest
                    ])
                    ->subject('New Order Request Notification');
    }
}
