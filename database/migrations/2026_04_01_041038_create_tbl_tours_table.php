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
        Schema::create('tbl_tours', function (Blueprint $table) {
            $table->increments('tourId');
            $table->string('title', 255);
            $table->text('description');
            $table->string('images', 255)->nullable(); // Nullable vì ảnh thêm sau từng bước
            $table->integer('quantity');
            $table->double('priceAdult');
            $table->double('priceChild');
            $table->string('destination', 255);
            $table->string('time', 50);
            $table->boolean('availability');
            $table->string('itinerary', 255)->nullable(); // Nullable
            $table->date('startDate');
            $table->date('endDate');
            $table->string('reviews', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_tours');
    }
};
