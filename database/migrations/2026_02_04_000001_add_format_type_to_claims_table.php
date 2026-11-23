<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFormatTypeToClaimsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('claims', function (Blueprint $table) {
            // default: seperi yg sudah diimplementasikan
            // normal: claim disediakan, warrant dan ground dikombinasikan acak dalam 1 paket (5 pilihan: 1 ground, 1 warrant, 3 distractor)
            // ideal: menambahkan claim ke opsi, 1 paket 5 pilihan (1 claim, 1 ground, 1 warrant, 2 distractor)
            $table->enum('format_type', ['default', 'normal', 'ideal'])->default('default')->after('claim');
            $table->boolean('is_additional_question')->default(false)->after('format_type');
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
            $table->dropColumn(['format_type', 'is_additional_question']);
        });
    }
}
