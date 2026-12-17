
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWellbeingReportsTable extends Migration
{
    public function up()
    {
        Schema::create('wellbeing_reports', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->foreignId('organization_id')
                ->constrained('organizations')
                ->onDelete('cascade');

            $table->foreignId('generated_by')
                ->constrained('users')
                ->onDelete('cascade');

            $table->string('report_type');
            $table->string('period');

            $table->date('start_date');
            $table->date('end_date');

            $table->jsonb('report_data');

            $table->string('status')->default('completed');
            $table->timestamp('generated_at')->nullable();

            $table->timestamps();

            $table->index([
                'organization_id',
                'generated_at'
            ]);
        });
    }

    public function down()
    {
        Schema::dropIfExists('wellbeing_reports');
    }
}
