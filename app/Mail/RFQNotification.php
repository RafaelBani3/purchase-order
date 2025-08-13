<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RFQNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $kodeRFQ;
    public $kodePR;

    public function __construct($kodePR, $kodeRFQ)
    {
        $this->kodePR = $kodePR;
        $this->kodeRFQ = $kodeRFQ;
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.RFQNotificationEmail',
            with: [
                'kodePR' => $this->kodePR,
                'kodeRFQ' => $this->kodeRFQ,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }

    public function build()
    {
        return $this->subject('Notifikasi RFQ Baru')
                    ->view('emails.rfq_notification')
                    ->with([
                        'kodeRFQ' => $this->kodeRFQ,
                        'kodePR' => $this->kodePR
                    ]);
    }
}
