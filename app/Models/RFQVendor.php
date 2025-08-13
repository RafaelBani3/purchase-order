<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RFQVendor extends Model
{
    use HasFactory;

  protected $table = 'rfq_vendor';

  protected $primaryKey = 'Kode_RFQ_Vendor';
  public $incrementing = false; 

  protected $keyType = 'string';

  protected $fillable = [
      'Kode_RFQ_Vendor',
      'Kode_RFQ',
      'Kode_PR',
      'Kode_Vendor',
      'VAT',
      'Shipping_Cost',
      'Discount_Percentage',
      'Keterangan',
      'Status_RFQ_Vendor',
  ];

    // Relasi ke tabel PurchaseRequest
    public function purchaseRequest()
    {
        return $this->belongsTo(PurchaseRequest::class, 'Kode_PR', 'Kode_PR');
    }

    // Relasi ke tabel Vendor
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'Kode_Vendor', 'Kode_Vendor');
    }

    // Relasi ke tabel RfqVendorDetail
    public function rfqVendorDetails()
    {
        return $this->hasMany(RFQVendorDetails::class, 'Kode_RFQ_Vendor');
    }

    public function rfqVendorDetail()
    {
        return $this->hasMany(RfqVendorDetails::class, 'Kode_Vendor', 'Kode_Vendor');
    }

    // Relasi dengan tabel rfq_negotiations
    public function rfqNegotiations()
    {
        return $this->hasMany(RfqNegotiation::class, 'Kode_RFQ_Vendor', 'Kode_RFQ_Vendor');
    }
    
    public function details()
    {
        return $this->hasMany(RFQVendorDetails::class, 'Kode_RFQ_Vendor');
    }

    public function rfqDetails()
    {
        return $this->hasMany(RfqDetails::class, 'Kode_RFQ_Vendor', 'Kode_RFQ_Vendor');
    }

    // Relasi dengan RFQ
    public function rfq()
    {
        return $this->belongsTo(Rfq::class, 'Kode_RFQ', 'Kode_RFQ');
    }

    // Menyediakan fungsi untuk menghitung total harga vendor (jika diperlukan)
    public function calculateTotalHargaVendor()
    {
        return $this->Harga_Barang_Vendor * $this->rfqDetail->Jumlah_Barang;
    }

    public static function generateKodeRFQVendor()
    {
        $newNumber = 1;

        // Ambil kode RFQ Vendor terakhir yang ada di database
        $lastKode = RFQVendor::orderBy('Kode_RFQ_Vendor', 'desc')->first();
    
        if ($lastKode) {
            // Ambil bagian angka setelah 'RFQ-Vendor-' dan tambahkan 1
            $lastNumber = (int)substr($lastKode->Kode_RFQ_Vendor, -4); // Mengambil 4 digit terakhir
            $newNumber = $lastNumber + 1;
        }
    
        // Format kode baru
        $newKode = 'RFQ-Vendor-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    
        // Cek jika kode yang baru sudah ada di database
        while (RFQVendor::where('Kode_RFQ_Vendor', $newKode)->exists()) {
            $newNumber++;  // Increment angka
            $newKode = 'RFQ-Vendor-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        }
    
        return $newKode;
    }
}
