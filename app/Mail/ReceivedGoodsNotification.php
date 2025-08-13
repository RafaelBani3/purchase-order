<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReceivedGoodsNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

    public $namaKaryawan;
    public $kodePO;
    public $namaBarang;

    public function __construct($namaKaryawan, $kodePO, $namaBarang)
    {
        $this->namaKaryawan = $namaKaryawan;
        $this->kodePO = $kodePO;
        $this->namaBarang = $namaBarang;
    }


    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Received Goods Notification',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.TerimaBarangEmail',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    public function build()
    {
        return $this->subject('Pesanan Anda Sudah Tiba') // Set subject email
        
            ->view('emails.TerimaBarangEmail') 
            ->with([
                'namaKaryawan' => $this->namaKaryawan,
                'kodePO' => $this->kodePO,
                'namaBarang' => $this->namaBarang,
        ]);
    }
}
