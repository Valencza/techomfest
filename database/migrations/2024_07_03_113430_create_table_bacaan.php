<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBacaan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bacaan', function (Blueprint $table) {
            $table->bigIncrements('id_bacaan');
            $table->integer('id_lesson');
            $table->text('lesson');
            $table->integer('id_latihan');
            $table->longText('soal_bacaan');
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
        Schema::dropIfExists('bacaan');
    }
}
