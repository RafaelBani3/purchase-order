<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\RfqVendor;


class VendorOfferEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $rfqVendor;

    public function __construct(RfqVendor $rfqVendor)
    {
        $this->rfqVendor = $rfqVendor;
    }

    public function build()
    {
        return $this->subject('Vendor Telah Memberikan Penawaran Harga')
                    ->view('emails.VendorOfferEmail')
                    ->with([
                        'Kode_RFQ_Vendor' => $this->rfqVendor->Kode_RFQ_Vendor,
                        'Kode_RFQ' => $this->rfqVendor->Kode_RFQ,
                        'Kode_PR' => $this->rfqVendor->Kode_PR,
                        'Kode_Vendor' => $this->rfqVendor->Kode_Vendor,
                        'VAT' => number_format($this->rfqVendor->VAT, 2, ',', '.'),
                        'Shipping_Cost' => number_format($this->rfqVendor->Shipping_Cost, 2, ',', '.'),
                        'Discount_Percentage' => $this->rfqVendor->Discount_Percentage . '%',
                        'Keterangan' => $this->rfqVendor->Keterangan,
                        'Status_RFQ_Vendor' => $this->rfqVendor->Status_RFQ_Vendor,
                    ]);
    }
    public function attachments(): array
    {
        return [];
    }
}
