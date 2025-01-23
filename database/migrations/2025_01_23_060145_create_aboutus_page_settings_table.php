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
        Schema::create('aboutus_page_settings', function (Blueprint $table) {
           
            $table->id();
            $table->string('meta_key')->unique(); // Ensuring that meta_key is unique
            $table->text('meta_value'); // Meta value for the setting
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
        Schema::dropIfExists('aboutus_page_settings');
    }
};
