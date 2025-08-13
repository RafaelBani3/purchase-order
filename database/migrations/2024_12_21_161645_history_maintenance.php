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
        Schema::create('maintenance_history', function (Blueprint $table) {
            $table->string('Kode_Maintenance_History')->primary();
            $table->string('Kode_Asset', 30); 
            $table->dateTime('Tanggal_Maintenance'); 

            $table->string('Maintenance_By'); 
            $table->enum('Status_Asset', ['Berfungsi Baik', 'Rusak', 'Hilang', 'Dihancurkan','Menunggu Approval'])->default('Berfungsi Baik');
            $table->text('Catatan')->nullable(); 
            $table->string('Bukti_Maintenance')->nullable(); 
            $table->integer('Durasi_Maintenance')->nullable(); 
            $table->string('Approval_By')->nullable();
            $table->enum('Status_Approval', ['Disetujui', 'Ditolak', 'Menunggu Approval'])->default('Menunggu Approval');
            $table->timestamps(); 

             // Tambahkan foreign key`
            $table->foreign('Kode_Asset')
            ->references('Kode_Asset') 
            ->on('asset') 
            ->onDelete('cascade');      
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_history');
    }
};
