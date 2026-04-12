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
        // Pehle purani table drop karenge taaki 'already exists' error na aaye
        Schema::dropIfExists('orders');

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // Logged-in user ki ID
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // PhonePe ke liye Unique Transaction ID (Sabse important)
            $table->string('merchant_tid')->unique(); 
            
            // Payment details
            $table->decimal('total_amount', 10, 2);
            $table->string('status')->default('Pending'); // Pending, Success, Failed
            $table->string('transaction_id')->nullable(); // PhonePe se milne wali Reference ID
            
            // Customer Details
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->text('address'); // Shipping address
            $table->string('payment_method')->default('PhonePe');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};