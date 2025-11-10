<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderTrackingMail extends Mailable
{
    use Queueable, SerializesModels;

    public $trackingUrl;
    public $userName;

    public function __construct($trackingUrl, $userName)
    {
        $this->trackingUrl = $trackingUrl;
        $this->userName = $userName;
    }

    public function build()
    {
        return $this->subject('Your Order Tracking Link')
                    ->view('emails.order-tracking');
    }
}
