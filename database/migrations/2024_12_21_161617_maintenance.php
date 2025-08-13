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
        Schema::create('maintenance', function (Blueprint $table) {
            $table->string('Kode_Maintenance', 30)->primary(); 
            $table->string('Kode_Asset', 30); 
            $table->date('Tanggal_Jadwal_Maintenance');
            $table->enum('Status_Maintenance', ['Dalam Proses', 'Selesai', 'Pending Approval', 'Requires Evidence'])->default('Dalam Proses');
            $table->text('Catatan')->nullable(); 
            $table->string('Bukti')->nullable(); 
            $table->timestamps();
        
            $table->foreign('Kode_Asset')->references('Kode_Asset')->on('asset')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(table: 'maintenance');
    }
};
