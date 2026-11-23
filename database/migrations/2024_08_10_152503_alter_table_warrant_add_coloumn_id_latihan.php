<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableWarrantAddColoumnIdLatihan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warrants', function (Blueprint $table) {
            $table->integer('id_latihan')->after('id_lesson')->unsigned()->notNull();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warrants', function (Blueprint $table) {
            $table->dropColumn('id_latihan');
        });
    }
}