<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSetupPointsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('setup_points', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_point');
            $table->string('max_action');
            $table->string('max_time');
            $table->enum('description', ['min', 'mid', 'max']);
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
        Schema::dropIfExists('setup_points');
    }
}
