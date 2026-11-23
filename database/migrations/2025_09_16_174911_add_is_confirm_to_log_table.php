<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsConfirmToLogTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log', function (Blueprint $table) {
            $table->boolean('is_confirm')->nullable()->after('confirm');
        });
    }

    public function down()
    {
        Schema::table('log', function (Blueprint $table) {
            $table->dropColumn('is_confirm');
        });
    }
}
