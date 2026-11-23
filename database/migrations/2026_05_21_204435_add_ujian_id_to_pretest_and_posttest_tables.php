<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUjianIdToPretestAndPosttestTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('pretest', function (Blueprint $table) {
            $table->unsignedBigInteger('ujian_id')->nullable()->after('user_id');

            $table->foreign('ujian_id')
                ->references('id')
                ->on('ujian')
                ->onDelete('set null');
        });

        Schema::table('posttest', function (Blueprint $table) {
            $table->unsignedBigInteger('ujian_id')->nullable()->after('user_id');

            $table->foreign('ujian_id')
                ->references('id')
                ->on('ujian')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pretest', function (Blueprint $table) {
            $table->dropForeign(['ujian_id']);
            $table->dropColumn('ujian_id');
        });

        Schema::table('posttest', function (Blueprint $table) {
            $table->dropForeign(['ujian_id']);
            $table->dropColumn('ujian_id');
        });
    }
}
