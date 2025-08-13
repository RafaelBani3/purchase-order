<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryMaintenance extends Model
{
    use HasFactory;

    // Tentukan nama tabel yang sesuai
    protected $table = 'maintenance_history';

    // Tentukan primary key
    protected $primaryKey = 'Kode_Maintenance_History';
    public $incrementing = false;
    protected $keyType = 'string';

    // Tentukan kolom yang boleh diisi mass-assignable
    protected $fillable = [
        'Kode_Maintenance_History',
        'Kode_Maintenance',
        'Tanggal_Maintenance',
        'Status_Maintenance',
        'Catatan',
        'Bukti_Maintenance',
        'Status_Approval',
        'Durasi_Maintenance',
        'Approval_By',
        'Status_Approval',
    ];

    // Relasi ke Maintenance
    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class, 'Kode_Maintenance', 'Kode_Maintenance');
    }

    public static function generateKodeMaintenanceHistory($tahun)
    {
      // Ambil urutan terakhir berdasarkan tahun
    $lastKodeMaintenance = self::whereYear('created_at', $tahun)
    ->orderBy('Kode_Maintenance_History', 'desc')
    ->first();

        // Tentukan nomor urut baru
        if ($lastKodeMaintenance) {
            // Ambil nomor urut terakhir dari kode, dan ubah menjadi integer
            preg_match('/(\d+)-(\d{4})$/', $lastKodeMaintenance->Kode_Maintenance_History, $matches);
            $urutan = isset($matches[1]) ? intval($matches[1]) + 1 : 1;
        } else {
            $urutan = 1;
        }

        // Format nomor urut dengan 4 digit
        $formattedUrutan = str_pad($urutan, 4, '0', STR_PAD_LEFT);

        // Generate Kode_Maintenance_History dalam format Maintenance-0001-2024
        return "Maintenance-{$formattedUrutan}-{$tahun}";
    }

    public function asset()
    {
        return $this->belongsTo(Kelola_Asset::class, 'Kode_Asset', 'Kode_Asset');
    }

    public function maintenanceHistory()
{
    return $this->hasMany(HistoryMaintenance::class, 'Kode_Maintenance', 'Kode_Maintenance');
}
}
