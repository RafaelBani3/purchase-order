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
          // Create Purchase Order Table
          Schema::create('purchase_order', function (Blueprint $table) {
            $table->string('Kode_PO', 30)->primary(); 
            $table->string('Kode_PR', 30); 
            $table->string('Kode_Vendor', 30);
            $table->string('Kode_Karyawan')->nullable(); 

            $table->date('Tanggal_PO_Dibuat')->default(now()); 
            $table->dateTime('Tanggal_Diperlukan')->nullable(); 

            $table->string('Project_Name')->nullable(); 
            $table->string('Alamat_Perusahaan')->nullable(); 
            $table->string('Tujuan_PO'); 

            $table->string('Departement'); 

            $table->dateTime('Tanggal_Barang_Diterima')->nullable();  
            $table->string('DiTerima_Oleh')->nullable(); 
            $table->string('Term_Of_Payment')->nullable(); 

            $table->decimal('Shipping_Cost', 15, 2)->nullable();
            $table->decimal('Discount', 15, 2)->nullable();
            $table->decimal('VAT', 15, 2)->nullable();
            $table->decimal('Grand_Total', 15, 2)->default(0); 

            $table->dateTime('Tanggal_Persetujuan')->useCurrent()->nullable(); 
            $table->string('Diproses_Oleh')->nullable();
            $table->text('Catatan')->nullable(); 
            $table->enum('Status_PO', [
                'Menunggu Approval', 
                'DiSetujui', 
                'DiProses', 
                'Terdapat Keluhan', 
                'Ditolak',
                'Dalam Pengiriman', 
                'Selesai'
            ])->default('Menunggu Approval');
            

            $table->timestamps();

            // Foreign key constraints
            $table->foreign('Kode_Karyawan')->references('Kode_Karyawan')->on('datakaryawan')->onDelete('cascade');
            $table->foreign('Kode_PR')->references('Kode_PR')->on('purchase_request')->onDelete('cascade');
            $table->foreign('Kode_Vendor')->references('Kode_Vendor')->on('vendor')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(table: 'purchase_order');
    }
};
