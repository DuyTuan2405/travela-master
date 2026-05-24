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
        Schema::table('tbl_booking', function (Blueprint $table) {
            $table->string('address', 255)->nullable()->after('userId');
            $table->string('fullName', 255)->nullable()->after('address');
            $table->string('email', 255)->nullable()->after('fullName');
            $table->string('phoneNumber', 15)->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_booking', function (Blueprint $table) {
            $table->dropColumn(['address', 'fullName', 'email', 'phoneNumber']);
        });
    }
};
