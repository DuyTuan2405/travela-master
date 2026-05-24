<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_booking', function (Blueprint $table) {
            $table->increments('bookingId');
            $table->integer('tourId')->unsigned();
            $table->integer('userId')->unsigned();
            $table->date('bookingDate');
            $table->integer('numAdults');
            $table->integer('numChildren');
            $table->double('totalPrice');
            $table->string('bookingStatus', 255);
            $table->string('specialRequestes', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_booking');
    }
};
