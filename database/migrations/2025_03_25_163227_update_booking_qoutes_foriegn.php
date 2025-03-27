<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Step 1: Make the company_id column nullable.
        Schema::table('booking_qoutes', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->nullable()->change();
        });

        // Step 2: Update records that reference non-existent users.
        DB::statement('
            UPDATE booking_qoutes 
            SET company_id = NULL 
            WHERE company_id NOT IN (SELECT id FROM users)
        ');

        // Step 3: Drop the existing foreign key constraint.
        Schema::table('booking_qoutes', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
        });

        // Step 4: Re-add the foreign key constraint.
        Schema::table('booking_qoutes', function (Blueprint $table) {
            $table->foreign('company_id')
                ->references('id')->on('users')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        // Reverse the migration by dropping the foreign key and making the column non-nullable.
        Schema::table('booking_qoutes', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
        });

        Schema::table('booking_qoutes', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->nullable(false)->change();
            $table->foreign('company_id')
                ->references('id')->on('users');
        });
    }
};
