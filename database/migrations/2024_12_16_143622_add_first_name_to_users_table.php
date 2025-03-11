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
              
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
                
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
                if (Schema::hasColumn('users', 'first_name')) {
                    $table->dropColumn('first_name');
                }
            });
        }
    }
};
