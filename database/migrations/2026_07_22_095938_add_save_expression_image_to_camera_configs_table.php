<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSaveExpressionImageToCameraConfigsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('camera_configs', function (Blueprint $table) {
            $table->boolean('save_expression_image')->default(true)->after('save_on_change_only');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('camera_configs', function (Blueprint $table) {
            $table->dropColumn('save_expression_image');
        });
    }
}
