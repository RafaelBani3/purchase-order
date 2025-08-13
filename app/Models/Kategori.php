<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
        // Tentukan nama tabel yang sesuai jika tidak sesuai dengan konvensi
        protected $table = 'kategori';

        // Tentukan primary key jika tidak sesuai dengan konvensi
        protected $primaryKey = 'Kode_Kategori';
        public $incrementing = false;
        protected $keyType = 'string';
        // Tentukan kolom yang boleh diisi mass-assignable
        protected $fillable = [
            'Kode_Kategori',
            'Nama_Kategori',
        ];

      public function barang()
    {
        return $this->hasMany(MasterBarang::class, 'Kode_Kategori', 'Kode_Kategori');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'Kode_Vendor', 'Kode_Vendor');
    }

      public static function generateKodeKategori()
      {
          // Tentukan prefix untuk kode kategori
          $prefix = 'KTG';
      
          // Ambil kode kategori terakhir yang sesuai dengan prefix
          $lastKode = Kategori::where('Kode_Kategori', 'LIKE', "$prefix-%")
              ->orderBy('Kode_Kategori', 'desc')
              ->value('Kode_Kategori');
      
          // Ambil angka terakhir dari kode kategori jika ada, lalu increment
          $increment = $lastKode ? ((int) substr($lastKode, strlen($prefix) + 1)) + 1 : 1;
      
          // Format dengan padding angka (4 digit)
          return $prefix . '-' . str_pad($increment, 4, '0', STR_PAD_LEFT);
      }
}
