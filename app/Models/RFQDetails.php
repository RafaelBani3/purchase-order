<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class RFQDetails extends Model
{
    use HasFactory;

    protected $table = 'rfq_details';

    protected $primaryKey = 'Kode_RFQ_Details'; 

    public $incrementing = false; 

    protected $fillable = [
        'Kode_RFQ_Details',
        'Kode_RFQ',
        'Kode_Barang',
        'Nama_Barang',
        'Deskripsi_Barang',
        'Jumlah_Barang',
        'Satuan',
        'Penawaran_Harga',
        'Harga_Barang',
        'Total_Harga',
    ];

    // Relasi ke tabel RFQ
    public function rfq()
    {
        return $this->belongsTo(RFQ::class, 'Kode_RFQ', 'Kode_RFQ');
    }

    // Relasi ke tabel Master Barang
    public function masterBarang()
    {
        return $this->belongsTo(MasterBarang::class, 'Kode_Barang', 'Kode_Barang');
    }


    
    // Fungsi untuk generate Kode_RFQ_Details
    public static function generateKode_RFQ_Details()
    {
        // Cari Kode_RFQ_Details terakhir dan urutkan berdasarkan Kode_RFQ_Details
        $lastRFQDetail = DB::table('rfq_details')
                            ->select('Kode_RFQ_Details')
                            ->orderByDesc('Kode_RFQ_Details')
                            ->first();

        if ($lastRFQDetail) {
            // Ekstrak angka dari Kode_RFQ_Details dan increment
            $lastNumber = (int) substr($lastRFQDetail->Kode_RFQ_Details, 13); // Mengambil angka setelah 'RFQ-Details-'
            $newNumber = $lastNumber + 1;
        } else {
            // Mulai dari 1 jika belum ada data
            $newNumber = 1;
        }

        // Format sebagai 'RFQ-Details-' + angka 4 digit dengan leading zeros
        return 'RFQ-Details-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    // Event creating untuk otomatisasi kode
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->Kode_RFQ_Details)) {
                // Menggunakan metode generateKode_RFQ_Details untuk otomatisasi
                $model->Kode_RFQ_Details = self::generateKode_RFQ_Details();
            }
        });
    }

    public function rfqNegotiations()
    {
        return $this->hasMany(RFQNegotiation::class, 'Kode_PR', 'Kode_PR');
    }

    public function rfqVendor()
    {
        return $this->belongsTo(RFQVendor::class, 'Kode_RFQ_Vendor', 'Kode_RFQ_Vendor');
    }

    public function rfqVendorDetails()
    {
        return $this->hasMany(RFQDetails::class, 'Kode_RFQ', 'Kode_RFQ');
    }
    

}
