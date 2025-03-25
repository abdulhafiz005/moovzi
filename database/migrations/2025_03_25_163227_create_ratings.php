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
        Schema::create('user_ratings', function (Blueprint $table) {
            $table->id();
            $table->string('rating')->nullable();
            $table->string('review')->nullable();
            $table->string('user_id')->nullable();
            $table->integer('vendor_id')->nullable();
            $table->integer('booking_id')->nullable();
            $table->timestamps();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->string('ratings')->nullable();
            $table->string('total_ratings')->nullable();
            
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('rating')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_ratings');
    }
};
