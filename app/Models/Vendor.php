<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Vendor extends Authenticatable
{
    use HasFactory;

    protected $table = 'vendor';
    protected $primaryKey = 'Kode_Vendor';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'Kode_Vendor',
        'Nama_Vendor',
        'Alamat_Vendor',
        'No_Telp_Vendor',
        'Email_Vendor',
        'PIC_Vendor',
        'Dokumen_Vendor',
        'Status_Vendor,'
    ];

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class, 'Kode_Vendor', 'Kode_Vendor');
    }


    public static function generateKodeVendor()
    {
        // Find the last Kode_Vendor in the database and increment it
        $lastVendor = DB::table('vendor')
                        ->select('Kode_Vendor')
                        ->orderByDesc('Kode_Vendor')
                        ->first();

        if ($lastVendor) {
            // Extract the number and increment it
            $lastNumber = (int) substr($lastVendor->Kode_Vendor, 6);
            $newNumber = $lastNumber + 1;
        } else {
            // Start from 1 if no previous records
            $newNumber = 1;
        }

        // Format as Vendor + 4-digit number with leading zeros
        return 'Vendor' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'Kode_Kategori', 'Kode_Kategori'); // Sesuaikan dengan kolom relasi yang benar
    }

    public function rfqs()
    {
        return $this->hasMany(RFQ::class, 'Kode_Vendor', 'Kode_Vendor');
    }

    public function rfqNegotiations()
    {
        return $this->hasMany(RFQNegotiation::class, 'Kode_PR', 'Kode_PR');
    }
}
