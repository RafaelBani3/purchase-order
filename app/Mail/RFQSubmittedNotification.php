<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RFQSubmittedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $penawaran;
    public $details;

    public function __construct($penawaran, $details)
    {
        $this->penawaran = $penawaran;
        $this->details = $details;
    }

    public function build()
    {
        return $this->subject("RFQ Submission: {$this->penawaran->Kode_RFQ}")
                    ->view('emails.RFQEmail') // Pastikan template ini ada
                    ->with([
                        'penawaran' => $this->penawaran,
                        'details' => $this->details,
                    ]);
    }
}

