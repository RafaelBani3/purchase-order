<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class RFQ extends Model
{
       /** @use HasFactory<\Database\Factories\UserFactory> */
       use HasFactory, Notifiable;

       /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */

        use HasFactory;

    protected $table = 'rfqs';

    protected $primaryKey = 'Kode_RFQ'; 

    public $incrementing = false; 

    protected $fillable = [
        'Kode_RFQ',
        'Kode_PR',
        'Kode_Vendor',
        'Term_Of_Payment',
        'Shipping_Date',
        'Shipping_Cost',
        'Discount',
        'VAT',
        'Grand_Total',
        'Status_RFQ',
    ];

      // Relasi ke tabel RFQ Detail
      public function details()
      {
          return $this->hasMany(RFQDetails::class, 'Kode_RFQ', 'Kode_RFQ');
      }

    public function rfqDetails()
    {
        return $this->hasMany(RFQDetails::class, 'Kode_RFQ', 'Kode_RFQ');
    }

    public function masterBarang()
    {
        return $this->belongsTo(MasterBarang::class, 'Kode_Barang', 'Kode_Barang');
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class, 'Kode_RFQ', 'Kode_RFQ');
    }


    // Tentukan relasi dengan model PurchaseRequest
    public function purchaseRequest()
    {
        return $this->belongsTo(PurchaseRequest::class, 'Kode_PR', 'Kode_PR');
    }

    // Relasi dengan Vendor (jika ada)
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'Kode_Vendor', 'Kode_Vendor');
    }
    
    public function vendors()
    {
        return $this->hasMany(RfqVendor::class, 'Kode_RFQ', 'Kode_RFQ');
    }


    // Optional: Menambahkan relasi dengan tabel PurchaseRequestDetail jika diperlukan
    public function purchaseRequestDetails()
    {
        return $this->hasMany(PurchaseRequestDetail::class, 'Kode_PR', 'Kode_PR');
    }

    // public function masterBarang()
    // {
    //     return $this->belongsTo(MasterBarang::class, 'Kode_Barang', 'Kode_Barang');
    // }

        // Fungsi untuk generate kode RFQ
        public static function generateKode_RFQ()
        {
            // Ambil bulan dan tahun saat ini
            $month = strtoupper(date('m')); // Bulan dalam angka
            $year = date('y'); // Dua angka terakhir tahun
        
            // Konversi bulan menjadi angka Romawi
            $romawiMonths = [
                '01' => 'I', '02' => 'II', '03' => 'III', '04' => 'IV', '05' => 'V', 
                '06' => 'VI', '07' => 'VII', '08' => 'VIII', '09' => 'IX', 
                '10' => 'X', '11' => 'XI', '12' => 'XII'
            ];
            $monthRoman = $romawiMonths[$month];
        
            // Query untuk mencari Kode_RFQ terakhir di database berdasarkan bulan dan tahun
            $lastRFQ = DB::table('rfqs')
                ->where('Kode_RFQ', 'like', "RFQ-{$monthRoman}-{$year}-%") // Filter berdasarkan bulan dan tahun
                ->orderBy('Kode_RFQ', 'desc') // Urutkan berdasarkan Kode_RFQ (terbaru)
                ->first();
        
            if ($lastRFQ) {
                // Ekstrak angka terakhir dari Kode_RFQ
                $lastNumber = (int) substr($lastRFQ->Kode_RFQ, strrpos($lastRFQ->Kode_RFQ, '-') + 1); 
                $newNumber = $lastNumber + 1; // Increment angka terakhir
            } else {
                // Jika belum ada data di bulan & tahun ini, mulai dari 1
                $newNumber = 1;
            }
        
            // Format sebagai 'RFQ-IX-24-0001', dengan 4 digit angka
            return 'RFQ-' . $monthRoman . '-' . $year . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        }
        
        // Event creating untuk otomatisasi kode
        protected static function boot()
        {
            parent::boot();
    
            static::creating(function ($model) {
                if (empty($model->Kode_RFQ)) {
                    // Menggunakan metode generateKode_RFQ untuk otomatisasi
                    $model->Kode_RFQ = self::generateKode_RFQ();
                }
            });
        }

        public function rfqNegotiations()
        {
            return $this->hasMany(RFQNegotiation::class, 'Kode_PR', 'Kode_PR');
        }
}   
