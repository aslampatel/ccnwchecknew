<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFrequencyRuleJobTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('frequency_rule_job', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('job_id')->unsigned();
            $table->integer('frequency_rule_id')->unsigned();
            $table->date('effective_from');
            $table->timestamps();
        });

        Schema::table('frequency_rule_job', function(Blueprint $table) {
            $table->foreign('job_id')->references('id')->on('jobs')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('frequency_rule_id')->references('id')->on('frequency_rules')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('frequency_rule_job', function(Blueprint $table) {
            $table->dropForeign('frequency_rule_job_job_id_foreign');
            $table->dropForeign('frequency_rule_job_frequency_rule_id_foreign');
        });
        Schema::dropIfExists('frequency_rule_job');
    }
}
