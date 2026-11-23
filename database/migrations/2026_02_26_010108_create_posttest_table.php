<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosttestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('posttest', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nomor_induk')->unique();
            $table->string('email');
            $table->string('kelas');
            $table->decimal('posttest', 3, 1)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posttest');
    }
}
