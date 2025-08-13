<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PRSubmittedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $purchaseRequest;

    /**
     * Create a new message instance.
     */
    public function __construct($purchaseRequest)
    {
        $this->purchaseRequest = $purchaseRequest;
    }

    public function build()
    {
        return $this->subject('Purchase Request Baru Menunggu Persetujuan')
        ->view('emails.PREmailApproval')
        ->with(['purchaseRequest' => $this->purchaseRequest]);
    }
}
