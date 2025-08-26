<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('history', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->unsigned();
            $table->integer('job_id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->string('details');
            $table->string('type');
            $table->date('date');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('history', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('company_id')->references('id')->on('companies');
            $table->foreign('job_id')->references('id')->on('jobs');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('history', function(Blueprint $table) {
            $table->dropForeign('history_company_id_foreign');
            $table->dropForeign('history_job_id_foreign');
            $table->dropForeign('history_user_id_foreign');
        });
        Schema::dropIfExists('history');
    }
}
