<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOffersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('vendor_id')->unsigned();
            $table->integer('round_id')->unsigned();
            $table->string('status')->default('pending');
            $table->mediumText('notes')->nullable();
            $table->mediumText('reject_reason')->nullable();
            $table->timestamps();
        });

        Schema::table('offers', function(Blueprint $table) {
            $table->foreign('vendor_id')->references('id')->on('vendors');
            $table->foreign('round_id')->references('id')->on('rounds');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('offers', function(Blueprint $table) {
            $table->dropForeign('offers_vendor_id_foreign');
            $table->dropForeign('offers_round_id_foreign');
        });

        Schema::dropIfExists('offers');
    }
}
