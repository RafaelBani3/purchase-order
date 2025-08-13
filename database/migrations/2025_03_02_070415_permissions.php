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
        Schema::create('PERMISSIONS_DB', function (Blueprint $table) {
            $table->bigIncrements('P_ID')->primary();
            $table->string('P_NAME', 255);
            $table->string('P_DESC', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('PERMISSIONS_DB');
    }
};
