<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableUjianPesertaChangeClaimsId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ujian_peserta_jawaban', function (Blueprint $table) {
            if (Schema::hasColumn('ujian_peserta_jawaban', 'claims_id')) {
                $table->dropForeign(['claims_id']);
            }

            if (Schema::hasColumn('ujian_peserta_jawaban', 'claims_id')) {
                $table->dropColumn('claims_id');
            }

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ujian_peserta_jawaban', function (Blueprint $table) {
            if (Schema::hasColumn('ujian_peserta_jawaban', 'claims_id')) {
                $table->dropColumn('claims_id');
            }

            $table->unsignedBigInteger('claims_id')->nullable()->after('ujian_user_id');
            $table->foreign('claims_id')->references('id')->on('claims')->onDelete('cascade');
        });
    }
}
