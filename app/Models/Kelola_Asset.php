<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\AssetMaintenanceNotification;

class Kelola_Asset extends Model
{
    use HasFactory;

     // Tentukan nama tabel yang sesuai jika tidak sesuai dengan konvensi
     protected $table = 'asset';

     // Tentukan primary key jika tidak sesuai dengan konvensi
     protected $primaryKey = 'Kode_Asset';
     public $incrementing = false;
     protected $keyType = 'string';
     // Tentukan kolom yang boleh diisi mass-assignable

     public $timestamps = false;

     protected $fillable = [
         'Kode_Asset',
         'Kode_PO',
         'No_Invoice',
         'Kode_Karyawan',
         'Kode_Barang',
         'Nama_Barang',
         'Deskripsi_Barang',
         'Departement',
         'Tanggal_PO_Dibuat',
         'Tanggal_Barang_Diterima',
         'Jumlah_Barang',
         'Harga_Barang',
         'Status_Asset',
         'Bukti_Invoice',
         'Kode_Vendor',
         'Status_Approval',
     ];
 
     // Relasi dengan PurchaseRequest (one-to-many)
     public function purchaseRequest()
     {
         return $this->belongsTo(PurchaseRequest::class, 'Kode_PO', 'Kode_PO');
     }
 
     // Relasi dengan Karyawan (one-to-many)
     public function karyawan()
     {
         return $this->belongsTo(User::class, 'Kode_Karyawan', 'Kode_Karyawan');
     }

    // Relasi ke tabel terkait
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'Kode_PO', 'Kode_PO');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'Kode_Vendor', 'Kode_Vendor');
    }

    public function barang()
    {
        return $this->belongsTo(MasterBarang::class, 'Kode_Barang', 'Kode_Barang');
    }
    public function rfq()
    {
        return $this->belongsTo(Rfq::class, 'Kode_RFQ', 'Kode_RFQ');
    }
    public function rfqDetails()
    {
        return $this->hasMany(RFQDetails::class, 'Kode_RFQ', 'Kode_RFQ');
    }
    
   

      // Fungsi untuk generate Kode_Asset otomatis
      public static function generateKodeAsset($departemen)
      {
          $tahun = date('Y');
      
          // Ambil kode terakhir berdasarkan departemen dan tahun
          $lastKodeAsset = self::where('Departement', $departemen)
              ->whereYear('Tanggal_PO_Dibuat', $tahun)
              ->orderBy('Kode_Asset', 'desc')
              ->first();
      
          // Tentukan nomor urut baru
          $urutan = $lastKodeAsset 
              ? intval(explode('-', $lastKodeAsset->Kode_Asset)[2]) + 1 
              : 1;
      
          // Format nomor urut dengan 4 digit
          $formattedUrutan = str_pad($urutan, 4, '0', STR_PAD_LEFT);
      
          // Generate Kode_Asset
          return "ASSET-{$departemen}-{$formattedUrutan}-{$tahun}";
      }
      
      
      public static function boot()
      {
          parent::boot();
      
          static::creating(function ($asset) {
              if (empty($asset->Kode_Asset)) {
                  $asset->Kode_Asset = self::generateKodeAsset($asset->Departement);
              }
          });
      }

     
   public function masterBarang()
   {
       return $this->belongsTo(MasterBarang::class, 'Kode_Barang', 'Kode_Barang');
   }

   public function maintenanceHistory()
   {
       return $this->hasMany(HistoryMaintenance::class, 'Kode_Asset', 'Kode_Asset');
   }

    public static function moveAssetsToMaintenance()
    {
        try {
            // Ambil data asset yang berstatus 'Active' atau 'Rusak' dan sudah waktunya dipindahkan
            Log::info("Memulai proses pengambilan data aset untuk dipindahkan ke Maintenance.");
            Log::info('Waktu sekarang di Laravel', ['now' => now()]);

            $assetsToMove = Kelola_Asset::whereIn('Status_Asset', ['Aktif', 'Rusak'])
                ->where('Tanggal_Jadwal_Maintenance', '<=', now())
                ->get();

            Log::info("Data aset berhasil diambil.", [
                    'Jumlah Aset' => $assetsToMove->count(),
            ]);

                
            foreach ($assetsToMove as $asset) {
                try {
                    // Pindahkan data ke tabel Maintenance
                    Maintenance::create([
                        'Kode_Asset' => $asset->Kode_Asset,
                        'Nama_Barang' => $asset->Nama_Barang,
                        'Deskripsi_Barang' => $asset->Deskripsi_Barang,
                        'Departement' => $asset->Departement,
                        'Tanggal_Jadwal_Maintenance' => now(),
                        'Status_Maintenance' => 'Dalam Proses',
                    ]);

                    Log::info("Aset berhasil dipindahkan ke tabel Maintenance.", [
                        'Kode_Asset' => $asset->Kode_Asset,
                    ]);

                    // Update status asset di tabel Kelola_Asset menjadi 'Dalam Perbaikan'
                    $asset->Status_Asset = 'Dalam Perbaikan';

                    // Update Tanggal_Jadwal_Maintenance dengan menambahkan 10 menit dari waktu saat ini
                    // $asset->Tanggal_Jadwal_Maintenance = now()->addMinutes(10);

                    // Simpan perubahan
                    $asset->save();

                    // Kirim email notifikasi
                    Mail::to('rafaelbani03@gmail.com')->send(new AssetMaintenanceNotification($asset));

                    Log::info("Email notifikasi berhasil dikirim.", [
                        'Email Tujuan' => 'rafaelbani03@gmail.com',
                        'Kode_Asset' => $asset->Kode_Asset,
                    ]);

                    // Log berhasil untuk setiap aset
                    Log::info("Aset berhasil dipindahkan ke Maintenance", [
                        'Kode_Asset' => $asset->Kode_Asset,
                        'Nama_Barang' => $asset->Nama_Barang,
                        'Tanggal_Jadwal_Maintenance' => $asset->Tanggal_Jadwal_Maintenance,
                    ]);
                } catch (\Exception $e) {
                    // Log error jika terjadi kesalahan untuk aset tertentu
                    Log::error("Gagal memindahkan aset ke Maintenance", [
                        'Kode_Asset' => $asset->Kode_Asset,
                        'Nama_Barang' => $asset->Nama_Barang,
                        'Error' => $e->getMessage(),
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Log error umum jika query awal gagal
            Log::critical("Gagal mengambil data aset untuk dipindahkan ke Maintenance", [
                'Error' => $e->getMessage(),
            ]);
        }
    }
}
