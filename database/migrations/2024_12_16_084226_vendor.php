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

        Schema::create('vendor', function (Blueprint $table) {
            $table->string('Kode_Vendor', 30)->primary();
            $table->string('NPWP');     
            $table->string('Nama_Vendor');
            $table->string('Alamat_Vendor');
            $table->string('No_Telp_Vendor');
            $table->string('Email_Vendor');
            $table->string('Password');
            $table->string('PIC_Vendor');
            $table->enum('Status_Vendor', ['Active', 'Not Active'])->default('Active');
            $table->json('Dokumen_Vendor')->nullable();
            $table->string('Kode_Kategori', 30)->nullable();

            $table->timestamps();
            
            // Relasi ke tabel kategori
            $table->foreign('Kode_Kategori')
                ->references('Kode_Kategori')
                ->on('kategori')
                ->onDelete('cascade');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(table: 'vendor');
    }
};
