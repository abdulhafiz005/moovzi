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
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                // Check if the column does not already exist
              
            $table->string('email_verified')->nullable();
            $table->string('user_device_type')->nullable();
            $table->string('user_device_token')->nullable();
            $table->string('user_phone_otp')->nullable();
            $table->string('user_email_otp')->nullable();
            $table->string('phone_verified')->nullable();
            $table->string('address')->nullable();
            $table->string('longitude')->nullable();
            $table->string('latitude')->nullable();
            $table->string('is_social')->nullable();
            $table->text('trade_license')->nullable();
                
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                // Check if the column exists before dropping
                if (Schema::hasColumn('users', 'dial_code')) {
                    $table->dropColumn('dial_code');
                }
            });
        }
    }
};
