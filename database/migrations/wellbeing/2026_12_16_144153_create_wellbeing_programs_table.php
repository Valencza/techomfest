
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWellbeingProgramsTable extends Migration
{
    public function up()
    {
        Schema::create('wellbeing_programs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('organization_id')
                ->constrained('organizations')
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('description');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('wellbeing_programs');
    }
}
