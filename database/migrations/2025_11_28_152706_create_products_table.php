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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        // Links the product to the Seller who uploaded it
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2); // e.g., 150.00
        $table->string('image')->nullable(); // Stores path like "products/shirt.jpg"
        $table->string('category')->default('Clothing');
        $table->integer('stock')->default(1);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
