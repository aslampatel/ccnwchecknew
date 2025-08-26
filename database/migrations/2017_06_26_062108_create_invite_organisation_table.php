<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInviteOrganisationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invite_organisation', function(Blueprint $table) {
            $table->increments('id');
            $table->integer('organisation_id')->unsigned();
            $table->integer('invite_id')->unsigned();
        });

        Schema::table('invite_organisation', function (Blueprint $table) {
            $table->foreign('organisation_id')->references('id')->on('organisations')
                  ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('invite_id')->references('id')->on('invites')
                  ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invite_organisation', function(Blueprint $table) {
            $table->dropForeign('invite_organisation_organisation_id_foreign');
            $table->dropForeign('invite_organisation_invite_id_foreign');
        });
        Schema::dropIfExists('invite_organisation');
    }
}
