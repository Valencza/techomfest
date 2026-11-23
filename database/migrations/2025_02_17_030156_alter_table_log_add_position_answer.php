<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableLogAddPositionAnswer extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log', function (Blueprint $table) {
            $table->string('position_answer_ground', 255)->nullable()->after('bacaan_gnd');
            $table->string('position_answer_warrant', 255)->nullable()->after('position_answer_ground'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log', function (Blueprint $table) {
            $table->dropColumn('position_answer_ground');
            $table->dropColumn('position_answer_warrant');
        });
    }
}