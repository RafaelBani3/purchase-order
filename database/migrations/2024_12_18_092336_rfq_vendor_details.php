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
        Schema::create('rfq_vendor_details', function (Blueprint $table) {
            $table->string('Kode_RFQ_Vendor_details', 50)->primary(); 
            $table->string('Kode_RFQ_Vendor', 50); 
            $table->string('Kode_Barang', 30);
            $table->string('Nama_Barang');  
            $table->string('Brand');
            $table->text('catatan_barang')->nullable(); // Isinya SPECIFIKASI
            $table->integer('Jumlah_Barang');  
            $table->decimal('Harga_Barang', 15, 2);  
            $table->decimal('Total_Harga', 15, 2);  
            $table->string('Garansi');  
            $table->timestamps();

            // Relasi dengan tabel master_barang
            $table->foreign('Kode_RFQ_Vendor')->references('Kode_RFQ_Vendor')->on('rfq_vendor')->onDelete('cascade');
            $table->foreign('Kode_Barang')->references('Kode_Barang')->on('master_barang')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(table: 'rfq_negotiations');
    }
};
