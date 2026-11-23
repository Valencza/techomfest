<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSoftDeletesToJenisTestTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('jenis_test') && !Schema::hasColumn('jenis_test', 'deleted_at')) {
            Schema::table('jenis_test', function (Blueprint $table) {
                $table->softDeletes()->after('updated_at');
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
        if (Schema::hasTable('jenis_testi') && Schema::hasColumn('jenis_test', 'deleted_at')) {
            Schema::table('jenis_test', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
}
