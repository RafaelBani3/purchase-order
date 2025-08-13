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
        Schema::create('purchase_order_detail', function (Blueprint $table) {
            $table->string('Kode_Item_PO', 30)->primary();
            $table->string('Kode_PO', 30); 
            $table->string('Kode_Barang', 30); 
            $table->string('Kode_Vendor', 30);

            // Relasi Ke MasterBarang
            $table->string('Brand')->nullable();   // Kolom Brand
            $table->string('Nama_Barang');
            $table->string('Deskripsi_Barang'); 
            $table->integer('Jumlah_Barang'); 
            // End Relasi Masterbarang

            $table->string('Currency', 3)->default('IDR');
            $table->decimal('Harga_Barang', 15, 2); 
            $table->decimal('Total_Harga', 15, 2); 
            $table->string('Garansi')->nullable(); // Kolom Garansi
            $table->timestamps();

             // Menambahkan kolom Kode_Vendor
    
             // Menambahkan foreign key ke tabel vendor
             $table->foreign('Kode_Vendor')->references('Kode_Vendor')->on('vendor')->onDelete('cascade');

            // Foreign Key
            $table->foreign('Kode_PO')->references('Kode_PO')->on('purchase_order')->onDelete('cascade');
            $table->foreign('Kode_Barang')->references('Kode_Barang')->on('master_barang')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(table: 'purchase_order_detail');
    }
};
