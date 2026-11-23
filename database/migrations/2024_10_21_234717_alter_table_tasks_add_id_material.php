<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableTasksAddIdMaterial extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('tasks', function(Blueprint $table) {
            $table->unsignedBigInteger('id_material')->after('id');
            
            $table->dropForeign('tasks_level_id_foreign');
            $table->dropColumn(['level_id',  'xp_value']);

            $table->foreign('id_material')
            ->references('id')
            ->on('materials')
            ->constrained();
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
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('id_material');
        });
    }
}
