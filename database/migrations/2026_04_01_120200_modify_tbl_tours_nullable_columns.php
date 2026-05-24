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
        // Use raw SQL to modify columns
        DB::statement('ALTER TABLE tbl_tours MODIFY images VARCHAR(255) NULL');
        DB::statement('ALTER TABLE tbl_tours MODIFY itinerary VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('ALTER TABLE tbl_tours MODIFY images VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE tbl_tours MODIFY itinerary VARCHAR(255) NOT NULL');
    }
};
