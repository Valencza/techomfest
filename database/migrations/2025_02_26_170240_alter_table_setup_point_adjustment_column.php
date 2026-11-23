<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableSetupPointAdjustmentColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('setup_points', function (Blueprint $table) {
            $table->dropColumn('id_point');
            $table->dropColumn('description');
            $table->dropColumn('max_action');
            $table->dropColumn('max_time');

            $table->enum('type', ['steps', 'times']);
            $table->string('operator');
            $table->integer('requirements_value');
            $table->integer('point');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
