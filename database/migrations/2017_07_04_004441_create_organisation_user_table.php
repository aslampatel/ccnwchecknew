<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrganisationUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('organisation_user', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned();
            $table->integer('organisation_id')->unsigned();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('organisation_user', function(Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('organisation_id')->references('id')->on('organisations');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('organisation_user', function(Blueprint $table) {
            $table->dropForeign('organisation_user_user_id_foreign');
            $table->dropForeign('organisation_user_organisation_id_foreign');
        });

        Schema::dropIfExists('organisation_user');
    }
}
