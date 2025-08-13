<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AssetMaintenanceNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $asset;

    public function __construct($asset)
    {
        $this->asset = $asset;
    }

    public function build()
    {
        return $this->subject('Notifikasi: Aset Dipindahkan ke Maintenance')
                    ->view('emails.AssetMaintenance');
    }

    public function attachments(): array
    {
        return [];
    }
}
