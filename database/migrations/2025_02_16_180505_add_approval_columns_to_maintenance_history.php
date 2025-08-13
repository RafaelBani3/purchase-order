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
        Schema::table('maintenance_history', function (Blueprint $table) {
            // Menambahkan kolom Approval_By untuk mencatat pihak yang menyetujui/menolak
            $table->string('Approval_By')->nullable()->after('Maintenance_By');

            // Menambahkan kolom Status_Approval untuk mencatat status persetujuan
            $table->enum('Status_Approval', ['Disetujui', 'Ditolak', 'Menunggu Approval'])->default('Menunggu Approval')->after('Approval_By');
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_history', function (Blueprint $table) {
            $table->dropColumn(['Approval_By', 'Status_Approval']);
        });
    }
    
};
