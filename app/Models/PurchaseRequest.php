<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseRequest extends Model
{
    use HasFactory;

    protected $table = 'purchase_request'; 

    protected $primaryKey = 'Kode_PR'; 

    public $incrementing = false; 

    protected $keyType = 'string';

    protected $fillable = [
        'Kode_PR',
        'Kode_Karyawan',
        'Tanggal_Dibuat',
        'Tanggal_Diperlukan',
        'Project_Name',
        'Alamat_Perusahan',
        'Tujuan_PR',
        'Status_PR',
        'Tanggal_Persetujuan',
        'Diproses_Oleh',
        'Catatan',
        'Departement',
    ];

    protected $dates = [
        'Tanggal_Dibuat',
        'Tanggal_Diperlukan',
        'Tanggal_Persetujuan',
    ];

    //  relasi dengan model DataKaryawan 
    public function dataKaryawan()
    {
        return $this->belongsTo(User::class, 'Kode_Karyawan', 'Kode_Karyawan');
    }

      // Perbaiki relasi PR Detail
      public function PRDetails()
      {
          return $this->hasMany(PurchaseRequestDetail::class, 'Kode_PR', 'Kode_PR'); // Menggunakan Kode_PR untuk relasi
      }

          // Relasi dengan RFQ
    public function rfqs()
    {
        return $this->hasMany(RFQ::class, 'Kode_PR', 'Kode_PR');
    }

    public function rfqNegotiations()
    {
        return $this->hasMany(RFQNegotiation::class, 'Kode_PR', 'Kode_PR');
    }

    public function purchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::class, 'Kode_PR', 'Kode_PR');
    }
}
