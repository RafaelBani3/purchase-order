<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RFQVendorDetails extends Model
{
    use HasFactory;

    protected $table = 'rfq_vendor_details';

    protected $primaryKey = 'Kode_RFQ_Vendor_details';
    public $incrementing = false; 

    protected $keyType = 'string';

    protected $fillable = [
        'Kode_RFQ_Vendor_details',
        'Kode_RFQ_Vendor',
        'Kode_Barang',
        'Nama_Barang',
        'Brand',
        'Jumlah_Barang',
        'Harga_Barang',
        'Total_Harga',
        'catatan_barang',
        'Garansi',
    ];

    // Di model RFQVendorDetail
    public function rfqNegotiation()
    {
        return $this->belongsTo(RFQNegotiation::class, 'Kode_RFQ_Vendor', 'Kode_RFQ_Vendor');
    }
    

    // public function rfqNegotiations()
    // {
    //     return $this->belongsTo(RFQNegotiation::class, 'Kode_RFQ_Negotiation');

    // }



    // Relasi ke tabel MasterBarang
    public function masterBarang()
    {
        return $this->belongsTo(MasterBarang::class, 'Kode_Barang', 'Kode_Barang');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'Kode_Kategori', 'Kode_Kategori');
    }

    // Relasi ke tabel RfqVendor
    public function rfqVendor()
    {
        return $this->belongsTo(RfqVendor::class, 'Kode_RFQ_Vendor', 'Kode_RFQ_Vendor');
    }

    public function rfqDetails()
    {
        return $this->hasMany(RFQDetails::class, 'Kode_RFQ', 'Kode_RFQ');
    }

    public static function generateKodeRFQVendorDetails()
    {
        $newNumber = 1;

        // Ambil kode RFQ Vendor Detail terakhir yang ada di database
        $lastKode = RFQVendorDetails::orderBy('Kode_RFQ_Vendor_details', 'desc')->first();
        
        if ($lastKode) {
            // Ambil bagian angka setelah 'RFQ-Vendor-Det-' dan tambahkan 1
            $lastNumber = (int)substr($lastKode->Kode_RFQ_Vendor_details, -4); // Mengambil 4 digit terakhir
            $newNumber = $lastNumber + 1;
        }
        
        // Format kode baru
        $newKode = 'RFQ-Vendor-Det-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        
        // Cek jika kode yang baru sudah ada di database
        while (RFQVendorDetails::where('Kode_RFQ_Vendor_details', $newKode)->exists()) {
            $newNumber++;  // Increment angka
            $newKode = 'RFQ-Vendor-Det-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        }
        
        return $newKode;
    }


}