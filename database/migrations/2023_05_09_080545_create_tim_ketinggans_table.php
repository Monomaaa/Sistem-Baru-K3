<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTimKetinggansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tim_ketinggian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->nullable()->references('id')->on('karyawan');
            $table->foreignId('ketinggian_id')->nullable()->references('id')->on('ketinggian');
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
        Schema::dropIfExists('tim_ketinggian');
    }
}
