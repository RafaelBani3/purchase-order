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
        Schema::create('purchase_request', function (Blueprint $table) {
            $table->string('Kode_PR', 30)->primary(); 
            $table->string('Kode_Karyawan')->nullable();

            $table->date('Tanggal_Dibuat')->default(now()); 
            $table->date('Tanggal_Diperlukan')->default(now()); 
            $table->string('Project_Name')->nullable(); 
            $table->string('Alamat_Perusahan')->nullable(); 
            $table->string('Tujuan_PR');
            
            $table->enum('Status_PR', [
                'Menunggu Approval', 
                'DiSetujui',
                'Pending',
                'DiProses', 
                'Terdapat Keluhan', 
                'Ditolak', 
                'In Shipping',
                'Goods have arrived',
                'Selesai'
            ])->default('Menunggu Approval');
            
            $table->dateTime('Tanggal_Persetujuan')->nullable(); 
            $table->string('Diproses_Oleh')->nullable();
            $table->text('Catatan')->nullable(); 
            $table->string('DiTerima_Oleh')->nullable(); 

            $table->timestamps();

            // Foreign key constraint
            $table->foreign('Kode_Karyawan')->references('Kode_Karyawan')->on('datakaryawan')->onDelete('cascade');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(table: 'purchase_request');

    }
};
