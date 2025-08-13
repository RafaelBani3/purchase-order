<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RfqAcceptedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $rfqVendor;
    public $rfqDetails;

    public function __construct($rfqVendor, $rfqDetails)
    {
        $this->rfqVendor = $rfqVendor;
        $this->rfqDetails = $rfqDetails;
    }

    public function attachments(): array
    {
        return [];
    }

    public function build()
    {
        return $this->subject('RFQ Accepted by Company/Admin')
                    ->view('emails.RFQAccepted') 
                    ->with([
                        'rfqVendor' => $this->rfqVendor,
                        'rfqDetails' => $this->rfqDetails,
                    ]);
    }
}
