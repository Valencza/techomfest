<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReadingAttemptToLogExpressionsReadingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_expressions_reading', function (Blueprint $table) {
            $table->unsignedInteger('attempt')->after('session')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_expressions_reading', function (Blueprint $table) {
            $table->dropColumn('attempt');
        });
    }
}
