<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyInittestTableLinkToUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inittest', function (Blueprint $table) {
            $table->dropColumn(['nama', 'email', 'kelas', 'nomor_induk']); // gabung sekalian
        });
        Schema::table('inittest', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        });

        Schema::table('pretest', function (Blueprint $table) {
            $table->dropColumn(['nama', 'email', 'kelas', 'nomor_induk']);
        });
        Schema::table('pretest', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        });

        Schema::table('posttest', function (Blueprint $table) {
            $table->dropColumn(['nama', 'email', 'kelas', 'nomor_induk']);
        });
        Schema::table('posttest', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        });

        Schema::table('marsi', function (Blueprint $table) {
            $table->dropColumn(['nama', 'email', 'kelas', 'nomor_induk']);
        });
        Schema::table('marsi', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inittest', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('inittest', function (Blueprint $table) {
            $table->string('nama')->nullable();
            $table->string('nomor_induk')->nullable()->unique();
            $table->string('email')->nullable();
            $table->string('kelas')->nullable();
        });

        Schema::table('pretest', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('pretest', function (Blueprint $table) {
            $table->string('nama')->nullable();
            $table->string('nomor_induk')->nullable()->unique();
            $table->string('email')->nullable();
            $table->string('kelas')->nullable();
        });

        Schema::table('posttest', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('posttest', function (Blueprint $table) {
            $table->string('nama')->nullable();
            $table->string('nomor_induk')->nullable()->unique();
            $table->string('email')->nullable();
            $table->string('kelas')->nullable();
        });

        Schema::table('marsi', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('marsi', function (Blueprint $table) {
            $table->string('nama')->nullable();
            $table->string('nomor_induk')->nullable()->unique();
            $table->string('email')->nullable();
            $table->string('kelas')->nullable();
        });
    }
}
