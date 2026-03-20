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
    // 1. Foreign key checks ko thodi der ke liye band karein
    Schema::disableForeignKeyConstraints();

    Schema::table('orders', function (Blueprint $table) {
        if (!Schema::hasColumn('orders', 'user_id')) {
            // Use bigInteger instead of unsignedBigInteger if needed, 
            // but constrained() is the smartest way in Laravel
            $table->foreignId('user_id')
                  ->after('id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('cascade');
        }
    });

    // 2. Foreign key checks ko wapas chalu karein
    Schema::enableForeignKeyConstraints();
}
public function down(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropColumn('user_id');
    });
}
};
