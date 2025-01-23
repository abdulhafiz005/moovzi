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
        Schema::create('webbanners', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('name'); // Name of the banner
            $table->string('image')->nullable(); // For storing image path or filename
            $table->tinyInteger('status')->default(1); // Active (1) or Inactive (0), default to 1
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('webbanners');
    }
};
