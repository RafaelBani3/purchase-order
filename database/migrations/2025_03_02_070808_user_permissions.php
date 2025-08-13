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
        Schema::create('USER_PERMISSIONS', function (Blueprint $table) {
            $table->unsignedBigInteger('USER_ID');
            $table->unsignedBigInteger('PERMISSIONS_ID');
            $table->timestamps();

            // Foreign Key
            $table->foreign('USER_ID')->references('USER_ID')->on('USERS');
            $table->foreign('PERMISSIONS_ID')->references('P_ID')->on('PERMISSIONS_DB');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('USER_PERMISSIONS');
    }
};
