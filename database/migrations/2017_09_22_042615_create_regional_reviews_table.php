<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRegionalReviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('regional_reviews', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('job_id')->unsigned()->nullable();
            $table->integer('user_id')->unsigned()->nullable();
            $table->mediumText('question_one')->nullable();
            $table->mediumText('question_two')->nullable();
            $table->mediumText('question_three')->nullable();
            $table->mediumText('question_four')->nullable();
            $table->mediumText('question_five')->nullable();
            $table->mediumText('answer_one')->nullable();
            $table->mediumText('answer_two')->nullable();
            $table->mediumText('answer_three')->nullable();
            $table->mediumText('answer_four')->nullable();
            $table->mediumText('answer_five')->nullable();
            $table->mediumText('img_urls')->nullable();
            $table->date('submit_date')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('regional_reviews', function(Blueprint $table) {
            $table->foreign('job_id')->references('id')->on('jobs');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('regional_reviews');
    }
}
