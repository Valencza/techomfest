<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsCorrectAndFeedbackToClaimsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('claims', function (Blueprint $table) {
            if (!Schema::hasColumn('claims', 'is_correct')) {
                $table->integer('is_correct')->default(0)->after('format_type');
            }
            if (!Schema::hasColumn('claims', 'feedback')) {
                $table->text('feedback')->nullable()->after('is_correct');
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
        Schema::table('claims', function (Blueprint $table) {
            if (Schema::hasColumn('claims', 'feedback')) {
                $table->dropColumn('feedback');
            }
            if (Schema::hasColumn('claims', 'is_correct')) {
                $table->dropColumn('is_correct');
            }
        });
    }
}
