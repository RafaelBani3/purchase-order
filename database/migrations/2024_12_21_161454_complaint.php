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
        Schema::create('complaint_log', function (Blueprint $table) {
            $table->string('Kode_Complaint_Log', 30)->primary();
            $table->string('Kode_PO', 30);
            $table->enum('Tipe_Keluhan', ['Barang Kurang', 'Barang Lebih', 'Barang Rusak', 'Barang Tidak Sesuai', 'Lainnya']); 
            $table->string('Keluhan'); 
            $table->enum('Status_Keluhan', ['Menunggu Tindakan', 'Dalam Proses', 'Selesai'])->default('Menunggu Tindakan');
            $table->text('Tindak_Lanjut')->nullable(); 
            $table->dateTime('Tanggal_Keluhan')->default(now()); 
            $table->string('Bukti')->nullable(); 
            $table->timestamps();
        
            // Foreign key yang menghubungkan Complaint Log dengan Purchase Order
            $table->foreign('Kode_PO')->references('Kode_PO')->on('purchase_order')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(table: 'complaint_log');

    }
};
