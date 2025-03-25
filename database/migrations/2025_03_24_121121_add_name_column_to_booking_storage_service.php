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
        Schema::table('booking_storage_services', function (Blueprint $table) {
            $table->string('storage_time_in')->nullable();
            $table->string('storage_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('booking_storage_services', function (Blueprint $table) {
            $table->dropColumn('storage_time_in');

        });
    }
};
