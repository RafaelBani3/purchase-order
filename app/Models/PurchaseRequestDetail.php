<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseRequestDetail extends Model
{
    use HasFactory;

    protected $table = 'purchase_request_detail';

    protected $primaryKey = 'Kode_Item'; 

    public $incrementing = false; 

    protected $fillable = [
        'Kode_Item_PR',
        'Kode_PR',
        'Kode_Barang',
        'Deskripsi_Barang',
        'Jumlah_Barang',
    ];

    // Relasi dengan tabel purchase_request
    public function purchaseRequest()
    {
        return $this->belongsTo(PurchaseRequest::class, 'Kode_PR', 'Kode_PR');
    }

    // Relasi dengan tabel master_barang
    public function masterBarang()
    {
        return $this->belongsTo(MasterBarang::class, 'Kode_Barang', 'Kode_Barang');
    }

    public function rfqs()
    {
        return $this->hasMany(RFQ::class, 'Kode_PR', 'Kode_PR');
    }

    public function rfqNegotiations()
    {
        return $this->hasMany(RFQNegotiation::class, 'Kode_PR', 'Kode_PR');
    }

  
}
