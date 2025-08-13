<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StatusPengirimanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $purchaseOrder;

    public function __construct($purchaseOrder)
    {
        $this->purchaseOrder = $purchaseOrder;
    }

    public function build()
    {
        return $this->subject('Pesanan Anda Sedang Dalam Pengiriman')
                    ->view('emails.StatusPengirimanEmail');
    }

    public function attachments(): array
    {
        return [];
    }
}
