<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMissedJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        if (!Schema::hasTable('missed_jobs')) {
            Schema::create('missed_jobs', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedInteger('job_id');
                $table->unsignedInteger('record_id');

                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::dropIfExists('missed_jobs');
    }
}
