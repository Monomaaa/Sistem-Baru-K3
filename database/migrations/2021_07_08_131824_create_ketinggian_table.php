<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKetinggianTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ketinggian', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id');
            $table->string('lokasi_pekerjaan');
            $table->string('deskripsi_pekerjaan');
            $table->string('alat_pelindung_jatuh');
            $table->dateTime('tanggal_in');
            $table->integer('durasi')->nullable();
            $table->dateTime('tanggal_out')->nullable();
            $table->string('pertanyaan_1');
            $table->string('pertanyaan_2');
            $table->string('pertanyaan_3');
            $table->string('pertanyaan_4');
            $table->string('pertanyaan_5');
            $table->string('pertanyaan_6');
            $table->string('pertanyaan_7');
            $table->string('pertanyaan_8');
            $table->string('pertanyaan_9');
            $table->string('pertanyaan_10');
            $table->string('pertanyaan_11');
            $table->string('pertanyaan_12');
            $table->string('pertanyaan_13');
            $table->string('pertanyaan_14');
            $table->string('status_spv')->nullable();
            $table->string('status_manager')->nullable();
            $table->string('status_hse')->nullable();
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
        Schema::dropIfExists('ketinggian');
    }
}
