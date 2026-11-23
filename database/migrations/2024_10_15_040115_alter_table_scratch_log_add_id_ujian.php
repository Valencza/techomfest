<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableScratchLogAddIdUjian extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_scratch', function (Blueprint $table) {
            $table->unsignedBigInteger('id_ujian')->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_scratch', function (Blueprint $table) {
            $table->dropColumn('id_ujian');
        });
    }
}
