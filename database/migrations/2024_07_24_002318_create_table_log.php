<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableLog extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log', function (Blueprint $table) {
            $table->increments('id');
            $table->string('email', 255);
            $table->string('nama', 255);
            $table->integer('id_lesson');
            $table->string('nama_lesson', 255);
            $table->integer('id_latihan');
            $table->string('warrant', 255);
            $table->string('ground', 255);
            $table->string('war_conf', 11);
            $table->string('gnd_conf', 11);
            $table->text('bacaan_war');
            $table->text('bacaan_gnd');
            $table->string('confirm', 11);
            $table->integer('time');
            $table->timestamp('created_date')->useCurrent();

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
        Schema::dropIfExists('log');
    }
}