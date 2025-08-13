<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Twilio\Rest\Client;

class WhatsAppService
{   
    protected $twilio;


    // Define your methods here
    public function sendMessage($managerPhoneNumber, $message)
    {
        // Ambil kredensial Twilio dari .env
        $twilioSid = env('TWILIO_SID');
        $twilioToken = env('TWILIO_AUTH_TOKEN');
        $twilioWhatsAppNumber = env('TWILIO_WHATSAPP_NUMBER');
        $recipientNumber = 'whatsapp:+6281211819061'; 

        try {
            // Inisialisasi Twilio Client
            $twilio = new Client($twilioSid, $twilioToken);

            // Kirim pesan WhatsApp ke nomor tujuan
            $twilio->messages->create(
                $recipientNumber, 
                [
                    'from' => $twilioWhatsAppNumber, 
                    'body' => $message, 
                ]
            );

            // Menyimpan log atau memberikan respons jika berhasil
            Log::info('WhatsApp message sent successfully to: ' . $recipientNumber);
            return response()->json(['message' => 'WhatsApp message sent successfully']);
        } catch (\Exception $e) {
            // Menangani error dan memberikan respons error
            Log::error('Failed to send WhatsApp message: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
