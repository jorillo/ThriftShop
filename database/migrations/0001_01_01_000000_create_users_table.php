<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::defaultStringLength(191);
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        
        // --- Custom Fields for ThriftShop ---
        $table->string('role')->default('buyer'); // buyer, seller, admin
        $table->string('shop_name')->nullable();
        $table->string('phone')->nullable();
        $table->string('business_permit')->nullable(); // Path to image
      // Change this line:
        $table->string('status')->default('approved'); // Default to 'approved' (for buyers)
        // ------------------------------------

        $table->rememberToken();
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('users');
    }
};