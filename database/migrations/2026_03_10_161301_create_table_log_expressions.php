<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableLogExpressions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_expressions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('ujian_id');
            $table->unsignedBigInteger('ujian_peserta_id');
            $table->integer('session');

            // $table->string(column: 'type_ujian');
            $table->string('argumen')->nullable();

            $table->string('expression');
            $table->decimal('confidence', 5, 4)->default(0);

            $table->integer('time')->default(0);

            $table->timestamps();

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
        Schema::dropIfExists('log_expressions');
    }
}
