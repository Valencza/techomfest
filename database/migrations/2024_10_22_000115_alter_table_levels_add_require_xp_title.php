<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableLevelsAddRequireXpTitle extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('levels', function(Blueprint $table) {
            $table->string('title')->after('level_name');
            $table->integer('require_xp')->after('title');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('levels', function(Blueprint $table) {
            $table->dropColumn(['title', 'require_xp']);
        });
    }
}
