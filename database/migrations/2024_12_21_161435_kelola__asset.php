<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('asset', function (Blueprint $table) {
            $table->string('Kode_Asset', 30)->primary(); 
            $table->string('Kode_PO', 30); 
            $table->string('No_Invoice', 40); 
            $table->string('Project_Name')->nullable();
            $table->dateTime('Tanggal_PO_Dibuat')->nullable(); 
            $table->dateTime('Tanggal_Barang_Diterima')->nullable();  
            $table->timestamp('Tanggal_Jadwal_Maintenance')->nullable();

            $table->string('Kode_Barang', 30);
            // Relasi Dengan Table DataBarang
            $table->string('Nama_Barang');
            $table->string('Deskripsi_Barang')->nullable();
            $table->integer('Jumlah_Barang'); 
            // End Of Relasi
            $table->decimal('Harga_Barang', 10, 2); 

            $table->string('Kode_Karyawan'); 
            $table->string('Departement')->nullable();

            $table->string('Kode_Vendor', 30); 
            $table->string('Nama_Vendor')->nullable();
            
            $table->enum('Status_Asset', ['Aktif', 'Pengeluaran', 'DiHancurkan', 'Hilang', 'Dalam Perbaikan','Rusak','Menunggu Approval'])->default('Aktif'); 
            $table->string('Bukti_Invoice')->nullable(); 
            $table->timestamps();

            // Foreign Key Constraints
            $table->foreign('Kode_PO')->references('Kode_PO')->on('purchase_order')->onDelete('cascade');
            $table->foreign('Kode_Karyawan')->references('Kode_Karyawan')->on('datakaryawan')->onDelete('cascade');
            $table->foreign('Kode_Vendor')->references('Kode_Vendor')->on('vendor')->onDelete('cascade');
            $table->foreign('Kode_Barang')->references('Kode_Barang')->on('master_barang')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(table: 'asset');
    }
};
