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
            $table->foreign('tourId')->references('tourId')->on('tbl_tours');
            $table->foreign('userId')->references('userId')->on('tbl_users');
        });

        Schema::table('tbl_chat', function (Blueprint $table) {
            $table->foreign('userId')->references('userId')->on('tbl_users');
            $table->foreign('adminId')->references('adminId')->on('tbl_admin');
        });

        Schema::table('tbl_checkout', function (Blueprint $table) {
            $table->foreign('bookingId')->references('bookingId')->on('tbl_booking');
        });

        Schema::table('tbl_history', function (Blueprint $table) {
            $table->foreign('userId')->references('userId')->on('tbl_users');
            $table->foreign('tourId')->references('tourId')->on('tbl_tours');
        });

        Schema::table('tbl_images', function (Blueprint $table) {
            $table->foreign('tourId')->references('tourId')->on('tbl_tours');
        });

        Schema::table('tbl_invoice', function (Blueprint $table) {
            $table->foreign('bookingId')->references('bookingId')->on('tbl_booking');
        });

        Schema::table('tbl_reviews', function (Blueprint $table) {
            $table->foreign('tourId')->references('tourId')->on('tbl_tours');
            $table->foreign('userId')->references('userId')->on('tbl_users');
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
            $table->dropForeign(['tourId']);
            $table->dropForeign(['userId']);
        });

        Schema::table('tbl_chat', function (Blueprint $table) {
            $table->dropForeign(['userId']);
            $table->dropForeign(['adminId']);
        });

        Schema::table('tbl_checkout', function (Blueprint $table) {
            $table->dropForeign(['bookingId']);
        });

        Schema::table('tbl_history', function (Blueprint $table) {
            $table->dropForeign(['userId']);
            $table->dropForeign(['tourId']);
        });

        Schema::table('tbl_images', function (Blueprint $table) {
            $table->dropForeign(['tourId']);
        });

        Schema::table('tbl_invoice', function (Blueprint $table) {
            $table->dropForeign(['bookingId']);
        });

        Schema::table('tbl_reviews', function (Blueprint $table) {
            $table->dropForeign(['tourId']);
            $table->dropForeign(['userId']);
        });
    }
};
