<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderDetails extends Model
{
    protected $table = 'purchase_order_detail';

    protected $primaryKey = 'Kode_Item_PO'; 

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'Kode_Item_PO',
        'Kode_PO', 
        'Kode_Barang',
        'Nama_Barang',
        'Deskripsi_Barang',
        'Jumlah_Barang',
        'Currency',
        'Harga_Barang',
        'Total_Harga',
        'Kode_Vendor',
        'Brand',
        'Garansi',
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'Kode_PO');
    }

    public function masterBarang()
    {
        return $this->belongsTo(MasterBarang::class, 'Kode_Barang', 'Kode_Barang');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'Kode_Vendor', 'Kode_Vendor');
    }
}
