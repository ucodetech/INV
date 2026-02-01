<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('sku')->unique(); // Stock Keeping Unit
            $table->text('description')->nullable();
            $table->string('unit')->default('piece'); // piece, kg, liter, pack, carton, etc.
            
            // Pricing
            $table->decimal('retail_price', 10, 2); // Price per unit for retail
            
            // Wholesale pricing tiers (stored as JSON)
            // Example: [{"min_qty": 10, "price": 50}, {"min_qty": 50, "price": 45}, {"min_qty": 100, "price": 40}]
            $table->json('wholesale_tiers')->nullable();
            
            // Stock
            $table->decimal('current_stock', 10, 2)->default(0);
            $table->decimal('reorder_level', 10, 2)->default(0);
            $table->boolean('track_stock')->default(true); // Enable/disable stock tracking
            
            // Cost (for profit calculation)
            $table->decimal('cost_price', 10, 2);
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
