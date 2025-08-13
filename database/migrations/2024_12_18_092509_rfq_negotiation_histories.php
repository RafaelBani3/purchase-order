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
        Schema::create('rfq_negotiations', function (Blueprint $table) {
            $table->string('Kode_RFQ_Negotiation', 50)->primary(); 
            $table->string('Kode_PR', 50)->nullable(); 
            $table->string('Kode_RFQ', 50);
            $table->string('Kode_Vendor', 30); 
            $table->string('Kode_RFQ_Vendor', 50); 
            $table->string('Kode_RFQ_Vendor_details', 50)->nullable(); 


            $table->decimal('Harga_Tawar_Admin', 15, 2)->nullable(); 
            $table->decimal('Harga_Tawar_Vendor', 15, 2)->nullable(); 
            $table->decimal('Shipping_Cost', 15, 2)->nullable(); 
            $table->decimal('Discount', 15, 2)->nullable(); 
            
            $table->string('Role', 50); 
            $table->enum('Status', ['Negotiation Ongoing', 'Finalized', 'Canceled'])->default('Negotiation Ongoing');
            $table->timestamps();
        
            // Relasi
            $table->foreign('Kode_RFQ_Vendor_details')->references('Kode_RFQ_Vendor_details')->on('rfq_vendor_details')->onDelete('cascade');
            $table->foreign('Kode_PR')->references('Kode_PR')->on('purchase_request')->onDelete('cascade');
            $table->foreign('Kode_RFQ')->references('Kode_RFQ')->on('rfqs')->onDelete('cascade');
            $table->foreign('Kode_RFQ_Vendor')->references('Kode_RFQ_Vendor')->on('rfq_vendor')->onDelete('cascade');
            $table->foreign('Kode_Vendor')->references('Kode_Vendor')->on('vendor')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(table: 'rfq_negotiations');

    }
};
