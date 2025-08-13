<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RFQNegotiation extends Model
{
    use HasFactory;

    protected $table = 'rfq_negotiations';

    protected $fillable = [
        'Kode_RFQ_Negotiation',
        'Kode_PR',
        'Kode_RFQ',
        'Kode_Vendor',
        'Kode_RFQ_Vendor',
        'Kode_RFQ_Vendor_details',
        'Harga_Tawar_Admin',
        'Harga_Tawar_Vendor',
        'Shipping_Cost',
        'Discount',
        'Role',
        'Status',
    ];

    public static function generateKodeRFQNegotiation()
    {
        // Ambil kode RFQ terakhir yang ada di database
        $lastNegotiation = self::orderBy('Kode_RFQ_Negotiation', 'desc')->first();

        // Generate kode baru berdasarkan kode RFQ terakhir
        if ($lastNegotiation) {
            // Ambil angka urut terakhir dari kode RFQ, misalnya RFQ-005 jadi 005
            $lastKode = (int) substr($lastNegotiation->Kode_RFQ_Negotiation, -3); // Mengambil 3 digit terakhir
            $newKode = 'RFQ-' . str_pad($lastKode + 1, 3, '0', STR_PAD_LEFT);  // Format baru: RFQ-001, RFQ-002, ...
        } else {
            // Jika belum ada data, mulai dari RFQ-001
            $newKode = 'RFQ-001';
        }

        return $newKode;
    }


    /**
     * Relasi dengan model PurchaseRequest.
     */
    public function purchaseRequest()
    {
        return $this->belongsTo(PurchaseRequest::class, 'Kode_PR', 'Kode_PR');
    }

    /**
     * Relasi dengan model RFQ.
     */
    public function rfq()
    {
        return $this->belongsTo(RFQ::class, 'Kode_RFQ', 'Kode_RFQ');
    }

    /**
     * Relasi dengan model Vendor.
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'Kode_Vendor', 'Kode_Vendor');
    }

    /**
     * Relasi dengan model RFQVendor.
     */
    public function rfqVendor()
    {
        return $this->belongsTo(RFQVendor::class, 'Kode_RFQ_Vendor', 'Kode_RFQ_Vendor');
    }

    public function rfqVendorDetails() {
        return $this->hasMany(RFQVendorDetails::class, 'Kode_RFQ_Vendor', 'Kode_RFQ_Vendor');
    }

    public function detail()
    {
        return $this->belongsTo(RFQVendorDetails::class, 'Kode_RFQ_Vendor_details', 'Kode_RFQ_Vendor_details');
    }

    public function vendorDetails()
    {
        return $this->hasMany(RFQVendorDetails::class, 'Kode_RFQ_Vendor', 'Kode_RFQ_Vendor');
    }

    public function NegosiasiAdmin()
{
    return $this->hasOne(RFQVendorDetails::class, 'Kode_RFQ_Vendor', 'Kode_RFQ_Vendor');
}
    


}
