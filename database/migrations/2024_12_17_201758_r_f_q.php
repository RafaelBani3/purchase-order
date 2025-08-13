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
        Schema::create('rfqs', function (Blueprint $table) {
            $table->string('Kode_RFQ', 50)->primary(); 
            $table->string('Kode_PR', 30); 
            $table->date('Shipping_Date'); 

            $table->decimal('Shipping_Cost', 15, 2)->nullable(); 
            $table->decimal('Discount', 15, 2)->nullable(); 
            $table->string('Term_Of_Payment', 30); 

            // Status dan metadata
            $table->enum('Status_RFQ', ['Pending', 'Accepted', 'Rejected', 'Negotiating', 'Menunggu Approval','On Process', 'Shipping', 'Completed'])->default('Pending');
            $table->timestamps(); 
        
            // Relasi
            $table->foreign('Kode_PR')->references('Kode_PR')->on('purchase_request')->onDelete('cascade');
            
          
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rfqs');
    }
};
