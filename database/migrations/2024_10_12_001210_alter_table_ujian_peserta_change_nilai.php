<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableUjianPesertaChangeNilai extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ujian_peserta', function (Blueprint $table) {
            $table->dropColumn('nilai');
        });

        Schema::table('ujian_peserta', function (Blueprint $table) {
            $table->integer('nilai')->default(0)->after('status');
        });
    }

    public function down()
    {        
        Schema::table('ujian_peserta', function (Blueprint $table) {
            $table->dropColumn('nilai');
        });
    }
}
