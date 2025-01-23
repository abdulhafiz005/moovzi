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
        Schema::create('joinus_page_settings', function (Blueprint $table) {
            $table->id(); // Automatically adds an auto-incrementing primary key column
            $table->string('meta_key')->unique(); // To store the meta key (e.g. 'join_us_title')
            $table->text('meta_value');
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
        Schema::dropIfExists('joinus_page_settings');
    }
};
