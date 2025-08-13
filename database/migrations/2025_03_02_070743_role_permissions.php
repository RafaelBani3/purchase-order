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
        Schema::create('ROLE_PERMISSIONS', function (Blueprint $table) {
            $table->unsignedBigInteger('ROLES_ID');
            $table->unsignedBigInteger('PERMISSIONS_ID');
            $table->timestamps();
            
            // Foreign Key
            $table->foreign('ROLES_ID')->references('ROLES_ID')->on('ROLES_DB');
            $table->foreign('PERMISSIONS_ID')->references('P_ID')->on('PERMISSIONS_DB');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ROLE_PERMISSIONS');
    }
};
