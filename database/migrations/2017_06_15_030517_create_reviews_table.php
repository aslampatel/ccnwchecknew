<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('reviewer_id')->unsigned();
            $table->integer('record_id')->unsigned();
            $table->mediumText('img_urls')->nullable();
            $table->string('comments');
            $table->string('reviewer_name')->nullable();
            $table->integer('rating');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('reviews', function(Blueprint $table) {
            $table->foreign('reviewer_id')->references('id')->on('reviewers');
            $table->foreign('record_id')->references('id')->on('records');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('reviews', function(Blueprint $table) {
        //     $table->dropForeign('reviews_reviewer_id_foreign');
        //     $table->dropForeign('reviews_record_id_foreign');
        // });
        Schema::dropIfExists('reviews');
    }
}
