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
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('admin_response');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('admin_response', ['not_completed', 'pending', 'approved', 'rejected'])
                ->default('not_completed');
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('admin_response');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('admin_response', ['pending', 'approved', 'rejected'])
                ->default('pending');
        });
    }
};
