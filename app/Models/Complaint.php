<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Complaint extends Model
{
    use HasFactory;

    protected $table = 'complaint_log';
    protected $primaryKey = 'Kode_Complaint_Log';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'Kode_Complaint_Log',
        'Kode_PO',
        'Tipe_Keluhan',
        'Keluhan',
        'Bukti',
        'Status_Keluhan',
        'Tindak_Lanjut',
        'Tanggal_Keluhan',
    ];

    // Jika kamu ingin menggenerate Kode_Complaint secara otomatis
    public static function generateKodeComplaint()
    {
        // Ambil tahun dari waktu sekarang
        $tahun = now()->format('Y');
    
        // Ambil keluhan terakhir pada tahun tersebut dari database
        $lastComplaint = DB::table('complaint_log')
            ->whereYear('Tanggal_Keluhan', $tahun)
            ->orderBy('Kode_Complaint_Log', 'desc')
            ->first();
    
        // Tentukan nomor urut selanjutnya
        $nextNumber = 1; // Default jika belum ada keluhan
    
        if ($lastComplaint) {
            // Ambil kode keluhan terakhir dan ekstrak nomor urut
            $lastCode = $lastComplaint->Kode_Complaint_Log;
            preg_match('/CL(\d+)-' . $tahun . '/', $lastCode, $matches);
    
            if (isset($matches[1])) {
                $nextNumber = (int)$matches[1] + 1;
            }
        }
    
        // Format nomor urut menjadi 4 digit dengan leading zero
        $formattedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    
        // Return kode keluhan dengan format CLxxxx-YYYY
        return 'CL' . $formattedNumber . '-' . $tahun;
    }
    
    
}
