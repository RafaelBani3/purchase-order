<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\PurchaseOrder;


class VendorNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $purchaseOrder;


    public function __construct($purchaseOrder)
    {
        $this->purchaseOrder = is_array($purchaseOrder) ? (object) $purchaseOrder : $purchaseOrder;
    }

    public function attachments(): array
    {
        return [];
    }

    public function build()
    {
        return $this->subject("Purchase Order Disetujui - {$this->purchaseOrder->Kode_PO}")
        ->view('emails.POApprovedEmail')
        ->with(['purchaseOrder' => $this->purchaseOrder]);
    }
}
