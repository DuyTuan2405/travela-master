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
        Schema::table('tbl_tours', function (Blueprint $table) {
            $table->text('images')->nullable()->change();
            $table->text('itinerary')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_tours', function (Blueprint $table) {
            $table->string('images', 255)->nullable()->change();
            $table->string('itinerary', 255)->nullable()->change();
        });
    }
};
