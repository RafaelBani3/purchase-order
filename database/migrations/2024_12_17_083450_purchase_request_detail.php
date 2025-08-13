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
        Schema::create('purchase_request_detail', function (Blueprint $table) {
            $table->string('Kode_Item_PR', 30)->primary();
            $table->string('Kode_PR', 30); 
            $table->string('Kode_Barang', 30);
            $table->string('Deskripsi_Barang');
            $table->integer('Jumlah_Barang');
            $table->timestamps();   
        
            // Foreign Key
            $table->foreign('Kode_PR')->references('Kode_PR')->on('purchase_request')->onDelete('cascade');
            $table->foreign('Kode_Barang')->references('Kode_Barang')->on('master_barang')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_request_detail');
    }
};
