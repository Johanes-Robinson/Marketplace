<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->string('transactionID', 19)->primary();
            $table->string('product_id', 6);
            $table->string('buyerID', 6);
            $table->string('SellerID', 6);
            $table->integer('quantity');
            $table->decimal('total_price', 10, 2);
            $table->string('status', 10)->default('pending');
            $table->date('created_at');
            
            // Foreign key constraints
            $table->foreign('product_id')
                  ->references('ProductID')
                  ->on('product_catalogs')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
            
            $table->foreign('buyerID')
                  ->references('BuyerID')
                  ->on('buyers')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
            
            $table->foreign('SellerID')
                  ->references('SellerID')
                  ->on('sellers')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
            
            // Indexes for better query performance
            $table->index('product_id');
            $table->index('buyerID');
            $table->index('SellerID');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
