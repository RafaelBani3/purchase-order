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
        Schema::create('USER_ROLES', function (Blueprint $table) {
            $table->unsignedBigInteger('ROLES_ID');
            $table->unsignedBigInteger('USER_ID'); 
            $table->timestamps();

            // Foreign Key
            $table->foreign('ROLES_ID')->references('ROLES_ID')->on('ROLES_DB')->onDelete('cascade');
            $table->foreign('USER_ID')->references('USER_ID')->on('USERS')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('USER_ROLES');
    }
};
