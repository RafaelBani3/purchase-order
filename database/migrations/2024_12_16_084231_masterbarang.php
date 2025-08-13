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
        Schema::create('master_barang', function (Blueprint $table) {
            $table->string('Kode_Barang', 30)->primary();
            $table->string('Kode_Kategori', 30)->nullable();
            $table->string('Nama_Barang');
            $table->string('Satuan')->nullable(); 
            
            $table->integer('Jumlah_Stok_Barang')->default(0); 
            $table->integer('Jumlah_Barang_Masuk')->default(0); 
            $table->integer('Jumlah_Barang_Keluar')->default(0); 
            $table->integer('Jumlah_Barang_Akhir')->default(0); 

            $table->string('Kode_Vendor', 30)->nullable(); 

            $table->timestamps();

            // Relasi ke tabel kategori
            $table->foreign('Kode_Kategori')
                  ->references('Kode_Kategori')
                  ->on('kategori')
                  ->onDelete('cascade')
                  ->onUpdate('set null'); 

            // Relasi ke tabel vendor
            $table->foreign('Kode_Vendor')->references('Kode_Vendor')->on('vendor')
            ->onDelete('set null')
            ->onUpdate('cascade');

        });
    }

    public function down()
    {
        Schema::dropIfExists('master_barang');
    }
};
