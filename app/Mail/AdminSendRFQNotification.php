<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminSendRFQNotification extends Mailable
{
    use Queueable, SerializesModels;
    public $penawaran;
    public $details;
    /**
     * Create a new message instance.
     *
     * @param  \Illuminate\Database\Eloquent\Collection  $penawaran
     * @param  \Illuminate\Database\Eloquent\Collection  $details
     * @return void
     */
    public function __construct($penawaran, $details)
    {
        $this->penawaran = $penawaran;
        $this->details = $details;
    }


        public function attachments(): array
    {
        return [];
    }

    public function build()
    {
        return $this->subject('Negosiasi RFQ Baru')
                    ->view('emails.RFQNegosiasi') 
                    ->with([
                        'penawaran' => $this->penawaran,
                        'details' => $this->details,
                    ]);
    }
}
