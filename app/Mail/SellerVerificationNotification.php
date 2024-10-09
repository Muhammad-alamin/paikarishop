<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Verification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SellerVerificationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $verification; // Change the variable name to $verification

    public function __construct(Verification $verification) // Update the type-hint
    {
        $this->verification = $verification;
    }

    public function build()
    {
        return $this->subject('New Seller Verification Request')
                    ->view('emails.seller-verification-notification');
    }
}
