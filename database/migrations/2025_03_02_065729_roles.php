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
        Schema::create('ROLES_DB', function (Blueprint $table) {
            $table->bigIncrements('ROLES_ID')->primary();
            $table->string('ROLES_NAME', 255);
            $table->string('ROLES_DESC', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ROLES_DB');
    }
};
