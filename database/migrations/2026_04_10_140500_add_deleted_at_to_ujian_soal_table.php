<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeletedAtToUjianSoalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('ujian_soal', 'deleted_at')) {
            Schema::table('ujian_soal', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('ujian_soal', 'deleted_at')) {
            Schema::table('ujian_soal', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
}
