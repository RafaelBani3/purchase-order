<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterBarang extends Model
{
    protected $table = 'master_barang';
    protected $primaryKey = 'Kode_Barang';
    public $incrementing = false;
    public $timestamps = true; 

    protected $fillable = 
    [
        'Kode_Barang', 
        'Kode_Kategori',
        'Nama_Barang', 
        'Satuan',
        'Jumlah_Barang_Masuk',
        'Jumlah_Barang_Keluar',
        'Kode_Vendor'
    ];

    // Relasi ke PR Detail
    public function prDetails()
    {
        return $this->hasMany(PurchaseRequestDetail::class, 'Kode_Barang', 'Kode_Barang');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'Kode_Vendor', 'Kode_Vendor');
    }

    // Relasi ke PO Detail
    // public function poDetails()
    // {
    //     return $this->hasMany(PurchaseOrder::class, 'Kode_Barang', 'Kode_Barang');
    // }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'Kode_Kategori', 'Kode_Kategori');
    }

  
    // Relasi ke Asset
    // public function assets()
    // {
    //     return $this->hasMany(Kelola_Asset::class, 'Kode_Barang', 'Kode_Barang');
    // }

    // Relasi ke Maintenance
    // public function maintenances()
    // {
    //     return $this->hasMany(Maintenance::class, 'Kode_Barang', 'Kode_Barang');
    // }

    // Fungsi untuk generate kode barang otomatis
    public static function generateKodeBarang()
    {
        // Logic to generate Kode_Barang, maybe based on existing data
        $lastKode = self::max('Kode_Barang');
        $nextNumber = $lastKode ? substr($lastKode, -4) + 1 : 1;
        return 'BRG-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
