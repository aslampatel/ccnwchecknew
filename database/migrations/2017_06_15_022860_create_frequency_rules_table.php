<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Carbon\Carbon;

class CreateFrequencyRulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('frequency_rules', function (Blueprint $table) {
            $table->increments('id');
            $table->string('freq')->default('YEARLY');
            $table->string('interval')->nullable();
            $table->string('week_days')->nullable();
            $table->integer('company_id')->unsigned();
            $table->string('text');
            $table->timestamps();
        });

        Schema::table('frequency_rules', function(Blueprint $table) {
            $table->foreign('company_id')->references('id')->on('companies');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('frequency_rules', function(Blueprint $table) {
            $table->dropForeign('frequency_rules_company_id_foreign');
        });
        Schema::dropIfExists('frequency_rules');
    }
}
