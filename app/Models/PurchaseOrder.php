<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $table = 'purchase_order';
    protected $primaryKey = 'Kode_PO';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'Kode_PO',
        'Kode_PR',
        'Kode_Vendor',
        'Kode_Karyawan',

        'Tanggal_PO_Dibuat',
        'Tanggal_Diperlukan',
        'Term_Of_Payment',
        'Tanggal_Barang_Diterima',
        'DiTerima_Oleh',
        'Tanggal_Persetujuan',
        'Tujuan_PO',
        'Project_Name',
        'Alamat_Perusahaan',
        'Departement',
        'Status_PO',
        'Discount',
        'VAT',
        'Shipping_Cost',
        'Grand_Total',
        'Diproses_Oleh',
        'Catatan',
    ];

    public function assets()
    {
        return $this->hasMany(Kelola_Asset::class, 'Kode_PO', 'Kode_PO'); // Sesuaikan nama foreign key dan kolom primary key
    }

    public function purchaseRequest()
    {
        return $this->belongsTo(PurchaseRequest::class, 'Kode_PR', 'Kode_PR');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'Kode_Vendor', 'Kode_Vendor');
    }

    public function Karyawan()
    {
        return $this->belongsTo(User::class, 'Kode_Karyawan', 'Kode_Karyawan');
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderDetails::class, 'Kode_PO' , 'Kode_PO');
    }

    public function details()
    {
        return $this->hasMany(PurchaseOrderDetails::class, 'Kode_PO', 'Kode_PO');
    }

    // public function assets()
    // {
    //     return $this->hasMany(Kelola_Asset::class, 'Kode_PO', 'Kode_PO');
    // }

     // Function to generate the Kode_PO based on the specified format
     public static function generateKodePO($projectName)
     {
         // Mapping abbreviation for project names
         $projectAbbreviation = [
             'PT. Pinang Coal Indonesia' => 'PCI',
             'PT. Pinang Export Indonesia' => 'PEI',
             'PT. Equatorial Bumi Persada' => 'EBP',
             'PT. Energi Coal Prima' => 'ECP',
         ];
     
         // Get abbreviation for the project name
         $abbreviation = $projectAbbreviation[$projectName] ?? strtoupper(substr($projectName, 0, 3));
     
         // Get the last Kode_PO for the given project
         $lastKodePO = self::where('Project_Name', $projectName)
                         ->whereYear('Tanggal_PO_Dibuat', now()->year)
                         ->orderByDesc('Kode_PO')
                         ->first();
     
         // Extract the last sequence number and increment
         $sequence = $lastKodePO ? ((int)substr($lastKodePO->Kode_PO, strlen($abbreviation) + 1, 4) + 1) : 1;
     
         // Format the sequence with padding to four digits
         $sequencePadded = str_pad($sequence, 4, '0', STR_PAD_LEFT);
     
         // Get the month in Roman numerals
         $month = now()->format('n'); // Current month number
         $romanMonths = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
         $monthRoman = $romanMonths[$month];
     
         // Get the current year
         $year = now()->year;
     
         // Format the full Kode_PO
         return "{$abbreviation}-{$sequencePadded}-{$monthRoman}-{$year}";
     }

    public function rfq()
    {
        return $this->belongsTo(Rfq::class, 'Kode_RFQ', 'Kode_RFQ');
    }

    public function rfqs()
    {
        return $this->hasMany(RFQ::class, 'kode_pr', 'Kode_PR');
    }

    public function purchaseOrderDetail()
    {
        return $this->hasMany(PurchaseOrderDetails::class, 'Kode_PO', 'Kode_PO');
    }

     
}
