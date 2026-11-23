<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUserTasksTableAddAchievedAndBadgeColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_tasks', function (Blueprint $table) {
            $table->dropColumn('point_given');
            $table->dropColumn('had_max');
            $table->dropColumn('id_user');
            $table->dropColumn('id_task');

            $table->unsignedBigInteger('user_id')->after('id');
            $table->unsignedBigInteger('task_id')->after('user_id');
            $table->boolean('achieved')->default(false)->after('task_id');
            $table->enum('badge', ['time', 'step'])->nullable()->after('achieved');

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('task_id')->references('id')->on('tasks')->onDelete('cascade');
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
