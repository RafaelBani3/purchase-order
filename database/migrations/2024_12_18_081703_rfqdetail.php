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
        Schema::create('rfq_details', function (Blueprint $table) {

            $table->string('Kode_RFQ_Details', 50)->primary(); // Relasi ke tabel RFQ
            $table->string('Kode_RFQ', 50); // Relasi ke tabel RFQ
            $table->string('Kode_Barang', 30); // Relasi ke tabel Master Barang
            $table->string('Nama_Barang'); // Nama barang
            $table->text(column: 'Deskripsi_Barang')->nullable(); // Deskripsi barang
            $table->integer('Jumlah_Barang'); // Jumlah barang yang diajukan
            $table->string('Satuan'); // Satuan barang (misal pcs, kg)

            // Metadata dan relasi
            $table->timestamps();
            $table->foreign('Kode_RFQ')->references('Kode_RFQ')->on('rfqs')->onDelete('cascade');
            $table->foreign('Kode_Barang')->references('Kode_Barang')->on('master_barang')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rfq_details');
    }
};
