<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClientInviteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('client_invite', function(Blueprint $table) {
            $table->increments('id');
            $table->integer('client_id')->unsigned();
            $table->integer('invite_id')->unsigned();
        });

        Schema::table('client_invite', function (Blueprint $table) {
            $table->foreign('client_id')->references('id')->on('clients')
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
        Schema::table('client_invite', function(Blueprint $table) {
            $table->dropForeign('client_invite_client_id_foreign');
            $table->dropForeign('client_invite_invite_id_foreign');
        });
        Schema::dropIfExists('client_invite');
    }
}
