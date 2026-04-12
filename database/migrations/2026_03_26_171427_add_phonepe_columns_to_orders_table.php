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
        Schema::table('orders', function (Blueprint $table) {
            // Agar ye columns pehle se nahi hain, toh ye add ho jayenge
            $table->string('merchant_tid')->unique()->after('user_id')->nullable();
            $table->string('transaction_id')->nullable()->after('merchant_tid');
            $table->string('customer_name')->after('transaction_id')->nullable();
            $table->decimal('total_amount', 10, 2)->after('customer_name')->nullable();
            $table->string('status')->default('Pending')->after('total_amount');
            $table->string('payment_method')->default('PhonePe')->after('status');
            $table->text('address')->after('payment_method')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'merchant_tid', 
                'transaction_id', 
                'customer_name', 
                'total_amount', 
                'status', 
                'payment_method', 
                'address'
            ]);
        });
    }
};