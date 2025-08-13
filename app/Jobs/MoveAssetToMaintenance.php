<?php

namespace App\Jobs;

use App\Models\Kelola_Asset;
use App\Models\Maintenance;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class MoveAssetToMaintenance implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
          // Log job dimulai
          Log::info('MoveAssetToMaintenance job started at ' . now());

          // Ambil semua asset yang sudah melewati Tanggal_Jadwal_Maintenance
          $assets = Kelola_Asset::where('Tanggal_Jadwal_Maintenance', '<=', now())->get();
  
          if ($assets->isEmpty()) {
              Log::info('No assets found for maintenance at ' . now());
          }
  
          foreach ($assets as $asset) {
              // Log untuk asset yang diproses
              Log::info('Processing asset: ' . $asset->Kode_Asset . ' for maintenance at ' . now());
  
              // Pindahkan data ke tabel maintenance
              $kodeMaintenance = Maintenance::generateKodeMaintenance(now()->year);
  
              $maintenance = new Maintenance();
              $maintenance->Kode_Maintenance = $kodeMaintenance;
              $maintenance->Kode_Asset = $asset->Kode_Asset;
              $maintenance->Tanggal_Jadwal_Maintenance = $asset->Tanggal_Jadwal_Maintenance;
              $maintenance->Status_Maintenance = 'Dalam Proses';
              $maintenance->save();
  
              // Log setelah data dipindahkan ke maintenance
              Log::info('Asset ' . $asset->Kode_Asset . ' moved to maintenance with kode ' . $maintenance->Kode_Maintenance);
  
              // Setelah data dipindahkan, tambahkan 5 menit ke Tanggal_Jadwal_Maintenance
              $asset->Tanggal_Jadwal_Maintenance = Carbon::parse($asset->Tanggal_Jadwal_Maintenance)->addMinutes(5);
              $asset->save();
  
              // Log setelah pembaruan Tanggal_Jadwal_Maintenance di asset
              Log::info('Asset ' . $asset->Kode_Asset . ' updated with new Tanggal_Jadwal_Maintenance: ' . $asset->Tanggal_Jadwal_Maintenance);
          }
  
          // Log job selesai
          Log::info('MoveAssetToMaintenance job completed at ' . now());
    }
}
