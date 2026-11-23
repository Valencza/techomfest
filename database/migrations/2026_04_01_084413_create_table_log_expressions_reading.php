<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableLogExpressionsReading extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_expressions_reading', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('ujian_id')->nullable();
            $table->unsignedBigInteger('ujian_peserta_id')->nullable();

            $table->integer('session')->default(1);
            $table->integer('id_material')->nullable();
            $table->integer('id_bacaan')->nullable();

            $table->string('expression');
            $table->decimal('confidence', 5, 4)->default(0);

            $table->integer('time')->default(0);
            $table->timestamps();

            $table->softDeletes();

            $table->index(['user_id', 'ujian_id', 'session']);
            $table->index(['ujian_peserta_id']);

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('ujian_id')->references('id')->on('ujian')->onDelete('cascade');
            $table->foreign('ujian_peserta_id')->references('id')->on('ujian_peserta')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_expressions_reading');
    }
}
