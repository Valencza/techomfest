<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterProfilesTableChangeAvatarIdColumnNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropForeign(['avatar_id']);
            $table->dropColumn('avatar_id');    
        });

        Schema::table('profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('avatar_id')->after('level_id')->nullable();
            $table->foreign('avatar_id')->references('id')->on('avatars')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropForeign(['avatar_id']);
            $table->dropColumn('avatar_id');
        });

        Schema::table('profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('avatar_id')->after('level_id');
            $table->foreign('avatar_id')->references('id')->on('avatars')->onDelete('cascade');
        });
    }
}
