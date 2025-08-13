<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    use HasFactory;

    protected $table = 'maintenance';

    protected $primaryKey = 'Kode_Maintenance';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'Kode_Maintenance',
        'Kode_Asset',
        'Tanggal_Jadwal_Maintenance',
        'Tanggal_Maintenance_Dilakukan',
        'Catatan',
        'Bukti_Maintenance',
        'Status_Maintenance',
    ];

    // Fungsi untuk generate Kode_Maintenance otomatis
    public static function generateKodeMaintenance($tahun)
    {
        // Ambil urutan terakhir berdasarkan tahun
        $lastKodeMaintenance = self::whereYear('created_at', $tahun)
        ->orderBy('Kode_Maintenance', 'desc')
        ->first();

    // Tentukan nomor urut baru
    $urutan = $lastKodeMaintenance ? (intval(substr($lastKodeMaintenance->Kode_Maintenance, 3, 4)) + 1) : 1;

    // Format nomor urut dengan 4 digit
    $formattedUrutan = str_pad($urutan, 4, '0', STR_PAD_LEFT);

    // Generate Kode_Maintenance dalam format MT-0001-2024
    return "MT-{$formattedUrutan}-{$tahun}";
    }

    // Relasi dengan Asset (Many to One)
    public function asset()
    {
        return $this->belongsTo(Kelola_Asset::class, 'Kode_Asset', 'Kode_Asset');
    }

    // Override method to generate Kode_Maintenance before saving
    public static function boot()
    {
        parent::boot();

        // Set Kode_Maintenance otomatis sebelum data disimpan
        static::creating(function ($maintenance) {
            if (empty($maintenance->Kode_Maintenance)) {
                $tahun = date('Y'); // Ambil tahun sekarang
                $maintenance->Kode_Maintenance = self::generateKodeMaintenance($tahun);
            }
        });
    }

        // Relasi ke Master Barang
    public function masterBarang()
    {
        return $this->belongsTo(MasterBarang::class, 'Kode_Barang', 'Kode_Barang');
    }

    public function maintenanceHistory()
    {
        return $this->hasMany(HistoryMaintenance::class, 'Kode_Asset','Kode_Asset');
    }

}
