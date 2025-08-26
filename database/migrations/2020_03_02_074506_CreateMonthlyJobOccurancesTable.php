<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMonthlyJobOccurancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        if (!Schema::hasTable('monthly_job_occurances')) {
            Schema::create('monthly_job_occurances', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedInteger('job_id');
                $table->unsignedInteger('frequency_rule_id');
                $table->integer('occurances');
                $table->date('date');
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
        Schema::dropIfExists('monthly_job_occurances');
    }
}
