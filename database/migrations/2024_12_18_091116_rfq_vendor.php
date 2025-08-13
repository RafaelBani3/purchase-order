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
        Schema::create('rfq_vendor', function (Blueprint $table) {
            $table->string('Kode_RFQ_Vendor', 50)->primary(); 
            $table->string('Kode_RFQ', 50); 
            $table->string('Kode_PR', 30);
            $table->string('Kode_Vendor', 30); 
            $table->decimal('VAT', 15, 2); 
            $table->decimal('Shipping_Cost', 15, 2)->nullable(); 
            $table->decimal('Discount_Percentage', 15, 2)->nullable(); 
            $table->text('Keterangan')->nullable(); 
            $table->enum('Status_RFQ_Vendor', ['Pending', 'Accepted', 'Rejected', 'Negotiating', 'Completed'])->default('Pending');
            $table->timestamps();
        
            // Relasi
            $table->foreign('Kode_PR')->references('Kode_PR')->on('purchase_request')->onDelete('cascade');
            $table->foreign('Kode_RFQ')->references('Kode_RFQ')->on('rfqs')->onDelete('cascade');
            $table->foreign('Kode_Vendor')->references('Kode_Vendor')->on('vendor')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(table: 'rfq_vendor');
    }
};
