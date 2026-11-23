<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePracticeLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('practice_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_ujian_peserta')->nullable();
            $table->timestamp('mulai_dikerjakan')->nullable();
            $table->timestamp('selesai_dikerjakan')->nullable();

            $table->foreign('id_ujian_peserta')->references('id')->on('ujian_peserta');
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
        Schema::dropIfExists('practice_logs');
    }
}
