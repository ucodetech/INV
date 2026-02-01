<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('sale_number')->unique(); // e.g., SALE-2024-0001
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Cashier/Vendor
            
            $table->enum('sale_type', ['retail', 'wholesale']);
            
            // Customer info (optional)
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            
            // Totals
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            
            $table->enum('payment_method', ['cash', 'pos']);
            $table->enum('status', ['completed', 'pending', 'cancelled', 'credit'])->default('completed');
            
            $table->text('notes')->nullable();
            $table->timestamp('sale_date');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
