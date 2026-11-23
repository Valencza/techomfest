<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTasksTableAddClaimIdColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign('tasks_id_material_foreign');
            $table->dropColumn('id_material');

            $table->dropColumn('id_setup_point');

            $table->unsignedBigInteger('material_id')->after('id');
            $table->foreign('material_id')->references('id')->on('materials');

            $table->unsignedBigInteger('claim_id')->after('material_id');
            $table->foreign('claim_id')->references('id')->on('claims')->onDelete('cascade');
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
