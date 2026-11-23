<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableLogSummary extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_summary', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('id_ujian');
            $table->integer('session');

            $table->unsignedBigInteger('id_bacaan')->nullable();
            $table->unsignedBigInteger('id_material')->nullable();

            $table->string('type_ujian');
            $table->longText('answer')->nullable();
            $table->integer('time')->default(0);

            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'id_ujian', 'session']);
            $table->index(['id_material']);
            $table->index(['id_bacaan']);

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_ujian')->references('id')->on('ujian')->onDelete('cascade');
            $table->foreign('id_material')->references('id')->on('materials')->onDelete('cascade');
            $table->foreign('id_bacaan')->references('id_bacaan')->on('bacaan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_summary');
    }
}
