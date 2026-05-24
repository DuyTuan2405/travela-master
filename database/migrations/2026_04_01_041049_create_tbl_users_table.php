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
        Schema::create('tbl_users', function (Blueprint $table) {
            $table->increments('userId');
            $table->string('userName', 50);
            $table->string('fullName', 255)->nullable();
            $table->string('passWord', 255);
            $table->string('email', 255);
            $table->string('phoneNumber', 15)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('ipAdress', 50)->nullable();
            $table->string('avatar', 255)->nullable()->default('user_avatar.jpg');
            $table->enum('isActive', ['y', 'n'])->default('n');
            $table->enum('status', ['d', 'b'])->nullable();
            $table->date('createdDate');
            $table->date('updatedDate');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_users');
    }
};
