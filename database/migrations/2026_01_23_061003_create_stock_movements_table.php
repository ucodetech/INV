<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('supplier_id')->nullable()->constrained()->onDelete('set null');
            
            $table->enum('type', ['in', 'out', 'adjustment']); // in=restock, out=sale, adjustment=manual
            $table->decimal('quantity', 10, 2);
            $table->decimal('unit_cost', 10, 2)->nullable(); // For restocking
            $table->decimal('total_cost', 10, 2)->nullable();
            
            $table->string('reference_type')->nullable(); // Sale, Purchase, Adjustment
            $table->unsignedBigInteger('reference_id')->nullable(); // ID of related sale/purchase
            
            $table->text('notes')->nullable();
            $table->timestamp('movement_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
